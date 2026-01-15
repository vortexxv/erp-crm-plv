<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use App\Policies\GenericPolicy;
use App\Models\Product;

// Initialiser l'application
$app->make('Illuminate\Contracts\Http\Kernel')->bootstrap();

echo "=== TEST PERMISSIONS ADMIN ===\n\n";

$user = User::find(1);
if (!$user) {
    echo "ERROR: User not found!\n";
    exit;
}

echo "1. USER INFO:\n";
echo "   ID: " . $user->id . "\n";
echo "   Name: " . $user->name . "\n";
echo "   Email: " . $user->email . "\n";
echo "   Role ID: " . $user->role_id . "\n\n";

echo "2. ROLE INFO:\n";
$role = $user->role;
if (!$role) {
    echo "   ERROR: Role not loaded!\n";
    $user->load('role');
    $role = $user->role;
}
echo "   Role Name: " . $user->roleName . "\n";
echo "   Role Permissions type: " . gettype($role->permissions) . "\n";
echo "   Role Permissions: " . json_encode($role->permissions) . "\n\n";

echo "3. USER PERMISSIONS:\n";
$permissions = $user->permissions;
echo "   Type: " . gettype($permissions) . "\n";
echo "   Value: " . json_encode($permissions) . "\n\n";

echo "4. CHECK PERMISSIONS:\n";
echo "   Has 'all.modules': " . (in_array('all.modules', $permissions) ? '✅ YES' : '❌ NO') . "\n";
echo "   Has 'products.view': " . (in_array('products.view', $permissions) ? '✅ YES' : '❌ NO') . "\n";
echo "   Has 'users.view': " . (in_array('users.view', $permissions) ? '✅ YES' : '❌ NO') . "\n\n";

echo "5. POLICY TEST:\n";
$policy = new GenericPolicy();
$canViewProducts = $policy->viewAny($user, Product::class);
echo "   Policy->viewAny(User, Product): " . ($canViewProducts ? '✅ ALLOW' : '❌ DENY') . "\n\n";

echo "6. ROLE NAME CHECK:\n";
echo "   Role name is 'Admin': " . ($user->roleName === 'Admin' ? '✅ YES' : '❌ NO') . "\n";
