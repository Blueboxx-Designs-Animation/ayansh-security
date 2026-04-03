<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = User::whereNotIn('role', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])->get();
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = \App\Models\Role::orderBy('name')->get();
        $clients = \App\Models\Client::orderBy('name')->get();
        return view('employees.create', compact('roles', 'clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Core User Info
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:10',
            'role' => 'required|exists:roles,name',
            'designation' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255|unique:users,account_number',
            'ifsc_code' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'status' => 'required|in:Active,Inactive',
            'password' => 'required|string|min:8',
            
            // Profile Info (New Fields)
            'employee_number' => 'nullable|string|max:255',
            'post_applied_for' => 'nullable|string|max:255',
            'client_id' => 'nullable|exists:clients,id',
            'father_husband_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'mother_age' => 'nullable|integer',
            'nominee_name' => 'nullable|string|max:255',
            'nominee_relation' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'blood_group' => 'nullable|string|max:5',
            'marital_status' => 'nullable|string|max:20',
            'education' => 'nullable|string|max:255',
            'total_experience' => 'nullable|string|max:255',
            'aadhar_no' => 'nullable|string|max:255',
            'pan_card_no' => 'nullable|string|max:255',
            'election_card_no' => 'nullable|string|max:255',
            'driving_licence_no' => 'nullable|string|max:255',
            'height' => 'nullable|string|max:20',
            'weight' => 'nullable|string|max:20',
            'pf_uan_no' => 'nullable|string|max:255',
            'permanent_address' => 'nullable|string',
            'present_address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:15',
            'children' => 'nullable|array',
            'experience' => 'nullable|array',
        ]);

        // Create the core User
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'designation' => $validated['designation'],
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number'],
            'ifsc_code' => $validated['ifsc_code'],
            'salary' => $validated['salary'],
            'joining_date' => $validated['joining_date'],
            'status' => $validated['status'],
            'password' => bcrypt($validated['password']),
        ]);

        // Create the Employee Profile
        $user->profile()->create([
            'employee_number' => $validated['employee_number'],
            'post_applied_for' => $validated['post_applied_for'],
            'client_id' => $validated['client_id'],
            'father_husband_name' => $validated['father_husband_name'],
            'mother_name' => $validated['mother_name'],
            'mother_age' => $validated['mother_age'],
            'nominee_name' => $validated['nominee_name'],
            'nominee_relation' => $validated['nominee_relation'],
            'dob' => $validated['dob'],
            'blood_group' => $validated['blood_group'],
            'marital_status' => $validated['marital_status'],
            'education' => $validated['education'],
            'total_experience' => $validated['total_experience'],
            'aadhar_no' => $validated['aadhar_no'],
            'pan_card_no' => $validated['pan_card_no'],
            'election_card_no' => $validated['election_card_no'],
            'driving_licence_no' => $validated['driving_licence_no'],
            'height' => $validated['height'],
            'weight' => $validated['weight'],
            'pf_uan_no' => $validated['pf_uan_no'],
            'permanent_address' => $validated['permanent_address'],
            'present_address' => $validated['present_address'],
            'emergency_contact' => $validated['emergency_contact'],
            'children_details' => $validated['children'] ?? [],
            'work_experience' => $validated['experience'] ?? [],
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee created with full profile successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = User::whereNotIn('role', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])->findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = User::findOrFail($id); // Remove 'Employee' filter to allow editing HR/Admin if needed
        $roles = \App\Models\Role::orderBy('name')->get();
        return view('employees.edit', compact('employee', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = User::whereNotIn('role', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])->findOrFail($id);

        $validated = $request->validate([
            // Core User Info
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:10',
            'role' => 'required|exists:roles,name',
            'designation' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:255|unique:users,account_number,' . $id,
            'ifsc_code' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'status' => 'required|in:Active,Inactive',
            'password' => 'nullable|string|min:8',
            
            // Profile Info
            'employee_number' => 'nullable|string|max:255',
            'post_applied_for' => 'nullable|string|max:255',
            'client_id' => 'nullable|exists:clients,id',
            'father_husband_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'mother_age' => 'nullable|integer',
            'nominee_name' => 'nullable|string|max:255',
            'nominee_relation' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'blood_group' => 'nullable|string|max:5',
            'marital_status' => 'nullable|string|max:20',
            'education' => 'nullable|string|max:255',
            'total_experience' => 'nullable|string|max:255',
            'aadhar_no' => 'nullable|string|max:255',
            'pan_card_no' => 'nullable|string|max:255',
            'election_card_no' => 'nullable|string|max:255',
            'driving_licence_no' => 'nullable|string|max:255',
            'height' => 'nullable|string|max:20',
            'weight' => 'nullable|string|max:20',
            'pf_uan_no' => 'nullable|string|max:255',
            'permanent_address' => 'nullable|string',
            'present_address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:15',
            'children' => 'nullable|array',
            'experience' => 'nullable|array',
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'designation' => $validated['designation'],
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number'],
            'ifsc_code' => $validated['ifsc_code'],
            'salary' => $validated['salary'],
            'joining_date' => $validated['joining_date'],
            'status' => $validated['status'],
        ];

        if ($request->filled('password')) {
            $userData['password'] = bcrypt($request->password);
        }

        $employee->update($userData);

        // Update or Create the Employee Profile
        $employee->profile()->updateOrCreate(
            ['user_id' => $employee->id],
            [
                'employee_number' => $validated['employee_number'],
                'post_applied_for' => $validated['post_applied_for'],
                'client_id' => $validated['client_id'],
                'father_husband_name' => $validated['father_husband_name'],
                'mother_name' => $validated['mother_name'],
                'mother_age' => $validated['mother_age'],
                'nominee_name' => $validated['nominee_name'],
                'nominee_relation' => $validated['nominee_relation'],
                'dob' => $validated['dob'],
                'blood_group' => $validated['blood_group'],
                'marital_status' => $validated['marital_status'],
                'education' => $validated['education'],
                'total_experience' => $validated['total_experience'],
                'aadhar_no' => $validated['aadhar_no'],
                'pan_card_no' => $validated['pan_card_no'],
                'election_card_no' => $validated['election_card_no'],
                'driving_licence_no' => $validated['driving_licence_no'],
                'height' => $validated['height'],
                'weight' => $validated['weight'],
                'pf_uan_no' => $validated['pf_uan_no'],
                'permanent_address' => $validated['permanent_address'],
                'present_address' => $validated['present_address'],
                'emergency_contact' => $validated['emergency_contact'],
                'children_details' => $validated['children'] ?? [],
                'work_experience' => $validated['experience'] ?? [],
            ]
        );

        return redirect()->route('employees.index')->with('success', 'Employee profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = User::where('role', '!=', User::ROLE_ADMIN)->findOrFail($id);
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
