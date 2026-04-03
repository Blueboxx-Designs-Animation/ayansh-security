<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $type }} Salary Sheet - {{ now()->format('F Y') }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #333; margin: 0; padding: 0; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; color: #1e40af; }
        .header p { margin: 2px 0; font-size: 12px; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        th { background-color: #f3f4f6; font-weight: bold; text-transform: uppercase; font-size: 9px; }
        
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        
        .footer { margin-top: 30px; width: 100%; }
        .footer-table { width: 100%; border: none; }
        .footer-table td { border: none; padding: 20px; text-align: center; font-size: 11px; }
        
        @page { margin: 0.5cm; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $company->company_name ?? 'AYANSH INDUSTRIAL SECURITY SERVICES' }}</h1>
        <p>{{ strtoupper($type) }} SALARY SHEET FOR THE MONTH OF {{ strtoupper(now()->format('F Y')) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">SR</th>
                <th class="text-left">EMPLOYEE NAME</th>
                <th>DESIGNATION</th>
                <th class="text-left">SITE LOCATION</th>
                <th class="text-right">FIXED SALARY</th>
                <th>OT DAYS</th>
                <th class="text-right">GROSS SALARY</th>
                <th class="text-right">DEDUCTIONS</th>
                <th class="text-right">NET PAYABLE</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $totalGross = 0; 
                $totalDed = 0; 
                $totalNet = 0; 
            @endphp
            @foreach($slips as $slip)
                @php
                    $totalGross += $slip->gross_salary;
                    $totalDed += $slip->total_deduction;
                    $totalNet += $slip->net_salary;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-left bold">{{ strtoupper($slip->name) }}</td>
                    <td>{{ strtoupper($slip->design) }}</td>
                    <td class="text-left">{{ strtoupper($slip->site) }}</td>
                    <td class="text-right">₹{{ number_format($slip->fixed_salary, 2) }}</td>
                    <td>{{ $slip->over_time_days }}</td>
                    <td class="text-right bold">₹{{ number_format($slip->gross_salary, 2) }}</td>
                    <td class="text-right" style="color: #dc2626;">₹{{ number_format($slip->total_deduction, 2) }}</td>
                    <td class="text-right bold" style="background-color: #f0fdf4;">₹{{ number_format($slip->net_salary, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="bold" style="background-color: #f3f4f6;">
                <td colspan="4" class="text-right">GRAND TOTAL:</td>
                <td>-</td>
                <td>-</td>
                <td class="text-right">₹{{ number_format($totalGross, 2) }}</td>
                <td class="text-right">₹{{ number_format($totalDed, 2) }}</td>
                <td class="text-right" style="font-size: 11px;">₹{{ number_format($totalNet, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td width="33%">
                    <br><br>
                    __________________________<br>
                    PREPARED BY
                </td>
                <td width="33%">
                    <br><br>
                    __________________________<br>
                    CHECKED BY
                </td>
                <td width="33%">
                    <br><br>
                    __________________________<br>
                    AUTHORISED SIGNATORY
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
