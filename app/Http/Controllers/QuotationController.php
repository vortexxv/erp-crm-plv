<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuotationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('Quotations/Index', [
            'quotations' => \App\Models\Quotation::with('client')->latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Quotations/Create', [
            'clients' => \App\Models\Client::all(),
            'products' => \App\Models\Product::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'valid_until' => 'nullable|date',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'nullable|exists:products,id',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            $quotation = \App\Models\Quotation::create([
                'client_id' => $validated['client_id'],
                'valid_until' => $validated['valid_until'],
                'status' => 'draft',
                'total' => $total,
            ]);

            foreach ($validated['lines'] as $line) {
                $quotation->lines()->create([
                    'product_id' => $line['product_id'] ?? null,
                    'description' => $line['description'] ?? '',
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['quantity'] * $line['unit_price'],
                ]);
            }
        });

        return redirect()->route('quotations.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // 
    }

    public function download(\App\Models\Quotation $quotation)
    {
        $quotation->load(['client', 'lines']);
        $settings = \App\Models\Setting::where('group', 'company')->pluck('value', 'key');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.quotation', compact('quotation', 'settings'));
        return $pdf->stream("Devis_{$quotation->id}.pdf");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return inertia('Quotations/Edit', [
            'quotation' => \App\Models\Quotation::with('lines')->findOrFail($id),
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
            'valid_until' => 'nullable|date',
            'status' => 'required|in:draft,sent,accepted,rejected',
            'lines' => 'required|array|min:1',
            'lines.*.product_id' => 'nullable|exists:products,id',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $id) {
            $quotation = \App\Models\Quotation::findOrFail($id);
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            $quotation->update([
                'client_id' => $validated['client_id'],
                'valid_until' => $validated['valid_until'],
                'status' => $validated['status'],
                'total' => $total,
            ]);

            $quotation->lines()->delete();

            foreach ($validated['lines'] as $line) {
                $quotation->lines()->create([
                    'product_id' => $line['product_id'] ?? null,
                    'description' => $line['description'] ?? '',
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['quantity'] * $line['unit_price'],
                ]);
            }
        });

        return redirect()->route('quotations.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\Quotation::findOrFail($id)->delete();
        return redirect()->route('quotations.index');
    }
}
