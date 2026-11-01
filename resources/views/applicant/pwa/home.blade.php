<x-applicant-pwa-layout>
    <div class="space-y-6">
        <section class="rounded-3xl bg-[#9f1d20] p-6 text-white shadow-sm sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-red-100">Provincial Social Welfare and Development Office</p>
            <h1 class="mt-3 text-3xl font-bold leading-tight">Medical Assistance Applicant Portal</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-red-50">Submit your initial information, review documentary requirements, and monitor your medical assistance application through the applicant portal.</p>
            <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <a href="{{ route('applicant.application.create') }}" class="rounded-xl bg-white px-4 py-3 text-center text-sm font-bold text-[#9f1d20] shadow-sm hover:bg-red-50">Submit Digital General Intake</a>
                <a href="{{ route('applicant.login') }}" class="rounded-xl border border-white/40 px-4 py-3 text-center text-sm font-bold text-white hover:bg-white/10">Applicant Login</a>
            </div>
        </section>

        <section class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <a href="{{ route('applicant.requirements') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:border-red-200"><p class="text-sm font-bold text-slate-900">Requirements</p><p class="mt-1 text-xs text-slate-500">Know what to prepare.</p></a>
            <a href="{{ route('applicant.status') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:border-red-200"><p class="text-sm font-bold text-slate-900">Check Status</p><p class="mt-1 text-xs text-slate-500">Track an application.</p></a>
            <a href="{{ route('applicant.login') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:border-red-200"><p class="text-sm font-bold text-slate-900">Notifications</p><p class="mt-1 text-xs text-slate-500">View account updates.</p></a>
            <a href="{{ route('applicant.login') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:border-red-200"><p class="text-sm font-bold text-slate-900">Reapplication</p><p class="mt-1 text-xs text-slate-500">Check eligibility.</p></a>
        </section>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm leading-6 text-slate-600 shadow-sm">
            <span class="font-semibold text-slate-800">Important:</span> Online submission supports the PSWDO process. Original documentary requirements, interviews, assessment, social investigation, and other office procedures may still be required during case processing.
        </div>
    </div>
</x-applicant-pwa-layout>
