@props([
    'title' => null,
    'subtitle' => null,
])

<section {{ $attributes->merge(['class' => 'hris-card p-5 sm:p-6']) }}>
    @if ($title)
        <div class="mb-4">
            <h2 class="text-base font-semibold text-navy-900">{{ $title }}</h2>
            @if ($subtitle)
                <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>
    @endif
    {{ $slot }}
</section>
