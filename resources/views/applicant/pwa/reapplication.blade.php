<x-applicant-pwa-layout>
<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="text-2xl font-bold">Reapplication Eligibility</h1>
    <p class="mt-2 text-sm text-slate-500">Eligibility is based on the beneficiary’s own case history across all representatives. The three-month waiting period starts when the applicant/account holder confirms that assistance was actually received.</p>
    <div class="mt-6 space-y-4">
        @forelse($clients as $client)
            @php
                $history = $client->applications;
                $funded = $history->whereNotNull('assistance_received_at')->sortByDesc('assistance_received_at')->first();
                $nextDate = $funded?->nextReapplicationDate();
                $active = $history->contains(fn ($item) => (in_array($item->status, ['submitted','checking','for_compliance','rechecking','verified','approved_for_endorsement'], true) || ($item->status === 'pgo_funding' && ! $item->assistance_received_at)));
                $unresolved = $history->contains(fn ($item) => $item->unresolved_case);
                $latestSelfApplication = $history->where('user_id', $user->id)->where('relationship_to_client', 'Self')->sortByDesc('created_at')->first();
                $strictChainBlocked = $latestSelfApplication && ($representativeAccountRestricted || in_array($client->id, $representativeRestrictedClientIds, true));
                $eligible = ! $active && ! $unresolved && (! $nextDate || now()->gte($nextDate)) && ! $strictChainBlocked;
            @endphp
            <div class="rounded-2xl border bg-white p-5 shadow-sm">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div>
                        <p class="font-bold">{{ $client->full_name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $history->count() }} application(s) on record across representatives</p>
                        @if($nextDate)<p class="mt-1 text-sm text-slate-500">Next eligible date based on confirmed assistance receipt: {{ $nextDate->format('M d, Y') }}</p>@else<p class="mt-1 text-sm text-slate-500">No assistance receipt confirmation has been recorded for this beneficiary yet.</p>@endif
                        @if($active)<p class="mt-2 text-sm font-semibold text-amber-700">Not eligible yet: an application is still being processed.</p>@elseif($strictChainBlocked)<p class="mt-2 text-sm font-semibold text-amber-700">You temporarily cannot apply for yourself after representing another beneficiary whose assistance receipt was confirmed. You may still represent another eligible beneficiary.</p>@elseif($unresolved)<p class="mt-2 text-sm font-semibold text-amber-700">Not eligible yet: PSWDO must resolve an outstanding case.</p>@elseif(! $eligible)<p class="mt-2 text-sm font-semibold text-amber-700">Not eligible until the date shown above.</p>@else<p class="mt-2 text-sm font-semibold text-green-700">Eligible to reapply, subject to final validation at submission.</p>@endif
                    </div>
                    @if($eligible)<a href="{{ route('applicant.application.create', ['client' => $client->id]) }}" class="inline-flex rounded-lg bg-red-800 px-4 py-2 text-sm font-bold text-white">Start Application</a>@endif
                </div>
            </div>
        @empty
            <p class="text-slate-500">No beneficiary application history yet.</p>
        @endforelse
    </div>
</div>
</x-applicant-pwa-layout>
