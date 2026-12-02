@props([
    'title',
    'description' => null,
    'breadcrumb' => [],
])

<div class="mb-6">
    @if (! empty($breadcrumb))
        <nav class="mb-2 flex items-center gap-1 text-xs text-slate-500" aria-label="Breadcrumb">
            @foreach ($breadcrumb as $item)
                @if (! $loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-navy-700">{{ $item['label'] }}</a>
                    <span>/</span>
                @else
                    <span class="font-medium text-slate-700">{{ $item['label'] }}</span>
                @endif
            @endforeach
        </nav>
    @endif
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-navy-900">{{ $title }}</h1>
            @if ($description)
                <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
            @endif
        </div>
        {{ $actions ?? '' }}
    </div>
</div>
