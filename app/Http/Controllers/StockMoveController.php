<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StockMoveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $moves = \App\Models\StockMove::with('product')->latest()->get();

        // Calculate current stock per product
        $stockLevels = \App\Models\StockMove::selectRaw('product_id, SUM(quantity) as stock')
            ->groupBy('product_id')
            ->pluck('stock', 'product_id');

        return inertia('Stock/Index', [
            'moves' => $moves,
            'stockLevels' => $stockLevels,
            'products' => \App\Models\Product::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Stock/Create', [
            'products' => \App\Models\Product::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer',
            'type' => 'required|in:in,out,adjustment',
            'reference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // For 'out' type, make quantity negative
        if ($validated['type'] === 'out') {
            $validated['quantity'] = -abs($validated['quantity']);
        } else if ($validated['type'] === 'in') {
            $validated['quantity'] = abs($validated['quantity']);
        }

        \App\Models\StockMove::create($validated);

        return redirect()->route('stock.index');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        \App\Models\StockMove::findOrFail($id)->delete();
        return redirect()->route('stock.index');
    }

    /**
     * Download PDF for a stock move (État de Sortie).
     */
    public function downloadPdf(string $id)
    {
        $move = \App\Models\StockMove::with('product')->findOrFail($id);
        $settings = \App\Models\Setting::where('group', 'company')->pluck('value', 'key');

        $pdf = Pdf::loadView('pdf.stock_move', compact('move', 'settings'));

        $filename = 'etat_sortie_' . str_pad($move->id, 5, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->stream($filename);
    }
}
