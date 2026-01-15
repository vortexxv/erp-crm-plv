<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Situation Fournisseur - {{ $supplier->company_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #dc2626;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #dc2626;
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0;
            color: #666;
        }

        .supplier-info {
            background: #f3f4f6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .supplier-info h2 {
            margin: 0 0 10px 0;
            color: #1f2937;
        }

        .summary-item {
            text-align: center;
            padding: 15px;
            background: #f9fafb;
            border-radius: 8px;
            width: 30%;
            display: inline-block;
        }

        .summary-item.green {
            border-left: 4px solid #10b981;
        }

        .summary-item.red {
            border-left: 4px solid #ef4444;
        }

        .summary-item.blue {
            border-left: 4px solid #2563eb;
        }

        .summary-item .label {
            font-size: 11px;
            color: #6b7280;
        }

        .summary-item .value {
            font-size: 18px;
            font-weight: bold;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #dc2626;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-green {
            color: #10b981;
        }

        .text-red {
            color: #ef4444;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>SITUATION FOURNISSEUR</h1>
        <p>Date: {{ date('d/m/Y') }}</p>
    </div>

    <div class="supplier-info">
        <h2>{{ $supplier->company_name }}</h2>
        @if($supplier->contact_name)
        <p>Contact: {{ $supplier->contact_name }}</p>@endif
        @if($supplier->address)
        <p>{{ $supplier->address }}</p>@endif
        @if($supplier->phone)
        <p>Tél: {{ $supplier->phone }}</p>@endif
        @if($supplier->email)
        <p>Email: {{ $supplier->email }}</p>@endif
    </div>

    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td class="summary-item blue" style="width: 33%;">
                <div class="label">Total Acheté</div>
                <div class="value">{{ number_format($totalPurchased, 2) }} DA</div>
            </td>
            <td class="summary-item green" style="width: 33%;">
                <div class="label">Total Payé</div>
                <div class="value text-green">{{ number_format($totalPaid, 2) }} DA</div>
            </td>
            <td class="summary-item red" style="width: 33%;">
                <div class="label">Reste à Payer</div>
                <div class="value text-red">{{ number_format($balance, 2) }} DA</div>
            </td>
        </tr>
    </table>

    <h3>Détail des Achats</h3>
    <table>
        <thead>
            <tr>
                <th>N° Facture</th>
                <th>Date</th>
                <th>Échéance</th>
                <th class="text-right">Total</th>
                <th class="text-right">Payé</th>
                <th class="text-right">Reste</th>
                <th class="text-center">Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchases as $purchase)
                <tr>
                    <td><strong>{{ $purchase->number }}</strong></td>
                    <td>{{ $purchase->date->format('d/m/Y') }}</td>
                    <td>{{ $purchase->due_date ? $purchase->due_date->format('d/m/Y') : '-' }}</td>
                    <td class="text-right"><strong>{{ number_format($purchase->total, 2) }} DA</strong></td>
                    <td class="text-right text-green">{{ number_format($purchase->paid_amount, 2) }} DA</td>
                    <td
                        class="text-right {{ ($purchase->total - $purchase->paid_amount) > 0 ? 'text-red' : 'text-green' }}">
                        <strong>{{ number_format($purchase->total - $purchase->paid_amount, 2) }} DA</strong>
                    </td>
                    <td class="text-center">{{ strtoupper($purchase->status) }}</td>
                </tr>
            @endforeach
            @if($purchases->isEmpty())
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; color: #9ca3af;">Aucun achat</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <p>Document généré automatiquement le {{ date('d/m/Y à H:i') }}</p>
    </div>
</body>

</html>