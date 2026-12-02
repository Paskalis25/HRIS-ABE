@props([
    'label',
    'value',
    'href' => null,
    'icon' => null,
])

@if ($href)
    <a href="{{ $href }}" class="hris-card block p-5 transition hover:border-navy-300 hover:shadow-md">
        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $label }}</p>
        <p class="mt-2 text-2xl font-semibold text-navy-900">{{ $value }}</p>
    </a>
@else
    <div class="hris-card p-5">
        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $label }}</p>
        <p class="mt-2 text-2xl font-semibold text-navy-900">{{ $value }}</p>
    </div>
@endif
