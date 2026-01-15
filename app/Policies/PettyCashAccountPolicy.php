<?php

namespace App\Policies;

use App\Models\PettyCashAccount;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PettyCashAccountPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, PettyCashAccount $account)
    {
        // Admin can view all
        if ($user->hasRole('Admin')) {
            return true;
        }

        // Users can view general accounts
        if (!$account->is_personal) {
            return true;
        }

        // Users can view their own personal accounts
        return $account->user_id === $user->id;
    }

    public function create(User $user)
    {
        return true;
    }

    public function update(User $user, PettyCashAccount $account)
    {
        // Admin can update all
        if ($user->hasRole('Admin')) {
            return true;
        }

        // Users can update their own personal accounts
        return $account->user_id === $user->id;
    }

    public function delete(User $user, PettyCashAccount $account)
    {
        // Admin can delete all
        if ($user->hasRole('Admin')) {
            return true;
        }

        // Users can delete their own personal accounts
        return $account->user_id === $user->id;
    }
}