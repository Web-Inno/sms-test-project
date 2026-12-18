@php
    $primaryLinks = [
        ['route' => 'public.home', 'label' => 'Home'],
        ['route' => 'public.courses', 'label' => 'Classes'],
        ['route' => 'public.teachers', 'label' => 'Teacher'],
        ['route' => 'public.news', 'label' => 'Announcements'],
    ];

    $moreLinks = [
        ['route' => 'public.about', 'label' => 'About-us'],
        ['route' => 'public.activities', 'label' => 'Activities'],
        ['route' => 'public.contact', 'label' => 'Contact'],
    ];
@endphp

<header class="sticky top-2 z-50 px-4 sm:px-6 mt-2">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
            <!-- Separate Rounded Brand / Logo Pill -->
            <a href="{{ route('public.home') }}" class="inline-flex items-center gap-2.5 bg-white/60 backdrop-blur-md border border-white/80 shadow-sm rounded-full px-5 py-1 shrink-0 hover:bg-white/80 transition-colors">
                <span class="w-8 h-8 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                </span>
                <span class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 bg-clip-text text-transparent text-xl font-extrabold font-sans tracking-tight">SchoolMS</span>
            </a>

            <!-- Separate Rounded Navigation Bar -->
            <nav class="relative bg-white/50 backdrop-blur-md border border-white/70 shadow-sm rounded-full px-3 sm:px-4 py-1">
                <div class="flex items-center justify-end gap-2">
                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center gap-1.5 lg:gap-3">
                        @foreach ($primaryLinks as $link)
                            <x-nav-link
                                variant="pill"
                                :href="route($link['route'])"
                                :active="request()->routeIs($link['route'])"
                            >
                                {{ $link['label'] }}
                            </x-nav-link>
                        @endforeach

                        <div class="relative" id="more-dropdown">
                            <button type="button" id="more-btn" aria-expanded="false" aria-haspopup="true" class="flex items-center justify-center bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 hover:opacity-95 text-white text-sm font-semibold px-4 py-1.5 rounded-full gap-2 shadow-sm cursor-pointer transition-opacity">
                                <span>More</span>
                                <svg id="more-arrow" class="w-4 h-4 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div id="more-menu" role="menu" class="hidden absolute right-0 mt-3 w-48 bg-white/90 backdrop-blur-md rounded-2xl shadow-lg py-2 border border-white/80">
                                @foreach ($moreLinks as $link)
                                    <x-nav-link
                                        variant="dropdown"
                                        role="menuitem"
                                        :href="route($link['route'])"
                                        :active="request()->routeIs($link['route'])"
                                    >
                                        {{ $link['label'] }}
                                    </x-nav-link>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button type="button" id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-menu" aria-label="Toggle navigation menu" class="md:hidden inline-flex items-center justify-center p-2 rounded-full bg-white/60 hover:bg-white/85 border border-white/80 text-slate-700 cursor-pointer transition-colors">
                        <svg id="mobile-icon-open" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg id="mobile-icon-close" class="hidden w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile Navigation Drawer -->
                <div id="mobile-menu" class="hidden md:hidden absolute right-0 top-full mt-3 w-60 bg-white/90 backdrop-blur-md border border-white/80 shadow-lg rounded-3xl p-3 flex flex-col gap-1">
                    @foreach ($primaryLinks as $link)
                        <x-nav-link
                            variant="mobile"
                            :href="route($link['route'])"
                            :active="request()->routeIs($link['route'])"
                        >
                            {{ $link['label'] }}
                        </x-nav-link>
                    @endforeach
                    <div class="my-1 border-t border-slate-200/70"></div>
                    @foreach ($moreLinks as $link)
                        <x-nav-link
                            variant="mobile-secondary"
                            :href="route($link['route'])"
                            :active="request()->routeIs($link['route'])"
                        >
                            {{ $link['label'] }}
                        </x-nav-link>
                    @endforeach
                </div>
            </nav>
        </div>
</header>