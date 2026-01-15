<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>Devis #{{ $quotation->id }}</title>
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
            margin-bottom: 10px;
            margin-top: 5px;
        }

        .container {
            padding: 10px 30px;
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
            padding-top: 10px;
            box-sizing: border-box;
        }

        .company-details {
            text-align: right;
            font-size: 10px;
            line-height: 1.4;
        }

        .client-box {
            border: 1px solid #ddd;
            padding: 10px;
            width: 45%;
            margin-bottom: 20px;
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
            margin-bottom: 20px;
        }

        .date-location {
            float: right;
            margin-top: -80px;
            font-weight: bold;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background-color: #f39c12;
            color: white;
            padding: 6px 8px;
            text-align: left;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: bold;
        }

        .items-table td {
            padding: 6px 8px;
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
            padding: 10px;
            clear: both;
            margin-top: 10px;
            border-left: 4px solid #f39c12;
            font-style: italic;
        }

        .signature {
            text-align: right;
            margin-top: 30px;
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
    </style>
</head>

<body>
    <div class="container">
        <table class="header-table">
            <tr>
                <td style="width: 150px;">
                    @if(isset($settings['company_logo']) && !empty($settings['company_logo']) && file_exists(public_path('storage/logos/' . $settings['company_logo'])))
                        <div style="width: 120px; text-align: center;">
                            <img src="{{ public_path('storage/logos/' . $settings['company_logo']) }}"
                                style="max-width: 100%; max-height: 60px;">
                        </div>
                    @else
                        <div class="logo-box">
                            {{ substr($settings['company_name'] ?? 'VM', 0, 2) }}<br>
                            <span style="font-size:9px;">{{ $settings['company_name'] ?? 'Visual Marketing' }}</span>
                        </div>
                        <div style="font-size: 9px; font-weight: bold; margin-top: 5px; color: #f39c12;">
                            {{ $settings['company_name'] ?? 'SARL VISUAL MARKETING' }}
                        </div>
                    @endif
                </td>
                <td class="company-details" style="vertical-align: top;">
                    <table style="width: 100%;">
                        <tr>
                            <td class="text-right" style="font-size: 9px; line-height: 1.2;">
                                <strong>{{ $settings['company_name'] ?? 'SARL VISUAL MARKETING' }}</strong><br>
                                {{ $settings['company_address'] ?? 'Alger' }}
                            </td>
                            <td class="text-right" style="width: 120px; font-size: 9px; line-height: 1.2;">
                                T: {{ $settings['company_phone'] ?? '0000 00 00 00' }}<br>
                                E: {{ $settings['company_email'] ?? 'contact@example.com' }}<br>
                                RC: {{ $settings['company_rc'] ?? '-' }}<br>
                                NIF: {{ $settings['company_nif'] ?? '-' }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="header-top-line"></div>

        <div class="client-box">
            <div class="client-label">CLIENT</div>
            <div style="font-weight: bold; font-size: 14px;">{{ $quotation->client->company_name }}</div>
            <div>{{ $quotation->client->address }}</div>
            <div style="margin-top: 8px; font-size: 10px;">
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 50%;">@if($quotation->client->rc) <strong>RC:</strong>
                        {{ $quotation->client->rc }} @endif</td>
                        <td>@if($quotation->client->nif) <strong>NIF:</strong> {{ $quotation->client->nif }} @endif</td>
                    </tr>
                    <tr>
                        <td>@if($quotation->client->nis) <strong>NIS:</strong> {{ $quotation->client->nis }} @endif</td>
                        <td>@if($quotation->client->code_art) <strong>ART:</strong> {{ $quotation->client->code_art }}
                        @endif</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="date-location">Alger, le {{ $quotation->created_at->format('d/m/Y') }}</div>
        <div class="document-title">DEVIS</div>
        <div class="document-number">N° {{ $quotation->id }} / {{ $quotation->created_at->format('Y') }}</div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50px;" class="text-center">N°</th>
                    <th>DÉSIGNATION</th>
                    <th class="text-center">QTÉ</th>
                    <th class="text-right">P.U (HT)</th>
                    <th class="text-right">TOTAL (HT)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotation->lines as $index => $line)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $line->description }}</td>
                        <td class="text-center">{{ $line->quantity }}</td>
                        <td class="text-right">{{ number_format($line->unit_price, 2) }}</td>
                        <td class="text-right">{{ number_format($line->total_price, 2) }}</td>
                    </tr>
                @endforeach
                @php
                    $emptyRows = max(0, 8 - count($quotation->lines));
                @endphp
                @for($i = 0; $i < $emptyRows; $i++)
                    <tr>
                        <td style="height: 25px;">&nbsp;</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            </tbody>
        </table>

        <div class="total-box">
            <table style="width: 100%;">
                @php
                    $ht = $quotation->total;
                    $tva = $quotation->has_vat ? $ht * 0.19 : 0;
                    $ttc = $ht + $tva;
                @endphp
                <tr>
                    <td class="text-right" style="padding: 5px;"><strong>TOTAL HT :</strong></td>
                    <td class="text-right" style="padding: 5px; font-weight: bold;">
                        {{ number_format($ht, 2) }} DA
                    </td>
                </tr>
                @if($quotation->has_vat)
                    <tr>
                        <td class="text-right" style="padding: 5px;"><strong>TVA (19%) :</strong></td>
                        <td class="text-right" style="padding: 5px;">
                            {{ number_format($tva, 2) }} DA
                        </td>
                    </tr>
                @endif
                <tr>
                    <td colspan="2" class="total-row-bg text-right">
                        TOTAL TTC : {{ number_format($ttc, 2) }} DA
                    </td>
                </tr>
            </table>
        </div>

        <div class="amount-words-box">
            Arrêté le présent devis à la somme de : <strong>{{ \App\Helpers\NumberToWords::transform($ttc) }}</strong>.
        </div>

        <div class="signature">Le Client (Bon pour accord)<br><br><br></div>

        <div class="footer-line">
            {{ $settings['company_name'] ?? 'SARL VISUAL MARKETING' }} - RC: {{ $settings['company_rc'] ?? '-' }} - NIF:
            {{ $settings['company_nif'] ?? '-' }} - Code Art: {{ $settings['company_code_art'] ?? '-' }} - RIB:
            {{ $settings['company_rib'] ?? '-' }}<br>
            {{ $settings['company_address'] ?? 'Alger' }}
        </div>
    </div>
</body>

</html>