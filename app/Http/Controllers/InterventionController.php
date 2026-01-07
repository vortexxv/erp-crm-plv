<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InterventionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return inertia('Interventions/Index', [
            'interventions' => \App\Models\Intervention::with('salesOrder.client')->latest()->get()
        ]);
    }

    public function create()
    {
        return inertia('Interventions/Create', [
            'salesOrders' => \App\Models\SalesOrder::with('client')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sales_order_id' => 'required|exists:sales_orders,id',
            'date' => 'required|date',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'technician_name' => 'nullable|string',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        \App\Models\Intervention::create($validated);

        return redirect()->route('interventions.index')->with('success', 'Intervention results recorded.');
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
        //
    }
}
