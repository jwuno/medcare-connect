<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SupervisorDashboardController extends Controller
{
    public function index(): View
    {
        abort_unless(
            in_array(strtolower(trim((string) Auth::guard('personnel')->user()?->role)), ['supervisor'], true),
            403
        );

        $counts = collect(Application::STATUSES)
            ->mapWithKeys(fn ($status) => [
                $status => Application::where('status', $status)->count(),
            ]);

        $totalApplications = Application::count();

        $workload = User::whereIn('role', ['personnel', 'supervisor'])
            ->where('is_active', true)
            ->withCount([
                'assignedApplications as active_cases_count' => fn ($query) =>
                    $query->whereNotIn('status', ['pgo_funding', 'expired', 'rejected', 'withdrawn', 'cancelled']),
            ])
            ->orderByDesc('active_cases_count')
            ->orderBy('name')
            ->get();

        $recentApplications = Application::with([
            'client',
            'assignedSocialWorker',
        ])
            ->latest('submitted_at')
            ->take(8)
            ->get();

        return view('supervisor.dashboard', compact(
            'counts',
            'totalApplications',
            'workload',
            'recentApplications'
        ));
    }
}