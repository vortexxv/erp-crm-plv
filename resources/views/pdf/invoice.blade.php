<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>Facture {{ $invoice->number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 40px;
        }

        .header {
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header table {
            width: 100%;
        }

        .company-info h1 {
            color: #3b82f6;
            margin: 0;
            font-size: 24px;
        }

        .invoice-info {
            text-align: right;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        .details-table th {
            background-color: #f3f4f6;
            padding: 10px;
            border-bottom: 1px solid #d1d5db;
            text-align: left;
        }

        .details-table td {
            padding: 10px;
            border-bottom: 1px solid #f3f4f6;
        }

        .totals {
            margin-top: 30px;
            float: right;
            width: 300px;
        }

        .totals table {
            width: 100%;
        }

        .totals td {
            padding: 5px 0;
        }

        .total-row {
            font-weight: bold;
            font-size: 16px;
            color: #3b82f6;
            border-top: 1px solid #d1d5db;
        }

        .footer {
            position: fixed;
            bottom: 40px;
            left: 40px;
            right: 40px;
            text-align: center;
            border-top: 1px solid #d1d5db;
            padding-top: 20px;
            font-size: 10px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <table>
                <tr>
                    <td class="company-info">
                        <h1>PLV & Signalétique</h1>
                        <p>123 Zone Industrielle, Alger<br>
                            Tél: +213 21 00 00 00<br>
                            Email: contact@plv.dz</p>
                    </td>
                    <td class="invoice-info">
                        <h2 style="margin:0">FACTURE</h2>
                        <p>Numéro: <strong>{{ $invoice->number }}</strong><br>
                            Date: {{ $invoice->created_at->format('d/m/Y') }}<br>
                            Échéance: {{ $invoice->due_date->format('d/m/Y') }}</p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="client-info">
            <h3 style="margin:0">Facturé à:</h3>
            <p><strong>{{ $invoice->client->company_name }}</strong><br>
                {{ $invoice->client->address }}<br>
                {{ $invoice->client->email }}</p>
        </div>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align: center;">Qté</th>
                    <th style="text-align: right;">P.U</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->lines as $line)
                    <tr>
                        <td>{{ $line->description }}</td>
                        <td style="text-align: center;">{{ $line->quantity }}</td>
                        <td style="text-align: right;">{{ number_format($line->unit_price, 2) }}</td>
                        <td style="text-align: right;">{{ number_format($line->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <table>
                <tr>
                    <td>Sous-total:</td>
                    <td style="text-align: right;">{{ number_format($invoice->total, 2) }} DZD</td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL:</td>
                    <td style="text-align: right;">{{ number_format($invoice->total, 2) }} DZD</td>
                </tr>
                <tr>
                    <td>Montant payé:</td>
                    <td style="text-align: right;">{{ number_format($invoice->paid_amount, 2) }} DZD</td>
                </tr>
                <tr>
                    <td>Reste à payer:</td>
                    <td style="text-align: right; color: #ef4444;">
                        {{ number_format($invoice->total - $invoice->paid_amount, 2) }} DZD</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Merci pour votre confiance. PLV & Signalétique - RC: 12345/00-16 - NIF: 000123456789 - AI: 1600123456</p>
        </div>
    </div>
</body>

</html>