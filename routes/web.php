<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\SalarySlipController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CompanySettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function (Illuminate\Http\Request $request) {
        $user = $request->user();
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isHR()) {
            return redirect()->route('hr.dashboard');
        }
        if ($user->isSupervisor()) {
            return redirect()->route('supervisor.dashboard');
        }

        // Data for Guard, Accounts, Client
        $data = ['role' => $user->role];
        
        if (!$user->isClient()) {
            // Attendance logic removed
        }

        if ($user->isGuard()) {
            $data['deployment'] = \App\Models\EmployeeDeployment::where('user_id', $user->id)->where('status', 'Active')->first();
        } elseif ($user->isAccounts()) {
            $data['totalRevenue'] = \App\Models\Quotation::where('status', 'Approved')->sum('total_amount');
            $data['totalPayroll'] = \App\Models\SalarySlip::whereMonth('month_year', now()->month)->whereYear('month_year', now()->year)->sum('net_salary');
            $data['recentSlips'] = \App\Models\SalarySlip::latest()->take(5)->get();
        } elseif ($user->isClient()) {
            $data['sites'] = \App\Models\Client::where('email', $user->email)->get(); // Assuming client email matches site email or link exists
        }

        return view('dashboard', $data);
    })->name('dashboard');

    Route::get('/admin/dashboard', function () {
        $user = auth()->user();
        $totalGuards = \App\Models\User::where('designation', 'like', '%Guard%')->count();
        $totalTeamMembers = \App\Models\User::where('role', '!=', 'Client')->count();
        $totalClients = \App\Models\Client::count();
        $totalQuotations = \App\Models\Quotation::count();
        $leads = \App\Models\Quotation::where('status', 'Pending')->count();
        $converted = \App\Models\Quotation::where('status', 'Approved')->count();
        $totalRevenue = \App\Models\Quotation::where('status', 'Approved')->sum('total_amount');

        return view('dashboard', [
            'role' => 'Admin',
            'totalGuards' => $totalGuards,
            'totalTeamMembers' => $totalTeamMembers,
            'totalClients' => $totalClients,
            'totalQuotations' => $totalQuotations,
            'leads' => $leads,
            'converted' => $converted,
            'totalRevenue' => $totalRevenue,
        ]);
    })->name('admin.dashboard');

    Route::get('/hr/dashboard', function () {
        $user = auth()->user();
        $totalEmployees = \App\Models\User::where('role', '!=', \App\Models\User::ROLE_CLIENT)->count();
        $activeEmployees = \App\Models\User::where('status', 'Active')->where('role', '!=', \App\Models\User::ROLE_CLIENT)->count();
        $newJoinees = \App\Models\User::where('joining_date', '>=', now()->subDays(30))->count();
        
        $recentQuotations = \App\Models\Quotation::latest()->take(5)->get();

        return view('dashboard', [
            'role' => 'HR',
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'newJoinees' => $newJoinees,
            'recentQuotations' => $recentQuotations,
        ]);
    })->name('hr.dashboard');

    Route::get('/supervisor/dashboard', [SupervisorController::class, 'dashboard'])->name('supervisor.dashboard');
    Route::post('/supervisor/tasks', [SupervisorController::class, 'storeTask'])->name('supervisor.tasks.store');
    Route::post('/supervisor/incidents', [SupervisorController::class, 'storeIncident'])->name('supervisor.incidents.store');
    Route::post('/supervisor/daily-reports', [SupervisorController::class, 'submitDailyReport'])->name('supervisor.reports.store');

    Route::resource('quotations', QuotationController::class);
    Route::get('quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('quotations.pdf');
    Route::resource('salary-slips', SalarySlipController::class);
    Route::get('salary-slips/{id}/pdf', [SalarySlipController::class, 'downloadPdf'])->name('salary-slips.pdf');
    Route::get('salary-sheets/download', [SalarySlipController::class, 'downloadSheet'])->name('salary-slips.download-sheet');
    Route::resource('employees', \App\Http\Controllers\EmployeeController::class);
    Route::resource('clients', \App\Http\Controllers\ClientController::class);
    Route::get('deployments/history', [\App\Http\Controllers\EmployeeDeploymentController::class, 'history'])->name('deployments.history');
    Route::get('roles', [\App\Http\Controllers\RoleController::class, 'index'])->name('roles.index');
    Route::post('roles/store', [\App\Http\Controllers\RoleController::class, 'storeRole'])->name('roles.store');
    Route::put('roles/{role}/permissions', [\App\Http\Controllers\RoleController::class, 'updatePermissions'])->name('roles.permissions.update');
    Route::put('roles/{user}', [\App\Http\Controllers\RoleController::class, 'update'])->name('roles.update');
    Route::resource('deployments', \App\Http\Controllers\EmployeeDeploymentController::class);
    // Deductions Management
    Route::resource('deductions', \App\Http\Controllers\DeductionController::class);
    // Invoices Management
    Route::resource('invoices', InvoiceController::class);
    // Terms & Conditions Library
    Route::resource('terms', \App\Http\Controllers\TermController::class);
    // Company Settings
    Route::get('company-settings', [CompanySettingController::class, 'index'])->name('company-settings.index');
    Route::put('company-settings', [CompanySettingController::class, 'update'])->name('company-settings.update');

    // Bonus Calculation
    Route::get('bonus-calculation', [\App\Http\Controllers\BonusCalculationController::class, 'index'])->name('bonus.index');
    Route::get('bonus-calculation/export', [\App\Http\Controllers\BonusCalculationController::class, 'export'])->name('bonus.export');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
