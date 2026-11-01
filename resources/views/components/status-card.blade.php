@props(['label', 'count', 'description' => null, 'href' => null])
@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'block rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-red-200']) }}>
@else
<div {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-4 shadow-sm']) }}>
@endif
    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $count }}</p>
    @if($description)<p class="mt-1 text-xs text-slate-500">{{ $description }}</p>@endif
@if($href)</a>@else</div>@endif
