@props([
    'label',
    'name',
    'required' => false,
    'hint' => null,
])

<div>
    <label for="{{ $name }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
        {{ $label }}
        @if ($required)
            <span class="text-rose-500">*</span>
        @endif
    </label>
    {{ $slot }}
    @if ($hint)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
    @enderror
</div>
