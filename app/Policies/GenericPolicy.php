<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class GenericPolicy
{
    use HandlesAuthorization;

    /**
     * Special method for managing roles (not model-specific)
     */
    public function manageRoles(User $user): bool
    {
        return $user->roleName === 'Admin' || $user->hasPermission('roles.manage') || $user->hasPermission('all.modules');
    }

    /**
     * Determine whether the user can update settings.
     */
    public function updateSettings(User $user): bool
    {
        return $user->hasRole('Admin') || $user->hasPermission('settings.edit') || $user->hasPermission('all.modules');
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Charger la relation role si nécessaire
        if (!$user->role) {
            $user->load('role');
        }
        
        // Admin ou all.modules peut tout voir
        if ($user->roleName === 'Admin') {
            return true;
        }
        
        // Vérifier all.modules
        $permissions = $user->permissions;
        if (in_array('all.modules', $permissions)) {
            return true;
        }

        // Vérifie la permission "model.view" (ex: "products.view")
        $permission = $this->getPermissionName(__FUNCTION__, debug_backtrace()[1]['class']);
        return in_array($permission, $permissions);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, $model): bool
    {
        if (!$user->role) {
            $user->load('role');
        }
        
        if ($user->roleName === 'Admin') {
            return true;
        }

        $permissions = $user->permissions;
        if (in_array('all.modules', $permissions)) {
            return true;
        }

        $permission = $this->getPermissionName(__FUNCTION__, debug_backtrace()[1]['class']);
        return in_array($permission, $permissions);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if (!$user->role) {
            $user->load('role');
        }
        
        if ($user->roleName === 'Admin') {
            return true;
        }

        $permissions = $user->permissions;
        if (in_array('all.modules', $permissions)) {
            return true;
        }

        $permission = $this->getPermissionName(__FUNCTION__, debug_backtrace()[1]['class']);
        return in_array($permission, $permissions);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, $model): bool
    {
        if (!$user->role) {
            $user->load('role');
        }
        
        if ($user->roleName === 'Admin') {
            return true;
        }

        $permissions = $user->permissions;
        if (in_array('all.modules', $permissions)) {
            return true;
        }

        $permission = $this->getPermissionName(__FUNCTION__, debug_backtrace()[1]['class']);
        return in_array($permission, $permissions);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, $model): bool
    {
        if (!$user->role) {
            $user->load('role');
        }
        
        if ($user->roleName === 'Admin') {
            return true;
        }

        $permissions = $user->permissions;
        if (in_array('all.modules', $permissions)) {
            return true;
        }

        $permission = $this->getPermissionName(__FUNCTION__, debug_backtrace()[1]['class']);
        return in_array($permission, $permissions);
    }

    /**
     * Extract permission name from class name
     */
    private function getPermissionName(string $action, string $class): string
    {
        // Convert App\Models\Product -> products
        $className = class_basename($class);
        $model = strtolower($className);
        
        // Map special cases
        $map = [
            'manufacturingorder' => 'production',
            'pettycashaccount' => 'petty_cash',
            'pettycashtransaction' => 'petty_cash',
            'salesorder' => 'sales_orders',
            'documenttemplate' => 'documents',
            'materialconsumption' => 'consumption',
            'stockmove' => 'stock',
        ];

        $modelKey = $map[$model] ?? $model;
        
        // Convert action: viewAny -> view, view -> view, create -> create, etc.
        $actionMap = [
            'viewAny' => 'view',
            'view' => 'view',
            'create' => 'create',
            'update' => 'edit',
            'delete' => 'delete',
        ];

        $actionKey = $actionMap[$action] ?? $action;

        return "{$modelKey}.{$actionKey}";
    }
}
