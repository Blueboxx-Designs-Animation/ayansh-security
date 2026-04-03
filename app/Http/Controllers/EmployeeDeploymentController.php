<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeDeploymentController extends Controller
{
    public function index()
    {
        // Get all clients with their active employee deployments
        $clients = \App\Models\Client::with(['deployments' => function($query) {
            $query->where('status', 'Active')->with('employee');
        }])->get();

        return view('deployments.index', compact('clients'));
    }

    public function create()
    {
        // Get IDs of employees who are currently deployed
        $deployedEmployeeIds = \App\Models\EmployeeDeployment::where('status', 'Active')->pluck('user_id');

        // Filter employees to only show those who are NOT deployed
        $employees = \App\Models\User::where('role', 'Employee')
            ->where('status', 'Active')
            ->whereNotIn('id', $deployedEmployeeIds)
            ->orderBy('name')
            ->get();

        $clients = \App\Models\Client::where('status', 'Active')->orderBy('name')->get();
        return view('deployments.create', compact('employees', 'clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'client_id' => 'required|exists:clients,id',
            'start_date' => 'required|date',
        ]);

        foreach ($validated['user_ids'] as $userId) {
            // End any existing active deployment (safety check)
            \App\Models\EmployeeDeployment::where('user_id', $userId)
                ->where('status', 'Active')
                ->update(['status' => 'Inactive', 'end_date' => now()]);

            \App\Models\EmployeeDeployment::create([
                'user_id' => $userId,
                'client_id' => $validated['client_id'],
                'start_date' => $validated['start_date'],
            ]);
        }

        return redirect()->route('deployments.index')->with('success', count($validated['user_ids']) . ' Employees deployed successfully.');
    }

    public function history()
    {
        $deployments = \App\Models\EmployeeDeployment::where('status', 'Inactive')
            ->with(['employee', 'client'])
            ->orderBy('end_date', 'desc')
            ->get();

        return view('deployments.history', compact('deployments'));
    }

    public function destroy(\App\Models\EmployeeDeployment $deployment)
    {
        $deployment->update(['status' => 'Inactive', 'end_date' => now()]);
        return redirect()->route('deployments.index')->with('success', 'Deployment ended.');
    }
}
