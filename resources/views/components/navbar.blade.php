@php
    $siteName = $siteSettings?->site_name ?: 'SchoolMS';
    $icons = [
        'home' => 'm2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'courses' => 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25',
        'teacher' => 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z',
        'announcements' => 'M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.855 2.357A23.847 23.847 0 0 0 21.75 12a23.847 23.847 0 0 0-2.555-10.768 23.848 23.848 0 0 1-8.855 2.357m0 9.18V6.66m0 0a24.301 24.301 0 0 1 0 0Z',
    ];

    $primaryLinks = [
        ['route' => 'public.home', 'label' => 'Home', 'icon' => 'home'],
        ['route' => 'public.courses', 'label' => 'Courses', 'icon' => 'courses'],
        ['route' => 'public.teachers', 'label' => 'Teacher', 'icon' => 'teacher'],
        ['route' => 'public.news', 'label' => 'Announcements', 'icon' => 'announcements'],
    ];

    $moreLinks = [
        ['route' => 'public.about', 'label' => 'About-us'],
        ['route' => 'public.activities', 'label' => 'Activities'],
        ['route' => 'public.contact', 'label' => 'Contact'],
    ];

    $isMoreActive = collect($moreLinks)->contains(fn (array $link): bool => request()->routeIs($link['route']));
@endphp

<header class="sticky top-2 z-50 px-4 sm:px-6 mt-2">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
            <!-- Separate Rounded Brand / Logo Pill -->
            <a href="{{ route('public.home') }}" style="--enter-delay: 0ms;" class="nav-enter-up group inline-flex items-center gap-2.5 bg-white/60 dark:bg-slate-900/65 backdrop-blur-xl border border-white/85 dark:border-cyan-300/20 shadow-sm rounded-full px-4 sm:px-5 py-1.5 shrink-0 hover:bg-white/80 dark:hover:bg-slate-900/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/70 transition-all duration-200">
                <span class="w-8 h-8 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                </span>
                <span class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 dark:from-cyan-300 dark:via-sky-400 dark:to-indigo-400 bg-clip-text text-transparent text-lg sm:text-xl font-extrabold font-sans tracking-tight">SchoolMS</span>
            <a href="{{ route('public.home') }}" class="group inline-flex items-center gap-2.5 bg-white/60 backdrop-blur-xl border border-white/85 shadow-sm rounded-full px-4 sm:px-5 py-1.5 shrink-0 hover:bg-white/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/70 transition-all duration-200">
                @if ($siteSettings?->logo_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteSettings->logo_path) }}" alt="{{ $siteName }}" class="w-8 h-8 rounded-full object-cover shadow-sm group-hover:scale-105 transition-transform duration-200">
                @else
                    <span class="w-8 h-8 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                        </svg>
                    </span>
                @endif
                <span class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 bg-clip-text text-transparent text-lg sm:text-xl font-extrabold font-sans tracking-tight">{{ $siteName }}</span>
            </a>

            <div class="flex items-center gap-2 sm:gap-2.5">
                <!-- Separate Rounded Mac Dock Navigation Bar -->
                <nav aria-label="Main navigation" style="--enter-delay: 90ms;" class="nav-enter-up relative bg-white/55 dark:bg-slate-900/60 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 shadow-[0_8px_28px_-10px_rgba(14,165,233,0.22)] dark:shadow-[0_10px_30px_-10px_rgba(6,182,212,0.28)] rounded-full px-2.5 sm:px-3.5 py-1.5">
                    <div class="flex items-center justify-end gap-3">
                        <!-- Desktop Mac Dock Navigation -->
                        <div id="mac-dock-items" class="hidden md:flex relative items-center gap-3 pb-1.5 mt-1.5">
                            @foreach ($primaryLinks as $link)
                                @php $isActive = request()->routeIs($link['route']); @endphp
                                <div class="dock-item-slot relative inline-flex items-center">
                                    <x-nav-link
                                        variant="dock"
                                        :href="route($link['route'])"
                                        :active="$isActive"
                                        data-dock-item
                                        :data-dock-active="$isActive ? 'true' : null"
                                    >
                                        <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4 shrink-0 {{ $isActive ? 'text-sky-600 dark:text-cyan-300' : 'text-slate-500 dark:text-slate-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.1" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$link['icon']] }}" />
                                        </svg>
                                        <span>{{ $link['label'] }}</span>
                                    </x-nav-link>
                                    <span class="dock-tooltip" aria-hidden="true">{{ $link['label'] }}</span>
                                </div>
                            @endforeach

                            <div class="dock-item-slot relative inline-flex items-center" id="more-dropdown">
                                <button type="button"
                                        id="more-btn"
                                        aria-expanded="false"
                                        aria-haspopup="true"
                                        data-dock-item
                                        @if ($isMoreActive) data-dock-active="true" @endif
                                        class="dock-item-target flex items-center justify-center bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 hover:opacity-95 text-white text-xs lg:text-sm font-semibold px-3 lg:px-4 py-1.5 rounded-full gap-1.5 shadow-sm cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/80 transition-opacity">
                                    <span>More</span>
                                    <svg id="more-arrow" class="w-3.5 h-3.5 lg:w-4 lg:h-4 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>
                                <span class="dock-tooltip" aria-hidden="true">More</span>

                                <div id="more-menu" role="menu" class="hidden absolute right-0 top-full mt-3.5 w-48 bg-white dark:bg-slate-900/95 backdrop-blur-xl rounded-2xl shadow-lg py-2 border border-white/85 dark:border-cyan-300/20 z-50">
                                    @foreach ($moreLinks as $link)
                                        @php $isSubActive = request()->routeIs($link['route']); @endphp
                                        <x-nav-link
                                            variant="dropdown"
                                            role="menuitem"
                                            data-dock-more-link
                                            :href="route($link['route'])"
                                            :active="$isSubActive"
                                        >
                                            <span>{{ $link['label'] }}</span>
                                            @if ($isSubActive)
                                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500 dark:bg-cyan-400" aria-hidden="true"></span>
                                            @endif
                                        </x-nav-link>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Animated Gradient Active Capsule (Positioned Beneath Dock Items) -->
                            <span id="dock-active-indicator" aria-hidden="true" class="dock-active-capsule pointer-events-none"></span>
                        </div>

                        <!-- Mobile Menu Toggle -->
                        <button type="button" id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-menu" aria-label="Toggle navigation menu" class="md:hidden inline-flex items-center justify-center p-2 rounded-full bg-white/65 dark:bg-slate-800/80 hover:bg-white/85 dark:hover:bg-slate-800 border border-white/85 dark:border-cyan-300/20 text-slate-700 dark:text-slate-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/70 transition-colors">
                            <svg id="mobile-icon-open" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                            <svg id="mobile-icon-close" class="hidden w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Mobile Navigation Drawer -->
                    <div id="mobile-menu" class="hidden md:hidden absolute right-0 top-full mt-3 w-64 bg-white dark:bg-slate-900/95 backdrop-blur-xl border border-white/85 dark:border-cyan-300/20 shadow-xl rounded-3xl p-3 flex flex-col gap-1 z-50">
                        @foreach ($primaryLinks as $link)
                            <x-nav-link
                                variant="mobile"
                                :href="route($link['route'])"
                                :active="request()->routeIs($link['route'])"
                            >
                                <svg class="w-4 h-4 shrink-0 opacity-80" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$link['icon']] }}" />
                                </svg>
                                <span>{{ $link['label'] }}</span>
                            </x-nav-link>
                        @endforeach
                        <div class="my-1.5 border-t border-slate-200/70 dark:border-white/10"></div>
                        @foreach ($moreLinks as $link)
                            <x-nav-link
                                variant="mobile-secondary"
                                :href="route($link['route'])"
                                :active="request()->routeIs($link['route'])"
                            >
                                <span>{{ $link['label'] }}</span>
                            </x-nav-link>
                        @endforeach
                    </div>
                </nav>

                <!-- Separate Single Dark / Light Mode Toggle Pill -->
                <button type="button"
                        id="theme-toggle-btn"
                        aria-label="Switch to dark mode"
                        aria-pressed="false"
                        title="Switch to dark mode"
                        style="--enter-delay: 150ms;"
                        class="nav-enter-up group inline-flex items-center justify-center w-11 h-11 rounded-full bg-white/60 dark:bg-slate-900/65 hover:bg-white/85 dark:hover:bg-slate-800/85 backdrop-blur-xl border border-white/85 dark:border-cyan-300/25 shadow-sm text-slate-700 dark:text-amber-300 cursor-pointer shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500/70 transition-all duration-200">
                    <!-- Moon Icon (Visible in Light Mode) -->
                    <svg id="theme-icon-moon" class="w-5 h-5 text-indigo-600 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                    <!-- Sun Icon (Visible in Dark Mode) -->
                    <svg id="theme-icon-sun" class="hidden w-5 h-5 text-amber-300 group-hover:scale-110 group-hover:rotate-45 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </button>
            </div>
        </div>
</header>