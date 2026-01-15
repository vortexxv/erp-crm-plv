<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return inertia('Suppliers/Index', [
            'suppliers' => Supplier::withSum('purchases as total_purchases', 'total')
                ->withSum('purchases as total_paid', 'paid_amount')
                ->latest()
                ->get()
                ->map(function ($supplier) {
                    $supplier->debt = ($supplier->total_purchases ?? 0) - ($supplier->total_paid ?? 0);
                    return $supplier;
                })
        ]);
    }

    public function create()
    {
        return inertia('Suppliers/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ], [
            'company_name.required' => 'Le nom de la société est obligatoire.',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index');
    }

    public function edit(Supplier $supplier)
    {
        return inertia('Suppliers/Edit', [
            'supplier' => $supplier
        ]);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index');
    }
}
