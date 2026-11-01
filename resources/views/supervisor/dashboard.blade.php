<x-supervisor-layout>
    @php
        $checkingCount = ($counts['submitted'] ?? 0)
            + ($counts['checking'] ?? 0)
            + ($counts['for_compliance'] ?? 0)
            + ($counts['rechecking'] ?? 0);

        $stageCards = [
            [
                'label' => 'Checking',
                'count' => $checkingCount,
                'description' => 'Review and compliance',
            ],
            [
                'label' => 'Verified',
                'count' => $counts['verified'] ?? 0,
                'description' => 'Verification completed',
            ],
            [
                'label' => 'Approved for Endorsement',
                'count' => $counts['approved_for_endorsement'] ?? 0,
                'description' => 'Ready for endorsement',
            ],
            [
                'label' => 'Awaiting for Assistance Release',
                'count' => $counts['pgo_funding'] ?? 0,
                'description' => 'Recorded workflow stage',
            ],
        ];
    @endphp

    <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
        {{-- Page heading --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-800">
                    Supervisor Workspace
                </p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    Office Dashboard
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Current application stages and assigned case workload.
                </p>
            </div>

            <a
                href="{{ route('supervisor.reports') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 19V5M4 19h16M8 16v-4M12 16V8M16 16v-7" />
                </svg>
                View Office Reports
            </a>
        </div>

        {{-- Current stage cards --}}
        <section class="mt-6">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="text-sm font-bold text-slate-800">Current Application Overview</h2>
                <span class="text-xs text-slate-500">All workflow stages</span>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">All Applications</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        {{ number_format($totalApplications ?? 0) }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Office-wide total</p>
                </div>

                @foreach($stageCards as $card)
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-sm font-medium leading-5 text-slate-500">
                            {{ $card['label'] }}
                        </p>
                        <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                            {{ number_format($card['count']) }}
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $card['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Personnel workload --}}
        <section class="mt-7 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-1 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-bold text-slate-900">Personnel Workload</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Cases currently assigned to active personnel accounts.
                    </p>
                </div>
                <span class="text-xs text-slate-500">
                    {{ ($workload ?? collect())->count() }} active accounts
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Personnel</th>
                            <th class="px-5 py-3 font-semibold">Role</th>
                            <th class="px-5 py-3 text-right font-semibold">Active Cases</th>
                            <th class="px-5 py-3 font-semibold">Workload</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse(($workload ?? collect()) as $worker)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">
                                    {{ $worker->name }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium capitalize text-slate-700">
                                        {{ $worker->role }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold tabular-nums text-slate-900">
                                    {{ number_format($worker->active_cases_count ?? 0) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-10 text-center text-sm text-slate-500">
                                    No active personnel accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Recent submissions --}}
        <section class="mt-7 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-bold text-slate-900">Recent Applications</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Latest submissions for office-wide monitoring.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Reference No.</th>
                            <th class="px-5 py-3 font-semibold">Beneficiary</th>
                            <th class="px-5 py-3 font-semibold">Assigned Social Worker</th>
                            <th class="px-5 py-3 font-semibold">Current Stage</th>
                            <th class="px-5 py-3 font-semibold">Submitted</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse(($recentApplications ?? collect()) as $app)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-red-800">
                                    {{ $app->reference_number }}
                                </td>
                                <td class="px-5 py-3.5 font-medium text-slate-800">
                                    {{ $app->client?->full_name ?? 'Beneficiary unavailable' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    {{ $app->assignedSocialWorker?->name ?? 'Unassigned' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                        {{ $app->personnelStatus() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                    {{ $app->submitted_at?->format('M d, Y') ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                    No applications found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 bg-slate-50 px-5 py-3">
                <p class="text-xs leading-5 text-slate-500">
                    This dashboard is for monitoring only. Application review and case updates remain in the authorized personnel workspace.
                </p>
            </div>
        </section>
    </div>
</x-supervisor-layout>