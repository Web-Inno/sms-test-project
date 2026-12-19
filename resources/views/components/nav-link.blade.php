@props(['active' => false, 'variant' => 'default'])

@php
$isActive = (bool) ($active ?? false);

$classes = match ($variant) {
    'dock' => $isActive
        ? 'dock-item-target relative inline-flex items-center gap-1.5 px-2.5 lg:px-3.5 py-1.5 rounded-full text-xs lg:text-sm font-semibold bg-white/85 dark:bg-slate-800/90 text-sky-700 dark:text-cyan-300 shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/70 transition-colors duration-200'
        : 'dock-item-target relative inline-flex items-center gap-1.5 px-2.5 lg:px-3.5 py-1.5 rounded-full text-xs lg:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-white/75 dark:hover:bg-slate-800/75 hover:text-sky-600 dark:hover:text-cyan-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/70 transition-colors duration-200',
    'pill' => $isActive
        ? 'px-3.5 py-1.5 rounded-full text-sm font-semibold bg-white/80 dark:bg-slate-800/90 text-sky-600 dark:text-cyan-300 shadow-sm transition-colors'
        : 'px-3.5 py-1.5 rounded-full text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-white/70 dark:hover:bg-slate-800/70 hover:text-sky-600 dark:hover:text-cyan-300 transition-colors',
    'dropdown' => $isActive
        ? 'flex items-center justify-between px-4 py-2 text-sm font-semibold bg-sky-50/90 dark:bg-sky-500/15 text-sky-700 dark:text-cyan-300 focus-visible:outline-none focus-visible:bg-sky-100/90 dark:focus-visible:bg-sky-500/20 transition-colors'
        : 'flex items-center justify-between px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-sky-50/80 dark:hover:bg-slate-800/80 hover:text-sky-600 dark:hover:text-cyan-300 focus-visible:outline-none focus-visible:bg-sky-50/90 dark:focus-visible:bg-slate-800/80 transition-colors',
    'mobile' => $isActive
        ? 'flex items-center gap-2.5 px-4 py-2.5 rounded-2xl text-sm font-semibold bg-gradient-to-r from-cyan-500/15 via-sky-500/15 to-indigo-500/15 dark:from-cyan-500/25 dark:via-sky-500/20 dark:to-indigo-500/25 text-sky-700 dark:text-cyan-300 border border-white/80 dark:border-cyan-300/20 shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/60 transition-colors'
        : 'flex items-center gap-2.5 px-4 py-2.5 rounded-2xl text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-white/75 dark:hover:bg-slate-800/75 hover:text-sky-600 dark:hover:text-cyan-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/60 transition-colors',
    'mobile-secondary' => $isActive
        ? 'flex items-center gap-2.5 px-4 py-2 rounded-2xl text-sm font-semibold bg-gradient-to-r from-cyan-500/15 via-sky-500/15 to-indigo-500/15 dark:from-cyan-500/25 dark:via-sky-500/20 dark:to-indigo-500/25 text-sky-700 dark:text-cyan-300 border border-white/80 dark:border-cyan-300/20 shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/60 transition-colors'
        : 'flex items-center gap-2.5 px-4 py-2 rounded-2xl text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-white/75 dark:hover:bg-slate-800/75 hover:text-sky-600 dark:hover:text-cyan-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/60 transition-colors',
    default => $isActive
        ? 'inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 dark:border-indigo-600 text-sm font-medium leading-5 text-gray-900 dark:text-gray-100 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out'
        : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700 focus:outline-none focus:text-gray-700 dark:focus:text-gray-300 focus:border-gray-300 dark:focus:border-gray-700 transition duration-150 ease-in-out',
};
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($isActive && $variant !== 'default') aria-current="page" @endif>
    {{ $slot }}
</a>
