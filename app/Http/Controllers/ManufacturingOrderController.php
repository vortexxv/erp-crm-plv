<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManufacturingOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('ManufacturingOrders/Index', [
            'orders' => \App\Models\ManufacturingOrder::with('salesOrder.client')->latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $salesOrder = null;
        if ($request->has('sales_order_id')) {
            $salesOrder = \App\Models\SalesOrder::with('client', 'lines')->find($request->sales_order_id);
        }

        return inertia('ManufacturingOrders/Create', [
            'salesOrders' => \App\Models\SalesOrder::with('client')->where('status', 'pending')->get(),
            'sourceSalesOrder' => $salesOrder
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sales_order_id' => 'required|exists:sales_orders,id',
            'due_date' => 'nullable|date',
            'status' => 'required|in:draft,in_progress,done',
        ]);

        \App\Models\ManufacturingOrder::create($validated);

        // Update Sales Order status to production
        \App\Models\SalesOrder::where('id', $validated['sales_order_id'])->update(['status' => 'production']);

        return redirect()->route('manufacturing_orders.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return inertia('ManufacturingOrders/Edit', [
            'order' => \App\Models\ManufacturingOrder::with('salesOrder.client', 'consumptions.product', 'expenses.account')->findOrFail($id),
            'products' => \App\Models\Product::all(),
            'accounts' => \App\Models\PettyCashAccount::all(),
        ]);
    }

    public function logConsumption(Request $request, $id)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $mo = \App\Models\ManufacturingOrder::findOrFail($id);

        $mo->consumptions()->create($validated);

        // Optional: Automatic stock reduction
        \App\Models\StockMove::create([
            'product_id' => $validated['product_id'],
            'quantity' => -abs($validated['quantity']),
            'type' => 'out',
            'reference' => 'MO-' . $mo->id,
            'notes' => 'Consumed in Production: ' . ($validated['notes'] ?? ''),
        ]);

        return redirect()->back()->with('success', 'Consumption logged and stock updated.');
    }

    public function storeExpense(Request $request, $id)
    {
        $validated = $request->validate([
            'petty_cash_account_id' => 'required|exists:petty_cash_accounts,id',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string',
        ]);

        $mo = \App\Models\ManufacturingOrder::findOrFail($id);

        \App\Models\PettyCashTransaction::create([
            'manufacturing_order_id' => $mo->id,
            'petty_cash_account_id' => $validated['petty_cash_account_id'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'type' => 'expense',
            'date' => now(),
            'user_id' => auth()->id(),
        ]);

        // Update account balance
        $account = \App\Models\PettyCashAccount::find($validated['petty_cash_account_id']);
        $account->decrement('balance', $validated['amount']);

        return redirect()->back()->with('success', 'Expense logged.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'due_date' => 'nullable|date',
            'status' => 'required|in:draft,in_progress,done',
        ]);

        $mo = \App\Models\ManufacturingOrder::findOrFail($id);
        $mo->update($validated);

        // If done, update Sales Order status
        if ($validated['status'] === 'done') {
            \App\Models\SalesOrder::where('id', $mo->sales_order_id)->update(['status' => 'done']);
        }

        return redirect()->route('manufacturing_orders.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\ManufacturingOrder::findOrFail($id)->delete();
        return redirect()->route('manufacturing_orders.index');
    }

    public function agentDashboard()
    {
        return inertia('ManufacturingOrders/AgentConsumption', [
            'orders' => \App\Models\ManufacturingOrder::with('salesOrder.client')
                ->where('status', 'in_progress')
                ->orWhere('status', 'draft')
                ->latest()
                ->get(),
            'products' => \App\Models\Product::all(),
        ]);
    }

    public function storeAgentConsumption(Request $request)
    {
        $validated = $request->validate([
            'manufacturing_order_id' => 'required|exists:manufacturing_orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $mo = \App\Models\ManufacturingOrder::findOrFail($validated['manufacturing_order_id']);

        $mo->consumptions()->create([
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'],
        ]);

        // Optional: Automatic stock reduction
        \App\Models\StockMove::create([
            'product_id' => $validated['product_id'],
            'quantity' => -abs($validated['quantity']),
            'type' => 'out',
            'reference' => 'MO-' . $mo->id . ' (Agent)',
            'notes' => 'Consumed by Agent: ' . ($validated['notes'] ?? ''),
        ]);

        return redirect()->back()->with('success', 'Consommation enregistrée.');
    }
}
