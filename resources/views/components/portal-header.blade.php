@props([
    'title' => null,
    'portalLabel' => 'Portal',
    'preference' => 'system',
])

@php
    $user = Auth::user();
    $initials = \Illuminate\Support\Str::of($user?->name ?? 'U')
        ->explode(' ')
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
        ->implode('');
@endphp

<header class="portal-header sticky top-[60px] lg:top-0 z-20 mb-5 sm:mb-6 flex items-center justify-between gap-2 sm:gap-4 rounded-2xl px-3 py-2.5 sm:px-5 sm:py-3">
    <div class="min-w-0">
        <p class="text-[10px] font-bold uppercase tracking-widest text-sky-600 dark:text-cyan-300">
            {{ $portalLabel }}
        </p>
        @if ($title)
            <p class="truncate text-sm font-bold text-slate-800">
                {{ $title }}
            </p>
        @endif
    </div>

    <div class="flex shrink-0 items-center gap-2.5 sm:gap-3">
        <!-- Sun / Moon Theme Switcher -->
        <div role="group" aria-label="Color theme"
             class="inline-flex items-center gap-0.5 rounded-full border border-slate-200/80 bg-slate-50/70 p-1 backdrop-blur-md">
            <button type="button"
                    data-theme-choice="light"
                    aria-pressed="{{ $preference === 'light' ? 'true' : 'false' }}"
                    aria-label="Switch to light mode"
                    title="Light mode"
                    class="theme-toggle-btn inline-flex h-8 w-8 items-center justify-center rounded-full {{ $preference === 'light' ? 'is-active' : '' }}">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m9-9h-1.5M4.5 12H3m15.364 6.364-1.061-1.061M6.697 6.697 5.636 5.636m12.728 0-1.061 1.061M6.697 17.303l-1.061 1.061M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </button>
            <button type="button"
                    data-theme-choice="dark"
                    aria-pressed="{{ $preference === 'dark' ? 'true' : 'false' }}"
                    aria-label="Switch to dark mode"
                    title="Dark mode"
                    class="theme-toggle-btn inline-flex h-8 w-8 items-center justify-center rounded-full {{ $preference === 'dark' ? 'is-active' : '' }}">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
            </button>
        </div>

        <!-- User Profile Dropdown -->
        @if ($user)
            <div x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false" class="relative">
                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open"
                        aria-haspopup="true"
                        aria-label="Account menu"
                        class="inline-flex items-center gap-2.5 rounded-full border border-slate-200/80 bg-slate-50/70 py-1 pl-1 pr-2.5 transition hover:bg-slate-100/90 focus:outline-none focus:ring-2 focus:ring-sky-400/50">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-500 text-xs font-bold text-white shadow-sm">
                        @if ($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            {{ $initials }}
                        @endif
                    </span>
                    <span class="hidden min-w-0 text-left sm:block">
                        <span class="block max-w-[140px] truncate text-xs font-bold text-slate-800 leading-tight">{{ $user->name }}</span>
                        <span class="block text-[10px] font-medium capitalize text-slate-500 leading-tight">{{ $user->role?->value ?? 'user' }}</span>
                    </span>
                    <svg :class="open ? 'rotate-180' : ''" class="h-3.5 w-3.5 text-slate-500 transition-transform duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <div x-show="open"
                     x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                     role="menu"
                     class="portal-header absolute right-0 mt-2.5 w-60 max-w-[calc(100vw-2rem)] origin-top-right rounded-2xl p-2 z-50">
                    <div class="border-b border-slate-200/60 px-3 py-2.5 mb-1">
                        <p class="truncate text-sm font-bold text-slate-900">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->email ?: $user->school_id }}</p>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                       role="menuitem"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100/80 hover:text-sky-600 dark:hover:text-cyan-300">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Profile</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="mt-0.5">
                        @csrf
                        <button type="submit"
                                role="menuitem"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-xs font-semibold text-rose-600 transition hover:bg-rose-50 hover:text-rose-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</header>
<p data-theme-status role="status" aria-live="polite" aria-atomic="true"
   class="hidden -mt-4 mb-4 px-2 text-right text-[11px] font-medium text-rose-500"></p>
