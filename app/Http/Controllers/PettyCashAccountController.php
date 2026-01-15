<?php

namespace App\Http\Controllers;

use App\Models\PettyCashAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PettyCashAccountController extends Controller
{
    public function index()
    {
        // Only admins see all, users see their own + general
        $query = PettyCashAccount::with('user');
        
        if (!auth()->user()->hasRole('admin')) {
            $query->where(function($q) {
                $q->where('is_personal', false)
                  ->orWhere('user_id', auth()->id());
            });
        }

        $accounts = $query->get()->map(function ($account) {
            return [
                'id' => $account->id,
                'name' => $account->name,
                'description' => $account->description,
                'initial_balance' => $account->initial_balance,
                'current_balance' => $account->balance,
                'is_personal' => $account->is_personal,
                'user' => $account->user ? ['id' => $account->user->id, 'name' => $account->user->name] : null,
                'currency' => $account->currency,
            ];
        });

        return Inertia::render('PettyCash/Accounts/Index', [
            'accounts' => $accounts
        ]);
    }

    public function create()
    {
        $this->authorize('create', PettyCashAccount::class);

        return Inertia::render('PettyCash/Accounts/Create', [
            'users' => User::all()->map(fn($u) => ['id' => $u->id, 'name' => $u->name])
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', PettyCashAccount::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'initial_balance' => 'required|numeric|min:0',
            'is_personal' => 'boolean',
            'user_id' => 'nullable|exists:users,id',
            'currency' => 'required|string|max:3',
        ]);

        // Non-admins can only create general accounts or personal for themselves
        if (!auth()->user()->hasRole('admin')) {
            if (($validated['is_personal'] ?? false) && ($validated['user_id'] ?? null) !== auth()->id()) {
                abort(403, 'You can only create personal accounts for yourself');
            }
            $validated['is_personal'] = false; // Force general for non-admins
            $validated['user_id'] = null;
        }

        PettyCashAccount::create($validated);

        return redirect()->route('petty_cash_accounts.index')->with('success', 'Compte de caisse créé avec succès.');
    }

    public function show(PettyCashAccount $pettyCashAccount)
    {
        return redirect()->route('petty_cash.index', ['account_id' => $pettyCashAccount->id]);
    }

    public function edit(PettyCashAccount $pettyCashAccount)
    {
        $this->authorize('update', $pettyCashAccount);

        return Inertia::render('PettyCash/Accounts/Edit', [
            'account' => $pettyCashAccount,
            'users' => User::all()->map(fn($u) => ['id' => $u->id, 'name' => $u->name])
        ]);
    }

    public function update(Request $request, PettyCashAccount $pettyCashAccount)
    {
        $this->authorize('update', $pettyCashAccount);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'initial_balance' => 'required|numeric|min:0',
            'is_personal' => 'boolean',
            'user_id' => 'nullable|exists:users,id',
            'currency' => 'required|string|max:3',
        ]);

        // Non-admins can only edit their own accounts
        if (!auth()->user()->hasRole('admin')) {
            if ($pettyCashAccount->user_id !== auth()->id()) {
                abort(403, 'Access denied');
            }
            $validated['is_personal'] = false;
            $validated['user_id'] = auth()->id();
        }

        $pettyCashAccount->update($validated);

        return redirect()->route('petty_cash_accounts.index')->with('success', 'Compte de caisse mis à jour avec succès.');
    }

    public function destroy(PettyCashAccount $pettyCashAccount)
    {
        $this->authorize('delete', $pettyCashAccount);

        // Non-admins can only delete their own accounts
        if (!auth()->user()->hasRole('admin') && $pettyCashAccount->user_id !== auth()->id()) {
            abort(403, 'Access denied');
        }

        $pettyCashAccount->delete();

        return redirect()->route('petty_cash_accounts.index')->with('success', 'Compte de caisse supprimé avec succès.');
    }
}
