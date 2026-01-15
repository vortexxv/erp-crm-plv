<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use App\Models\Setting; // Import the Setting model

class UserManagementController extends Controller
{

    /**
     * Display a listing of users.
     */
    public function index()
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('role')->latest()->get();
        $roles = Role::all();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->roleName,
                    'role_id' => $user->role_id,
                    'created_at' => $user->created_at,
                ];
            }),
            'roles' => $roles,
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $this->authorize('create', User::class);

        return Inertia::render('Admin/Users/Create', [
            'roles' => Role::all(),
        ]);
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
            'roles' => Role::all(),
        ]);
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Display the settings dashboard.
     */
    public function settings()
    {
        $this->authorize('viewAny', User::class);

        $roles = Role::all();
        $totalPermissions = $roles->sum(fn($r) => count($r->permissions));

        $stats = [
            'users_count' => User::count(),
            'roles_count' => $roles->count(),
            'active_users' => User::where('created_at', '>', now()->subDays(30))->count(),
            'permissions_count' => $totalPermissions,
        ];

        // Fetch company settings
        $companySettings = Setting::where('group', 'company')->pluck('value', 'key');


        return Inertia::render('Admin/Settings/Index', [
            'stats' => $stats,
            'companySettings' => $companySettings,
        ]);
    }

    /**
     * Update company settings.
     */
    public function updateCompanySettings(Request $request)
    {
        $this->authorize('updateSettings', User::class); // Will need to define 'updateSettings' ability

        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'nif' => 'nullable|string|max:255',
            'rc' => 'nullable|string|max:255',
            'code_art' => 'nullable|string|max:255',
            'rib' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // For file uploads
        ]);

        // Map for DB keys
        $keyMap = [
            'company_name' => 'company_name',
            'nif' => 'company_nif',
            'rc' => 'company_rc',
            'code_art' => 'company_code_art',
            'rib' => 'company_rib',
            'phone' => 'company_phone',
            'address' => 'company_address',
            'email' => 'company_email',
            'logo' => 'company_logo',
        ];

        foreach ($validated as $key => $value) {
            $dbKey = $keyMap[$key] ?? $key;

            if ($key === 'logo' && $request->hasFile('logo')) {
                // Store in 'logos' directory on 'public' disk
                $path = $request->file('logo')->store('logos', 'public');
                Setting::updateOrCreate(
                    ['key' => 'company_logo'],
                    ['value' => basename($path), 'group' => 'company']
                );
            } else {
                if ($key !== 'logo') {
                    Setting::updateOrCreate(
                        ['key' => $dbKey],
                        ['value' => $value, 'group' => 'company']
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }

    /**
     * Manage roles and permissions.
     */
    public function roles()
    {
        $this->authorize('manageRoles', User::class);

        $roles = Role::all();

        return Inertia::render('Admin/Roles/Index', [
            'roles' => $roles,
        ]);
    }

    /**
     * Create a new role.
     */
    public function storeRole(Request $request)
    {
        $this->authorize('manageRoles', User::class);

        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'nullable|array',
        ]);

        Role::create($validated);

        return redirect()->route('admin.roles.index')->with('success', 'Rôle créé avec succès.');
    }

    /**
     * Update a role.
     */
    public function updateRole(Request $request, Role $role)
    {
        $this->authorize('manageRoles', User::class);

        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
        ]);

        $role->update($validated);

        return redirect()->route('admin.roles.index')->with('success', 'Rôle mis à jour avec succès.');
    }

    /**
     * Delete a role.
     */
    public function destroyRole(Role $role)
    {
        $this->authorize('manageRoles', User::class);

        // Prevent deleting if users are assigned
        if ($role->users()->count() > 0) {
            return redirect()->route('admin.roles.index')->with('error', 'Impossible de supprimer un rôle utilisé par des utilisateurs.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Rôle supprimé avec succès.');
    }
}