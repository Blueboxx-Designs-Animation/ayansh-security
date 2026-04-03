<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Compliance Quotation #{{ $quotation->id }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: #000;
            line-height: 1.2;
        }

        @page {
            margin: 1.2cm;
        }

        /* Header Section */
        .header-section {
            text-align: center;
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 15px;
        }

        .header-section h2 {
            margin: 0;
            font-size: 16px;
            color: #003399;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .iso-cert {
            margin-top: 4px;
            font-size: 11px;
            font-weight: bold;
        }

        .iso-cert span {
            color: #cc0000;
            text-decoration: underline;
        }

        .wage-info {
            margin-top: 4px;
            font-size: 11px;
            font-weight: bold;
            text-decoration: underline;
        }

        /* Client & Date Section */
        .client-date-container {
            width: 100%;
            margin-bottom: 15px;
            border: 1px solid #000;
        }

        .client-date-table {
            width: 100%;
            border-collapse: collapse;
        }

        .client-info {
            width: 70%;
            padding: 8px;
            vertical-align: top;
            font-size: 12px;
            font-weight: bold;
            border-right: 1px solid #000;
        }

        .date-info {
            width: 30%;
            padding: 8px;
            vertical-align: top;
            font-size: 12px;
            font-weight: bold;
            text-align: right;
        }

        /* Main Table */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid #000;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 4px 5px;
            font-size: 9px;
            word-wrap: break-word;
        }

        .main-table th {
            text-align: center;
            font-weight: bold;
            background-color: #f2f2f2;
        }

        .col-sr {
            width: 22px;
        }

        .col-desc {
            width: auto;
        }

        /* Value Column Widths: Max 5 columns @ 15% each = 75% + 4% SR = 21% for Desc */
        /* If fewer columns, Desc gets more. */
        .role-th {
            font-size: 8px;
            text-transform: uppercase;
        }

        .bold {
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        /* Terms & Commitment Section */
        .details-section {
            margin-top: 15px;
            font-size: 10px;
        }

        .details-section h3 {
            margin: 10px 0 5px 0;
            font-size: 11px;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .detail-text {
            white-space: pre-line;
            line-height: 1.4;
        }
    </style>
</head>

<body>

    @php
        $items = $quotation->items ?? [];
        $rows_data = $items['rows'] ?? [];
        $wage_period = $items['wage_period'] ?? '1ST APRIL 2025 TO 30 SEPTEMBER 2025';
        $wage_zone = $items['wage_zone'] ?? 'ZONE-II (ESIC:-12 HRS)';
        $selected_role_keys = $items['selected_roles'] ?? ['sup', 'guard', 'lady'];

        $roleMap = [
            'gunman' => 'Gun man',
            'sup' => 'Security Supervisor',
            'guard' => 'Security Guard',
            'lady' => 'Lady Guard',
            'bouncer' => 'Bouncer'
        ];

        $rowLabels = [
            "MINIMUM WAGES PER DAY",
            "MINIMUM WAGES FOR 8 HRS.",
            "WAGES FOR 4 HRS.",
            "SPECIAL ALLOWANCE",
            "REMOTE AREA ALLOWANCE",
            "SUB TOTAL ( A)",
            "P.F. @ 13% OF MINIMUM WAGES 26DAYS",
            "ESIC @3.25 % OFSUB TOTAL A",
            "Bonus @ 8.33% on minimum wages 26 Days",
            "Leavy salary @5% on minimum wages 26",
            "SUB TOTAL ( B )",
            "UNIFORMS",
            "ACCOMANDATION",
            "TRAINING COST",
            "SUB TOTAL ( C)",
            "GRAND TOTAL(A+B+C)",
            "SERVICE CHARGES @ 8 % OF SUB TOTAL \"A\"",
            "GROSS TOTAL",
            "RATE PER DAY"
        ];

        $numRoles = count($selected_role_keys);
        $roleColWidth = $numRoles > 0 ? floor(75 / $numRoles) : 0;
    @endphp

    <div class="header-section">
        <h2>{{ strtoupper($company->company_name ?? 'AYANSH INDUSTRIAL SECURITY SERVICES') }}, VADODARA</h2>
        <div class="iso-cert">[<span>AN ISO 9001:2015 CERTIFIED COMPANY</span>]</div>
        <div class="wage-info">MINIMUM WAGES FROM {{ strtoupper($wage_period) }}</div>
        <div class="wage-info">{{ strtoupper($wage_zone) }}</div>
    </div>

    <div class="client-date-container">
        <table class="client-date-table">
            <tr>
                <td class="client-info">
                    TO,<br>
                    {{ strtoupper($quotation->client_name) }}<br>
                    {{ strtoupper($client->address ?? 'VADODARA, GUJARAT') }}
                    @if(!empty($items['contact_person']))
                        <br>CONTACT PERSON: {{ strtoupper($items['contact_person']) }}
                    @endif
                    @if(!empty($items['contact_number']))
                        <br>CONTACT NO: {{ $items['contact_number'] }}
                    @endif
                </td>
                <td class="date-info">
                    DATE: {{ date('d/m/Y', strtotime($quotation->date)) }}
                </td>
            </tr>
        </table>
    </div>

    <table class="main-table">
        <colgroup>
            <col class="col-sr">
            <col class="col-desc">
            @foreach($selected_role_keys as $key)
                <col style="width: {{ $roleColWidth }}%;">
            @endforeach
        </colgroup>
        <thead>
            <tr>
                <th class="col-sr">SR.<br>NO.</th>
                <th class="col-desc">DESCRIPTION</th>
                @foreach($selected_role_keys as $key)
                    <th class="role-th">{{ $roleMap[$key] ?? $key }}<br>(12 Hrs 30/31 DAYS)</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($rowLabels as $index => $label)
                @php 
                    $isBold = in_array($index + 1, [6, 11, 15, 16, 18, 19]);
                    // Special case: "MINIMUM WAGES FOR 8 HRS." takes value from "MINIMUM WAGES PER DAY"
                    if ($index === 1) {
                        $rowValues = $rows_data[0] ?? [];
                    } else {
                        $rowValues = $rows_data[$index] ?? [];
                    }
                @endphp
                    <tr class="{{ $isBold ? 'bold' : '' }}">
                        <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $label }}</td>
                        @foreach($selected_role_keys as $roleKey)
                            <td class="center">{{ $rowValues[$roleKey] ?? '-' }}</td>
                        @endforeach
                </tr>
            @endforeach
    </tbody>
</table>

@if($quotation->total_amount)
        <div style="margin-top: 10px; font-size: 11px; font-weight: bold; border: 1px solid #000; padding: 10px;">
        <div style="margin-bottom: 5px;">
                FINAL TOTAL AMOUNT: ₹ {{ number_format($quotation->total_amount, 2) }} /-
            </div>
        <div>
            TOTAL AMOUNT IN WORDS: {{ strtoupper($quotation->amount_in_words) }}
            </div>
    </div>
@endif

<div class="details-section">
        @if(!empty($items['custom_terms']))
                <h3>TERM & CONDITION:</h3>
            <div class="detail-text">{{ $items['custom_terms'] }}</div>
        @endif

    @if(!empty($items['our_commitment']))
        <h3>OUR COMMITMENT:</h3>
        <div class="detail-text">{{ $items['our_commitment'] }}</div>
    @endif
</div>

</body>
</html>
