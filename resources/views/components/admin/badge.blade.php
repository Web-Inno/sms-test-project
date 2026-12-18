@props(['tone' => 'neutral'])

@php
    $styles = match ($tone) {
        'success' => 'bg-emerald-100/80 text-emerald-800 border-emerald-200/80',
        'warning' => 'bg-amber-100/80 text-amber-800 border-amber-200/80',
        'danger' => 'bg-rose-100/80 text-rose-800 border-rose-200/80',
        'info' => 'bg-indigo-100/80 text-indigo-800 border-indigo-200/80',
        default => 'bg-slate-100/80 text-slate-700 border-slate-200/80',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$styles}"]) }}>
    {{ $slot }}
</span>
