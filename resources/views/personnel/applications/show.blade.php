
<x-personnel-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div>
                <a href="{{ route('personnel.applications.index') }}"
                   class="text-sm font-semibold text-[#9f1d20]">
                    ← Applications
                </a>

                <h1 class="mt-2 text-2xl font-bold">
                    {{ $application->reference_number }}
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Beneficiary: {{ $application->client->full_name }}
                </p>
            </div>

            <span data-application-status-label
                  class="inline-flex w-fit rounded-full bg-red-50 px-4 py-2 text-sm font-bold text-[#9f1d20]">
                {{ $application->personnelStatus() }}
            </span>
        </div>

        {{-- FLASH MESSAGES --}}
        @if(session('status_success'))
            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('status_success') }}
            </div>
        @endif

        @if(session('document_success'))
            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('document_success') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- MAIN PAGE GRID --}}
        <div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-3">

            {{-- LEFT COLUMN: APPLICATION INFORMATION --}}
            <div class="min-w-0 space-y-6 lg:col-span-2">

                {{-- BENEFICIARY INFORMATION --}}
                <section class="rounded-2xl border bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold">Beneficiary Information</h2>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        @foreach([
                            'Full Name' => $application->client->full_name,
                            'Age' => $application->client->age,
                            'Sex' => $application->client->sex,
                            'Civil Status' => $application->client->civil_status,
                            'Religion' => $application->client->religion,
                            'Birthplace' => $application->client->birthplace,
                            'Education' => $application->client->educational_attainment,
                            'Contact' => $application->client->contact_number,
                            'Address' => $application->client->address,
                            'Relationship to Beneficiary' => $application->relationship_to_client,
                        ] as $label => $value)
                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase text-slate-400">
                                    {{ $label }}
                                </p>

                                <p class="mt-1 break-words text-sm font-semibold text-slate-800">
                                    {{ $value ?: '—' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- MEDICAL ASSISTANCE --}}
                <section class="rounded-2xl border bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold">Medical Assistance</h2>

                    <div class="mt-4">
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Purpose of Application
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700">
                            {{ $application->medical_assistance_purpose ?: '—' }}
                        </p>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold uppercase text-slate-400">
                                Occupation
                            </p>

                            <p class="mt-1 text-sm font-semibold">
                                {{ $application->occupation ?: '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase text-slate-400">
                                Income
                            </p>

                            <p class="mt-1 text-sm font-semibold">
                                {{ $application->income !== null ? number_format((float) $application->income, 2) : '—' }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- UPLOADED DOCUMENTS --}}
                <section class="rounded-2xl border bg-white p-5 shadow-sm">
                    <div>
                        <h2 class="text-lg font-bold">Uploaded Documents</h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Review the submitted documentary requirements and their verification status.
                        </p>
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="border-b text-xs uppercase text-slate-400">
                                <tr>
                                    <th class="whitespace-nowrap px-3 py-3">Document</th>
                                    <th class="whitespace-nowrap px-3 py-3">File</th>
                                    <th class="whitespace-nowrap px-3 py-3">Status</th>
                                    <th class="whitespace-nowrap px-3 py-3">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y">
                                @forelse($application->documents as $doc)
                                    <tr>
                                        <td class="px-3 py-3 font-semibold">
                                            {{ $doc->document_type }}
                                        </td>

                                        <td class="px-3 py-3">
                                            @if(str_starts_with((string) $doc->file_path, 'walk-in-hard-copy/'))
                                                <span class="text-xs font-semibold text-slate-600">
                                                    Physical copy received — no digital file
                                                </span>
                                            @elseif(in_array($application->status, ['approved_for_endorsement', 'pgo_funding'], true))
                                                <span class="text-xs font-semibold text-slate-500">
                                                    File access locked after endorsement
                                                </span>
                                            @else
                                                <details class="max-w-xs">
                                                    <summary class="cursor-pointer break-words text-xs font-semibold text-[#9f1d20] underline">
                                                        Preview document · {{ $doc->original_name ?: $doc->document_type }}
                                                    </summary>

                                                    <div class="mt-3 min-w-64 rounded-lg border bg-slate-50 p-3">
                                                        @php
                                                            $docMime = \Illuminate\Support\Facades\Storage::disk('private_documents')->mimeType($doc->file_path) ?? '';
                                                        @endphp

                                                        @if(str_starts_with($docMime, 'image/'))
                                                            <a href="{{ route('documents.preview', $doc) }}"
                                                               target="_blank"
                                                               rel="noopener"
                                                               class="block"
                                                               title="Open full-size preview">
                                                                <img src="{{ route('documents.preview', $doc) }}"
                                                                     alt="{{ $doc->document_type }} preview"
                                                                     loading="lazy"
                                                                     class="mx-auto max-h-[32rem] w-auto max-w-full rounded-lg border bg-white object-contain">
                                                            </a>
                                                        @elseif($docMime === 'application/pdf')
                                                            <iframe src="{{ route('documents.preview', $doc) }}"
                                                                    title="{{ $doc->document_type }} preview"
                                                                    class="h-[32rem] w-full rounded-lg border bg-white"></iframe>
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
                                                           class="mt-3 inline-block rounded-lg border bg-white px-3 py-2 text-xs font-bold text-slate-700">
                                                            Download file
                                                        </a>
                                                    </div>
                                                </details>
                                            @endif
                                        </td>

                                        <td class="px-3 py-3">
                                            <span data-document-status="{{ $doc->id }}"
                                                  class="inline-block whitespace-nowrap rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold">
                                                {{ ucfirst(str_replace('_', ' ', $doc->status)) }}
                                            </span>
                                        </td>

                                        {{-- REVIEW BUTTON --}}
                                        <td class="px-3 py-3">
                                            <button type="button"
                                                    onclick="openDocumentReview('document-review-{{ $doc->id }}')"
                                                    class="whitespace-nowrap text-xs font-bold text-red-800 hover:text-red-950 hover:underline">
                                                Review
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-6 text-center text-slate-500">
                                            No documents uploaded.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- DOCUMENT REVIEW POPUPS --}}
                    @foreach($application->documents as $doc)
                        <dialog id="document-review-{{ $doc->id }}"
                                class="document-review-dialog m-auto w-[calc(100%-2rem)] max-w-xs rounded-xl border-0 bg-white p-0 shadow-2xl backdrop:bg-black/40">

                            <div class="p-4">

                                <div class="flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-bold text-slate-900">
                                            Review Document
                                        </h3>

                                        <p class="mt-0.5 truncate text-xs text-slate-500">
                                            {{ $doc->document_type }}
                                        </p>
                                    </div>

                                    <button type="button"
                                            onclick="closeDocumentReview('document-review-{{ $doc->id }}')"
                                            class="shrink-0 rounded-lg px-2 py-1 text-lg leading-none text-slate-400 hover:bg-slate-100 hover:text-slate-700"
                                            aria-label="Close">
                                        &times;
                                    </button>
                                </div>

                                <div class="mt-3">
                                    <span data-document-status="{{ $doc->id }}"
                                          class="inline-block rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold">
                                        {{ ucfirst(str_replace('_', ' ', $doc->status)) }}
                                    </span>
                                </div>

                                @if(in_array($application->status, [
                                    'submitted',
                                    'checking',
                                    'for_compliance',
                                    'rechecking',
                                ], true))

                                    <form method="POST"
                                          action="{{ route('personnel.applications.documents.update', [$application, $doc]) }}"
                                          class="ajax-update-form mt-3 space-y-2.5"
                                          data-ajax-type="document">
                                        @csrf

                                        <div class="ajax-feedback hidden rounded-lg p-2.5 text-xs"></div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-slate-600">
                                                Document Status
                                            </label>

                                            <select name="status"
                                                    required
                                                    class="block h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 text-sm focus:border-[#9f1d20] focus:outline-none focus:ring-2 focus:ring-red-100">
                                                <option value="verified" @selected($doc->status === 'verified')>
                                                    Verified
                                                </option>

                                                <option value="for_compliance" @selected($doc->status === 'for_compliance')>
                                                    For Compliance
                                                </option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-semibold text-slate-600">
                                                Remarks
                                            </label>

                                            <textarea name="remarks"
                                                      rows="2"
                                                      placeholder="Remarks / compliance instructions"
                                                      class="block w-full resize-y rounded-lg border border-slate-300 px-2.5 py-2 text-sm focus:border-[#9f1d20] focus:outline-none focus:ring-2 focus:ring-red-100">{{ $doc->remarks }}</textarea>
                                        </div>

                                        <button type="submit"
                                                class="w-full rounded-lg bg-slate-900 px-3 py-2 text-xs font-bold text-white hover:bg-slate-700">
                                            Save Decision
                                        </button>
                                    </form>

                                @else
                                    <p class="mt-3 rounded-lg bg-slate-50 p-2.5 text-xs text-slate-500">
                                        Document review is locked because the application has moved beyond the checking stage.
                                    </p>
                                @endif

                                @if($doc->remarks)
                                    <p data-document-remarks="{{ $doc->id }}"
                                       class="mt-2 break-words text-xs text-amber-700">
                                        {{ $doc->remarks }}
                                    </p>
                                @else
                                    <p data-document-remarks="{{ $doc->id }}"
                                       class="mt-2 hidden break-words text-xs text-amber-700"></p>
                                @endif

                                <div class="mt-3 border-t pt-2.5">
                                    <button type="button"
                                            onclick="closeDocumentReview('document-review-{{ $doc->id }}')"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                        Close
                                    </button>
                                </div>

                            </div>
                        </dialog>
                    @endforeach
                </section>

                {{-- FAMILY COMPOSITION AND STATUS HISTORY --}}
                <section x-data="{ activeTab: 'family' }"
                         class="rounded-2xl border bg-white p-5 shadow-sm">

                    <div class="flex flex-wrap gap-2 border-b pb-3">
                        <button type="button"
                                @click="activeTab='family'"
                                :class="activeTab === 'family' ? 'bg-red-800 text-white' : 'bg-slate-100 text-slate-700'"
                                class="rounded-lg px-3 py-2 text-sm font-bold">
                            Family Members
                        </button>

                        <button type="button"
                                @click="activeTab='history'"
                                :class="activeTab === 'history' ? 'bg-red-800 text-white' : 'bg-slate-100 text-slate-700'"
                                class="rounded-lg px-3 py-2 text-sm font-bold">
                            Status History
                        </button>
                    </div>

                    {{-- FAMILY MEMBERS --}}
                    <div x-show="activeTab === 'family'" class="pt-4">
                        <h2 class="text-lg font-bold">Family Composition</h2>

                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b text-left text-xs uppercase text-slate-400">
                                        <th class="whitespace-nowrap py-3 pr-4">Name</th>
                                        <th class="whitespace-nowrap pr-4">Relationship</th>
                                        <th class="whitespace-nowrap pr-4">Age</th>
                                        <th class="whitespace-nowrap">Occupation / Income</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($application->familyMembers as $member)
                                        <tr class="border-b">
                                            <td class="py-3 pr-4">{{ $member->name }}</td>
                                            <td class="pr-4">{{ $member->relationship_to_client }}</td>
                                            <td class="pr-4">{{ $member->age ?? '—' }}</td>
                                            <td>{{ $member->occupation_income ?? '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-6 text-center text-slate-500">
                                                No family members recorded.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- STATUS HISTORY --}}
                    <div x-show="activeTab === 'history'" x-cloak class="pt-4">
                        <h2 class="text-lg font-bold">Status History</h2>

                        <div class="mt-4 space-y-4">
                            @forelse($application->statusHistories->sortBy('created_at') as $history)
                                <div class="border-l-2 border-red-200 pl-4">
                                    @php
                                        $statusLabels = [
                                            'submitted' => 'Pending for Checking',
                                            'checking' => 'Checking Application',
                                            'for_compliance' => 'For Compliance',
                                            'rechecking' => 'Pending for Rechecking',
                                            'verified' => 'Verified',
                                            'approved_for_endorsement' => 'Approved for Endorsement to PGO',
                                            'pgo_funding' => 'Awaiting for Assistance Release',
                                            'cancelled' => 'Cancelled',
                                            'expired' => 'Expired',
                                        ];

                                        $statusLabel = $statusLabels[$history->to_status] ?? str($history->to_status)->replace('_', ' ')->title();
                                    @endphp

                                    <p class="font-semibold">
                                        {{ $statusLabel }}
                                    </p>

                                    <p class="text-xs text-slate-500">
                                        {{ $history->created_at?->format('M d, Y h:i A') }}
                                        · {{ $history->user?->name ?? 'System' }}
                                    </p>

                                    @if($history->remarks)
                                        <p class="mt-1 text-sm text-slate-600">
                                            {{ $history->remarks }}
                                        </p>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">
                                    No status history recorded.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </section>

                {{-- BENEFICIARY APPLICATION HISTORY --}}
                <section class="rounded-2xl border bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold">Beneficiary Application History</h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Previous applications submitted for this beneficiary.
                    </p>

                    <div class="mt-4 divide-y rounded-xl border">
                        @forelse($beneficiaryApplications as $historyApplication)
                            <details class="group p-4">
                                <summary class="flex cursor-pointer list-none flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                    <div class="min-w-0">
                                        <p class="break-words font-bold">
                                            {{ $historyApplication->reference_number }}

                                            @if($historyApplication->id === $application->id)
                                                <span class="text-xs font-semibold text-red-800">
                                                    (Current)
                                                </span>
                                            @endif
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $historyApplication->created_at?->format('M d, Y h:i A') }}
                                            · {{ $historyApplication->submission_channel === 'walk_in' ? 'Walk-in' : 'Applicant Portal' }}
                                            · {{ $historyApplication->relationship_to_client }}
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-3">
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold">
                                            {{ $historyApplication->personnelStatus() }}
                                        </span>

                                        <span class="rounded-lg border px-3 py-2 text-xs font-bold text-red-800 group-open:hidden">
                                            Review
                                        </span>

                                        <span class="hidden rounded-lg border px-3 py-2 text-xs font-bold text-slate-600 group-open:inline-block">
                                            Close
                                        </span>
                                    </div>
                                </summary>

                                <div class="mt-4 space-y-4 border-t pt-4">
                                    <p class="text-xs text-slate-500">
                                        @if($historyApplication->submission_channel === 'walk_in')
                                            Recorded by PSWDO personnel:
                                            {{ $historyApplication->creator?->name ?? $historyApplication->user?->name ?? 'Unknown' }}
                                        @else
                                            Applicant account:
                                            {{ $historyApplication->user?->name ?? 'Unknown' }}
                                        @endif
                                    </p>

                                    {{-- STATUS AND PERSONNEL ACTIONS --}}
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">
                                            Status / Personnel Actions
                                        </p>

                                        <div class="mt-2 space-y-2">
                                            @forelse($historyApplication->statusHistories->sortBy('created_at') as $event)
                                                <div class="border-l-2 border-red-200 pl-3">
                                                    <p class="text-sm font-semibold">
                                                        {{ str($event->to_status ?? 'action')->replace('_', ' ')->title() }}
                                                        — {{ $event->action }}
                                                    </p>

                                                    <p class="text-xs text-slate-500">
                                                        {{ $event->created_at?->format('M d, Y h:i A') }}
                                                        · {{ $event->user?->name ?? 'System' }}
                                                    </p>

                                                    @if($event->remarks)
                                                        <p class="mt-1 text-sm text-slate-600">
                                                            {{ $event->remarks }}
                                                        </p>
                                                    @endif
                                                </div>
                                            @empty
                                                <p class="text-sm text-slate-500">
                                                    No status events recorded.
                                                </p>
                                            @endforelse
                                        </div>
                                    </div>

                                    {{-- DOCUMENT AND REPLACEMENT HISTORY --}}
                                    @if($historyApplication->documents->isNotEmpty())
                                        <div class="border-t pt-3">
                                            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">
                                                Document / Replacement History
                                            </p>

                                            <ul class="mt-2 space-y-1">
                                                @foreach($historyApplication->documents->sortBy('created_at') as $historyDoc)
                                                    <li class="text-sm">
                                                        {{ $historyDoc->document_type }}
                                                        —
                                                        <span class="font-semibold">
                                                            {{ str($historyDoc->status)->replace('_', ' ')->title() }}
                                                        </span>

                                                        @if($historyDoc->replaces_document_id)
                                                            <span class="text-xs text-slate-500">
                                                                (replacement for document #{{ $historyDoc->replaces_document_id }})
                                                            </span>
                                                        @endif

                                                        <span class="text-xs text-slate-500">
                                                            · {{ $historyDoc->created_at?->format('M d, Y h:i A') }}
                                                        </span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    {{-- ADDITIONAL DOCUMENT REQUEST HISTORY --}}
                                    @if($historyApplication->additionalDocumentRequests->isNotEmpty())
                                        <div class="border-t pt-3">
                                            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">
                                                Additional Document Requests
                                            </p>

                                            <ul class="mt-2 space-y-2">
                                                @foreach($historyApplication->additionalDocumentRequests as $requestItem)
                                                    <li class="rounded-lg border p-3 text-sm">
                                                        <p class="font-semibold">
                                                            {{ $requestItem->document_name }}
                                                            — {{ ucfirst($requestItem->status) }}
                                                        </p>

                                                        <p class="mt-1 text-slate-600">
                                                            {{ $requestItem->reason }}
                                                        </p>

                                                        <p class="mt-1 text-xs text-slate-500">
                                                            Requested by {{ $requestItem->requester?->name ?? 'PSWDO' }}
                                                            · {{ $requestItem->requested_at?->format('M d, Y h:i A') }}
                                                        </p>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </details>
                        @empty
                            <p class="p-4 text-sm text-slate-500">
                                No previous applications found.
                            </p>
                        @endforelse
                    </div>
                </section>

            </div>

            {{-- RIGHT COLUMN: PERSONNEL ACTIONS --}}
            <aside class="min-w-0 space-y-6 lg:col-span-1 lg:sticky lg:top-6">

                {{-- DOCUMENT REQUESTS --}}
                @if(
                    in_array($application->status, ['submitted', 'checking', 'for_compliance', 'rechecking'], true)
                    && auth('personnel')->user()?->role === 'personnel'
                    && (int) $application->assigned_social_worker_id === (int) auth('personnel')->id()
                )
                    <section class="rounded-2xl border bg-white p-5 shadow-sm">
                        <h2 class="text-lg font-bold">Request Additional Document</h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Specify the document needed and explain why it is required.
                        </p>

                        <form method="POST"
                              action="{{ route('personnel.applications.documents.request-additional', $application) }}"
                              class="mt-4 space-y-3">
                            @csrf

                            <div>
                                <label class="block text-sm font-semibold">
                                    Document name
                                </label>

                                <input name="document_name"
                                       required
                                       maxlength="150"
                                       placeholder="e.g., PGO/PCO Letter"
                                       class="mt-1 w-full rounded-lg border px-3 py-2 text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold">
                                    Reason / instructions
                                </label>

                                <textarea name="reason"
                                          required
                                          minlength="5"
                                          maxlength="2000"
                                          rows="3"
                                          placeholder="Explain what is needed and any correction instructions."
                                          class="mt-1 w-full rounded-lg border px-3 py-2 text-sm"></textarea>
                            </div>

                            <button type="submit"
                                    class="w-full rounded-lg bg-red-800 px-4 py-2 text-sm font-bold text-white">
                                Send Document Request
                            </button>
                        </form>
                    </section>
                @endif

                {{-- APPLICANT ACCOUNT --}}
                @if($application->user?->role === 'applicant')
                    <section class="rounded-2xl border bg-white p-5 shadow-sm">
                        <h2 class="text-lg font-bold">Applicant Account</h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Reset the applicant's password when account recovery assistance is needed.
                        </p>

                        <form method="POST"
                              action="{{ route('personnel.applications.applicant.reset-password', [$application, $application->user]) }}"
                              class="mt-4"
                              onsubmit="return confirm('Reset this applicant account password?')">
                            @csrf

                            <button type="submit"
                                    class="w-full rounded-lg border border-amber-300 px-3 py-2 text-sm font-bold text-amber-800">
                                Reset Applicant Password
                            </button>
                        </form>
                    </section>
                @endif

                {{-- CASE ASSIGNMENT --}}
                <section class="rounded-2xl border bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold">Case Assignment</h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Cases are claimed by PSWDO personnel from the available case queue.
                    </p>

                    @php($me = auth('personnel')->user())

                    @if($application->assigned_social_worker_id)
                        <div class="mt-4 rounded-lg bg-slate-50 p-3">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Assigned Social Worker
                            </p>

                            <p class="mt-1 text-sm font-bold text-slate-900">
                                {{ $application->assignedSocialWorker?->name ?? 'Unassigned' }}
                            </p>

                            @if((int) $application->assigned_social_worker_id === (int) auth('personnel')->id())
                                <span class="mt-2 inline-block rounded-full bg-green-50 px-2 py-1 text-xs font-semibold text-green-700">
                                    Assigned to you
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3">
                            <p class="text-sm font-semibold text-amber-900">
                                Available Case
                            </p>

                            <p class="mt-1 text-xs text-amber-800">
                                This application has not yet been claimed by a social worker.
                            </p>
                        </div>

                        @if($me?->role === 'personnel')
                            <form method="POST"
                                  action="{{ route('personnel.applications.assignment.update', $application) }}"
                                  class="mt-4"
                                  onsubmit="return confirm('Claim this available case?')">
                                @csrf

                                <input type="hidden" name="action" value="claim">
                                <input type="hidden" name="confirmed" value="1">

                                <button type="submit"
                                        class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-bold text-white">
                                    Claim Available Case
                                </button>
                            </form>
                        @endif
                    @endif
                </section>

                {{-- WORKFLOW STATUS --}}
                <section class="rounded-2xl border bg-white p-5 shadow-sm"
                         data-workflow-section>

                    <h2 class="text-lg font-bold">Workflow Status</h2>

                    <div class="mt-4 rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase text-slate-400">
                            Current Status
                        </p>

                        <p data-application-status-label
                           class="mt-1 font-bold text-[#9f1d20]">
                            {{ $application->personnelStatus() }}
                        </p>
                    </div>

                    <p class="mt-3 text-xs leading-5 text-slate-500">
                        Application progress is determined by the document review and verification process.
                    </p>

                    <div data-workflow-action-area>
                        @if(in_array($application->status, [
                            'verified',
                            'approved_for_endorsement',
                            'pgo_funding',
                        ], true))

                            @if($application->status !== 'pgo_funding')
                                <form method="POST"
                                      action="{{ route('personnel.applications.status.update', $application) }}"
                                      class="ajax-update-form mt-4 space-y-3"
                                      data-ajax-type="workflow">
                                    @csrf

                                    <div class="ajax-feedback hidden rounded-lg p-3 text-xs"></div>

                                    <div>
                                        <label class="mb-1 block text-xs font-semibold text-slate-600">
                                            Next Status
                                        </label>

                                        <select name="status"
                                                required
                                                class="w-full rounded-lg border px-3 py-3 text-sm">
                                            @if($application->status === 'verified')
                                                <option value="approved_for_endorsement">
                                                    Approved for Endorsement to PGO
                                                </option>
                                            @elseif($application->status === 'approved_for_endorsement')
                                                <option value="pgo_funding">
                                                    PGO Funding
                                                </option>
                                            @endif
                                        </select>
                                    </div>

                                    <textarea name="remarks"
                                              rows="3"
                                              class="w-full rounded-lg border px-3 py-3 text-sm"
                                              placeholder="Required remarks explaining this decision"
                                              required
                                              minlength="3"></textarea>

                                    <label class="flex items-start gap-2 text-xs text-slate-600">
                                        <input type="checkbox"
                                               name="confirmed"
                                               value="1"
                                               required
                                               class="mt-0.5">

                                        <span>
                                            I confirm this stage change after reviewing the case.
                                        </span>
                                    </label>

                                    <button type="submit"
                                            class="w-full rounded-lg bg-[#9f1d20] px-4 py-3 text-sm font-bold text-white">
                                        Confirm Stage Change
                                    </button>
                                </form>
                            @else
                                <div class="mt-4">
                                    <p class="text-sm text-slate-500">
                                        This application is awaiting assistance release.
                                        The three-month reapplication period begins only after actual receipt is confirmed.
                                    </p>

                                    @if($application->assistance_received_at)
                                        <div class="mt-3 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                                            <p class="font-semibold">Receipt Confirmed</p>

                                            <p class="mt-1">
                                                {{ $application->assistance_received_at->format('M d, Y h:i A') }}
                                            </p>

                                            <p class="mt-2">
                                                Next eligible date:
                                                <strong>
                                                    {{ $application->nextReapplicationDate()?->format('M d, Y') }}
                                                </strong>
                                            </p>
                                        </div>

                                        @if(in_array($me?->role, ['personnel', 'supervisor', 'admin'], true))
                                            <form method="POST"
                                                  action="{{ route('personnel.applications.assistance-confirmation', $application) }}"
                                                  class="mt-3 space-y-2"
                                                  onsubmit="return confirm('Reverse the assistance receipt confirmation and clear the eligibility countdown?')">
                                                @csrf

                                                <input type="hidden" name="action" value="reverse">

                                                <textarea name="remarks"
                                                          required
                                                          minlength="5"
                                                          maxlength="2000"
                                                          rows="2"
                                                          placeholder="Reason for correcting the confirmation"
                                                          class="w-full rounded-lg border px-3 py-2 text-sm"></textarea>

                                                <button type="submit"
                                                        class="w-full rounded-lg border border-red-300 px-3 py-2 text-xs font-bold text-red-800">
                                                    Reverse Receipt Confirmation
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3">
                                            <p class="text-sm font-semibold text-amber-800">
                                                Awaiting Receipt Confirmation
                                            </p>

                                            <p class="mt-1 text-xs text-amber-700">
                                                Actual receipt of assistance has not yet been recorded.
                                            </p>
                                        </div>

                                        @if(in_array($me?->role, ['personnel', 'supervisor', 'admin'], true))
                                            <form method="POST"
                                                  action="{{ route('personnel.applications.assistance-confirmation', $application) }}"
                                                  class="mt-3 space-y-2">
                                                @csrf

                                                <input type="hidden" name="action" value="confirm">

                                                <textarea name="remarks"
                                                          required
                                                          minlength="5"
                                                          maxlength="2000"
                                                          rows="2"
                                                          placeholder="Reason and verification details"
                                                          class="w-full rounded-lg border px-3 py-2 text-sm"></textarea>

                                                <button type="submit"
                                                        class="w-full rounded-lg bg-[#9f1d20] px-3 py-2 text-xs font-bold text-white">
                                                    Confirm Receipt on Behalf of Beneficiary
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            @endif
                        @else
                            <p class="mt-3 text-xs leading-5 text-slate-500">
                                Review the uploaded documents above. The application progresses through
                                Checking, For Compliance, Rechecking, and Verified according to the
                                document review process.
                            </p>
                        @endif
                    </div>
                </section>

                {{-- PRINT GENERAL INTAKE SHEET --}}
                <section class="rounded-2xl border bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold">General Intake Sheet</h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Generate the General Intake Sheet for this application.
                    </p>

                    <button type="button"
                            onclick="printGis('{{ route('personnel.applications.print-gis', $application) }}')"
                            class="mt-4 inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        Print GIS Form
                    </button>
                </section>

            </aside>
        </div>
    </div>

    {{-- PAGE SCRIPTS --}}
    <script>
        function printGis(url) {
            const printWindow = window.open(url, '_blank');

            if (!printWindow) {
                alert('Please allow pop-ups for this site to print the General Intake Sheet.');
            }
        }

        // DOCUMENT REVIEW DIALOG
        function openDocumentReview(id) {
            const dialog = document.getElementById(id);

            if (!dialog) return;

            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', '');
            }
        }

        function closeDocumentReview(id) {
            const dialog = document.getElementById(id);

            if (!dialog) return;

            if (typeof dialog.close === 'function' && dialog.open) {
                dialog.close();
            } else {
                dialog.removeAttribute('open');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {

            const statusLabels = {
                submitted: 'Pending for Checking',
                checking: 'Checking Application',
                for_compliance: 'For Compliance',
                rechecking: 'Pending for Rechecking',
                verified: 'Verified',
                approved_for_endorsement: 'Approved for Endorsement to PGO',
                pgo_funding: 'Awaiting for Assistance Release',
                cancelled: 'Cancelled',
                expired: 'Expired'
            };

            function updateApplicationStatus(status, label) {
                document.querySelectorAll('[data-application-status-label]')
                    .forEach(function (element) {
                        element.textContent = label || statusLabels[status] || status;
                    });
            }

            function showFeedback(feedback, message, success) {
                feedback.textContent = message;

                feedback.className = success
                    ? 'ajax-feedback rounded-lg border border-green-200 bg-green-50 p-3 text-xs text-green-700'
                    : 'ajax-feedback rounded-lg border border-red-200 bg-red-50 p-3 text-xs text-red-700';
            }

            function updateWorkflowControls(status) {
                const actionArea = document.querySelector('[data-workflow-action-area]');

                if (!actionArea) return;

                const statusUpdateUrl = @json(route('personnel.applications.status.update', $application));
                const csrfToken = @json(csrf_token());

                if (status === 'pgo_funding') {
                    actionArea.innerHTML = `
                        <div class="mt-4">
                            <p class="text-sm text-slate-500">
                                This application is awaiting assistance release.
                                The three-month reapplication period begins only after actual receipt is confirmed.
                            </p>

                            <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3">
                                <p class="text-sm font-semibold text-amber-800">
                                    Awaiting Receipt Confirmation
                                </p>

                                <p class="mt-1 text-xs text-amber-700">
                                    Actual receipt of assistance has not yet been recorded.
                                </p>
                            </div>
                        </div>
                    `;

                    return;
                }

                if (status === 'verified' || status === 'approved_for_endorsement') {
                    const nextStatus = status === 'verified'
                        ? 'approved_for_endorsement'
                        : 'pgo_funding';

                    const nextStatusLabel = status === 'verified'
                        ? 'Approved for Endorsement to PGO'
                        : 'PGO Funding';

                    actionArea.innerHTML = `
                        <form method="POST"
                              action="${statusUpdateUrl}"
                              class="ajax-update-form mt-4 space-y-3"
                              data-ajax-type="workflow">

                            <input type="hidden" name="_token" value="${csrfToken}">

                            <div class="ajax-feedback hidden rounded-lg p-3 text-xs"></div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-slate-600">
                                    Next Status
                                </label>

                                <select name="status"
                                        required
                                        class="w-full rounded-lg border px-3 py-3 text-sm">
                                    <option value="${nextStatus}">
                                        ${nextStatusLabel}
                                    </option>
                                </select>
                            </div>

                            <textarea name="remarks"
                                      rows="3"
                                      required
                                      minlength="3"
                                      class="w-full rounded-lg border px-3 py-3 text-sm"
                                      placeholder="Required remarks explaining this decision"></textarea>

                            <label class="flex items-start gap-2 text-xs text-slate-600">
                                <input type="checkbox"
                                       name="confirmed"
                                       value="1"
                                       required
                                       class="mt-0.5">

                                <span>
                                    I confirm this stage change after reviewing the case.
                                </span>
                            </label>

                            <button type="submit"
                                    class="w-full rounded-lg bg-[#9f1d20] px-4 py-3 text-sm font-bold text-white">
                                Confirm Stage Change
                            </button>
                        </form>
                    `;

                    attachAjaxHandlers(actionArea.querySelectorAll('.ajax-update-form'));
                } else {
                    actionArea.innerHTML = `
                        <p class="mt-3 text-xs leading-5 text-slate-500">
                            Review the uploaded documents above. The application progresses through
                            Checking, For Compliance, Rechecking, and Verified according to the
                            document review process.
                        </p>
                    `;
                }
            }

            function attachAjaxHandlers(forms) {
                forms.forEach(function (form) {
                    if (form.dataset.ajaxAttached === 'true') return;

                    form.dataset.ajaxAttached = 'true';

                    form.addEventListener('submit', async function (event) {
                        event.preventDefault();

                        const submitButton = form.querySelector('button[type="submit"]');
                        const feedback = form.querySelector('.ajax-feedback');

                        if (!submitButton || !feedback) return;

                        const originalButtonText = submitButton.textContent.trim();

                        submitButton.disabled = true;
                        submitButton.textContent = 'Saving...';

                        feedback.className = 'ajax-feedback hidden rounded-lg p-3 text-xs';
                        feedback.textContent = '';

                        try {
                            const response = await fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: new FormData(form)
                            });

                            let result;

                            try {
                                result = await response.json();
                            } catch {
                                throw new Error('The server returned an unexpected response. Please check the Laravel logs.');
                            }

                            if (!response.ok) {
                                let errorMessage = result.message || 'Unable to save the changes.';

                                if (result.errors) {
                                    const firstError = Object.values(result.errors).flat()[0];

                                    if (firstError) {
                                        errorMessage = firstError;
                                    }
                                }

                                throw new Error(errorMessage);
                            }

                            showFeedback(feedback, result.message, true);

                            if (form.dataset.ajaxType === 'document') {

                                // Update all matching document status labels.
                                document.querySelectorAll(
                                    `[data-document-status="${result.document_id}"]`
                                ).forEach(function (badge) {
                                    badge.textContent = result.document_status_label;
                                });

                                // Update document remarks.
                                document.querySelectorAll(
                                    `[data-document-remarks="${result.document_id}"]`
                                ).forEach(function (remarksDisplay) {
                                    remarksDisplay.textContent = result.remarks || '';
                                    remarksDisplay.classList.toggle('hidden', !result.remarks);
                                });

                                // Update overall application status.
                                if (result.application_status) {
                                    updateApplicationStatus(
                                        result.application_status,
                                        result.application_status_label
                                    );

                                    updateWorkflowControls(result.application_status);
                                }
                            }

                            if (form.dataset.ajaxType === 'workflow') {
                                updateApplicationStatus(
                                    result.application_status,
                                    result.application_status_label
                                );

                                updateWorkflowControls(result.application_status);
                            }

                        } catch (error) {
                            showFeedback(feedback, error.message, false);
                        } finally {
                            submitButton.disabled = false;
                            submitButton.textContent = originalButtonText;
                        }
                    });
                });
            }

            attachAjaxHandlers(document.querySelectorAll('.ajax-update-form'));
        });
    </script>

    <style>
        /*
         * Native dialog uses the browser's top layer.
         * It stays above the page and is not clipped by the table container.
         */
        .document-review-dialog {
            max-height: 70vh;
            overflow-y: auto;
        }

        .document-review-dialog::backdrop {
            background: rgb(15 23 42 / 45%);
        }

        .document-review-dialog[open] {
            animation: reviewPopupIn 150ms ease-out;
        }

        @keyframes reviewPopupIn {
            from {
                opacity: 0;
                transform: translateY(6px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>
</x-personnel-layout>
