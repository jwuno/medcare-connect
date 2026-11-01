
<x-supervisor-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-red-800">
                    PSWDO Supervisor
                </p>

                <h1 class="mt-1 text-2xl font-bold text-slate-900">
                    Office Reports
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Office-wide application progress, workflow distribution, and personnel workload.
                </p>
            </div>

            <a
                href="{{ route('supervisor.reports.export', request()->query()) }}"
                class="inline-flex items-center justify-center rounded-lg bg-red-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-900"
            >
                Export Office Report (CSV)
            </a>
        </div>

        {{-- DATE FILTER --}}
        <form
            method="GET"
            action="{{ route('supervisor.reports') }}"
            class="mt-6 grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 sm:grid-cols-2 xl:grid-cols-5"
        >
            <div>
                <label for="range" class="text-xs font-bold text-slate-700">
                    Reporting period
                </label>

                <select
                    id="range"
                    name="range"
                    class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-red-700 focus:ring-red-700"
                >
                    <option value="today" @selected($preset === 'today')>
                        Today
                    </option>

                    <option value="7_days" @selected($preset === '7_days')>
                        Last 7 days
                    </option>

                    <option value="30_days" @selected($preset === '30_days')>
                        Last 30 days
                    </option>

                    <option value="3_months" @selected($preset === '3_months')>
                        Last 3 months
                    </option>

                    <option value="1_year" @selected($preset === '1_year')>
                        Last year
                    </option>

                    <option value="custom" @selected($preset === 'custom')>
                        Custom range
                    </option>
                </select>
            </div>

            <div>
                <label for="start_date" class="text-xs font-bold text-slate-700">
                    Start date
                </label>

                <input
                    id="start_date"
                    type="date"
                    name="start_date"
                    value="{{ request('start_date', $start->toDateString()) }}"
                    max="{{ now()->toDateString() }}"
                    class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-red-700 focus:ring-red-700"
                >
            </div>

            <div>
                <label for="end_date" class="text-xs font-bold text-slate-700">
                    End date
                </label>

                <input
                    id="end_date"
                    type="date"
                    name="end_date"
                    value="{{ request('end_date', $end->toDateString()) }}"
                    max="{{ now()->toDateString() }}"
                    class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-red-700 focus:ring-red-700"
                >
            </div>

            <div>
                <label for="grouping" class="text-xs font-bold text-slate-700">Chart grouping</label>
                <select id="grouping" name="grouping" class="mt-1 w-full rounded-lg border-slate-300 text-sm focus:border-red-700 focus:ring-red-700">
                    <option value="daily" @selected(($grouping ?? 'daily') === 'daily')>Daily</option>
                    <option value="weekly" @selected(($grouping ?? 'daily') === 'weekly')>Weekly</option>
                    <option value="monthly" @selected(($grouping ?? 'daily') === 'monthly')>Monthly</option>
                </select>
            </div>

            <div class="flex items-end">
                <button
                    type="submit"
                    class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-800"
                >
                    Apply Filters
                </button>
            </div>
        </form>

        <p class="mt-3 text-xs text-slate-500">
            Selected period:
            <span class="font-semibold">
                {{ $start->format('M d, Y') }} – {{ $end->format('M d, Y') }}
            </span>
        </p>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><h2 class="text-lg font-bold text-slate-900">Applications Submitted Over Time</h2><p class="mt-1 text-sm text-slate-500">{{ ucfirst($grouping ?? 'daily') }} totals for the selected reporting period.</p></div>
                <span class="text-sm font-semibold text-slate-600">{{ number_format($submittedInRange) }} submissions</span>
            </div>
            @php($chartMax = max(1, collect($chartData ?? [])->max('count') ?? 0))
            <div class="mt-6 flex h-56 items-end gap-2 overflow-x-auto border-b border-l border-slate-200 px-3 pb-0 pt-3">
                @forelse(($chartData ?? []) as $point)
                    <div class="flex h-full min-w-[34px] flex-1 flex-col items-center justify-end gap-2" title="{{ $point['label'] }}: {{ $point['count'] }} applications">
                        <span class="text-[11px] font-semibold text-slate-600">{{ $point['count'] }}</span>
                        <div class="w-full max-w-12 rounded-t bg-red-800" style="height: {{ $point['count'] > 0 ? max(3, ($point['count'] / $chartMax) * 76) : 1 }}%;"></div>
                        <span class="w-full truncate text-center text-[10px] text-slate-500">{{ $point['label'] }}</span>
                    </div>
                @empty
                    <p class="m-auto text-sm text-slate-500">No applications were submitted in this period.</p>
                @endforelse
            </div>
        </section>

        {{-- OFFICE-WIDE SUMMARY --}}
        <section class="mt-6">
            <h2 class="text-lg font-bold text-slate-900">
                Office Overview
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Current application totals and activity within the selected period.
            </p>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Total Applications
                    </p>

                    <p class="mt-3 text-3xl font-extrabold text-slate-900">
                        {{ number_format($totalApplications ?? 0) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Across all workflow stages
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Active Cases
                    </p>

                    <p class="mt-3 text-3xl font-extrabold text-slate-900">
                        {{ number_format($activeCases ?? 0) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Excluding Awaiting for Assistance Release
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        Submitted in Period
                    </p>

                    <p class="mt-3 text-3xl font-extrabold text-slate-900">
                        {{ number_format($submittedInRange ?? 0) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Based on submission date
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">
                        At Awaiting for Assistance Release
                    </p>

                    <p class="mt-3 text-3xl font-extrabold text-slate-900">
                        {{ number_format($completedAtPgoFunding ?? 0) }}
                    </p>

                    <p class="mt-2 text-xs text-slate-500">
                        Current cases at the recorded Awaiting for Assistance Release stage
                    </p>
                </div>

            </div>
        </section>

        {{-- WORKFLOW DISTRIBUTION --}}
        <section class="mt-8">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Application Workflow Distribution
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Current number of applications at each stage.
                </p>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach(($stageCounts ?? collect()) as $stage => $count)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-semibold text-slate-600">
                                {{ $stageLabels[$stage] ?? str_replace('_', ' ', ucfirst($stage)) }}
                            </p>

                        </div>

                        <p class="mt-3 text-3xl font-extrabold text-slate-900">
                            {{ number_format($count ?? 0) }}
                        </p>

                    </div>
                @endforeach
            </div>
        </section>

        {{-- PERSONNEL WORKLOAD --}}
        <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-5">
                <h2 class="text-lg font-bold text-slate-900">
                    Personnel Workload
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Assigned application counts for active personnel accounts.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-bold">Personnel</th>
                            <th class="px-5 py-4 font-bold">Role</th>
                            <th class="px-5 py-4 font-bold">Active Cases</th>
                            <th class="px-5 py-4 font-bold">Total Assigned</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse(($workload ?? collect()) as $worker)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-900">
                                    {{ $worker->name }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium capitalize text-slate-700">
                                        {{ $worker->role }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 font-bold text-slate-900">
                                    {{ $worker->active_cases_count ?? 0 }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $worker->total_assigned_count ?? 0 }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-slate-500">
                                    No active personnel accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- PERIOD ACTIVITY --}}
        <section class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Moved to Verified
                </p>

                <p class="mt-3 text-3xl font-extrabold text-slate-900">
                    {{ number_format($verifiedInRange ?? 0) }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    Status transitions during the selected period
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Reached Approved for Endorsement
                </p>

                <p class="mt-3 text-3xl font-extrabold text-slate-900">
                    {{ number_format($endorsedInRange ?? 0) }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    Status transitions during the selected period
                </p>
            </div>
        </section>

        <section class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach([
                ['Applications Processed', $applicationsProcessedInRange ?? 0, 'Distinct applications that reached Verified, Approved for Endorsement, or Awaiting for Assistance Release in the selected period.'],
                ['Reached Awaiting for Assistance Release', $pgoFundingInRange ?? 0, 'Recorded transitions to Awaiting for Assistance Release during the selected period.'],
                ['Compliance Events', $complianceRequestsInRange ?? 0, 'Recorded transitions to For Compliance during the selected period.'],
                ['Additional Documents Requested', $additionalDocumentsRequestedInRange ?? 0, 'Specific additional-document requests created during the selected period.'],
            ] as [$metricLabel, $metricCount, $metricDescription])
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-slate-500">{{ $metricLabel }}</p><p class="mt-3 text-3xl font-extrabold text-slate-900">{{ number_format($metricCount) }}</p><p class="mt-2 text-xs text-slate-500">{{ $metricDescription }}</p></div>
            @endforeach
        </section>

        <p class="mt-6 text-xs leading-5 text-slate-500">
            Report note: workflow totals represent current application stages.
            Date-filtered activity is based on recorded submission dates and status history.
            Awaiting for Assistance Release is a recorded workflow stage and does not indicate that this system processes PGO payments.
        </p>

    </div>
</x-supervisor-layout>
