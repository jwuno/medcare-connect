<x-applicant-pwa-layout>
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <div class="mb-8">
        <a href="{{ route('applicant.portal') }}" class="text-sm font-semibold text-[#9f1d20]">← Back to Portal</a>
        <p class="mt-5 text-xs font-bold uppercase tracking-[.18em] text-[#9f1d20]">Compliance</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ $application->reference_number }}</h1>
        <p class="mt-2 text-sm text-slate-500">Upload only the corrections and additional documents specifically requested by PSWDO. Submitted files are reviewed before the application can advance.</p>
    </div>
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" action="{{ route('applicant.application.compliance.submit', $application) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @foreach($application->documents->where('status', 'for_compliance') as $document)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-bold text-slate-900">Replace: {{ $document->document_type }}</p>
                @if($document->remarks)<p class="mt-2 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $document->remarks }}</p>@endif
                <input type="hidden" name="documents[{{ $document->id }}][id]" value="{{ $document->id }}">
                <input type="file" name="documents[{{ $document->id }}][file]" required accept=".pdf,.jpg,.jpeg,.png" class="mt-4 w-full rounded-xl border border-slate-300 px-4 py-3">
                <p class="mt-1 text-xs text-slate-500">PDF, JPG, or PNG; maximum 10 MB.</p>
            </section>
        @endforeach
        @foreach($application->additionalDocumentRequests as $requestItem)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-bold text-slate-900">Additional document requested: {{ $requestItem->document_name }}</p>
                <p class="mt-2 rounded-lg bg-amber-50 p-3 text-sm text-amber-900">{{ $requestItem->reason }}</p>
                <input type="file" name="additional_requests[{{ $requestItem->id }}][file]" required accept=".pdf,.jpg,.jpeg,.png" class="mt-4 w-full rounded-xl border border-slate-300 px-4 py-3">
                <p class="mt-1 text-xs text-slate-500">PDF, JPG, or PNG; maximum 10 MB.</p>
            </section>
        @endforeach
        @if($application->documents->where('status', 'for_compliance')->isEmpty() && $application->additionalDocumentRequests->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">There are no open document requests on this application. Please contact PSWDO personnel for clarification.</div>
        @endif
        <button class="w-full rounded-xl bg-[#9f1d20] px-5 py-4 font-bold text-white hover:bg-[#85181b]">SUBMIT REQUESTED DOCUMENTS FOR RECHECKING</button>
    </form>
</div>
</x-applicant-pwa-layout>
