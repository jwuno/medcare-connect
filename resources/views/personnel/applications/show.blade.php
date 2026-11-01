
<x-personnel-layout>
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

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

        <span class="rounded-full bg-red-50 px-4 py-2 text-sm font-bold text-[#9f1d20]">
            {{ $application->personnelStatus() }}
        </span>
    </div>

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

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_360px]">

        <div class="space-y-6">

            {{-- CLIENT INFORMATION --}}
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
                        <div>
                            <p class="text-xs font-semibold uppercase text-slate-400">
                                {{ $label }}
                            </p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $value ?: '—' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- MEDICAL ASSISTANCE --}}
            <section class="rounded-2xl border bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold">Medical Assistance</h2>

                <p class="mt-4 whitespace-pre-line text-sm text-slate-700">
                    {{ $application->medical_assistance_purpose }}
                </p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase text-slate-400">Occupation</p>
                        <p class="font-semibold">
                            {{ $application->occupation ?: '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Income</p>
                        <p class="font-semibold">
                            {{ $application->income !== null ? number_format((float) $application->income, 2) : '—' }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- DOCUMENTS --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold">Uploaded Documents</h2>

                <p class="mt-1 text-sm text-slate-500">
                    Review each document individually. Decisions are locked after verification.
                </p>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="border-b text-xs uppercase text-slate-400">
                            <tr>
                                <th class="px-3 py-2">Document</th>
                                <th class="px-3 py-2">File</th>
                                <th class="px-3 py-2">Status</th>
                                <th class="px-3 py-2">Action</th>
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
                                            <span class="text-xs font-semibold text-slate-600">Physical copy received — no digital file</span>
                                        @elseif(in_array($application->status, ['approved_for_endorsement', 'pgo_funding'], true))
                                            <span class="text-xs font-semibold text-slate-500">File access locked after endorsement</span>
                                        @else
                                            <details class="max-w-full">
                                                <summary class="cursor-pointer break-words text-xs font-semibold text-[#9f1d20] underline">Preview document · {{ $doc->original_name ?: $doc->document_type }}</summary>
                                                <div class="mt-3 rounded-lg border bg-slate-50 p-3">
                                                    @php($docMime = \Illuminate\Support\Facades\Storage::disk('private_documents')->mimeType($doc->file_path) ?? '')
                                                    @if(str_starts_with($docMime, 'image/'))
                                                        <a href="{{ route('documents.preview', $doc) }}" target="_blank" rel="noopener" class="block" title="Open full-size preview">
                                                            <img src="{{ route('documents.preview', $doc) }}" alt="{{ $doc->document_type }} preview" loading="lazy" class="mx-auto max-h-[32rem] w-auto max-w-full rounded-lg border bg-white object-contain">
                                                        </a>
                                                    @elseif($docMime === 'application/pdf')
                                                        <iframe src="{{ route('documents.preview', $doc) }}" title="{{ $doc->document_type }} preview" class="h-[32rem] w-full rounded-lg border bg-white"></iframe>
                                                    @else
                                                        <p class="text-xs text-slate-600">This file type cannot be previewed in the page.</p>
                                                        <a href="{{ route('documents.preview', $doc) }}" target="_blank" rel="noopener" class="mt-2 inline-block text-xs font-bold text-[#9f1d20] underline">Open file</a>
                                                    @endif
                                                    <a href="{{ route('documents.download', $doc) }}" class="mt-3 inline-block rounded-lg border bg-white px-3 py-2 text-xs font-bold text-slate-700">Download file</a>
                                                </div>
                                            </details>
                                        @endif
                                    </td>

                                    <td class="px-3 py-3">
                                        <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold">
                                            {{ ucfirst(str_replace('_', ' ', $doc->status)) }}
                                        </span>
                                    </td>

                                    <td class="px-3 py-3">
                                        <details>
                                            <summary class="cursor-pointer text-xs font-bold text-red-800">
                                                Review
                                            </summary>

                                            @if(in_array($application->status, [
                                                'submitted',
                                                'checking',
                                                'for_compliance',
                                                'rechecking',
                                            ], true))
                                                <form method="POST"
                                                      action="{{ route('personnel.applications.documents.update', [$application, $doc]) }}"
                                                      class="mt-3 min-w-52 space-y-2">
                                                    @csrf

                                                    <select name="status"
                                                            class="w-full rounded-lg border px-3 py-2 text-sm">
                                                        <option value="pending" @selected($doc->status === 'pending')>
                                                            Pending
                                                        </option>
                                                        <option value="verified" @selected($doc->status === 'verified')>
                                                            Verified
                                                        </option>
                                                        <option value="for_compliance" @selected($doc->status === 'for_compliance')>
                                                            For Compliance
                                                        </option>
                                                    </select>

                                                    <textarea name="remarks"
                                                              rows="2"
                                                              placeholder="Remarks / compliance instructions"
                                                              class="w-full rounded-lg border px-3 py-2 text-sm">{{ $doc->remarks }}</textarea>

                                                    <button class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-bold text-white">
                                                        Save Decision
                                                    </button>
                                                </form>
                                            @else
                                                <p class="mt-2 text-xs text-slate-500">
                                                    Locked — application has moved beyond document checking.
                                                </p>
                                            @endif

                                            @if($doc->remarks)
                                                <p class="mt-2 text-xs text-amber-700">
                                                    {{ $doc->remarks }}
                                                </p>
                                            @endif
                                        </details>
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
            </section>

            @if(in_array($application->status, ['submitted', 'checking', 'for_compliance', 'rechecking'], true) && in_array(auth('personnel')->user()?->role, ['personnel', 'supervisor'], true) && (int) $application->assigned_social_worker_id === (int) auth('personnel')->id())
                <section class="rounded-2xl border bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold">Request Additional Document</h2>
                    <p class="mt-1 text-sm text-slate-500">Name the exact document required and explain why it is needed. Applicants will only be able to upload against an open request.</p>
                    <form method="POST" action="{{ route('personnel.applications.documents.request-additional', $application) }}" class="mt-4 space-y-3">
                        @csrf
                        <div><label class="block text-sm font-semibold">Document name</label><input name="document_name" required maxlength="150" placeholder="e.g., PGO/PCO Letter" class="mt-1 w-full rounded-lg border px-3 py-2"></div>
                        <div><label class="block text-sm font-semibold">Reason / instructions</label><textarea name="reason" required minlength="5" maxlength="2000" rows="3" placeholder="Explain what is needed and any correction instructions." class="mt-1 w-full rounded-lg border px-3 py-2"></textarea></div>
                        <button class="rounded-lg bg-red-800 px-4 py-2 text-sm font-bold text-white">Send Document Request</button>
                    </form>
                    @if($application->additionalDocumentRequests->isNotEmpty())
                        <div class="mt-4 space-y-2">@foreach($application->additionalDocumentRequests as $requestItem)<div class="rounded-lg border p-3 text-sm"><p class="font-semibold">{{ $requestItem->document_name }} — {{ ucfirst($requestItem->status) }}</p><p class="mt-1 text-slate-600">{{ $requestItem->reason }}</p><p class="mt-1 text-xs text-slate-500">Requested by {{ $requestItem->requester?->name ?? 'PSWDO' }} · {{ $requestItem->requested_at?->format('M d, Y h:i A') }}</p></div>@endforeach</div>
                    @endif
                </section>
            @endif

            {{-- FAMILY AND HISTORY --}}
            <section x-data="{ activeTab: 'family' }"
                     class="rounded-2xl border bg-white p-5 shadow-sm">

                <div class="flex gap-2 border-b pb-3">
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
                        Application History
                    </button>
                </div>

                <div x-show="activeTab === 'family'" class="pt-4">
                    <h2 class="text-lg font-bold">Family Composition</h2>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b text-left text-xs uppercase text-slate-400">
                                    <th class="py-3">Name</th>
                                    <th>Relationship</th>
                                    <th>Age</th>
                                    <th>Occupation / Income</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($application->familyMembers as $member)
                                    <tr class="border-b">
                                        <td class="py-3">{{ $member->name }}</td>
                                        <td>{{ $member->relationship_to_client }}</td>
                                        <td>{{ $member->age ?? '—' }}</td>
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

                <div x-show="activeTab === 'history'" x-cloak class="pt-4">
                    <h2 class="text-lg font-bold">Status History</h2>

                    <div class="mt-4 space-y-4">
                        @foreach($application->statusHistories->sortBy('created_at') as $history)
                            <div class="border-l-2 border-red-200 pl-4">
                                <p class="font-semibold">
                                    {{ $history->to_status === 'submitted'
                                        ? 'Pending for Checking'
                                        : ($history->to_status === 'checking'
                                            ? 'Checking Application'
                                            : ($history->to_status === 'for_compliance'
                                                ? 'For Compliance'
                                                : ($history->to_status === 'rechecking'
                                                    ? 'Pending for Rechecking'
                                                    : ($history->to_status === 'verified'
                                                        ? 'Verified'
                                                        : ($history->to_status === 'approved_for_endorsement'
                                                            ? 'Approved for Endorsement to PGO'
                                                            : ($history->to_status === 'pgo_funding'
                                                                ? 'Awaiting for Assistance Release'
                                                                : ($history->to_status === 'expired' ? 'Expired' : $history->to_status)))))))
                                    }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    {{ $history->created_at->format('M d, Y h:i A') }}
                                    · {{ $history->user?->name ?? 'System' }}
                                </p>

                                @if($history->remarks)
                                    <p class="mt-1 text-sm text-slate-600">
                                        {{ $history->remarks }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- BENEFICIARY-WIDE HISTORY ACROSS ALL REPRESENTATIVES / SUBMISSION CHANNELS --}}
            <section class="rounded-2xl border bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold">Beneficiary Application History</h2>
                <p class="mt-1 text-sm text-slate-500">Select an application to review its status, documents, and personnel actions.</p>
                <div class="mt-4 max-h-[28rem] overflow-y-auto overscroll-contain divide-y rounded-xl border">
                    @forelse($beneficiaryApplications as $historyApplication)
                        <details class="group p-4">
                            <summary class="flex cursor-pointer list-none flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                <div class="min-w-0">
                                    <p class="break-words font-bold">{{ $historyApplication->reference_number }} @if($historyApplication->id === $application->id)<span class="text-xs font-semibold text-red-800">(Current)</span>@endif</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $historyApplication->created_at?->format('M d, Y h:i A') }} · {{ $historyApplication->submission_channel === 'walk_in' ? 'Walk-in' : 'Applicant Portal' }} · {{ $historyApplication->relationship_to_client }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-3">
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold">{{ $historyApplication->personnelStatus() }}</span>
                                    <span class="rounded-lg border px-3 py-2 text-xs font-bold text-red-800 group-open:hidden">Review</span>
                                    <span class="hidden rounded-lg border px-3 py-2 text-xs font-bold text-slate-600 group-open:inline-block">Close</span>
                                </div>
                            </summary>
                            <div class="mt-4 space-y-4 border-t pt-4">
                                <p class="text-xs text-slate-500">@if($historyApplication->submission_channel === 'walk_in') Recorded by PSWDO personnel: {{ $historyApplication->creator?->name ?? $historyApplication->user?->name ?? 'Unknown' }} @else Applicant account: {{ $historyApplication->user?->name ?? 'Unknown' }} @endif</p>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Status / Personnel Actions</p>
                                    <div class="mt-2 space-y-2">
                                        @forelse($historyApplication->statusHistories->sortBy('created_at') as $event)
                                            <div class="border-l-2 border-red-200 pl-3">
                                                <p class="text-sm font-semibold">{{ str($event->to_status ?? 'action')->replace('_', ' ')->title() }} — {{ $event->action }}</p>
                                                <p class="text-xs text-slate-500">{{ $event->created_at?->format('M d, Y h:i A') }} · {{ $event->user?->name ?? 'System' }}</p>
                                                @if($event->remarks)<p class="mt-1 text-sm text-slate-600">{{ $event->remarks }}</p>@endif
                                            </div>
                                        @empty
                                            <p class="text-sm text-slate-500">No status events recorded.</p>
                                        @endforelse
                                    </div>
                                </div>
                                @if($historyApplication->documents->isNotEmpty())
                                    <div class="border-t pt-3">
                                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Document / Replacement History</p>
                                        <ul class="mt-2 space-y-1">
                                            @foreach($historyApplication->documents->sortBy('created_at') as $historyDoc)
                                                <li class="text-sm">{{ $historyDoc->document_type }} — <span class="font-semibold">{{ str($historyDoc->status)->replace('_',' ')->title() }}</span>@if($historyDoc->replaces_document_id) <span class="text-xs text-slate-500">(replacement for document #{{ $historyDoc->replaces_document_id }})</span>@endif <span class="text-xs text-slate-500">· {{ $historyDoc->created_at?->format('M d, Y h:i A') }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if($historyApplication->additionalDocumentRequests->isNotEmpty())
                                    <div class="border-t pt-3">
                                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Additional Document Requests</p>
                                        @foreach($historyApplication->additionalDocumentRequests as $requestItem)
                                            <p class="mt-1 text-sm">{{ $requestItem->document_name }} — {{ ucfirst($requestItem->status) }}: {{ $requestItem->reason }}</p>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </details>
                    @empty
                        <p class="p-4 text-sm text-slate-500">No beneficiary history found.</p>
                    @endforelse
                </div>
            </section>

        </div> {{-- End of left-side application details --}}

        <aside class="space-y-6">
            {{-- RIGHT-SIDE CASE CONTROLS --}}

            {{-- UNRESOLVED CASE CONTROL --}}
            @if(in_array(auth('personnel')->user()?->role, ['personnel', 'supervisor', 'admin'], true) && (auth('personnel')->user()?->role !== 'personnel' || (int) $application->assigned_social_worker_id === (int) auth('personnel')->id()))
                <section class="rounded-2xl border bg-white p-6 shadow-sm">
                    <h2 class="font-bold">Beneficiary Case Resolution</h2>
                    <p class="mt-2 text-sm text-slate-500">An unresolved-case flag blocks new applications for this beneficiary until authorized staff resolve it.</p>
                    <p class="mt-2 text-sm font-semibold">Current flag: {{ $application->unresolved_case ? 'Unresolved' : 'No unresolved-case flag' }}</p>
                    @if($application->unresolved_case && $application->unresolved_case_remarks)<p class="mt-2 text-sm text-amber-800">{{ $application->unresolved_case_remarks }}</p>@endif
                    <form method="POST" action="{{ route('personnel.applications.unresolved-case.update', $application) }}" class="mt-3 space-y-3">
                        @csrf
                        <select name="action" required class="w-full rounded-lg border px-3 py-2"><option value="mark">Mark beneficiary case unresolved</option><option value="resolve">Resolve unresolved case</option></select>
                        <textarea name="remarks" required minlength="3" maxlength="2000" rows="2" placeholder="Reason / resolution notes" class="w-full rounded-lg border px-3 py-2"></textarea>
                        <button class="rounded-lg border px-3 py-2 text-sm font-bold">Save Case Resolution</button>
                    </form>
                </section>
            @endif

            {{-- APPLICANT ACCOUNT --}}
            <section class="rounded-2xl border bg-white p-6 shadow-sm">
                <h2 class="font-bold">{{ $application->user?->role === 'applicant' ? 'Applicant Account' : 'Submission Attribution' }}</h2>

                @if($application->user?->role === 'applicant')
                    <p class="mt-2 text-sm text-slate-500">Reset access for the account that submitted this application. The temporary password is shown once.</p>
                @else
                    <p class="mt-2 text-sm text-slate-500">This record was entered by PSWDO personnel as a walk-in application; it is not linked to an applicant portal account.</p>
                @endif

                @if(session('password_reset'))
                    <div class="mt-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-900">
                        {{ session('password_reset') }}
                    </div>
                @endif

                <div class="mt-3 rounded-lg bg-slate-50 p-3 text-sm">
                    <p><span class="font-semibold">Submission channel:</span> {{ $application->submission_channel === 'walk_in' ? 'Walk-in' : 'Applicant Portal' }}</p>
                    @if($application->submission_channel === 'walk_in')
                        <p class="mt-1"><span class="font-semibold">Recorded by PSWDO personnel:</span> {{ $application->creator?->name ?? $application->user?->name ?? 'Unknown' }}</p>
                    @else
                        <p class="mt-1"><span class="font-semibold">Applicant account:</span> {{ $application->user?->name ?? 'Unknown' }}</p>
                    @endif
                    @if($application->representative_name)
                        <div class="mt-3 rounded-lg border border-slate-200 p-3"><p class="font-semibold">Representative Information</p>
                            <p class="mt-1">{{ $application->representative_name }}</p>
                            <p class="mt-1">Date of Birth: {{ $application->representative_birthdate?->format('M d, Y') ?? 'Not recorded' }}</p>
                            <p class="mt-1">Sex: {{ $application->representative_sex ?? 'Not recorded' }} · Civil Status: {{ $application->representative_civil_status ?? 'Not recorded' }}</p>
                            <p class="mt-1">Relationship: {{ $application->representative_relationship ?? $application->relationship_to_client }}</p>
                            <p class="mt-1">Contact: {{ $application->representative_contact_number ?? 'Not recorded' }}</p>
                            <p class="mt-1">Address: {{ collect([$application->representative_address_house_street,$application->representative_address_barangay,$application->representative_address_municipality,$application->representative_address_province,$application->representative_address_zip])->filter()->implode(', ') ?: 'Not recorded' }}</p>
                        </div>
                    @endif
                </div>

                @if($application->user?->role === 'applicant')
                    <form method="POST"
                          action="{{ route('personnel.applications.applicant.reset-password', [$application, $application->user]) }}"
                          class="mt-3"
                          onsubmit="return confirm('Reset this applicant account password?')">
                        @csrf

                        <button class="w-full rounded-lg border border-amber-300 px-3 py-2 text-sm font-bold text-amber-800">
                            Reset Applicant Password
                        </button>
                    </form>
                @endif
            </section>

            {{-- CASE ASSIGNMENT --}}
            <section class="rounded-2xl border bg-white p-6 shadow-sm">
                <h2 class="font-bold">Case Assignment</h2>

                <p class="mt-2 text-sm text-slate-500">
                    Each case can be assigned to one responsible social worker.
                </p>

                @php($me = auth('personnel')->user())
                @php($isSupervisor = $me?->role === 'supervisor')
                @php($isPersonnel = $me?->role === 'personnel')

                @if(!$application->assigned_social_worker_id)
                    @if(in_array($me?->role, ['personnel', 'supervisor'], true))
                        <form method="POST"
                              action="{{ route('personnel.applications.assignment.update', $application) }}"
                              class="mt-4"
                              onsubmit="return confirm('Claim this unassigned case?')">
                            @csrf
                            <input type="hidden" name="action" value="claim">
                            <input type="hidden" name="confirmed" value="1">

                            <button class="w-full rounded-lg bg-slate-900 px-4 py-3 text-sm font-bold text-white">
                                Claim This Case
                            </button>
                        </form>
                    @endif
                @else
                    <div class="mt-4 rounded-lg bg-slate-50 p-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Currently assigned to
                        </p>

                        <p class="mt-1 text-sm font-bold text-slate-900">
                            {{ $application->assignedSocialWorker?->name ?? 'Unassigned' }}
                        </p>
                    </div>
                @endif

                @if($isPersonnel)
                    <p class="mt-3 text-xs leading-5 text-slate-500">
                        You can claim an unassigned case and process cases assigned to you.
                        Assignment transfers and releases are managed by a supervisor.
                    </p>
                @endif

                @if($isSupervisor)
                    <div class="mt-5 border-t border-slate-200 pt-4">
                        <h3 class="text-sm font-bold text-slate-900">
                            Supervisor Assignment Controls
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Use these controls only when a case needs to be transferred
                            to another active worker or returned to the unassigned queue.
                        </p>

                        @if($application->assigned_social_worker_id)
                            <details class="mt-4 rounded-lg border border-slate-200 p-3">
                                <summary class="cursor-pointer text-sm font-bold text-red-800">
                                    Reassign or release case
                                </summary>

                                <form method="POST"
                                      action="{{ route('personnel.applications.assignment.update', $application) }}"
                                      class="mt-4 space-y-3"
                                      onsubmit="return confirm('Confirm this case assignment change?')">
                                    @csrf

                                    <select name="action"
                                            id="assignment_action"
                                            required
                                            class="w-full rounded-lg border-slate-300 text-sm">
                                        <option value="reassign">Reassign to another worker</option>
                                        <option value="release">Release to unassigned queue</option>
                                    </select>

                                    <div id="reassign_worker_field">
                                        <label for="assigned_social_worker_id"
                                               class="mb-1 block text-xs font-semibold text-slate-700">
                                            New assignee
                                        </label>

                                        <select name="assigned_social_worker_id"
                                                id="assigned_social_worker_id"
                                                class="w-full rounded-lg border-slate-300 text-sm">
                                            <option value="">Choose active worker</option>

                                            @foreach($socialWorkers as $worker)
                                                @if($worker->id !== $application->assigned_social_worker_id)
                                                    <option value="{{ $worker->id }}">
                                                        {{ $worker->name }}
                                                        ({{ ucfirst($worker->role) }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="assignment_reason"
                                               class="mb-1 block text-xs font-semibold text-slate-700">
                                            Reason (required)
                                        </label>

                                        <textarea name="reason"
                                                  id="assignment_reason"
                                                  required
                                                  minlength="5"
                                                  maxlength="1000"
                                                  rows="3"
                                                  placeholder="Explain why this assignment change is necessary."
                                                  class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                                    </div>

                                    <label class="flex items-start gap-2 text-xs text-slate-600">
                                        <input type="checkbox"
                                               name="confirmed"
                                               value="1"
                                               required
                                               class="mt-0.5 rounded border-slate-300">
                                        <span>
                                            I confirm this assignment change and understand
                                            that it will be recorded in the assignment history.
                                        </span>
                                    </label>

                                    <button type="submit"
                                            class="w-full rounded-lg bg-red-800 px-4 py-3 text-sm font-bold text-white hover:bg-red-900">
                                        Confirm Assignment Change
                                    </button>
                                </form>
                            </details>
                        @else
                            <p class="mt-3 rounded-lg bg-amber-50 p-3 text-xs leading-5 text-amber-900">
                                This case is currently unassigned. Claim it if you will handle it,
                                or leave it available for an eligible worker.
                            </p>
                        @endif
                    </div>
                @endif
            </section>

            {{-- WORKFLOW STATUS --}}
            <section class="rounded-2xl border bg-white p-6 shadow-sm">
                <h2 class="font-bold">Workflow Status</h2>

                <p class="mt-2 text-sm text-slate-500">
                    The checking status is updated automatically from the uploaded document statuses.
                </p>

                <div class="mt-4 rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase text-slate-400">
                        Current Status
                    </p>

                    <p class="mt-1 font-bold text-[#9f1d20]">
                        {{ $application->personnelStatus() }}
                    </p>
                </div>

                @if(in_array($application->status, [
                    'verified',
                    'approved_for_endorsement',
                    'pgo_funding',
                ], true))
                    @if($application->status !== 'pgo_funding')
                        <form method="POST"
                              action="{{ route('personnel.applications.status.update', $application) }}"
                              class="mt-4 space-y-3">
                            @csrf

                            <select name="status"
                                    class="w-full rounded-lg border px-3 py-3">
                                @if($application->status === 'verified')
                                    <option value="approved_for_endorsement">
                                        Approved for Endorsement to PGO
                                    </option>
                                @elseif($application->status === 'approved_for_endorsement')
                                    <option value="pgo_funding">Awaiting for Assistance Release</option>
                                @endif
                            </select>

                            <textarea name="remarks"
                                      rows="3"
                                      class="w-full rounded-lg border px-3 py-3"
                                      placeholder="Required remarks explaining this decision"
                                      required
                                      minlength="3"></textarea>

                            <label class="flex gap-2 text-xs text-slate-600">
                                <input type="checkbox"
                                       name="confirmed"
                                       value="1"
                                       required>
                                I confirm this stage change after reviewing the case.
                            </label>

                            <button class="w-full rounded-lg bg-[#9f1d20] px-4 py-3 text-sm font-bold text-white">
                                Confirm Stage Change
                            </button>
                        </form>
                    @else
                        <p class="mt-4 text-sm text-slate-500">This application is Awaiting for Assistance Release. The applicant must confirm actual receipt before the three-month reapplication period begins.</p>
                        @if($application->assistance_received_at)
                            <div class="mt-3 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800">Receipt confirmed {{ $application->assistance_received_at->format('M d, Y h:i A') }}. Next eligibility date: {{ $application->nextReapplicationDate()?->format('M d, Y') }}.</div>
                            @if(in_array(auth('personnel')->user()?->role, ['personnel','supervisor','admin'], true))
                                <form method="POST" action="{{ route('personnel.applications.assistance-confirmation', $application) }}" class="mt-3 space-y-2" onsubmit="return confirm('Reverse the assistance receipt confirmation and clear the eligibility countdown?')">@csrf<input type="hidden" name="action" value="reverse"><textarea name="remarks" required minlength="5" maxlength="2000" rows="2" placeholder="Reason for correcting the confirmation" class="w-full rounded-lg border px-3 py-2"></textarea><button class="rounded-lg border border-red-300 px-3 py-2 text-xs font-bold text-red-800">Reverse Receipt Confirmation</button></form>
                            @endif
                        @else
                            <p class="mt-2 text-sm font-semibold text-amber-800">Awaiting applicant confirmation of assistance receipt.</p>
                            @if(in_array(auth('personnel')->user()?->role, ['personnel','supervisor','admin'], true))
                                <form method="POST" action="{{ route('personnel.applications.assistance-confirmation', $application) }}" class="mt-3 space-y-2">@csrf<input type="hidden" name="action" value="confirm"><textarea name="remarks" required minlength="5" maxlength="2000" rows="2" placeholder="Reason and verification details" class="w-full rounded-lg border px-3 py-2"></textarea><button class="rounded-lg bg-[#9f1d20] px-3 py-2 text-xs font-bold text-white">Confirm Receipt on Behalf of Beneficiary</button></form>
                            @endif
                        @endif
                    @endif
                @else
                    <p class="mt-4 text-xs text-slate-500">
                        Review the uploaded documents above. The application will move
                        through Checking, For Compliance, Rechecking, and Verified
                        according to the document review process.
                    </p>
                @endif

                @if(!in_array($application->status, ['pgo_funding', 'rejected', 'withdrawn', 'cancelled'], true) && in_array(auth('personnel')->user()?->role, ['personnel', 'supervisor'], true) && (int) $application->assigned_social_worker_id === (int) auth('personnel')->id())
                    <div class="mt-5 border-t border-slate-200 pt-4">
                        <h3 class="font-bold text-slate-800">Close Application Early</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Use only for a documented rejection, applicant withdrawal, or administrative cancellation. This does not start the Awaiting for Assistance Release waiting period. Add an unresolved-case flag separately if the case still requires resolution.</p>
                        <form method="POST" action="{{ route('personnel.applications.status.update', $application) }}" class="mt-3 space-y-3" onsubmit="return confirm('Close this application? This action will be recorded in the history.')">
                            @csrf
                            <select name="status" required class="w-full rounded-lg border px-3 py-2"><option value="">Select closure outcome</option><option value="rejected">Rejected</option><option value="withdrawn">Withdrawn</option><option value="cancelled">Cancelled</option></select>
                            <textarea name="remarks" required minlength="3" maxlength="2000" rows="3" placeholder="Required reason for closing the application" class="w-full rounded-lg border px-3 py-2"></textarea>
                            <label class="flex gap-2 text-xs text-slate-600"><input type="checkbox" name="confirmed" value="1" required> I confirm this early closure and understand it will be recorded.</label>
                            <button class="w-full rounded-lg border border-red-300 px-4 py-3 text-sm font-bold text-red-800">Confirm Early Closure</button>
                        </form>
                    </div>
                @endif

                {{-- PRINT GIS FORM --}}
                <div class="mt-5 border-t border-slate-200 pt-4">
                    <button
                        type="button"
                        onclick="printGis('{{ route('personnel.applications.print-gis', $application) }}')"
                        class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                    >
                        Print GIS Form
                    </button>

                    <p class="mt-2 text-xs text-slate-500">
                        Opens the print dialog for this application's General Intake Sheet.
                    </p>
                </div>
            </section>

        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const actionSelect = document.getElementById('assignment_action');
    const workerField = document.getElementById('reassign_worker_field');
    const workerSelect = document.getElementById('assigned_social_worker_id');

    if (actionSelect && workerField && workerSelect) {
        function updateAssignmentFields() {
            const isReassign = actionSelect.value === 'reassign';

            workerField.hidden = !isReassign;
            workerSelect.required = isReassign;

            if (!isReassign) {
                workerSelect.value = '';
            }
        }

        actionSelect.addEventListener('change', updateAssignmentFields);
        updateAssignmentFields();
    }
});

/*
 * Open the GIS document in a new tab.
 * The GIS page will trigger the browser's print dialog automatically.
 */
function printGis(url) {
    const printWindow = window.open(url, '_blank');

    if (!printWindow) {
        alert('Please allow pop-ups for this site to print the General Intake Sheet.');
    }
}
</script>
</x-personnel-layout>
