<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('Invoices/Index', [
            'invoices' => \App\Models\Invoice::with('client')->latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $salesOrder = null;
        if ($request->has('sales_order_id')) {
            $salesOrder = \App\Models\SalesOrder::with('client', 'lines.product')->find($request->sales_order_id);
        }

        return inertia('Invoices/Create', [
            'clients' => \App\Models\Client::all(),
            'products' => \App\Models\Product::all(),
            'salesOrders' => \App\Models\SalesOrder::with('client')->where('status', 'done')->get(),
            'sourceSalesOrder' => $salesOrder,
            'nextNumber' => \App\Models\Invoice::generateNumber()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'sales_order_id' => 'nullable|exists:sales_orders,id',
            'due_date' => 'nullable|date',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'nullable|exists:products,id',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            $invoice = \App\Models\Invoice::create([
                'client_id' => $validated['client_id'],
                'sales_order_id' => $validated['sales_order_id'] ?? null,
                'number' => \App\Models\Invoice::generateNumber(),
                'status' => 'draft',
                'total' => $total,
                'paid_amount' => 0,
                'due_date' => $validated['due_date'],
            ]);

            foreach ($validated['lines'] as $line) {
                $invoice->lines()->create([
                    'product_id' => $line['product_id'] ?? null,
                    'description' => $line['description'] ?? '',
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['quantity'] * $line['unit_price'],
                ]);
            }
        });

        return redirect()->route('invoices.index');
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
        return inertia('Invoices/Edit', [
            'invoice' => \App\Models\Invoice::with('lines', 'client')->findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,sent,paid,overdue',
            'paid_amount' => 'nullable|numeric|min:0',
        ]);

        $invoice = \App\Models\Invoice::findOrFail($id);
        $invoice->update($validated);

        // Auto-set to paid if fully paid
        if (isset($validated['paid_amount']) && $validated['paid_amount'] >= $invoice->total) {
            $invoice->update(['status' => 'paid']);
        }

        return redirect()->route('invoices.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index');
    }

    public function download(Invoice $invoice)
    {
        $invoice->load(['client', 'lines']);
        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'));
        return $pdf->download("Facture_{$invoice->number}.pdf");
    }
}
