<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class AdditionalClientsSeeder extends Seeder
{
    public function run()
    {
        $newClients = [
            'Naftal Distribution',
            'Groupe Hasnaoui',
            'Alliance Assurances',
            'Brandt Algeria',
            'Samsung Algeria',
            'Total Energies DZ',
            'Toyota Algeria',
            'Hyundai Algérie',
            'Geant Casino',
            'Decathlon Bab Ezzouar'
        ];

        foreach ($newClients as $name) {
            Client::create([
                'company_name' => $name,
                'contact_name' => 'Contact ' . $name,
                'email' => strtolower(str_replace([' ', 'é', 'è'], ['', 'e', 'e'], $name)) . '@example.com',
                'phone' => '0550' . rand(100000, 999999),
                'address' => 'Boulevard ' . rand(1, 100) . ', Algiers',
                'rc' => 'RC' . rand(10000, 99999),
                'nif' => 'NIF' . rand(100000, 999999),
                'nis' => 'NIS' . rand(100000, 999999),
                'code_art' => 'ART' . rand(100000, 999999),
            ]);
        }

        $this->command->info('Added 10 new clients. Total: ' . Client::count());
    }
}
