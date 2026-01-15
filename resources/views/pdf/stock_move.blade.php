<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>État de Sortie #{{ $move->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header-top-line {
            height: 4px;
            background-color: #f39c12;
            width: 100%;
            margin-bottom: 20px;
            margin-top: 10px;
        }

        .container {
            padding: 30px 40px;
        }

        .header-table {
            width: 100%;
            margin-bottom: 10px;
        }

        .logo-box {
            background-color: #000;
            color: #f39c12;
            width: 120px;
            height: 80px;
            text-align: center;
            font-weight: bold;
            font-size: 24px;
            border: 2px solid #f39c12;
            padding-top: 15px;
            box-sizing: border-box;
        }

        .company-details {
            text-align: right;
            font-size: 10px;
            line-height: 1.4;
        }

        .client-box {
            border: 1px solid #ddd;
            padding: 15px;
            width: 45%;
            margin-bottom: 40px;
            border-left: 4px solid #333;
        }

        .client-label {
            color: #f39c12;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-size: 10px;
        }

        .document-title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .document-number {
            text-align: center;
            font-size: 16px;
            color: #777;
            margin-bottom: 40px;
        }

        .date-location {
            float: right;
            margin-top: -80px;
            font-weight: bold;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .items-table th {
            background-color: #f39c12;
            color: white;
            padding: 10px;
            text-align: left;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: bold;
        }

        .items-table td {
            padding: 10px;
            border-bottom: 1px solid white;
        }

        .items-table tr:nth-child(even) {
            background-color: #fcf3cf;
        }

        .items-table tr:nth-child(odd) {
            background-color: #fff;
        }

        .total-box {
            width: 300px;
            float: right;
        }

        .total-row-bg {
            background-color: #f39c12;
            color: white;
            padding: 10px;
            font-weight: bold;
        }

        .amount-words-box {
            background-color: #f9f9f9;
            padding: 15px;
            clear: both;
            margin-top: 20px;
            border-left: 4px solid #f39c12;
            font-style: italic;
        }

        .signature {
            text-align: right;
            margin-top: 60px;
            font-weight: bold;
        }

        .footer-line {
            border-top: 2px solid #f39c12;
            margin-top: 40px;
            padding-top: 10px;
            text-align: center;
            font-size: 9px;
            color: #777;
            position: fixed;
            bottom: 30px;
            width: 100%;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="width: 150px;">
                    @if(isset($settings['company_logo']) && !empty($settings['company_logo']) && file_exists(public_path('storage/logos/' . $settings['company_logo'])))
                        <div style="width: 120px; text-align: center;">
                            <img src="{{ public_path('storage/logos/' . $settings['company_logo']) }}"
                                style="max-width: 100%; max-height: 80px;">
                        </div>
                    @else
                        <div class="logo-box">
                            {{ substr($settings['company_name'] ?? 'VM', 0, 2) }}<br>
                            <span style="font-size:9px;">{{ $settings['company_name'] ?? 'Visual Marketing' }}</span>
                        </div>
                        <div style="font-size: 9px; font-weight: bold; margin-top: 5px; color: #f39c12;">
                            {{ $settings['company_name'] ?? 'SARL VISUAL MARKETING' }}</div>
                    @endif
                </td>
                <td class="company-details">
                    email : {{ $settings['company_email'] ?? 'contact@example.com' }}<br>
                    tel : {{ $settings['company_phone'] ?? '0000 00 00 00' }}<br>
                    adresse : {{ $settings['company_address'] ?? 'Alger' }}<br>
                    RC : {{ $settings['company_rc'] ?? '-' }}<br>
                    NIF : {{ $settings['company_nif'] ?? '-' }}
                </td>
            </tr>
        </table>

        <div class="header-top-line"></div>

        <!-- Body -->
        <div class="client-box">
            <div class="client-label">DESTINATION / CLIENT</div>
            <div style="font-weight: bold; font-size: 14px;">{{ $move->notes ?? 'Stock Interne' }}</div>
            <div>Ref: {{ $move->reference ?? '-' }}</div>
        </div>

        <div class="date-location">Alger, le {{ $move->created_at->format('d/m/Y') }}</div>
        <div class="document-title">ÉTAT DE SORTIE SEUL</div>
        <div class="document-number">N° BS-{{ str_pad($move->id, 5, '0', STR_PAD_LEFT) }} /
            {{ $move->created_at->format('Y') }}</div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50px;" class="text-center">N°</th>
                    <th>DÉSIGNATION</th>
                    <th class="text-center">QUANTITÉ</th>
                    <th class="text-center">UNITÉ</th>
                    <th class="text-right">TYPE</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>
                        <strong>{{ $move->product->name }}</strong><br>
                        <span style="font-size: 10px; color: #666;">{{ $move->product->description }}</span>
                    </td>
                    <td class="text-center font-bold" style="font-size: 14px;">{{ abs($move->quantity) }}</td>
                    <td class="text-center">{{ $move->product->type ?? 'U' }}</td>
                    <td class="text-right">
                        @if($move->type == 'out') SORTIE
                        @elseif($move->type == 'in') ENTRÉE
                        @else AJUSTEMENT @endif
                    </td>
                </tr>
                <!-- Spacer rows -->
                @for($i = 0; $i < 4; $i++)
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                </tr> @endfor
            </tbody>
        </table>

        <div class="total-box">
            <table style="width: 100%;">
                <tr>
                    <td class="text-right" style="padding: 5px;"><strong>TOTAL QUANTITÉ :</strong></td>
                    <td class="text-right" style="padding: 5px; font-weight: bold;">{{ abs($move->quantity) }}</td>
                </tr>
                <tr>
                    <td colspan="2" class="total-row-bg text-center">CONFIRMÉ</td>
                </tr>
            </table>
        </div>

        <div class="amount-words-box">
            Arrêté le présent bon à la quantité de : <strong>{{ abs($move->quantity) }}</strong> unités.
        </div>

        <div class="signature">L'Entreprise<br><br><br></div>

        <div class="footer-line">
            {{ $settings['company_name'] ?? 'SARL VISUAL MARKETING' }} - RC: {{ $settings['company_rc'] ?? '-' }} - NIF:
            {{ $settings['company_nif'] ?? '-' }} - Code Art: {{ $settings['company_code_art'] ?? '-' }} - RIB:
            {{ $settings['company_rib'] ?? '-' }}<br>
            {{ $settings['company_address'] ?? 'Alger' }}
        </div>
    </div>
</body>

</html>