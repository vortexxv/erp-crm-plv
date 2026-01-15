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
        $showPersonal = $request->get('personal', false);

        // Get accounts based on filter
        $accountsQuery = PettyCashAccount::with('user');
        
        // Users can only see their own personal accounts + all general accounts
        if (!auth()->user()->hasRole('admin')) {
            $accountsQuery->where(function($query) {
                $query->where('is_personal', false)
                      ->orWhere('user_id', auth()->id());
            });
        }
        
        if ($showPersonal) {
            $accountsQuery->personal();
        }

        $accounts = $accountsQuery->get();

        // Get transactions
        $query = PettyCashTransaction::with(['user', 'account', 'salesOrder.client', 'manufacturingOrder'])
            ->whereHas('account', function($q) {
                if (!auth()->user()->hasRole('admin')) {
                    $q->where(function($q2) {
                        $q2->where('is_personal', false)
                            ->orWhere('user_id', auth()->id());
                    });
                }
            });

        if ($accountId) {
            $query->where('petty_cash_account_id', $accountId);
        }

        $transactions = $query->latest()->get();
        $selectedAccount = $accountId ? PettyCashAccount::find($accountId) : null;
        
        // Calculate balance
        if ($selectedAccount) {
            $balance = $selectedAccount->balance;
        } else {
            $balance = $accounts->sum(fn($a) => $a->balance);
        }

        return Inertia::render('PettyCash/Index', [
            'transactions' => $transactions,
            'accounts' => $accounts,
            'selectedAccountId' => (int) $accountId,
            'balance' => $balance,
            'showPersonal' => (bool) $showPersonal
        ]);
    }

    public function create(Request $request)
    {
        // Get accounts user can use
        $accountsQuery = PettyCashAccount::query();
        
        if (!auth()->user()->hasRole('admin')) {
            $accountsQuery->where(function($query) {
                $query->where('is_personal', false)
                      ->orWhere('user_id', auth()->id());
            });
        }

        return Inertia::render('PettyCash/Create', [
            'accounts' => $accountsQuery->get(),
            'sales_orders' => SalesOrder::with('client')->where('status', '!=', 'cancelled')->latest()->get(),
            'manufacturing_orders' => ManufacturingOrder::with('salesOrder.client')->where('status', '!=', 'done')->latest()->get(),
            'preselected_account_id' => (int) $request->get('account_id'),
            'preselected_type' => $request->get('type', 'expense'), // default to expense
            'categories' => ['general', 'fuel', 'food', 'office_supplies', 'repairs', 'other', 'transport', 'materials']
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

        // Verify user has access to this account
        $account = PettyCashAccount::find($validated['petty_cash_account_id']);
        if (!auth()->user()->hasRole('admin') && $account->user_id !== auth()->id() && $account->is_personal) {
            abort(403, 'Access denied to this account');
        }

        $validated['user_id'] = auth()->id();

        PettyCashTransaction::create($validated);

        return redirect()->route('petty_cash.index', ['account_id' => $request->petty_cash_account_id])
            ->with('success', 'Transaction recorded.');
    }

    public function destroy(PettyCashTransaction $pettyCash)
    {
        // Verify ownership
        if (!auth()->user()->hasRole('admin') && $pettyCash->account->user_id !== auth()->id() && $pettyCash->account->is_personal) {
            abort(403, 'Access denied');
        }

        $accountId = $pettyCash->petty_cash_account_id;
        $pettyCash->delete();

        return redirect()->route('petty_cash.index', ['account_id' => $accountId])
            ->with('success', 'Transaction deleted.');
    }
}
