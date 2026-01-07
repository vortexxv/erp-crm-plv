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
            'order' => \App\Models\ManufacturingOrder::with('salesOrder.client', 'consumptions.product')->findOrFail($id),
            'products' => \App\Models\Product::all(),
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
            'quantity' => $validated['quantity'],
            'type' => 'out',
            'reference' => 'MO-' . $mo->id,
            'notes' => 'Consumed in Production: ' . ($validated['notes'] ?? ''),
        ]);

        return redirect()->back()->with('success', 'Consumption logged and stock updated.');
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
}
