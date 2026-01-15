<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalesOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('SalesOrders/Index', [
            'orders' => \App\Models\SalesOrder::with('client')->latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $quotation = null;
        if ($request->has('quotation_id')) {
            $quotation = \App\Models\Quotation::with('lines.product')->find($request->quotation_id);
        }

        return inertia('SalesOrders/Create', [
            'clients' => \App\Models\Client::all(),
            'products' => \App\Models\Product::all(),
            'sourceQuotation' => $quotation
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'quotation_id' => 'nullable|exists:quotations,id',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,production,done,cancelled',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'nullable|exists:products,id',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            $order = \App\Models\SalesOrder::create([
                'client_id' => $validated['client_id'],
                'quotation_id' => $validated['quotation_id'] ?? null,
                'due_date' => $validated['due_date'],
                'status' => $validated['status'],
                'total' => $total,
            ]);

            foreach ($validated['lines'] as $line) {
                $order->lines()->create([
                    'product_id' => $line['product_id'] ?? null,
                    'description' => $line['description'] ?? '',
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['quantity'] * $line['unit_price'],
                ]);
            }

            if (!empty($validated['quotation_id'])) {
                \App\Models\Quotation::where('id', $validated['quotation_id'])->update(['status' => 'accepted']);
            }
        });

        return redirect()->route('sales_orders.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function download(\App\Models\SalesOrder $order)
    {
        $order->load(['client', 'lines']);
        $settings = \App\Models\Setting::where('group', 'company')->pluck('value', 'key');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.sales_order', compact('order', 'settings'));
        return $pdf->stream("Bon_de_Commande_{$order->id}.pdf");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return inertia('SalesOrders/Edit', [
            'order' => \App\Models\SalesOrder::with('lines')->findOrFail($id),
            'clients' => \App\Models\Client::all(),
            'products' => \App\Models\Product::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'due_date' => 'nullable|date',
            'status' => 'required|in:pending,production,done,cancelled',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'nullable|exists:products,id',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $id) {
            $order = \App\Models\SalesOrder::findOrFail($id);
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            $order->update([
                'client_id' => $validated['client_id'],
                'due_date' => $validated['due_date'],
                'status' => $validated['status'],
                'total' => $total,
            ]);

            $order->lines()->delete();

            foreach ($validated['lines'] as $line) {
                $order->lines()->create([
                    'product_id' => $line['product_id'] ?? null,
                    'description' => $line['description'] ?? '',
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['quantity'] * $line['unit_price'],
                ]);
            }
        });

        return redirect()->route('sales_orders.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\SalesOrder::findOrFail($id)->delete();
        return redirect()->route('sales_orders.index');
    }
}
