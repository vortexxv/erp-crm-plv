<?php

namespace Database\Seeders;

use App\Models\PettyCashAccount;
use App\Models\PettyCashTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PettyCashSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data (delete instead of truncate to handle FK constraints)
        PettyCashTransaction::where('id', '>', 0)->delete();
        PettyCashAccount::where('id', '>', 0)->delete();

        // Get users
        $admin = User::where('email', 'admin@erp.com')->first();
        $users = User::where('id', '!=', $admin->id)->get();

        // Create general accounts
        PettyCashAccount::create([
            'name' => 'Caisse Principale',
            'description' => 'Caisse générale de l\'entreprise',
            'initial_balance' => 50000,
            'is_personal' => false,
            'user_id' => null,
            'currency' => 'DZD',
        ]);

        PettyCashAccount::create([
            'name' => 'Caisse Atelier',
            'description' => 'Caisse pour les dépenses de l\'atelier',
            'initial_balance' => 15000,
            'is_personal' => false,
            'user_id' => null,
            'currency' => 'DZD',
        ]);

        PettyCashAccount::create([
            'name' => 'Carte Carburant',
            'description' => 'Carte pour le gasoil et carburant',
            'initial_balance' => 0,
            'is_personal' => false,
            'user_id' => null,
            'currency' => 'DZD',
        ]);

        // Create personal accounts for users
        if ($users->count() > 0) {
            foreach ($users as $user) {
                PettyCashAccount::create([
                    'name' => 'Caisse ' . $user->name,
                    'description' => 'Caisse personnelle de ' . $user->name,
                    'initial_balance' => 5000,
                    'is_personal' => true,
                    'user_id' => $user->id,
                    'currency' => 'DZD',
                ]);
            }
        }

        // Create sample transactions
        $accounts = PettyCashAccount::all();
        
        foreach ($accounts as $account) {
            // Income
            PettyCashTransaction::create([
                'petty_cash_account_id' => $account->id,
                'amount' => 10000,
                'type' => 'income',
                'description' => 'Recharge caisse',
                'category' => 'general',
                'date' => now()->subDays(5),
                'user_id' => $admin->id,
            ]);

            // Expenses
            $categories = ['fuel', 'food', 'office_supplies', 'repairs', 'transport', 'materials'];
            $categories = array_slice($categories, 0, rand(2, 4));
            
            foreach ($categories as $category) {
                PettyCashTransaction::create([
                    'petty_cash_account_id' => $account->id,
                    'amount' => rand(500, 2000),
                    'type' => 'expense',
                    'description' => 'Dépense ' . $category,
                    'category' => $category,
                    'date' => now()->subDays(rand(1, 10)),
                    'user_id' => $account->user_id ?? $admin->id,
                ]);
            }
        }

        $this->command->info('Petty Cash accounts and transactions seeded.');
    }
}