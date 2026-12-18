@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'submit',
])

@php
    $classes = match ($variant) {
        'secondary' => 'bg-white/80 hover:bg-white text-slate-800 border border-white/90 shadow-xs',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white shadow-sm',
        'ghost' => 'bg-transparent hover:bg-white/60 text-slate-700',
        default => 'bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10',
    };
    $base = "inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-150 cursor-pointer {$classes}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $base]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $base]) }}>
        {{ $slot }}
    </button>
@endif
