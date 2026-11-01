<x-applicant-pwa-layout>
<div class="mx-auto max-w-5xl px-4 py-8">
    <div>
        <p class="text-xs font-bold uppercase tracking-[.18em] text-[#9f1d20]">Applicant Portal</p>
        <h1 class="mt-1 text-2xl font-bold">Application Status</h1>
        <p class="mt-2 text-sm text-slate-500">Track the current stage and previous updates for applications managed by your account.</p>
    </div>

    <div class="mt-6 space-y-5">
        @forelse($applications as $application)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-col justify-between gap-4 sm:flex-row">
                    <div>
                        <p class="font-bold">{{ $application->reference_number }}</p>
                        <p class="text-sm text-slate-500">{{ $application->client->full_name }}</p>
                    </div>
                    <span class="h-fit rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-[#9f1d20]">{{ $application->applicantStatus() }}</span>
                </div>

                @if($application->status === 'for_compliance')
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-bold text-amber-800">Action required</p>
                        <p class="mt-1 text-xs text-amber-700">PSWDO requested additional or corrected documents.</p>
                        <a href="{{ route('applicant.application.compliance', $application) }}" class="mt-3 inline-block rounded-lg bg-[#9f1d20] px-4 py-2 text-xs font-bold text-white">Submit Compliance</a>
                    </div>
                @endif

                @if($application->status === 'pgo_funding')
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4"><p class="font-bold text-amber-900">Please wait for the PGO to call.</p>
                    @if($application->assistance_received_at)<p class="mt-1 text-sm text-amber-800">Receipt confirmed {{ $application->assistance_received_at->format('M d, Y h:i A') }}. Next eligibility date: {{ $application->nextReapplicationDate()?->format('M d, Y') }}.</p>
                    @else<p class="mt-1 text-sm text-amber-800">Received Assistance? Click to confirm once you have actually received it.</p><form method="POST" action="{{ route('applicant.application.confirm-assistance', $application) }}" class="mt-3">@csrf<button class="rounded-lg bg-[#9f1d20] px-4 py-2 text-xs font-bold text-white" onclick="return confirm('Confirm that assistance has actually been received?')">Received Assistance? Click to confirm</button></form>@endif</div>
                @endif
                <p class="mt-4 text-sm text-slate-500">Submitted {{ $application->submitted_at?->format('M d, Y h:i A') }}</p>

                <div class="mt-5 border-t pt-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-400">Status History</p>
                    <div class="mt-3 space-y-3">
                        @foreach($application->statusHistories->sortBy('created_at') as $history)
                            <div class="border-l-2 border-red-200 pl-3">
                                <p class="text-sm font-semibold">
                                    @php
                                        $labels = [
                                            'submitted' => 'Application Submitted',
                                            'checking' => 'Under Review',
                                            'for_compliance' => 'Action Required',
                                            'rechecking' => 'Under Review — Compliance Submitted',
                                            'verified' => 'Application Verified',
                                            'approved_for_endorsement' => 'Approved and Endorsed to PGO',
                                            'pgo_funding' => 'Awaiting for Assistance Release',
                                            'expired' => 'Application Expired',
                                            'expired' => 'Application Expired',
                                        ];
                                    @endphp
                                    {{ $labels[$history->to_status] ?? $history->to_status }}
                                </p>
                                <p class="text-xs text-slate-500">{{ $history->created_at->format('M d, Y h:i A') }}</p>
                                @if($history->remarks)<p class="mt-1 text-xs text-slate-600">{{ $history->remarks }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @empty
            <p class="text-slate-500">No applications found.</p>
        @endforelse
    </div>
</div>
</x-applicant-pwa-layout>
