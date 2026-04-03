<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation #{{ $quotation->id }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: #000;
        }

        .main-container {
            border: 1px solid #000;
            width: 100%;
        }

        /* Header Section */
        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #003399;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .iso-tag {
            font-size: 11px;
            font-weight: bold;
            margin-top: 2px;
        }

        .iso-tag span {
            color: #cc0000;
            text-decoration: underline;
        }

        .contact-info {
            font-size: 13px;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 4px;
        }

        /* Title and Meta Section */
        .title-section {
            text-align: center;
            border-bottom: 1px solid #000;
            padding: 5px;
            font-size: 12px;
        }

        .title-section .bold-underline {
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 2px 0;
        }

        .ref-date-table {
            width: 100%;
            border-bottom: 1px solid #000;
            font-size: 12px;
            font-weight: bold;
        }

        .ref-date-table td {
            padding: 5px 10px;
        }

        /* Address Section */
        .to-address {
            padding: 10px;
            font-size: 13px;
            line-height: 1.4;
            border-bottom: 1px solid #000;
        }

        .to-address .bold {
            font-weight: bold;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th, .items-table td {
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 8px;
            font-size: 12px;
            text-align: center;
        }

        .items-table th {
            text-transform: uppercase;
            font-weight: bold;
            background-color: #f2f2f2;
        }

        .items-table td:last-child, .items-table th:last-child {
            border-right: none;
        }

        .items-table .desc-col { text-align: left; width: 40%; }
        .items-table .remark-col { text-align: left; width: 30%; }

        /* Footer Notes */
        .notes-section {
            margin-top: 15px;
            font-size: 11px;
            line-height: 1.3;
        }

        .notes-section .bold {
            font-weight: bold;
        }

        .note-item {
            margin-bottom: 3px;
        }

        /* Signature Section */
        .signature-section {
            margin-top: 30px;
            font-size: 13px;
            line-height: 1.4;
        }

        .signature-box {
            margin-top: 40px;
        }

        .stamp-area {
            height: 60px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="header">
            <h1>{{ strtoupper($company->company_name ?? 'AYANSH INDUSTRIAL SECURITY SERVICES') }}</h1>
            <div class="iso-tag">[<span>AN ISO 9001:2015 CERTIFIED COMPANY</span>]</div>
            <div class="contact-info">Phone: {{ $company->phone ?? '9687608602 / 9825787926' }}</div>
        </div>

        <div class="title-section">
            <div class="bold-underline">QUOTATION FOR SECURITY SERVICES</div>
        </div>

        <div class="title-section">
            <div class="bold-underline">{{ strtoupper($quotation->hours ?: '12 HOURS') }}</div>
            <div class="bold-underline">
                @if($quotation->type === 'commercial_b')
                    NON-COMPLIANCE LUMP SUM RATE
                @elseif($quotation->type === 'commercial_a')
                    COMPLIANCE RATE
                @else
                    LUMPSUM RATE
                @endif
            </div>
        </div>

        <table class="ref-date-table">
            <tr>
                <td align="left">Ref No: AISS/{{ date('Y', strtotime($quotation->date)) }}/{{ str_pad($quotation->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td align="right">Date: {{ date('d/m/Y', strtotime($quotation->date)) }}</td>
            </tr>
        </table>

        <div class="to-address">
            <div class="bold">To,</div>
            <div class="bold">{{ strtoupper($quotation->client_name) }}</div>
            <div class="bold">{{ strtoupper($client->address ?? 'VADODARA, GUJARAT') }}</div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50px;">SR NO</th>
                    <th>DESCRIPTION</th>
                    <th>RATE PER GUARD</th>
                    <th>REMARK</th>
                </tr>
            </thead>
            <tbody>
                @if($quotation->items && count($quotation->items) > 0)
                    @foreach($quotation->items as $item)
                    <tr>
                        <td height="25px">{{ $loop->iteration }}</td>
                        <td class="desc-col">{{ $item['description'] ?? '' }}</td>
                        <td>{{ isset($item['rate']) && $item['rate'] ? '₹ ' . number_format($item['rate'], 2) . '/-' : '-' }}</td>
                        <td class="remark-col">{{ $item['remark'] ?? '' }}</td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td height="25px">1</td>
                        <td class="desc-col">{!! nl2br(e($quotation->description ?: 'SECURITY GUARD (CIVIL)')) !!}</td>
                        <td>{{ $quotation->total_amount ? '₹ ' . number_format($quotation->total_amount, 2) . '/-' : '-' }}</td>
                        <td class="remark-col">LOCAL GUARD</td>
                    </tr>
                @endif
            </tbody>
        @if($quotation->total_amount)
            <div style="margin-top: 10px; font-size: 11px; font-weight: bold; border: 1px solid #000; padding: 5px;">
                Amount in Words: {{ $quotation->amount_in_words }}
            </div>
        @endif
    </div>

    <div class="notes-section">
        <div class="bold">NOTE :-</div>
        @php
            $terms = $quotation->terms_and_conditions ? explode("\n", $quotation->terms_and_conditions) : [];
        @endphp
        
        @foreach($terms as $note)
            @if(trim($note))
                <div class="note-item">{{ $note }}</div>
            @endif
        @endforeach
    </div>

    <div class="signature-section">
        <div class="bold">Authorised Signatory</div>
        <div class="stamp-area"></div>
        <div class="bold">{{ strtoupper($company->company_name ?? 'AYANSH INDUSTRIAL SECURITY SERVICES') }}</div>
    </div>

</body>
</html>
