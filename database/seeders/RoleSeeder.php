<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'Admin' => [
                'users.view', 'users.create', 'users.edit', 'users.delete', 'roles.manage',
                'settings.view', 'settings.edit', 'all.modules',
            ],
            'Manager' => [
                'clients.view', 'clients.create', 'clients.edit',
                'quotations.view', 'quotations.create', 'quotations.edit',
                'sales_orders.view', 'sales_orders.create', 'sales_orders.edit',
                'production.view', 'production.create', 'production.edit',
                'inventory.view', 'inventory.edit',
                'invoices.view', 'invoices.create', 'invoices.edit',
                'petty_cash.view', 'petty_cash.create', 'petty_cash.edit',
                'interventions.view', 'interventions.create', 'interventions.edit',
                'dashboard.view',
            ],
            'Sales' => [
                'clients.view', 'clients.create', 'clients.edit',
                'quotations.view', 'quotations.create', 'quotations.edit',
                'sales_orders.view', 'sales_orders.create', 'sales_orders.edit',
                'dashboard.view',
            ],
            'Production' => [
                'production.view', 'production.create', 'production.edit',
                'inventory.view', 'inventory.edit',
                'petty_cash.view', 'petty_cash.create',
                'interventions.view', 'interventions.create',
                'dashboard.view',
            ],
            'Finance' => [
                'invoices.view', 'invoices.create', 'invoices.edit',
                'petty_cash.view', 'petty_cash.create', 'petty_cash.edit',
                'dashboard.view',
            ],
            'Viewer' => [
                'clients.view', 'quotations.view', 'sales_orders.view',
                'production.view', 'inventory.view', 'invoices.view',
                'petty_cash.view', 'interventions.view', 'dashboard.view',
            ],
        ];

        foreach ($roles as $name => $permissions) {
            Role::updateOrCreate(
                ['name' => $name],
                ['permissions' => $permissions]
            );
        }

        $this->command->info('Roles with permissions seeded successfully!');
    }
}
