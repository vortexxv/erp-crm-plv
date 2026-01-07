<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'company_name', 'value' => 'PLV EXPERT', 'group' => 'company'],
            ['key' => 'company_address', 'value' => '123 Zone Industrielle, Alger', 'group' => 'company'],
            ['key' => 'company_rc', 'value' => '123456789', 'group' => 'company'],
            ['key' => 'company_nif', 'value' => '987654321', 'group' => 'company'],
            ['key' => 'currency', 'value' => 'DZD', 'group' => 'finance'],
            ['key' => 'tax_rate', 'value' => '19', 'group' => 'finance'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
