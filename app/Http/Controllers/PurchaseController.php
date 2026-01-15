<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        return inertia('Purchases/Index', [
            'purchases' => Purchase::with('supplier')->latest()->get()
        ]);
    }

    public function create()
    {
        return inertia('Purchases/Create', [
            'suppliers' => Supplier::all(),
            'nextNumber' => Purchase::generateNumber()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'number' => 'required|string|unique:purchases,number',
            'date' => 'required|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ], [
            'supplier_id.required' => 'Veuillez sélectionner un fournisseur.',
            'number.unique' => 'Ce numéro existe déjà ! Rechargez la page.',
            'lines.required' => 'Veuillez ajouter au moins une ligne.',
            'date.required' => 'La date est obligatoire.',
        ]);

        DB::transaction(function () use ($validated) {
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            $purchase = Purchase::create([
                'supplier_id' => $validated['supplier_id'],
                'number' => $validated['number'],
                'date' => $validated['date'],
                'due_date' => $validated['due_date'],
                'total' => $total,
                'paid_amount' => 0,
                'status' => 'pending',
                'notes' => $validated['notes'],
            ]);

            foreach ($validated['lines'] as $line) {
                $purchase->lines()->create([
                    'description' => $line['description'] ?? '',
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['quantity'] * $line['unit_price'],
                ]);
            }
        });

        return redirect()->route('purchases.index');
    }

    public function edit(Purchase $purchase)
    {
        return inertia('Purchases/Edit', [
            'purchase' => $purchase->load('lines', 'supplier'),
            'suppliers' => Supplier::all()
        ]);
    }

    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'date' => 'required|date',
            'due_date' => 'nullable|date',
            'paid_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|integer|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $purchase) {
            $total = collect($validated['lines'])->sum(fn($line) => $line['quantity'] * $line['unit_price']);

            $paidAmount = $validated['paid_amount'] ?? $purchase->paid_amount;
            $status = 'pending';
            if ($paidAmount >= $total) {
                $status = 'paid';
            } elseif ($paidAmount > 0) {
                $status = 'partial';
            }

            $purchase->update([
                'supplier_id' => $validated['supplier_id'],
                'date' => $validated['date'],
                'due_date' => $validated['due_date'],
                'total' => $total,
                'paid_amount' => $paidAmount,
                'status' => $status,
                'notes' => $validated['notes'],
            ]);

            // Recreate lines
            $purchase->lines()->delete();
            foreach ($validated['lines'] as $line) {
                $purchase->lines()->create([
                    'description' => $line['description'] ?? '',
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['quantity'] * $line['unit_price'],
                ]);
            }
        });

        return redirect()->route('purchases.index');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return redirect()->route('purchases.index');
    }

    public function recordPayment(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $newPaidAmount = $purchase->paid_amount + $validated['amount'];
        $status = 'partial';
        if ($newPaidAmount >= $purchase->total) {
            $status = 'paid';
            $newPaidAmount = $purchase->total;
        }

        $purchase->update([
            'paid_amount' => $newPaidAmount,
            'status' => $status,
        ]);

        return back();
    }
}
