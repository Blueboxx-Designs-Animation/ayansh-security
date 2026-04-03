<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            abort(403);
        }

        $roles = Role::where('name', '!=', User::ROLE_SUPER_ADMIN)->orderBy('name')->get();
        $modules = [
            'dashboard' => 'Dashboard',
            'quotations' => 'Quotations & Leads',
            'terms' => 'Terms & Conditions Library',
            'invoices' => 'Tax Invoices',
            'deductions' => 'Employee Deductions',
            'clients' => 'Client & Site Management',
            'employees' => 'Guard & Employee Management',
            'payroll' => 'Payroll Processing',
            'roles' => 'Role & Permission Management',
            'company_settings' => 'Company Settings',
            'site_inspection' => 'Site Inspection',
            'daily_reports' => 'Daily Field Reports',
            'shift_schedule' => 'My Shift Schedule',
            'incident_reports' => 'Submit Incident Report',
        ];

        return view('roles.index', compact('roles', 'modules'));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        if (!$request->user()->isAdmin()) {
            abort(403);
        }

        $role->update([
            'permissions' => $request->input('permissions', [])
        ]);

        return back()->with('success', 'Permissions updated for ' . $role->name);
    }

    public function storeRole(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        Role::create($validated);

        return redirect()->route('roles.index')->with('success', 'New role added successfully.');
    }

    public function update(Request $request, User $user)
    {
        if (!$request->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        $user->update(['role' => $validated['role']]);

        return redirect()->route('roles.index')->with('success', 'User role updated successfully.');
    }
}
