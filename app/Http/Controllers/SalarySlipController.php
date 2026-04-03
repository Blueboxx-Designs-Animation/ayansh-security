<?php

namespace App\Http\Controllers;

use App\Models\SalarySlip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalarySlipController extends Controller
{
    public function index(Request $request)
    {
        $query = SalarySlip::query();
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        $salarySlips = $query->latest()->get();
        return view('salary-slips.index', compact('salarySlips'));
    }

    public function create()
    {
        $employees = \App\Models\User::where('role', '!=', \App\Models\User::class::ROLE_CLIENT)
            ->with(['deductions' => function($query) {
                $query->whereMonth('date', now()->month)
                      ->whereYear('date', now()->year);
            }])
            ->get();

        // Calculate totals for each employee to pass to the view
        $employees->each(function($emp) {
            $emp->loan_total = $emp->deductions->where('type', 'Loan/Advance')->sum('amount');
            $emp->penalty_total = $emp->deductions->where('type', 'Penalty')->sum('amount');
            $emp->uniform_total = $emp->deductions->where('type', 'Uniform')->sum('amount');
            $emp->rasan_total = $emp->deductions->where('type', 'Rasan')->sum('amount');
        });

        return view('salary-slips.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|in:Local,Company',
            'name' => 'required|string|max:255',
            'design' => 'required|string|max:255',
            'site' => 'required|string|max:255',
            'fixed_salary' => 'required|numeric|min:0',
            'over_time_days' => 'required|numeric|min:0',
            'gross_salary' => 'required|numeric|min:0',
            'loan_advance' => 'nullable|numeric|min:0',
            'penalties' => 'nullable|numeric|min:0',
            'uniform' => 'nullable|numeric|min:0',
            'rasan' => 'nullable|numeric|min:0',
            'total_deduction' => 'required|numeric|min:0',
            'net_salary' => 'required|numeric',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'ifsc_code' => 'nullable|string|max:255',
        ]);

        SalarySlip::create($validated);

        return redirect()->route('salary-slips.index')->with('success', 'Salary slip generated successfully.');
    }

    public function downloadPdf($id)
    {
        $slip = SalarySlip::findOrFail($id);
        $pdf = Pdf::loadView('salary-slips.pdf', compact('slip'));
        return $pdf->download("Salary_Slip_{$slip->name}_{$slip->id}.pdf");
    }

    public function downloadSheet(Request $request)
    {
        $type = $request->query('type', 'Local');
        $slips = SalarySlip::where('type', $type)->latest()->get();
        $company = \App\Models\CompanySetting::first();

        $pdf = Pdf::loadView('salary-slips.sheet_pdf', compact('slips', 'type', 'company'))->setPaper('a4', 'landscape');
        return $pdf->download("Salary_Sheet_{$type}_" . now()->format('M_Y') . ".pdf");
    }

    public function destroy(SalarySlip $salarySlip)
    {
        $salarySlip->delete();
        return redirect()->route('salary-slips.index')->with('success', 'Salary slip deleted successfully.');
    }
}
