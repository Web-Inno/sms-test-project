@props([
    'title',
    'subtitle' => null,
    'backRoute' => null,
    'backLabel' => 'Back',
])

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="min-w-0">
        @if ($backRoute)
            <a href="{{ $backRoute }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-900 mb-1.5 transition">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>{{ $backLabel }}</span>
            </a>
        @endif
        <h1 class="text-xl sm:text-3xl font-bold tracking-tight text-slate-900 break-words">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2.5">
            {{ $actions }}
        </div>
    @endisset
</div>
