<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BonusCalculationController extends Controller
{
    public function index()
    {
        $employees = User::where('role', '!=', User::ROLE_CLIENT)
            ->where('status', 'Active')
            ->get();
        
        $employees->transform(function ($employee) {
            $employee->bonus_monthly = ($employee->salary ?: 0) * 0.0833;
            $employee->bonus_annual = $employee->bonus_monthly * 12;
            return $employee;
        });

        return view('bonus.index', compact('employees'));
    }

    public function export()
    {
        $employees = User::where('role', '!=', User::ROLE_CLIENT)
            ->where('status', 'Active')
            ->get();

        $employees->transform(function ($employee) {
            $employee->bonus_monthly = ($employee->salary ?: 0) * 0.0833;
            $employee->bonus_annual = $employee->bonus_monthly * 12;
            return $employee;
        });

        $company = \App\Models\CompanySetting::first();
        $pdf = Pdf::loadView('bonus.pdf', compact('employees', 'company'))->setPaper('a4', 'landscape');
        return $pdf->download("Bonus_Statement_" . now()->format('Y') . ".pdf");
    }
}
