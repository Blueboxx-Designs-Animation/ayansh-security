<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Client;
use App\Models\EmployeeDeployment;
use App\Models\Task;
use App\Models\Incident;
use App\Models\DailyReport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SupervisorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        // 1. Top Summary Cards
        $assignedSiteIds = EmployeeDeployment::where('supervisor_id', $user->id)
            ->where('status', 'Active')
            ->pluck('client_id')
            ->unique();
        
        $totalSites = $assignedSiteIds->count();
        
        $guardsUnderSupervision = User::whereIn('id', function($query) use ($user) {
            $query->select('user_id')
                ->from('employee_deployments')
                ->where('supervisor_id', $user->id)
                ->where('status', 'Active');
        })->get();

        $totalGuards = $guardsUnderSupervision->count();

        // 3. Site Management
        $sites = Client::whereIn('id', $assignedSiteIds)->with(['deployments' => function($q) {
            $q->where('status', 'Active');
        }])->get();

        // 5. Tasks
        $tasks = Task::where('supervisor_id', $user->id)
            ->where('due_date', $today)
            ->with('assignedGuard', 'site')
            ->get();

        // 6. Incidents
        $incidents = Incident::whereIn('client_id', $assignedSiteIds)
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', [
            'role' => 'Supervisor',
            'totalSites' => $totalSites,
            'totalGuards' => $totalGuards,
            'sites' => $sites,
            'guards' => $guardsUnderSupervision,
            'tasks' => $tasks,
            'incidents' => $incidents,
            'today' => $today
        ]);
    }

    public function storeTask(Request $request)
    {
        $request->validate([
            'guard_id' => 'required|exists:users,id',
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'due_date' => 'required|date',
        ]);

        Task::create([
            'supervisor_id' => Auth::id(),
            'guard_id' => $request->guard_id,
            'client_id' => $request->client_id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return back()->with('success', 'Task assigned successfully!');
    }

    public function storeIncident(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'description' => 'required|string',
        ]);

        Incident::create([
            'user_id' => Auth::id(),
            'client_id' => $request->client_id,
            'title' => $request->title,
            'type' => $request->type,
            'priority' => $request->priority ?? 'Medium',
            'description' => $request->description,
        ]);

        return back()->with('success', 'Incident reported successfully!');
    }

    public function submitDailyReport(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        DailyReport::create([
            'supervisor_id' => Auth::id(),
            'date' => $request->date,
            'site_activity' => $request->site_activity,
            'issues_remarks' => $request->issues_remarks,
        ]);

        return back()->with('success', 'Daily report submitted successfully!');
    }
}
