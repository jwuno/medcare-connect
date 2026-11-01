<x-applicant-pwa-layout>
    <div class="space-y-6">
        <div><p class="text-xs font-bold uppercase tracking-wider text-red-700">Applicant PWA</p><h1 class="mt-1 text-2xl font-bold text-[#182b49]">Notifications</h1><p class="mt-1 text-sm text-slate-600">Important updates related to your medical assistance applications.</p></div>
        @forelse($notifications as $notification)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><p class="font-bold text-slate-900">{{ $notification['title'] }}</p><p class="mt-2 text-sm leading-6 text-slate-600">{{ $notification['message'] }}</p><p class="mt-3 text-xs text-slate-400">{{ $notification['date']?->format('F d, Y h:i A') }}</p></article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">No notifications yet.</div>
        @endforelse
    </div>
</x-applicant-pwa-layout>
