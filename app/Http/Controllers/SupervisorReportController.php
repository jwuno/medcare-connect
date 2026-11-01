<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use App\Models\AdditionalDocumentRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupervisorReportController extends Controller
{
    private function authorizeSupervisor(): void
    {
        abort_unless(
            in_array(
                strtolower(trim((string) Auth::guard('personnel')->user()?->role)),
                ['supervisor'],
                true
            ),
            403
        );
    }

    private function getDateRange(Request $request): array
    {
        $request->validate([
            'range' => [
                'nullable',
                'in:today,7_days,30_days,3_months,1_year,custom',
            ],
            'grouping' => ['nullable', 'in:daily,weekly,monthly'],
            'start_date' => ['nullable', 'date', 'before_or_equal:today'],
            'end_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
                'after_or_equal:start_date',
            ],
        ]);

        $preset = $request->input('range', '30_days');
        $grouping = $request->input('grouping', 'daily');

        $start = match ($preset) {
            'today' => now()->startOfDay(),
            '7_days' => now()->subDays(6)->startOfDay(),
            '3_months' => now()->subMonths(3)->startOfDay(),
            '1_year' => now()->subYear()->startOfDay(),
            'custom' => Carbon::parse(
                $request->input(
                    'start_date',
                    now()->subDays(29)->toDateString()
                )
            )->startOfDay(),
            default => now()->subDays(29)->startOfDay(),
        };

        $end = now()->endOfDay();

        if ($preset === 'custom') {
            $end = Carbon::parse(
                $request->input('end_date', now()->toDateString())
            )->endOfDay();
        }

        if ($start->gt($end)) {
            abort(422, 'Start date cannot be after the end date.');
        }

        return [$start, $end, $preset, $grouping];
    }

    public function index(Request $request): View
    {
        $this->authorizeSupervisor();

        [$start, $end, $preset, $grouping] = $this->getDateRange($request);

        /*
         * Current office-wide application counts.
         * These counts represent current stages, not only applications
         * submitted within the selected reporting period.
         */
        $stageCounts = collect(Application::STATUSES)
            ->mapWithKeys(fn ($status) => [
                $status => Application::where('status', $status)->count(),
            ]);

        $totalApplications = Application::count();

        $activeCases = Application::whereNotIn(
            'status',
            ['pgo_funding']
        )->count();

        $completedAtPgoFunding = Application::where(
            'status',
            'pgo_funding'
        )->count();

        /*
         * Applications submitted within the selected date range.
         */
        $submittedInRange = Application::whereBetween(
            'submitted_at',
            [$start, $end]
        )->count();

        /*
         * Status transitions during the selected date range.
         */
        $verifiedInRange = ApplicationStatusHistory::where(
            'to_status',
            'verified'
        )
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $endorsedInRange = ApplicationStatusHistory::where(
            'to_status',
            'approved_for_endorsement'
        )
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $pgoFundingInRange = ApplicationStatusHistory::where('to_status', 'pgo_funding')
            ->whereBetween('created_at', [$start, $end])->count();
        $complianceRequestsInRange = ApplicationStatusHistory::where('to_status', 'for_compliance')
            ->whereBetween('created_at', [$start, $end])->count();
        $additionalDocumentsRequestedInRange = AdditionalDocumentRequest::whereBetween('requested_at', [$start, $end])->count();
        $applicationsProcessedInRange = ApplicationStatusHistory::whereIn('to_status', ['verified', 'approved_for_endorsement', 'pgo_funding'])
            ->whereBetween('created_at', [$start, $end])->distinct('application_id')->count('application_id');

        /*
         * Active case workload by active personnel.
         */
        $workload = User::whereIn(
            'role',
            ['personnel', 'supervisor']
        )
            ->where('is_active', true)
            ->withCount([
                'assignedApplications as active_cases_count' => function ($query) {
                    $query->whereNotIn('status', ['pgo_funding', 'expired', 'rejected', 'withdrawn', 'cancelled']);
                },
                'assignedApplications as total_assigned_count',
            ])
            ->orderByDesc('active_cases_count')
            ->orderBy('name')
            ->get();

        /*
         * Applications by current workflow stage.
         */
        $stageLabels = [
            'submitted' => 'Submitted',
            'checking' => 'Checking',
            'for_compliance' => 'For Compliance',
            'rechecking' => 'Rechecking',
            'verified' => 'Verified',
            'approved_for_endorsement' => 'Approved for Endorsement to PGO',
            'pgo_funding' => 'Awaiting for Assistance Release',
            'rejected' => 'Rejected',
            'withdrawn' => 'Withdrawn',
            'cancelled' => 'Cancelled',
        ];

        // Build a period-aware submission chart and include zero-count periods.
        $submissions = Application::whereBetween('submitted_at', [$start, $end])
            ->whereNotNull('submitted_at')->get(['submitted_at']);
        $chartBuckets = [];
        $cursor = $start->copy();
        if ($grouping === 'weekly') $cursor->startOfWeek();
        if ($grouping === 'monthly') $cursor->startOfMonth();
        $last = $end->copy();
        while ($cursor->lte($last)) {
            $key = match ($grouping) {
                'weekly' => $cursor->copy()->startOfWeek()->toDateString(),
                'monthly' => $cursor->format('Y-m'),
                default => $cursor->toDateString(),
            };
            $label = match ($grouping) {
                'weekly' => $cursor->copy()->startOfWeek()->format('M d'),
                'monthly' => $cursor->format('M Y'),
                default => $cursor->format('M d'),
            };
            $chartBuckets[$key] = ['label' => $label, 'count' => 0];
            if ($grouping === 'weekly') $cursor->addWeek()->startOfWeek();
            elseif ($grouping === 'monthly') $cursor->addMonth()->startOfMonth();
            else $cursor->addDay();
        }
        foreach ($submissions as $submission) {
            $date = Carbon::parse($submission->submitted_at);
            $key = match ($grouping) {
                'weekly' => $date->copy()->startOfWeek()->toDateString(),
                'monthly' => $date->format('Y-m'),
                default => $date->toDateString(),
            };
            if (isset($chartBuckets[$key])) $chartBuckets[$key]['count']++;
        }
        $chartData = array_values($chartBuckets);

        return view('supervisor.reports.index', compact(
            'start',
            'end',
            'preset',
            'grouping',
            'chartData',
            'stageCounts',
            'stageLabels',
            'totalApplications',
            'activeCases',
            'completedAtPgoFunding',
            'submittedInRange',
            'verifiedInRange',
            'endorsedInRange',
            'pgoFundingInRange',
            'complianceRequestsInRange',
            'additionalDocumentsRequestedInRange',
            'applicationsProcessedInRange',
            'workload',
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorizeSupervisor();

        [$start, $end, $preset, $grouping] = $this->getDateRange($request);

        $filename = 'pswdo-office-report-'
            . $start->format('Ymd')
            . '-'
            . $end->format('Ymd')
            . '.csv';

        $stageLabels = [
            'submitted' => 'Submitted',
            'checking' => 'Checking',
            'for_compliance' => 'For Compliance',
            'rechecking' => 'Rechecking',
            'verified' => 'Verified',
            'approved_for_endorsement' => 'Approved for Endorsement to PGO',
            'pgo_funding' => 'Awaiting for Assistance Release',
            'rejected' => 'Rejected',
            'withdrawn' => 'Withdrawn',
            'cancelled' => 'Cancelled',
        ];

        return response()->streamDownload(
            function () use ($start, $end, $stageLabels, $grouping) {
                $out = fopen('php://output', 'w');

                fputcsv($out, ['PSWDO Office-Wide Report']);
                fputcsv($out, [
                    'Reporting period',
                    $start->toDateString(),
                    'to',
                    $end->toDateString(),
                ]);

                fputcsv($out, []);
                fputcsv($out, ['Office Overview']);
                fputcsv($out, ['Metric', 'Count']);

                fputcsv($out, [
                    'Total applications',
                    Application::count(),
                ]);

                fputcsv($out, [
                    'Active cases excluding Awaiting for Assistance Release',
                    Application::whereNotIn('status', ['pgo_funding', 'expired', 'rejected', 'withdrawn', 'cancelled'])->count(),
                ]);

                fputcsv($out, [
                    'Applications submitted in period',
                    Application::whereBetween(
                        'submitted_at',
                        [$start, $end]
                    )->count(),
                ]);

                fputcsv($out, [
                    'Moved to Verified in period',
                    ApplicationStatusHistory::where(
                        'to_status',
                        'verified'
                    )
                        ->whereBetween('created_at', [$start, $end])
                        ->count(),
                ]);

                fputcsv($out, [
                    'Moved to Approved for Endorsement in period',
                    ApplicationStatusHistory::where(
                        'to_status',
                        'approved_for_endorsement'
                    )
                        ->whereBetween('created_at', [$start, $end])
                        ->count(),
                ]);

                fputcsv($out, ['Reached Awaiting for Assistance Release in period', ApplicationStatusHistory::where('to_status', 'pgo_funding')->whereBetween('created_at', [$start, $end])->count()]);
                fputcsv($out, ['Moved to For Compliance in period', ApplicationStatusHistory::where('to_status', 'for_compliance')->whereBetween('created_at', [$start, $end])->count()]);
                fputcsv($out, ['Additional document requests in period', AdditionalDocumentRequest::whereBetween('requested_at', [$start, $end])->count()]);
                fputcsv($out, ['Distinct applications processed in period', ApplicationStatusHistory::whereIn('to_status', ['verified', 'approved_for_endorsement', 'pgo_funding'])->whereBetween('created_at', [$start, $end])->distinct('application_id')->count('application_id')]);

                fputcsv($out, []);
                fputcsv($out, ['Submission Trend (' . ucfirst($grouping) . ')']);
                fputcsv($out, ['Period', 'Applications Submitted']);
                $trendRows = Application::whereBetween('submitted_at', [$start, $end])->whereNotNull('submitted_at')->get(['submitted_at']);
                $trend = [];
                foreach ($trendRows as $row) {
                    $date = Carbon::parse($row->submitted_at);
                    $key = match ($grouping) {
                        'weekly' => $date->copy()->startOfWeek()->toDateString(),
                        'monthly' => $date->format('Y-m'),
                        default => $date->toDateString(),
                    };
                    $trend[$key] = ($trend[$key] ?? 0) + 1;
                }
                ksort($trend);
                foreach ($trend as $period => $count) fputcsv($out, [$period, $count]);

                fputcsv($out, []);
                fputcsv($out, ['Current Applications by Stage']);
                fputcsv($out, ['Stage', 'Applications']);

                foreach (Application::STATUSES as $status) {
                    fputcsv($out, [
                        $stageLabels[$status] ?? $status,
                        Application::where('status', $status)->count(),
                    ]);
                }

                fputcsv($out, []);
                fputcsv($out, ['Personnel Workload']);
                fputcsv($out, [
                    'Personnel',
                    'Role',
                    'Active Cases',
                    'Total Assigned Applications',
                ]);

                $personnel = User::whereIn(
                    'role',
                    ['personnel', 'supervisor']
                )
                    ->where('is_active', true)
                    ->orderBy('name')
                    ->get();

                foreach ($personnel as $user) {
                    $assigned = Application::where(
                        'assigned_social_worker_id',
                        $user->id
                    );

                    fputcsv($out, [
                        $user->name,
                        $user->role,
                        (clone $assigned)
                            ->whereNotIn('status', ['pgo_funding', 'expired', 'rejected', 'withdrawn', 'cancelled'])
                            ->count(),
                        $assigned->count(),
                    ]);
                }

                fclose($out);
            },
            $filename,
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }
}