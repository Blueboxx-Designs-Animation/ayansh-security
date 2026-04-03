<?php

namespace App\Http\Controllers;

use App\Models\Deduction;
use App\Models\User;
use Illuminate\Http\Request;

class DeductionController extends Controller
{
    public function index(Request $request)
    {
        $query = Deduction::with('user')->latest();

        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        $deductions = $query->get();
        return view('deductions.index', compact('deductions'));
    }

    public function create()
    {
        $employees = User::where('role', '!=', User::ROLE_CLIENT)
            ->with(['profile', 'deployments' => function($query) {
                $query->where('status', 'Active')->with('client');
            }])
            ->get()
            ->map(function($user) {
                $activeDeployment = $user->deployments->first();
                $user->active_unit = $activeDeployment ? $activeDeployment->client->name : 'N/A';
                $user->father_name = $user->profile->father_husband_name ?? 'N/A';
                return $user;
            });

        return view('deductions.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'father_name' => 'nullable|string|max:255',
            'type' => 'required|array|min:1',
            'uniform_items' => 'nullable|array',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'unit' => 'nullable|string',
            'payment_mode' => 'nullable|string',
            'online_id_type' => 'nullable|string',
            'online_id_value' => 'nullable|string',
        ]);

        // If 'Advance' is in types, create as a separate record to avoid grouping complications
        if (in_array('Advance', $request->type)) {
            Deduction::create([
                'user_id' => $request->user_id,
                'father_name' => $request->father_name,
                'type' => ['Advance'],
                'amount' => $request->amount,
                'date' => $request->date,
                'description' => $request->description,
                'unit' => $request->unit,
                'payment_mode' => $request->payment_mode,
                'online_id_type' => $request->online_id_type,
                'online_id_value' => $request->online_id_value,
            ]);

            // If other types are selected besides Advance, handle them
            $otherTypes = array_diff($request->type, ['Advance']);
            if (!empty($otherTypes)) {
                Deduction::create([
                    'user_id' => $request->user_id,
                    'father_name' => $request->father_name,
                    'type' => array_values($otherTypes),
                    'uniform_items' => in_array('Uniform', $otherTypes) ? $request->uniform_items : null,
                    'amount' => 0, 
                    'date' => $request->date,
                    'description' => $request->description,
                ]);
            }
        } else {
            Deduction::create([
                'user_id' => $request->user_id,
                'father_name' => $request->father_name,
                'type' => $request->type,
                'uniform_items' => in_array('Uniform', $request->type) ? $request->uniform_items : null,
                'amount' => $request->amount,
                'date' => $request->date,
                'description' => $request->description,
            ]);
        }
        
        $message = 'Deduction recorded successfully.';

        return redirect()->route('deductions.index')->with('success', $message);
    }

    public function edit(Deduction $deduction)
    {
        $employees = User::where('role', '!=', User::ROLE_CLIENT)->get();
        return view('deductions.edit', compact('deduction', 'employees'));
    }

    public function update(Request $request, Deduction $deduction)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'father_name' => 'nullable|string|max:255',
            'type' => 'required|array',
            'type.*' => 'string',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'description' => 'nullable|string|max:500',
        ]);

        $validated['type'] = implode(',', $validated['type']);
        $deduction->update($validated);

        return redirect()->route('deductions.index')->with('success', 'Deduction updated successfully.');
    }

    public function destroy(Deduction $deduction)
    {
        $deduction->delete();
        return redirect()->route('deductions.index')->with('success', 'Deduction deleted successfully.');
    }
}
