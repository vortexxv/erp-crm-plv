<?php

namespace Database\Seeders;

use App\Models\DocumentTemplate;
use Illuminate\Database\Seeder;

class DocumentTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $invoiceTemplate = <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { margin-bottom: 40px; overflow: hidden; }
        .logo { float: left; width: 150px; }
        .company-details { float: left; margin-left: 20px; }
        .invoice-details { float: right; text-align: right; }
        .client-section { margin-bottom: 40px; padding: 20px; background: #f9f9f9; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #333; color: #fff; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        .text-right { text-align: right; }
        .total-section { float: right; width: 300px; }
        .row { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #eee; }
        .total { font-size: 1.25em; font-weight: bold; border-top: 2px solid #333; border-bottom: none; margin-top: 10px; padding-top: 10px; }
        .footer { margin-top: 50px; text-align: center; font-size: 0.8em; color: #777; border-top: 1px solid #ddd; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-details">
                <h2 style="margin: 0; color: #2563eb;">{{ company_name }}</h2>
                <p style="margin: 5px 0;">{{ company_address }}</p>
                <p style="margin: 5px 0;">{{ company_phone }} | {{ company_email }}</p>
            </div>
            <div class="invoice-details">
                <h1 style="margin: 0; color: #333;">FACTURE</h1>
                <p style="margin: 5px 0;"><strong>N°:</strong> {{ number }}</p>
                <p style="margin: 5px 0;"><strong>Date:</strong> {{ date }}</p>
                <p style="margin: 5px 0; color: #dc2626;"><strong>Echéance:</strong> {{ due_date }}</p>
            </div>
        </div>

        <div class="client-section">
            <h3 style="margin-top: 0;">Facturé à:</h3>
            <p style="margin: 0; font-weight: bold; font-size: 1.1em;">{{ client_name }}</p>
            <p style="margin: 5px 0;">{{ client_address }}</p>
            <p style="margin: 5px 0;">NIF: {{ client_nif }} | RC: {{ client_rc }} | ART: {{ client_art }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="50%">Description</th>
                    <th width="10%" style="text-align: center;">Qté</th>
                    <th width="20%" style="text-align: right;">Prix Unit.</th>
                    <th width="20%" style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                {{ items_table }}
            </tbody>
        </table>

        <div class="total-section">
            <div class="row">
                <span>Total HT</span>
                <span>{{ total_excl }}</span>
            </div>
            <!-- Tax would go here if handled -->
            <div class="row total">
                <span>Total TTC</span>
                <span>{{ total_incl }}</span>
            </div>
        </div>

        <div style="clear: both;"></div>

        <div class="footer">
            <p>Merci de votre confiance.</p>
            <p>{{ company_name }} - {{ company_address }}</p>
        </div>
    </div>
</body>
</html>
HTML;

        DocumentTemplate::create([
            'name' => 'Default Stylized Invoice',
            'type' => 'invoice',
            'content' => $invoiceTemplate,
            'is_default' => true,
        ]);

        // We can add a Quotation template too, very similar
        $quotationTemplate = str_replace(['FACTURE', 'Facture'], ['DEVIS', 'Devis'], $invoiceTemplate);

        DocumentTemplate::create([
            'name' => 'Default Quotation',
            'type' => 'quotation',
            'content' => $quotationTemplate,
            'is_default' => true,
        ]);
    }
}
