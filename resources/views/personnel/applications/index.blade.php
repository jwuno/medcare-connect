<x-personnel-layout>
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
    <div class="mb-5 flex justify-end"><a href="{{ route('personnel.applications.walk-in.create') }}" class="rounded-lg bg-red-800 px-4 py-2 text-sm font-bold text-white">+ Create Walk-in Application</a></div>
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.18em] text-[#9f1d20]">Case Management</p>
            <h1 class="mt-1 text-2xl font-bold">Applications</h1>
            <p class="mt-2 text-sm text-slate-500">Search and filter medical assistance cases.</p>
        </div>
    </div>

    <form class="mt-5 grid gap-3 rounded-2xl border bg-white p-4 shadow-sm sm:grid-cols-[1fr_220px_auto]">
        <input name="search" value="{{ request('search') }}" placeholder="Search reference, beneficiary, or contact" class="rounded-xl border px-4 py-3 placeholder:text-slate-400">
        <select name="status" class="rounded-xl border px-4 py-3">
            <option value="">All statuses</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" @selected(request('status')===$status)>
                    {{ match($status){
                        'submitted'=>'Pending for Checking',
                        'checking'=>'Checking Application',
                        'for_compliance'=>'For Compliance',
                        'rechecking'=>'Pending for Rechecking',
                        'verified'=>'Verified',
                        'approved_for_endorsement'=>'Approved for Endorsement to PGO',
                        'pgo_funding'=>'Awaiting for Assistance Release',
                        'rejected'=>'Rejected',
                        'withdrawn'=>'Withdrawn',
                        'cancelled'=>'Cancelled',
                        default=>$status
                    } }}
                </option>
            @endforeach
        </select>
        <button class="rounded-xl bg-[#9f1d20] px-5 py-3 font-bold text-white">Search</button>
    </form>

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('personnel.applications.index') }}" class="rounded-full border px-4 py-2 text-sm font-semibold {{ !request('process') && !request('status') ? 'border-[#9f1d20] bg-red-50 text-[#9f1d20]' : 'bg-white text-slate-600' }}">All Applications</a>
        <a href="{{ route('personnel.applications.index',['process'=>'checking']) }}" class="rounded-full border px-4 py-2 text-sm font-semibold {{ request('process')==='checking' ? 'border-[#9f1d20] bg-red-50 text-[#9f1d20]' : 'bg-white text-slate-600' }}">Checking</a>
        <a href="{{ route('personnel.applications.index',['process'=>'verified']) }}" class="rounded-full border px-4 py-2 text-sm font-semibold {{ request('process')==='verified' ? 'border-[#9f1d20] bg-red-50 text-[#9f1d20]' : 'bg-white text-slate-600' }}">Verified</a>
        <a href="{{ route('personnel.applications.index',['process'=>'endorsement']) }}" class="rounded-full border px-4 py-2 text-sm font-semibold {{ request('process')==='endorsement' ? 'border-[#9f1d20] bg-red-50 text-[#9f1d20]' : 'bg-white text-slate-600' }}">Endorsement to PGO</a>
        <a href="{{ route('personnel.applications.index',['process'=>'pgo']) }}" class="rounded-full border px-4 py-2 text-sm font-semibold {{ request('process')==='pgo' ? 'border-[#9f1d20] bg-red-50 text-[#9f1d20]' : 'bg-white text-slate-600' }}">Awaiting for Assistance Release</a>
    </div>

    <section class="mt-4 overflow-hidden rounded-2xl border bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] table-auto text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="w-40 px-5 py-4">Reference</th>
                        <th class="min-w-52 px-5 py-4">Beneficiary</th>
                        <th class="w-32 px-5 py-4">Relationship</th>
                        <th class="min-w-48 px-5 py-4">Submission / Submitter</th>
                        <th class="min-w-48 px-5 py-4">Status</th>
                        <th class="min-w-40 px-5 py-4">Assigned</th>
                        <th class="w-28 px-5 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($applications as $app)
                        <tr>
                            <td class="px-5 py-4 font-semibold">{{ $app->reference_number }}</td>
                            <td class="px-5 py-4">{{ $app->client->full_name }}<div class="text-xs text-slate-400">{{ $app->client->contact_number }}</div></td>
                            <td class="px-5 py-4">{{ $app->relationship_to_client }}</td>
                            <td class="px-5 py-4"><span class="font-semibold">{{ $app->submission_channel === 'walk_in' ? 'Walk-in' : 'Applicant Portal' }}</span><div class="text-xs text-slate-400">{{ $app->user?->name ?? 'Unknown' }}</div></td>
                            <td class="px-5 py-4"><span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-[#9f1d20]">{{ $app->personnelStatus() }}</span></td>
                            <td class="px-5 py-4">{{ $app->assignedSocialWorker?->name ?? 'Unassigned' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right"><a href="{{ route('personnel.applications.show',$app) }}" class="inline-flex items-center justify-center rounded-lg border border-red-200 px-3 py-2 font-bold text-[#9f1d20] transition hover:bg-red-50">Review <span class="ml-1" aria-hidden="true">→</span></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">No applications found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t p-4">{{ $applications->links() }}</div>
    </section>
</div>
</x-personnel-layout>
