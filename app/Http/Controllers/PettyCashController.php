<?php

namespace App\Http\Controllers;

use App\Models\PettyCashAccount;
use App\Models\PettyCashTransaction;
use App\Models\SalesOrder;
use App\Models\ManufacturingOrder;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PettyCashController extends Controller
{
    public function index(Request $request)
    {
        $accountId = $request->get('account_id');

        $query = PettyCashTransaction::with(['user', 'account', 'salesOrder.client', 'manufacturingOrder']);

        if ($accountId) {
            $query->where('petty_cash_account_id', $accountId);
        }

        $transactions = $query->latest()->get();
        $accounts = PettyCashAccount::all();

        $selectedAccount = $accountId ? PettyCashAccount::find($accountId) : null;
        $balance = $selectedAccount ? $selectedAccount->balance : PettyCashAccount::all()->sum(fn($a) => $a->balance);

        return Inertia::render('PettyCash/Index', [
            'transactions' => $transactions,
            'accounts' => $accounts,
            'selectedAccountId' => (int) $accountId,
            'balance' => $balance
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('PettyCash/Create', [
            'accounts' => PettyCashAccount::all(),
            'sales_orders' => SalesOrder::with('client')->latest()->get(),
            'manufacturing_orders' => ManufacturingOrder::with('salesOrder.client')->latest()->get(),
            'preselected_account_id' => (int) $request->get('account_id'),
            'categories' => ['general', 'fuel', 'food', 'office_supplies', 'repairs', 'other']
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'petty_cash_account_id' => 'required|exists:petty_cash_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:income,expense',
            'description' => 'required|string|max:255',
            'category' => 'nullable|string|max:50',
            'date' => 'required|date',
            'sales_order_id' => 'nullable|exists:sales_orders,id',
            'manufacturing_order_id' => 'nullable|exists:manufacturing_orders,id',
        ]);

        $validated['user_id'] = auth()->id();

        PettyCashTransaction::create($validated);

        return redirect()->route('petty_cash.index', ['account_id' => $request->petty_cash_account_id])
            ->with('success', 'Transaction recorded.');
    }

    public function destroy(PettyCashTransaction $pettyCash)
    {
        $accountId = $pettyCash->petty_cash_account_id;
        $pettyCash->delete();

        return redirect()->route('petty_cash.index', ['account_id' => $accountId])
            ->with('success', 'Transaction deleted.');
    }
}
