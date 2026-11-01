<x-applicant-pwa-layout>
    <div class="space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-red-700">Applicant PWA</p>
            <h1 class="mt-1 text-2xl font-bold text-[#182b49]">Documentary Requirements</h1>
            <p class="mt-1 text-sm text-slate-600">View the documents commonly requested for medical assistance. PSWDO personnel may request additional documents during verification.</p>
        </div>
        @foreach($requirements as $type => $items)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-bold text-slate-900">{{ $type }}</h2>
                <ul class="mt-4 space-y-3">
                    @foreach($items as $item)
                        <li class="flex gap-3 text-sm leading-6 text-slate-700"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-red-700"></span><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-applicant-pwa-layout>
