<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        // Only admins and managers can view users
        return $user->hasAnyRole(['Admin', 'Manager']);
    }

    public function view(User $user, User $model)
    {
        // Admins can view all, managers can view non-admins
        if ($user->hasRole('Admin')) {
            return true;
        }
        if ($user->hasRole('Manager')) {
            return !$model->hasRole('Admin');
        }
        return false;
    }

    public function create(User $user)
    {
        // Only admins can create users
        return $user->hasRole('Admin');
    }

    public function update(User $user, User $model)
    {
        // Admins can update all, managers can update non-admins
        if ($user->hasRole('Admin')) {
            return true;
        }
        if ($user->hasRole('Manager')) {
            return !$model->hasRole('Admin');
        }
        return false;
    }

    public function delete(User $user, User $model)
    {
        // Admins can delete all, managers can delete non-admins
        if ($user->hasRole('Admin')) {
            return true;
        }
        if ($user->hasRole('Manager')) {
            return !$model->hasRole('Admin');
        }
        return false;
    }

    public function manageRoles(User $user)
    {
        // Only admins can manage roles
        return $user->hasRole('Admin');
    }

    public function updateSettings(User $user)
    {
        return $user->hasRole('Admin');
    }
}