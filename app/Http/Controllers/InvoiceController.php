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

        $quotation = null;
        if ($request->has('quotation_id')) {
            $quotation = \App\Models\Quotation::with('client', 'lines.product')->find($request->quotation_id);
        }

        $type = $request->input('type', 'invoice');
        $nextNumber = \App\Models\Invoice::generateNumber($type);

        return inertia('Invoices/Create', [
            'clients' => \App\Models\Client::all(),
            'products' => \App\Models\Product::all(),
            'salesOrders' => \App\Models\SalesOrder::with('client')->where('status', 'done')->get(),
            'sourceSalesOrder' => $salesOrder,
            'sourceQuotation' => $quotation,
            'type' => $type,
            'nextNumber' => $nextNumber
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
            'has_vat' => 'boolean',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'nullable|exists:products,id',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'type' => 'nullable|in:invoice,delivery_note',
            'number' => 'required|string|unique:invoices,number',
        ], [
            'number.unique' => 'Ce numéro de facture existe déjà ! Rechargez la page pour obtenir un nouveau numéro.',
            'number.required' => 'Le numéro de facture est obligatoire.',
            'client_id.required' => 'Veuillez sélectionner un client.',
            'client_id.exists' => 'Le client sélectionné n\'existe pas.',
            'lines.required' => 'Veuillez ajouter au moins une ligne de produit.',
            'lines.min' => 'Veuillez ajouter au moins une ligne de produit.',
            'lines.*.quantity.required' => 'La quantité est obligatoire pour chaque ligne.',
            'lines.*.quantity.min' => 'La quantité doit être au moins 1.',
            'lines.*.unit_price.required' => 'Le prix unitaire est obligatoire.',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            $invoice = \App\Models\Invoice::create([
                'client_id' => $validated['client_id'],
                'sales_order_id' => $validated['sales_order_id'] ?? null,
                'type' => $validated['type'] ?? 'invoice',
                'number' => $validated['number'],
                'status' => 'draft',
                'total' => $total,
                'paid_amount' => 0,
                'due_date' => $validated['due_date'],
                'has_vat' => $validated['has_vat'] ?? true,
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
            'products' => \App\Models\Product::all(),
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
            'has_vat' => 'boolean',
            'number' => 'required|string|unique:invoices,number,' . $id,
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'nullable|exists:products,id',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);

        $invoice = \App\Models\Invoice::findOrFail($id);

        \Illuminate\Support\Facades\DB::transaction(function () use ($invoice, $validated) {
            // Calculate new total
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            // Update Invoice
            $invoice->update([
                'status' => $validated['status'],
                'paid_amount' => $validated['paid_amount'] ?? $invoice->paid_amount,
                'has_vat' => $validated['has_vat'] ?? $invoice->has_vat,
                'number' => $validated['number'],
                'total' => $total,
            ]);

            // Replace Lines (Delete all and recreate)
            $invoice->lines()->delete();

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

        $settings = \App\Models\Setting::where('group', 'company')->pluck('value', 'key');




        $type = $invoice->type ?? 'invoice'; // Support legacy invoices without type

        // Find Template for type
        $template = \App\Models\DocumentTemplate::where('type', $type)->where('is_default', true)->first();

        // Prepare data
        $data = compact('invoice', 'settings');
        if ($type === 'delivery_note') {
            $data['order'] = $invoice; // Map invoice (BL) to order variable for template compatibility
        }

        if ($template) {
            // Render using Blade with full objects
            $html = \App\Models\DocumentTemplate::render($template->content, $data);
            $pdf = Pdf::loadHTML($html);
            $filename = ($type === 'delivery_note' ? 'Bon_de_Livraison_' : 'Facture_') . $invoice->number . '.pdf';
            return $pdf->download($filename);
        }

        // Fallback to file-based views
        $view = $type === 'delivery_note' ? 'pdf.delivery_note' : 'pdf.invoice';

        $pdf = Pdf::loadView($view, $data);
        $filename = ($type === 'delivery_note' ? 'Bon_de_Livraison_' : 'Facture_') . $invoice->number . '.pdf';
        return $pdf->stream($filename);
    }
}
