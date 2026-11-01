<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\View\View;

class PersonnelDashboardController extends Controller
{
    public function index(): View
    {
        $counts = collect(Application::STATUSES)->mapWithKeys(fn ($status) => [$status => Application::where('status', $status)->count()]);
        $recentApplications = Application::with(['client', 'assignedSocialWorker'])->latest('submitted_at')->take(8)->get();
        $workload = User::where('role', 'personnel')
            ->withCount(['assignedApplications as active_cases_count' => fn ($q) => $q->whereNotIn('status', ['pgo_funding', 'expired', 'rejected', 'withdrawn', 'cancelled'])])
            ->orderByDesc('active_cases_count')->take(5)->get();

        return view('personnel.dashboard', compact('counts', 'recentApplications', 'workload'));
    }
}
