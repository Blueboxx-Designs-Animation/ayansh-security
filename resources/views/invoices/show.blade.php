@php
    $settings = \App\Models\CompanySetting::first() ?? new \App\Models\CompanySetting([
        'company_name' => 'Ayansh Industrial Security Services',
        'address' => 'SF-58, Siddheshwar Hallmark, Ajwa Road, Vadodara-390019, Gujarat, India.',
        'email' => 'info@ayanshsecurity.com',
        'phone' => '+91 96876 08602, +91 98257 87926',
        'gstin' => '24EDQPS7736J3ZN',
        'bank_name' => 'BANK OF BARODA',
        'branch_name' => 'ALKAPURI',
        'account_no' => '01880200000415',
        'ifsc_code' => 'BARB0ALKAPU'
    ]);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tax Invoice - {{ $invoice->invoice_no }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            background-color: #555;
        }

        .invoice-container {
            width: 794px;
            /* A4 Width */
            background-color: white;
            border: 1px solid #000;
            padding: 25px;
            box-sizing: border-box;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        td,
        th {
            border: 1px solid #000;
            padding: 4px 6px;
            font-size: 11px;
            vertical-align: top;
        }

        .gray-header {
            background-color: #d9d9d9;
            text-align: center;
            font-weight: bold;
            font-size: 13px;
        }

        .sub-header {
            background-color: #e0e0e0;
            text-align: center;
            font-weight: bold;
        }

        .bold {
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .meta-section {
            margin-top: 10px;
            font-size: 11.5px;
            line-height: 1.8;
        }

        .boxed-data {
            border: 1px solid #000;
            padding: 2px 8px;
            display: inline-block;
            min-width: 30px;
            text-align: center;
            font-weight: normal;
        }

        .description-cell {
            height: 350px;
            vertical-align: top;
        }

        .header-table td {
            border: 1px solid #000;
        }

        .logo-box {
            width: 140px;
            text-align: center;
            padding: 10px;
            border-right: none !important;
        }

        .company-info-cell {
            padding-left: 20px;
            border-left: none !important;
        }

        @media print {
            body {
                background-color: white;
                padding: 0;
            }

            .invoice-container {
                border: none;
                width: 100%;
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="invoice-container">
        <div class="no-print" style="margin-bottom: 20px; text-align: right;">
            <button onclick="window.print()"
                style="background: #4f46e5; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; font-weight: bold;">Print
                Invoice</button>
        </div>

        <div style="border: 1px solid #000;" class="gray-header">TAX INVOICE</div>

        <div
            style="border: 1px solid #000; padding: 15px; display: flex; align-items: center; justify-content: center; gap: 40px; margin-top: -1px;">
            <div style="flex-shrink: 0;">
                @if($settings->logo_path)
                    <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="Logo"
                        style="max-width: 200px; height: auto;">
                @elseif(file_exists(public_path('logo.jpeg')))
                    <img src="{{ asset('logo.jpeg') }}" alt="Logo" style="max-width: 150px; height: auto;">
                @else
                    <img src="/logo.png" alt="Logo" style="max-width: 200px; height: auto;">
                @endif
            </div>
            <div style="text-align: left;">
                <div class="bold" style="font-size: 20px; text-transform: uppercase; color: #000;">
                    {{ $settings->company_name }}</div>
                <div style="margin-top: 5px; font-size: 13px; max-width: 400px;">{{ $settings->address }}</div>
                <div style="font-size: 12px; margin-top: 3px;">
                    <span class="bold">Email:</span> {{ $settings->email }} | <span class="bold">Phone:</span>
                    {{ $settings->phone }}
                </div>
                <div class="bold" style="font-size: 14px; margin-top: 5px;">
                    GSTIN: {{ $settings->gstin }}
                </div>
            </div>
        </div>

        <div class="meta-section" style="border: 1px solid #000; padding: 10px; margin-top: -1px;">
            <div style="display: flex; justify-content: space-between;">
                <div><span class="bold">Reverse Charge :</span> {{ $invoice->reverse_charge ? 'YES' : 'NO' }}</div>
                <div style="padding-right: 50px;">
                    <div class="boxed-data"><b>State Code :- {{ $invoice->state_code }}</b></div>
                </div>
            </div>
            <div><span class="bold">Invoice No. :</span> {{ $invoice->invoice_no }}</div>
            <div><span class="bold">Invoice Date :</span> {{ $invoice->invoice_date->format('d.m.Y') }}</div>
            <div><span class="bold">State :</span> {{ $invoice->state }}</div>
            <div class="boxed-data" style="min-width: 150px;"><b>MSME-UDYAM NO.:- {{ $invoice->msme_no }}</b></div>
        </div>

        <table style="margin-top: -1px;">
            <tr>
                <td class="sub-header">Details of Service Receiver (Billed To)</td>
            </tr>
            <tr style="height: 80px;">
                <td>
                    <span class="bold">Name :</span> {{ $invoice->client->name }}<br>
                    <span class="bold">Address :</span> {{ $invoice->client->address }}<br><br>
                    <span class="bold">GSTIN :</span> {{ $invoice->client->gstin ?? 'N/A' }}<br>
                    <span class="bold">State :</span> {{ $invoice->state }}
                </td>
            </tr>
        </table>

        <table style="margin-top: -1px;">
            <tr class="sub-header">
                <td style="width: 35px;">Sr.no.</td>
                <td style="width: 200px;">Name of Services</td>
                <td>SAC</td>
                <td>Duty/OUM</td>
                <td>Qty/Number</td>
                <td>Rate</td>
                <td>Amount</td>
                <td>Service Charge @ 0%</td>
                <td>Taxable Value</td>
            </tr>
            <tr>
                <td class="center">
                    @foreach($invoice->items as $index => $item)
                        {{ $index + 1 }}<br><br><br>
                    @endforeach
                </td>
                <td class="description-cell">
                    @foreach($invoice->items as $item)
                        <span class="bold">{{ $item->service_name }}</span><br><br>
                    @endforeach
                </td>
                <td class="center">
                    @foreach($invoice->items as $item)
                        {{ $item->sac }}<br><br><br>
                    @endforeach
                </td>
                <td class="center">
                    @foreach($invoice->items as $item)
                        {{ $item->duty_oum ?: '-' }}<br><br><br>
                    @endforeach
                </td>
                <td class="center">
                    @foreach($invoice->items as $item)
                        {{ $item->qty_number ?: '-' }}<br><br><br>
                    @endforeach
                </td>
                <td class="right">
                    @foreach($invoice->items as $item)
                        {{ number_format($item->rate, 2) }}<br><br><br>
                    @endforeach
                </td>
                <td class="right">
                    @foreach($invoice->items as $item)
                        {{ number_format($item->amount, 2) }}<br><br><br>
                    @endforeach
                </td>
                <td class="center">
                    @foreach($invoice->items as $item)
                        . <br><br><br>
                    @endforeach
                </td>
                <td class="right">
                    @foreach($invoice->items as $item)
                        {{ number_format($item->taxable_value, 2) }}<br><br><br>
                    @endforeach
                </td>
            </tr>
            <tr class="bold">
                <td colspan="3" class="right">Total</td>
                <td class="center">{{ $invoice->items->sum('duty_oum') }}</td>
                <td class="center">{{ $invoice->items->sum('qty_number') }}</td>
                <td></td>
                <td class="right">{{ number_format($invoice->items->sum('amount'), 2) }}</td>
                <td class="center">0.00</td>
                <td class="right">{{ number_format($invoice->total_taxable_amount, 2) }}</td>
            </tr>
        </table>

        <table style="margin-top: -1px;">
            <tr class="sub-header">
                <td colspan="2">CGST</td>
                <td colspan="2">SGST</td>
                <td colspan="2">IGST</td>
                <td rowspan="2" class="center">GST TOTAL</td>
                <td>Total Amount Before Tax</td>
                <td class="right">{{ number_format($invoice->total_taxable_amount, 2) }}</td>
            </tr>
            <tr class="sub-header">
                <td>Rate</td>
                <td>Amount</td>
                <td>Rate</td>
                <td>Amount</td>
                <td>Rate</td>
                <td>Amount</td>
                <td>Add: CGST</td>
                <td class="right">{{ number_format($invoice->cgst_amount, 2) }}</td>
            </tr>
            <tr>
                <td class="center">{{ $invoice->cgst_rate }}%</td>
                <td class="right">{{ number_format($invoice->cgst_amount, 2) }}</td>
                <td class="center">{{ $invoice->sgst_rate }}%</td>
                <td class="right">{{ number_format($invoice->sgst_amount, 2) }}</td>
                <td class="center">{{ $invoice->igst_rate }}%</td>
                <td class="center">{{ number_format($invoice->igst_amount, 2) }}</td>
                <td class="right">
                    {{ number_format($invoice->cgst_amount + $invoice->sgst_amount + $invoice->igst_amount, 2) }}</td>
                <td>Add: SGST</td>
                <td class="right">{{ number_format($invoice->sgst_amount, 2) }}</td>
            </tr>
            <tr>
                <td colspan="7"></td>
                <td>Add: IGST</td>
                <td class="right">{{ number_format($invoice->igst_amount, 2) }}</td>
            </tr>
            <tr>
                <td colspan="7"></td>
                <td class="sub-header">Tax Amount: GST</td>
                <td class="right bold">
                    {{ number_format($invoice->cgst_amount + $invoice->sgst_amount + $invoice->igst_amount, 2) }}</td>
            </tr>
            <tr>
                <td colspan="7" class="right bold">Total Amount After Tax</td>
                <td colspan="2" class="center bold" style="background-color: #e0e0e0; font-size: 14px;">
                    {{ number_format($invoice->total_amount, 0) }}</td>
            </tr>
            <tr>
                <td colspan="9" class="right" style="font-size: 9px;">GST PAYABLE ON REVERSE CHARGE:
                    {{ $invoice->reverse_charge ? 'YES' : 'NO' }}</td>
            </tr>
        </table>

        <div style="border: 1px solid #000; margin-top: -1px; padding: 10px; text-align: center;">
            <div style="font-size: 10px;">Total Invoice Amount In Words</div>
            <div class="bold" style="font-size: 12px;">{{ strtoupper($invoice->amount_in_words) }}</div>
        </div>

        <div style="border: 1px solid #000; margin-top: -1px; padding: 8px;">
            <div class="bold center" style="text-decoration: underline;">: Bank Details :</div>
            <div style="margin-top: 5px;"><span class="bold">* Bank Account Number :</span> {{ $settings->account_no }}
            </div>
            <div><span class="bold">* Bank Branch IFSC :</span> {{ $settings->bank_name }}, {{ $settings->branch_name }}
                - IFSC CODE: {{ $settings->ifsc_code }}</div>
        </div>

        <table style="margin-top: -1px;">
            <tr>
                <td colspan="2" class="sub-header">Subject to Vadodara Jurisdiction</td>
            </tr>
            <tr style="height: 100px;">
                <td style="width: 50%;">
                    Checked & Verified by<br><br><br>
                    ______________________
                </td>
                <td class="right" style="position: relative;">
                    <div style="font-size: 9px;">Certified that the particulars given above are true and correct.</div>
                    <div class="bold">For {{ $settings->company_name }}</div>
                    <div style="margin-top: 50px;" class="bold">
                        @if($settings->signature_path)
                            <img src="{{ asset('storage/' . $settings->signature_path) }}" alt="Signature"
                                style="max-height: 50px; position: absolute; right: 20px; bottom: 40px;">
                        @endif
                        Authorized Signatory
                    </div>
                    <div style="position: absolute; bottom: 5px; right: 5px; font-size: 8px;">E&OE</div>
                </td>
            </tr>
        </table>

        <div class="bold" style="border: 1px solid #000; margin-top: -1px; padding: 10px; font-size: 12px;">NOTE :- GST
            SHALL BE PAID BY RECIPIENT OF THE SERVICES</div>
    </div>

</body>

</html>