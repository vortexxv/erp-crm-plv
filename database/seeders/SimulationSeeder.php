<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationLine;
use App\Models\SalesOrder;
use App\Models\SalesOrderLine;
use App\Models\ManufacturingOrder;
use App\Models\Invoice;
use App\Models\PettyCashAccount;
use App\Models\PettyCashTransaction;
use App\Models\Intervention;
use App\Models\StockMove;
use App\Models\MaterialConsumption;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SimulationSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Products
        $products = [
            ['name' => 'Alucobond Panel 4mm', 'type' => 'm2', 'price' => 4500, 'description' => 'Grey Metallic'],
            ['name' => 'Plexiglas 3mm Clear', 'type' => 'm2', 'price' => 3200, 'description' => 'High transparency'],
            ['name' => 'LED Module White', 'type' => 'u', 'price' => 150, 'description' => '1.2W SMD'],
            ['name' => 'Vinyl Adhesive Red', 'type' => 'm2', 'price' => 800, 'description' => 'Glossy finish'],
            ['name' => 'Profile Aluminum', 'type' => 'u', 'price' => 2500, 'description' => '6 meters bar'],
            ['name' => 'Power Supply 12V 400W', 'type' => 'u', 'price' => 6000, 'description' => 'IP67 waterproof'],
            ['name' => 'PVC Foam 5mm', 'type' => 'm2', 'price' => 2800, 'description' => 'White Forex'],
            ['name' => 'Neon Flex Blue', 'type' => 'u', 'price' => 1200, 'description' => 'Per meter'],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['name' => $p['name']], $p);
        }

        $allProducts = Product::all();
        $admin = User::first();

        // 2. Create Petty Cash Accounts
        $accounts = [
            ['name' => 'Main Cash', 'description' => 'Principal petty cash', 'initial_balance' => 50000],
            ['name' => 'Workshop Cash', 'description' => 'Small workshop expenses', 'initial_balance' => 15000],
            ['name' => 'Fuel Card', 'description' => 'Vehicle fuel management', 'initial_balance' => 0],
        ];

        $accountModels = [];
        foreach ($accounts as $acc) {
            $accountModels[] = PettyCashAccount::updateOrCreate(['name' => $acc['name']], $acc);
        }

        // 3. Create 20 Clients
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Client::truncate();
        Quotation::truncate();
        SalesOrder::truncate();
        ManufacturingOrder::truncate();
        Invoice::truncate();
        PettyCashTransaction::truncate();
        Intervention::truncate();
        StockMove::truncate();
        MaterialConsumption::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $clientNames = [
            'Ooredoo Algeria',
            'Djezzy',
            'Mobilis',
            'Cevital Group',
            'Hamoud Boualem',
            'Société Générale',
            'BNP Paribas El Djazaïr',
            'Condor Electronics',
            'Iris Tyres',
            'Bia Hotel',
            'University of Algiers',
            'Sonatrach HQ',
            'Air Algérie',
            'Yassir App',
            'Heetch Dz',
            'Magasin Azzi',
            'Restaurant El Ghaba',
            'Clinique des Oliviers',
            'Supermarché Ardis',
            'Centre Commercial Uno'
        ];

        foreach ($clientNames as $name) {
            $client = Client::create([
                'company_name' => $name,
                'contact_name' => 'Contact ' . $name,
                'email' => strtolower(str_replace(' ', '', $name)) . '@example.com',
                'phone' => '0550' . rand(100000, 999999),
                'address' => 'Boulevard ' . rand(1, 100) . ', Algiers',
                'rc' => 'RC' . rand(10000, 99999),
                'nif' => 'NIF' . rand(100000, 999999),
                'nis' => 'NIS' . rand(100000, 999999),
                'code_art' => 'ART' . rand(100000, 999999),
            ]);

            $numQuotes = rand(1, 3);
            for ($i = 0; $i < $numQuotes; $i++) {
                $status = ['draft', 'sent', 'accepted', 'rejected'][rand(0, 3)];
                $quotation = Quotation::create([
                    'client_id' => $client->id,
                    'status' => $status,
                    'total' => 0,
                    'valid_until' => Carbon::now()->addDays(30),
                ]);

                $total = 0;
                $numLines = rand(1, 4);
                for ($j = 0; $j < $numLines; $j++) {
                    $prod = $allProducts->random();
                    $qty = rand(1, 10);
                    $lineTotal = $qty * $prod->price;
                    QuotationLine::create([
                        'quotation_id' => $quotation->id,
                        'product_id' => $prod->id,
                        'description' => $prod->description,
                        'quantity' => $qty,
                        'unit_price' => $prod->price,
                        'total_price' => $lineTotal,
                    ]);
                    $total += $lineTotal;
                }
                $quotation->update(['total' => $total]);

                if ($status === 'accepted') {
                    $so = SalesOrder::create([
                        'client_id' => $client->id,
                        'quotation_id' => $quotation->id,
                        'status' => ['pending', 'production', 'done'][rand(0, 2)],
                        'total' => $total,
                        'due_date' => Carbon::now()->addDays(15),
                    ]);

                    foreach ($quotation->lines as $line) {
                        SalesOrderLine::create([
                            'sales_order_id' => $so->id,
                            'product_id' => $line->product_id,
                            'description' => $line->description,
                            'quantity' => $line->quantity,
                            'unit_price' => $line->unit_price,
                            'total_price' => $line->total_price,
                        ]);
                    }

                    if ($so->status === 'production' || $so->status === 'done') {
                        $mo = ManufacturingOrder::create([
                            'sales_order_id' => $so->id,
                            'status' => $so->status == 'done' ? 'done' : 'in_progress',
                            'due_date' => $so->due_date,
                        ]);

                        $pProd = $allProducts->random();
                        $cQty = rand(1, 5);
                        MaterialConsumption::create([
                            'manufacturing_order_id' => $mo->id,
                            'product_id' => $pProd->id,
                            'quantity' => $cQty,
                            'notes' => 'Simulated consumption',
                        ]);
                        StockMove::create([
                            'product_id' => $pProd->id,
                            'quantity' => -$cQty,
                            'type' => 'out',
                            'reference' => 'MO #' . $mo->id,
                        ]);

                        // Petty cash expense for specific production
                        if (rand(0, 1) == 1) {
                            PettyCashTransaction::create([
                                'petty_cash_account_id' => $accountModels[1]->id, // Workshop
                                'amount' => rand(500, 2000),
                                'type' => 'expense',
                                'description' => 'Fasteners for MO#' . $mo->id,
                                'category' => 'other',
                                'date' => Carbon::now(),
                                'user_id' => $admin->id,
                                'manufacturing_order_id' => $mo->id
                            ]);
                        }
                    }

                    if (rand(0, 1) == 1) {
                        Invoice::create([
                            'client_id' => $client->id,
                            'sales_order_id' => $so->id,
                            'number' => Invoice::generateNumber(),
                            'status' => ['pending', 'paid'][rand(0, 1)],
                            'total' => $total,
                            'paid_amount' => rand(0, 1) == 1 ? $total : 0,
                            'due_date' => Carbon::now()->addDays(30),
                        ]);
                    }
                }
            }
        }

        // 4. Stock Inbound
        foreach ($allProducts as $prod) {
            StockMove::create([
                'product_id' => $prod->id,
                'quantity' => rand(50, 100),
                'type' => 'in',
                'reference' => 'Initial Stock',
            ]);
        }

        // 5. Fuel Expenses (General)
        for ($i = 0; $i < 10; $i++) {
            PettyCashTransaction::create([
                'petty_cash_account_id' => $accountModels[2]->id, // Fuel Card
                'amount' => rand(1500, 3000),
                'type' => 'expense',
                'description' => 'Gasoil vehicle #' . rand(1, 5),
                'category' => 'fuel',
                'date' => Carbon::now()->subDays(rand(0, 15)),
                'user_id' => $admin->id,
            ]);
        }
    }
}
