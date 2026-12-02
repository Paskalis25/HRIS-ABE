@props([
    'label',
    'name',
    'required' => false,
])

<div>
    <label for="{{ $name }}" class="hris-label">
        {{ $label }}
        @if ($required) <span class="text-maroon-700">*</span> @endif
    </label>
    {{ $slot }}
    @error($name)
        <p class="mt-1 text-xs text-maroon-700">{{ $message }}</p>
    @enderror
</div>
