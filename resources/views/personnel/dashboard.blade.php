<x-personnel-layout>
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
    <div><p class="text-xs font-bold uppercase tracking-[.18em] text-[#9f1d20]">PSWDO Personnel</p><h1 class="mt-1 text-2xl font-bold text-slate-900">Case Management Dashboard</h1><p class="mt-2 text-sm text-slate-500">Review, verify, assign, and endorse medical assistance applications.</p></div>
    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
        <x-status-card label="Checking" :count="($counts['submitted'] ?? 0) + ($counts['checking'] ?? 0) + ($counts['for_compliance'] ?? 0) + ($counts['rechecking'] ?? 0)" description="Pending, review, compliance" :href="route('personnel.applications.index',['process'=>'checking'])" />
        <x-status-card label="Verified" :count="$counts['verified'] ?? 0" :href="route('personnel.applications.index',['process'=>'verified'])" />
        <x-status-card label="Approved for Endorsement to PGO" :count="$counts['approved_for_endorsement'] ?? 0" :href="route('personnel.applications.index',['process'=>'endorsement'])" />
        <x-status-card label="Awaiting for Assistance Release" :count="$counts['pgo_funding'] ?? 0" :href="route('personnel.applications.index',['process'=>'pgo'])" />
        <x-status-card label="All Applications" :count="$totalApplications ?? array_sum($counts->toArray())" :href="route('personnel.applications.index')" />
    </div>
    <div class="mt-4 grid gap-5 lg:grid-cols-[1fr_320px]">
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm"><div class="flex items-center justify-between border-b p-5"><h2 class="font-bold">Recent Applications</h2><a href="{{ route('personnel.applications.index') }}" class="text-sm font-bold text-[#9f1d20]">View all</a></div><div class="divide-y">@forelse($recentApplications as $app)<a href="{{ route('personnel.applications.show',$app) }}" class="block p-5 hover:bg-slate-50"><div class="flex items-center justify-between gap-4"><div><p class="font-semibold">{{ $app->client->full_name }}</p><p class="text-xs text-slate-500">{{ $app->reference_number }} · {{ $app->submitted_at?->format('M d, Y') }}</p></div><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold">{{ $app->personnelStatus() }}</span></div></a>@empty<div class="p-8 text-center text-sm text-slate-500">No applications yet.</div>@endforelse</div></section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="font-bold">Assigned Cases</h2><div class="mt-4 space-y-3">@foreach($workload as $worker)<div class="flex justify-between rounded-lg bg-slate-50 p-3 text-sm"><span>{{ $worker->name }}</span><span class="font-bold">{{ $worker->active_cases_count }}</span></div>@endforeach</div></section>
    </div>
</div>
</x-personnel-layout>
