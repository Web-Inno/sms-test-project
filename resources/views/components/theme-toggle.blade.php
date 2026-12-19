@props([
    'preference' => 'system',
    'compact' => false,
])

@php
    $choices = [
        'light' => [
            'label' => 'Light',
            'title' => 'Use light theme',
            'icon' => 'M12 3v1.5m0 15V21m9-9h-1.5M4.5 12H3m15.364 6.364-1.061-1.061M6.697 6.697 5.636 5.636m12.728 0-1.061 1.061M6.697 17.303l-1.061 1.061M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z',
        ],
        'dark' => [
            'label' => 'Dark',
            'title' => 'Use dark theme',
            'icon' => 'M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z',
        ],
        'system' => [
            'label' => 'System',
            'title' => 'Follow system theme',
            'icon' => 'M3.75 5.25h16.5v10.5H3.75zM8.25 18.75h7.5M12 15.75v3',
        ],
    ];
    $activePreference = in_array($preference, array_keys($choices), true) ? $preference : 'system';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex flex-col items-start gap-1']) }}>
    <div role="group" aria-label="Color theme"
         class="inline-flex items-center gap-0.5 rounded-full border border-white/80 bg-white/55 p-1 backdrop-blur-md shadow-sm">
        @foreach ($choices as $value => $choice)
            <button type="button"
                    data-theme-choice="{{ $value }}"
                    aria-pressed="{{ $activePreference === $value ? 'true' : 'false' }}"
                    @if ($compact) aria-label="{{ $choice['title'] }}" @endif
                    title="{{ $choice['title'] }}"
                    class="theme-toggle-btn inline-flex items-center justify-center rounded-full font-semibold leading-none {{ $compact ? 'p-1.5' : 'px-2.5 py-1 text-[11px]' }} {{ $activePreference === $value ? 'is-active' : '' }}">
                @if ($compact)
                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $choice['icon'] }}" />
                    </svg>
                @else
                    {{ $choice['label'] }}
                @endif
            </button>
        @endforeach
    </div>
    <p data-theme-status role="status" aria-live="polite" aria-atomic="true"
       class="hidden max-w-[16rem] px-1 text-[11px] font-medium leading-snug text-rose-600"></p>
</div>
