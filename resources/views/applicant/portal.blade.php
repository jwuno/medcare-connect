
<x-applicant-pwa-layout>
    <div class="mx-auto max-w-6xl px-4 py-5 sm:px-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-[#9f1d20]">
                    Applicant Portal
                </p>

                <h1 class="mt-1 text-2xl font-bold text-slate-900">
                    Welcome, {{ auth('applicant')->user()->name }}
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Manage applications for yourself or other beneficiaries.
                </p>
            </div>

            <a href="{{ route('applicant.application.create') }}"
               class="inline-flex w-fit items-center rounded-lg bg-[#9f1d20] px-4 py-2.5 text-sm font-bold text-white">
                + New Application
            </a>
        </div>

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="mt-4 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- SUMMARY CARDS --}}
        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <x-status-card
                label="Beneficiaries"
                :count="$clientSummaries->count()"
            />

            <x-status-card
                label="Applications Submitted"
                :count="$applications->count()"
            />

            <x-status-card
                label="Action Required"
                :count="$applications->where('status', 'for_compliance')->count()"
                description="Applications needing additional documents"
            />
        </div>

        {{-- BENEFICIARY APPLICATION CARDS --}}
        <section class="mt-6">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">
                    Beneficiary Applications
                </h2>

                <span class="text-xs text-slate-500">
                    {{ $clientSummaries->count() }} {{ \Illuminate\Support\Str::plural('beneficiary', $clientSummaries->count()) }}
                </span>
            </div>

            <div class="max-h-[560px] overflow-y-auto overscroll-contain rounded-xl pr-1">
                <div class="grid items-start gap-4 lg:grid-cols-2">

                    @forelse($clientSummaries as $summary)
                        @php($app = $summary['latest'])

                        <div class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">

                            {{-- BENEFICIARY HEADER --}}
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold uppercase text-slate-400">
                                        Beneficiary
                                    </p>

                                    <h3 class="mt-1 break-words text-base font-bold text-slate-900">
                                        {{ $summary['client']->full_name }}
                                    </h3>

                                    <p class="text-xs text-slate-500">
                                        {{ $summary['client']->client_code }}
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-[#9f1d20]">
                                    {{ $app->applicantStatus() }}
                                </span>
                            </div>

                            {{-- APPLICATION DETAILS --}}
                            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3 text-sm">
                                <div class="min-w-0">
                                    <p class="text-xs text-slate-400">
                                        Latest Reference
                                    </p>

                                    <p class="mt-1 break-words font-semibold text-slate-800">
                                        {{ $app->reference_number }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-slate-400">
                                        Submitted
                                    </p>

                                    <p class="mt-1 font-semibold text-slate-800">
                                        {{ $app->submitted_at?->format('M d, Y') ?? '—' }}
                                    </p>
                                </div>
                            </div>

                            {{-- COMPLIANCE DEADLINE --}}
                            @if($app->status === 'for_compliance')
                                @php($applicationDeadline = $app->compliance_requested_at?->copy()->addDays(7))

                                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3">
                                    <p class="text-sm font-bold text-amber-900">
                                        Compliance submission deadline
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-amber-800">
                                        Submit the specifically requested documents by
                                        {{ $applicationDeadline?->format('M d, Y h:i A') ?? 'the stated deadline' }}.
                                        If they are not submitted on time, the system will automatically cancel this application.
                                    </p>
                                </div>
                            @endif

                            {{-- PGO FUNDING --}}
                            @if($app->status === 'pgo_funding')
                                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3">
                                    <p class="text-sm font-bold text-amber-900">
                                        Please wait for the PGO to call.
                                    </p>

                                    @if($app->assistance_received_at)
                                        <p class="mt-1 text-xs leading-5 text-amber-800">
                                            Receipt confirmed on
                                            {{ $app->assistance_received_at->format('M d, Y h:i A') }}.
                                            Your next eligibility date is
                                            {{ $app->nextReapplicationDate()?->format('M d, Y') }}.
                                        </p>
                                    @else
                                        <p class="mt-1 text-xs leading-5 text-amber-800">
                                            Received Assistance? Click to confirm once you have actually received it.
                                            This confirmation starts your three-month reapplication eligibility period.
                                        </p>

                                        <form method="POST"
                                              action="{{ route('applicant.application.confirm-assistance', $app) }}"
                                              class="mt-2">
                                            @csrf

                                            <button type="submit"
                                                    class="rounded-lg bg-[#9f1d20] px-3 py-2 text-xs font-bold text-white"
                                                    onclick="return confirm('Confirm that the beneficiary has actually received the assistance?')">
                                                Received Assistance? Click to confirm
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif

                            {{-- CANCEL APPLICATION --}}
                            @if(in_array($app->status, [
                                'submitted',
                                'checking',
                                'for_compliance',
                                'rechecking',
                                'verified',
                            ], true))
                                <form method="POST"
                                      action="{{ route('applicant.application.cancel', $app) }}"
                                      class="mt-3"
                                      onsubmit="return confirm('Cancel this application? This action will be recorded in your application history.')">
                                    @csrf

                                    <button type="submit"
                                            class="rounded-lg border border-red-300 px-3 py-2 text-xs font-bold text-red-800">
                                        Cancel Application
                                    </button>
                                </form>
                            @endif

                            {{-- COMPLIANCE ACTION --}}
                            @if($app->status === 'for_compliance')
                                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3">
                                    <p class="text-sm font-bold text-amber-800">
                                        Action required
                                    </p>

                                    <p class="mt-1 text-xs text-amber-700">
                                        PSWDO requested compliance on this application.
                                    </p>

                                    <a href="{{ route('applicant.application.compliance', $app) }}"
                                       class="mt-2 inline-flex rounded-lg bg-[#9f1d20] px-3 py-2 text-xs font-bold text-white">
                                        Submit Compliance
                                    </a>
                                </div>
                            @endif

                            {{-- REAPPLICATION INFORMATION --}}
                            <div class="mt-4 border-t border-slate-100 pt-3 text-sm">
                                <p class="font-semibold text-slate-700">
                                    Next Reapplication
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $summary['nextDate']?->format('M d, Y') ?? 'Eligibility date will be calculated after assistance receipt is confirmed.' }}
                                </p>

                                @if($summary['eligible'])
                                    <a href="{{ route('applicant.application.reapply', ['client' => $summary['client']->id]) }}"
                                       class="mt-2 inline-block text-sm font-bold text-[#9f1d20]">
                                        Reapply for this beneficiary →
                                    </a>
                                @endif
                            </div>
                        </div>

                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center lg:col-span-2">
                            <h2 class="font-bold text-slate-900">
                                No applications yet
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Start an application for yourself or another person.
                            </p>

                            <a href="{{ route('applicant.application.create') }}"
                               class="mt-4 inline-flex rounded-lg bg-[#9f1d20] px-4 py-2.5 text-sm font-bold text-white">
                                Create Application
                            </a>
                        </div>
                    @endforelse

                </div>
            </div>
        </section>

        {{-- APPLICATION HISTORY --}}
        @if($applications->count())
            <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                {{-- HISTORY HEADER --}}
                <div class="flex flex-col justify-between gap-2 border-b border-slate-100 p-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">
                            Application History
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Select Review to view the complete application details.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ $applications->count() }}
                        {{ \Illuminate\Support\Str::plural('record', $applications->count()) }}
                    </span>
                </div>

                {{-- SCROLLABLE HISTORY LIST --}}
                <div class="max-h-[460px] divide-y divide-slate-100 overflow-y-auto overscroll-contain">

                    @foreach($applications->sortByDesc('created_at') as $historyApp)

                        <div
                            x-data="{ reviewOpen: false }"
                            class="px-4 py-3 sm:px-5"
                        >

                            {{-- HISTORY ROW --}}
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <div class="min-w-0">
                                    <p class="break-words text-sm font-semibold text-slate-900">
                                        {{ $historyApp->reference_number }}

                                        <span class="font-normal text-slate-500">
                                            · {{ $historyApp->client->full_name }}
                                        </span>
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $historyApp->submitted_at?->format('M d, Y h:i A') ?? $historyApp->created_at?->format('M d, Y h:i A') }}
                                        · {{ $historyApp->relationship_to_client }}
                                    </p>
                                </div>

                                <div class="flex shrink-0 items-center gap-2">
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-[#9f1d20]">
                                        {{ $historyApp->applicantStatus() }}
                                    </span>

                                    <button type="button"
                                            @click="reviewOpen = true"
                                            class="rounded-lg border border-[#9f1d20] px-3 py-2 text-xs font-bold text-[#9f1d20] transition hover:bg-red-50">
                                        Review
                                    </button>
                                </div>
                            </div>

                            {{-- REVIEW MODAL --}}
                            <template x-teleport="body">
                                <div
                                    x-cloak
                                    x-show="reviewOpen"
                                    x-transition.opacity
                                    @keydown.escape.window="reviewOpen = false"
                                    class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-950/60 p-3 sm:p-6"
                                    @click.self="reviewOpen = false"
                                    style="display: none;"
                                >
                                    <div
                                        x-show="reviewOpen"
                                        x-transition
                                        class="flex max-h-[92vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-2xl"
                                        role="dialog"
                                        aria-modal="true"
                                        aria-labelledby="application-review-title"
                                    >

                                        {{-- MODAL HEADER --}}
                                        <div class="flex shrink-0 items-center justify-between gap-3 border-b border-slate-200 bg-white px-5 py-4">
                                            <div class="min-w-0">
                                                <h2 id="application-review-title"
                                                    class="text-base font-bold text-slate-900 sm:text-lg">
                                                    Application Details
                                                </h2>

                                                <p class="mt-1 break-words text-xs text-slate-500">
                                                    Reference No. {{ $historyApp->reference_number }}
                                                </p>
                                            </div>

                                            <button type="button"
                                                    @click="reviewOpen = false"
                                                    class="shrink-0 rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                                                Close
                                            </button>
                                        </div>

                                        {{-- SCROLLABLE MODAL CONTENT --}}
                                        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain p-4 sm:p-6">

                                            {{-- APPLICATION OVERVIEW --}}
                                            <section>
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <h3 class="text-sm font-bold text-slate-900">
                                                        Application Overview
                                                    </h3>

                                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-[#9f1d20]">
                                                        {{ $historyApp->applicantStatus() }}
                                                    </span>
                                                </div>

                                                <div class="mt-3 grid gap-4 rounded-lg border border-slate-200 p-4 sm:grid-cols-2">

                                                    <div>
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                            Beneficiary
                                                        </p>

                                                        <p class="mt-1 text-sm font-semibold text-slate-800">
                                                            {{ $historyApp->client->full_name }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                            Relationship to Beneficiary
                                                        </p>

                                                        <p class="mt-1 text-sm font-semibold text-slate-800">
                                                            {{ $historyApp->relationship_to_client ?? '—' }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                            Reference Number
                                                        </p>

                                                        <p class="mt-1 break-words text-sm font-semibold text-slate-800">
                                                            {{ $historyApp->reference_number }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                            Date Submitted
                                                        </p>

                                                        <p class="mt-1 text-sm font-semibold text-slate-800">
                                                            {{ $historyApp->submitted_at?->format('M d, Y h:i A') ?? 'Not recorded' }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                            Application Channel
                                                        </p>

                                                        <p class="mt-1 text-sm font-semibold text-slate-800">
                                                            {{ $historyApp->application_channel ?? '—' }}
                                                        </p>
                                                    </div>

                                                </div>
                                            </section>

                                            {{-- STATUS HISTORY --}}
                                            <section class="mt-6 border-t border-slate-200 pt-5">
                                                <h3 class="text-sm font-bold text-slate-900">
                                                    Status History
                                                </h3>

                                                <div class="mt-3 space-y-3">
                                                    @forelse($historyApp->statusHistories->sortBy('created_at') as $event)
                                                        <div class="border-l-2 border-red-200 pl-4">
                                                            <p class="text-sm font-semibold text-slate-800">
                                                                {{ $event->to_status === 'pgo_funding'
                                                                    ? 'Awaiting for Assistance Release'
                                                                    : ($event->to_status === 'expired'
                                                                        ? 'Application Expired'
                                                                        : ($event->to_status
                                                                            ? \Illuminate\Support\Str::of($event->to_status)->replace('_', ' ')->title()
                                                                            : 'Application activity')) }}
                                                            </p>

                                                            <p class="mt-1 text-xs text-slate-500">
                                                                {{ $event->created_at?->format('M d, Y h:i A') }}
                                                                · {{ $event->user?->name ?? 'PSWDO/System' }}
                                                            </p>

                                                            @if($event->remarks)
                                                                <p class="mt-1 text-sm leading-5 text-slate-600">
                                                                    {{ $event->remarks }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                    @empty
                                                        <p class="text-sm text-slate-500">
                                                            No status history has been recorded yet.
                                                        </p>
                                                    @endforelse
                                                </div>
                                            </section>

                                            {{-- DOCUMENT HISTORY --}}
                                            @if($historyApp->documents->isNotEmpty())
                                                <section class="mt-6 border-t border-slate-200 pt-5">
                                                    <h3 class="text-sm font-bold text-slate-900">
                                                        Submitted Documents
                                                    </h3>

                                                    <div class="mt-3 space-y-3">

                                                        @foreach($historyApp->documents as $doc)
                                                            <div class="rounded-lg border border-slate-200 bg-white p-3">

                                                                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                                                    <div>
                                                                        <p class="text-sm font-semibold text-slate-800">
                                                                            {{ $doc->document_type }}
                                                                        </p>

                                                                        <p class="mt-1 text-xs text-slate-500">
                                                                            {{ \Illuminate\Support\Str::of($doc->status)->replace('_', ' ')->title() }}
                                                                        </p>
                                                                    </div>

                                                                    @if(!str_starts_with((string) $doc->file_path, 'walk-in-hard-copy/') && !in_array($historyApp->status, ['approved_for_endorsement', 'pgo_funding'], true))

                                                                        <details class="w-full sm:max-w-xl">
                                                                            <summary class="w-fit cursor-pointer rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-[#9f1d20] hover:bg-red-50">
                                                                                Preview document
                                                                            </summary>

                                                                            <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-3">

                                                                                @php($historyDocMime = \Illuminate\Support\Facades\Storage::disk('private_documents')->mimeType($doc->file_path) ?? '')

                                                                                @if(str_starts_with($historyDocMime, 'image/'))
                                                                                    <a href="{{ route('documents.preview', $doc) }}"
                                                                                       target="_blank"
                                                                                       rel="noopener"
                                                                                       title="Open full-size preview">
                                                                                        <img src="{{ route('documents.preview', $doc) }}"
                                                                                             alt="{{ $doc->document_type }} preview"
                                                                                             loading="lazy"
                                                                                             class="mx-auto max-h-96 w-auto max-w-full rounded-lg border bg-white object-contain">
                                                                                    </a>

                                                                                @elseif($historyDocMime === 'application/pdf')
                                                                                    <iframe src="{{ route('documents.preview', $doc) }}"
                                                                                            title="{{ $doc->document_type }} preview"
                                                                                            class="h-96 w-full rounded-lg border bg-white">
                                                                                    </iframe>

                                                                                @else
                                                                                    <p class="text-xs text-slate-600">
                                                                                        This file type cannot be previewed in the page.
                                                                                    </p>

                                                                                    <a href="{{ route('documents.preview', $doc) }}"
                                                                                       target="_blank"
                                                                                       rel="noopener"
                                                                                       class="mt-2 inline-block text-xs font-bold text-[#9f1d20] underline">
                                                                                        Open file
                                                                                    </a>
                                                                                @endif

                                                                                <a href="{{ route('documents.download', $doc) }}"
                                                                                   class="mt-3 inline-block rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                                                                                    Download file
                                                                                </a>
                                                                            </div>
                                                                        </details>

                                                                    @elseif(str_starts_with((string) $doc->file_path, 'walk-in-hard-copy/'))
                                                                        <span class="text-xs text-slate-500">
                                                                            Physical copy received
                                                                        </span>

                                                                    @else
                                                                        <span class="text-xs text-slate-500">
                                                                            Document access locked
                                                                        </span>
                                                                    @endif

                                                                </div>
                                                            </div>
                                                        @endforeach

                                                    </div>
                                                </section>
                                            @endif

                                        </div>

                                        {{-- MODAL FOOTER --}}
                                        <div class="flex shrink-0 justify-end border-t border-slate-200 bg-white px-5 py-3">
                                            <button type="button"
                                                    @click="reviewOpen = false"
                                                    class="rounded-lg bg-[#9f1d20] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#7f171a]">
                                                Close
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </template>

                        </div>
                    @endforeach

                </div>
            </section>
        @endif

    </div>
</x-applicant-pwa-layout>
