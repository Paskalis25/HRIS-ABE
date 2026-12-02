@props([
    'type' => 'status',
    'message',
])

@if ($message)
    @php
        $classes = $type === 'error'
            ? 'border-maroon-200 bg-maroon-50 text-maroon-800'
            : 'border-emerald-200 bg-emerald-50 text-emerald-800';
    @endphp
    <div class="mb-5 rounded-lg border px-4 py-3 text-sm {{ $classes }}" role="status">
        {{ $message }}
    </div>
@endif
