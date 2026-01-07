<?php

namespace App\Http\Controllers;

use App\Models\PettyCashAccount;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PettyCashAccountController extends Controller
{
    public function index()
    {
        $accounts = PettyCashAccount::all()->map(function ($account) {
            return [
                'id' => $account->id,
                'name' => $account->name,
                'description' => $account->description,
                'initial_balance' => $account->initial_balance,
                'current_balance' => $account->balance,
            ];
        });

        return Inertia::render('PettyCash/Accounts/Index', [
            'accounts' => $accounts
        ]);
    }

    public function create()
    {
        return Inertia::render('PettyCash/Accounts/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'initial_balance' => 'required|numeric|min:0',
        ]);

        PettyCashAccount::create($validated);

        return redirect()->route('petty_cash_accounts.index')->with('success', 'Petty cash account created successfully.');
    }

    public function show(PettyCashAccount $pettyCashAccount)
    {
        return redirect()->route('petty_cash.index', ['account_id' => $pettyCashAccount->id]);
    }

    public function edit(PettyCashAccount $pettyCashAccount)
    {
        return Inertia::render('PettyCash/Accounts/Edit', [
            'account' => $pettyCashAccount
        ]);
    }

    public function update(Request $request, PettyCashAccount $pettyCashAccount)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'initial_balance' => 'required|numeric|min:0',
        ]);

        $pettyCashAccount->update($validated);

        return redirect()->route('petty_cash_accounts.index')->with('success', 'Petty cash account updated successfully.');
    }

    public function destroy(PettyCashAccount $pettyCashAccount)
    {
        $pettyCashAccount->delete();

        return redirect()->route('petty_cash_accounts.index')->with('success', 'Petty cash account deleted successfully.');
    }
}
