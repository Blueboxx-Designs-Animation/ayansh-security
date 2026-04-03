@php
    $settings = \App\Models\CompanySetting::first() ?? new \App\Models\CompanySetting(['company_name' => 'Ayansh Industrial Security Services']);
@endphp
@section('title', 'Salary-slips - Pdf')
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Salary Slip - {{ $slip->name }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #4f46e5; text-transform: uppercase; }
        .logo { max-height: 120px; margin-bottom: 10px; }
        .info-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .info-table td { padding: 5px; }
        .main-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .main-table th, .main-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        .main-table th { background-color: #f9fafb; font-weight: bold; color: #374151; }
        .section-title { background-color: #eff6ff; font-weight: bold; color: #1e40af; border: 1px solid #ddd; padding: 10px; margin-top: 10px; }
        .deduction-title { background-color: #fef2f2; font-weight: bold; color: #991b1b; border: 1px solid #ddd; padding: 10px; margin-top: 10px; }
        .total-row { font-weight: bold; background-color: #f3f4f6; }
        .net-salary { font-size: 18px; color: #047857; text-align: right; margin-top: 20px; border-top: 2px solid #047857; padding-top: 10px; }
        .footer { margin-top: 50px; font-size: 12px; color: #666; text-align: center; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        @if($settings->logo_path)
            <img src="{{ public_path('storage/' . $settings->logo_path) }}" class="logo">
        @elseif(file_exists(public_path('logo.jpeg')))
            <img src="{{ public_path('logo.jpeg') }}" class="logo">
        @endif
        <h1>{{ $settings->company_name }}</h1>
        <p>Monthly Salary Slip</p>
        <p>Monthly Computation for {{ \Carbon\Carbon::now()->format('F, Y') }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="50%"><strong>Employee Name:</strong> {{ $slip->name }}</td>
            <td width="50%"><strong>Date:</strong> {{ date('d-m-Y') }}</td>
        </tr>
        <tr>
            <td><strong>Designation:</strong> {{ $slip->design }}</td>
            <td><strong>Site / Location:</strong> {{ $slip->site }}</td>
        </tr>
        <tr>
            <td><strong>Bank Name:</strong> {{ $slip->bank_name ?? 'N/A' }}</td>
            <td><strong>Account Number:</strong> {{ $slip->account_number ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>IFSC Code:</strong> {{ $slip->ifsc_code ?? 'N/A' }}</td>
            <td></td>
        </tr>
    </table>

    <div class="section-title">Earnings Details</div>
    <table class="main-table">
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Fixed Salary (Scale)</td>
                <td style="text-align: right;">₹{{ number_format($slip->fixed_salary, 2) }}</td>
            </tr>
            <tr>
                <td>Over Time Days</td>
                <td style="text-align: right;">{{ $slip->over_time_days }} Days</td>
            </tr>
            <tr class="total-row">
                <td>Gross Salary (Fixed + OT)</td>
                <td style="text-align: right;">₹{{ number_format($slip->gross_salary, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="deduction-title">Deduction Details</div>
    <table class="main-table">
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Loan / Advance</td>
                <td style="text-align: right; color: #dc2626;">₹{{ number_format($slip->loan_advance, 2) }}</td>
            </tr>
            <tr>
                <td>Penalties</td>
                <td style="text-align: right; color: #dc2626;">₹{{ number_format($slip->penalties, 2) }}</td>
            </tr>
            <tr>
                <td>Uniform</td>
                <td style="text-align: right; color: #dc2626;">₹{{ number_format($slip->uniform, 2) }}</td>
            </tr>
            <tr>
                <td>Rasan</td>
                <td style="text-align: right; color: #dc2626;">₹{{ number_format($slip->rasan, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total Monthly Deductions</td>
                <td style="text-align: right; color: #dc2626;">₹{{ number_format($slip->total_deduction, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="net-salary">
        <strong>Net Payable Salary: ₹{{ number_format($slip->net_salary, 2) }}</strong>
    </div>

    <div class="footer">
        <p>This is a computer-generated salary slip and does not require a signature.</p>
        <p>Generated by HR Management System</p>
    </div>
</body>
</html>
