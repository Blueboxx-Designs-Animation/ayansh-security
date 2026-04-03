<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bonus Statement - {{ now()->format('Y') }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #4f46e5; text-transform: uppercase; font-size: 18px; }
        .main-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .main-table th, .main-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .main-table th { background-color: #f9fafb; font-weight: bold; color: #374151; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .footer { margin-top: 30px; font-size: 10px; color: #666; text-align: center; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $company->company_name ?? 'Ayansh Industrial Security Services' }}</h1>
        <p><strong>Annual Bonus Statement - Financial Year {{ now()->format('Y') }}</strong></p>
        <p>Generated on: {{ now()->format('d-m-Y') }}</p>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th>Employee Name</th>
                <th>Designation</th>
                <th class="text-right">Monthly Salary</th>
                <th class="text-right">Monthly Bonus (8.33%)</th>
                <th class="text-right">Annual Bonus</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $emp)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="font-bold">{{ $emp->name }}</td>
                    <td>{{ $emp->designation ?? 'N/A' }}</td>
                    <td class="text-right">₹{{ number_format($emp->salary, 2) }}</td>
                    <td class="text-right font-bold">₹{{ number_format($emp->bonus_monthly, 2) }}</td>
                    <td class="text-right font-bold">₹{{ number_format($emp->bonus_annual, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f3f4f6; font-weight: bold;">
                <td colspan="3">TOTAL</td>
                <td class="text-right">₹{{ number_format($employees->sum('salary'), 2) }}</td>
                <td class="text-right">₹{{ number_format($employees->sum('bonus_monthly'), 2) }}</td>
                <td class="text-right">₹{{ number_format($employees->sum('bonus_annual'), 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Bonus calculation is based on the standard 8.33% of the basic salary as per the Payment of Bonus Act.</p>
        <p>This is a computer-generated report.</p>
    </div>
</body>
</html>
