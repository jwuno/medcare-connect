<x-applicant-pwa-layout>
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div><p class="text-xs font-bold uppercase tracking-[.18em] text-[#9f1d20]">Applicant Portal</p><h1 class="mt-1 text-2xl font-bold text-slate-900">Welcome, {{ auth('applicant')->user()->name }}</h1><p class="mt-2 text-sm text-slate-500">Manage applications for yourself or other beneficiaries.</p></div>
        <a href="{{ route('applicant.application.create') }}" class="rounded-xl bg-[#9f1d20] px-5 py-3 text-sm font-bold text-white">+ New Application</a>
    </div>

    @if(session('success'))<div class="mt-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>@endif

    <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <x-status-card label="Beneficiaries" :count="$clientSummaries->count()" />
        <x-status-card label="Applications Submitted" :count="$applications->count()" />
        <x-status-card label="Action Required" :count="$applications->where('status', 'for_compliance')->count()" description="Applications needing additional documents" />
    </div>

    <div class="mt-8 grid gap-5 lg:grid-cols-2">
        @forelse($clientSummaries as $summary)
            @php($app=$summary['latest'])
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-semibold uppercase text-slate-400">Beneficiary</p><h2 class="mt-1 text-lg font-bold text-slate-900">{{ $summary['client']->full_name }}</h2><p class="text-xs text-slate-500">{{ $summary['client']->client_code }}</p></div><span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-[#9f1d20]">{{ $app->applicantStatus() }}</span></div>
                <div class="mt-5 grid grid-cols-2 gap-4 text-sm"><div><p class="text-slate-400">Latest Reference</p><p class="font-semibold">{{ $app->reference_number }}</p></div><div><p class="text-slate-400">Submitted</p><p class="font-semibold">{{ $app->submitted_at?->format('M d, Y') }}</p></div></div>
                @if(in_array($app->status, ['submitted', 'for_compliance'], true))
                    @php($applicationDeadline = $app->status === 'for_compliance' ? $app->compliance_requested_at?->copy()->addDays(7) : $app->submitted_at?->copy()->addDays(7))
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4"><p class="text-sm font-bold text-amber-900">Application validity deadline</p><p class="mt-1 text-xs text-amber-800">{{ $app->status === 'for_compliance' ? 'Submit the requested documents by' : 'Your application must enter review by' }} {{ $applicationDeadline?->format('M d, Y h:i A') ?? 'seven days from the applicable date' }}. The application may be marked Expired if the required action is not completed.</p></div>
                @endif
                @if($app->status === 'pgo_funding')
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-bold text-amber-900">Please wait for the PGO to call.</p>
                        @if($app->assistance_received_at)
                            <p class="mt-1 text-xs text-amber-800">Receipt confirmed on {{ $app->assistance_received_at->format('M d, Y h:i A') }}. Your next eligibility date is {{ $app->nextReapplicationDate()?->format('M d, Y') }}.</p>
                        @else
                            <p class="mt-1 text-xs text-amber-800">Received Assistance? Click to confirm once you have actually received it. This confirmation starts your three-month reapplication eligibility period.</p>
                            <form method="POST" action="{{ route('applicant.application.confirm-assistance', $app) }}" class="mt-3">@csrf<button class="rounded-lg bg-[#9f1d20] px-4 py-2 text-xs font-bold text-white" onclick="return confirm('Confirm that the beneficiary has actually received the assistance?')">Received Assistance? Click to confirm</button></form>
                        @endif
                    </div>
                @endif
                @if($app->status === 'for_compliance')
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-bold text-amber-800">Action required</p>
                        <p class="mt-1 text-xs text-amber-700">PSWDO requested compliance on this application.</p>
                        <a href="{{ route('applicant.application.compliance', $app) }}" class="mt-3 inline-block rounded-lg bg-[#9f1d20] px-4 py-2 text-xs font-bold text-white">Submit Compliance</a>
                    </div>
                @endif
                <div class="mt-5 border-t pt-4 text-sm"><p class="font-semibold text-slate-700">Next Reapplication</p><p class="mt-1 text-slate-500">{{ $summary['nextDate']?->format('M d, Y') ?? 'Eligibility date will be calculated after assistance receipt is confirmed.' }}</p>@if($summary['eligible'])<a href="{{ route('applicant.application.reapply', ['client'=>$summary['client']->id]) }}" class="mt-3 inline-block font-bold text-[#9f1d20]">Reapply for this beneficiary →</a>@endif</div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center lg:col-span-2"><h2 class="font-bold text-slate-900">No applications yet</h2><p class="mt-2 text-sm text-slate-500">Start an application for yourself or another person.</p><a href="{{ route('applicant.application.create') }}" class="mt-5 inline-block rounded-xl bg-[#9f1d20] px-5 py-3 text-sm font-bold text-white">Create Application</a></div>
        @endforelse
    </div>

    @if($applications->count())
        <section class="mt-8 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col justify-between gap-2 border-b p-5 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Application History</h2>
                    <p class="mt-1 text-sm text-slate-500">Review each application individually. Details stay hidden until selected.</p>
                </div>
                <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $applications->count() }} {{ \Illuminate\Support\Str::plural('record', $applications->count()) }}</span>
            </div>
            <div class="divide-y">
                @foreach($applications->sortByDesc('created_at') as $historyApp)
                    <details class="group px-5 py-4 sm:px-6">
                        <summary class="flex cursor-pointer list-none flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="break-words font-semibold text-slate-900">{{ $historyApp->reference_number }} <span class="font-normal text-slate-500">· {{ $historyApp->client->full_name }}</span></p>
                                <p class="mt-1 text-xs text-slate-500">{{ $historyApp->submitted_at?->format('M d, Y h:i A') ?? $historyApp->created_at?->format('M d, Y h:i A') }} · {{ $historyApp->relationship_to_client }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-3">
                                <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-[#9f1d20]">{{ $historyApp->applicantStatus() }}</span>
                                <span class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-[#9f1d20] group-open:hidden">Review</span>
                                <span class="hidden rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 group-open:inline-block">Close</span>
                            </div>
                        </summary>
                        <div class="mt-4 rounded-xl bg-slate-50 p-4">
                            <div class="grid gap-3 text-sm sm:grid-cols-2">
                                <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Beneficiary</p><p class="mt-1 font-semibold text-slate-800">{{ $historyApp->client->full_name }}</p></div>
                                <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Submitted</p><p class="mt-1 font-semibold text-slate-800">{{ $historyApp->submitted_at?->format('M d, Y h:i A') ?? 'Not recorded' }}</p></div>
                            </div>
                            <div class="mt-4 border-t border-slate-200 pt-3">
                                <h3 class="text-sm font-bold text-slate-800">Status History</h3>
                                <div class="mt-2 space-y-3">
                                    @forelse($historyApp->statusHistories->sortBy('created_at') as $event)
                                        <div class="border-l-2 border-red-200 pl-3">
                                            <p class="text-sm font-semibold text-slate-800">{{ $event->to_status === 'pgo_funding' ? 'Awaiting for Assistance Release' : ($event->to_status === 'expired' ? 'Application Expired' : ($event->to_status ? \Illuminate\Support\Str::of($event->to_status)->replace('_', ' ')->title() : 'Application activity')) }}</p>
                                            <p class="text-xs text-slate-500">{{ $event->created_at?->format('M d, Y h:i A') }} · {{ $event->user?->name ?? 'PSWDO/System' }}</p>
                                            @if($event->remarks)<p class="mt-1 text-sm text-slate-600">{{ $event->remarks }}</p>@endif
                                        </div>
                                    @empty
                                        <p class="text-sm text-slate-500">No status history has been recorded yet.</p>
                                    @endforelse
                                </div>
                            </div>
                            @if($historyApp->documents->isNotEmpty())
                                <div class="mt-4 border-t border-slate-200 pt-3">
                                    <h3 class="text-sm font-bold text-slate-800">Documents</h3>
                                    <div class="mt-2 space-y-2">
                                        @foreach($historyApp->documents as $doc)
                                            <div class="rounded-lg border border-slate-200 bg-white p-3">
                                                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                                    <div><p class="text-sm font-semibold text-slate-800">{{ $doc->document_type }}</p><p class="text-xs text-slate-500">{{ \Illuminate\Support\Str::of($doc->status)->replace('_', ' ')->title() }}</p></div>
                                                    @if(!str_starts_with((string) $doc->file_path, 'walk-in-hard-copy/') && !in_array($historyApp->status, ['approved_for_endorsement', 'pgo_funding'], true))
                                                        <details class="w-full sm:max-w-xl">
                                                            <summary class="w-fit cursor-pointer rounded-lg border px-3 py-2 text-xs font-bold text-[#9f1d20]">Preview document</summary>
                                                            <div class="mt-3 rounded-lg border bg-slate-50 p-3">
                                                                @php($historyDocMime = \Illuminate\Support\Facades\Storage::disk('private_documents')->mimeType($doc->file_path) ?? '')
                                                                @if(str_starts_with($historyDocMime, 'image/'))
                                                                    <a href="{{ route('documents.preview', $doc) }}" target="_blank" rel="noopener" title="Open full-size preview"><img src="{{ route('documents.preview', $doc) }}" alt="{{ $doc->document_type }} preview" loading="lazy" class="mx-auto max-h-96 w-auto max-w-full rounded-lg border bg-white object-contain"></a>
                                                                @elseif($historyDocMime === 'application/pdf')
                                                                    <iframe src="{{ route('documents.preview', $doc) }}" title="{{ $doc->document_type }} preview" class="h-96 w-full rounded-lg border bg-white"></iframe>
                                                                @else
                                                                    <p class="text-xs text-slate-600">This file type cannot be previewed in the page.</p><a href="{{ route('documents.preview', $doc) }}" target="_blank" rel="noopener" class="mt-2 inline-block text-xs font-bold text-[#9f1d20] underline">Open file</a>
                                                                @endif
                                                                <a href="{{ route('documents.download', $doc) }}" class="mt-3 inline-block rounded-lg border bg-white px-3 py-2 text-xs font-bold text-slate-700">Download file</a>
                                                            </div>
                                                        </details>
                                                    @elseif(str_starts_with((string) $doc->file_path, 'walk-in-hard-copy/'))
                                                        <span class="text-xs text-slate-500">Physical copy received</span>
                                                    @else
                                                        <span class="text-xs text-slate-500">Document access locked</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </details>
                @endforeach
            </div>
        </section>
    @endif
</div>
</x-applicant-pwa-layout>
