<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SettingSeeder::class,
        ]);

        $adminRole = \App\Models\Role::where('name', 'Admin')->first();

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@erp.com',
            'password' => bcrypt('password'),
            'role_id' => $adminRole->id,
        ]);

        $this->call([
            SimulationSeeder::class,
        ]);
    }
}
