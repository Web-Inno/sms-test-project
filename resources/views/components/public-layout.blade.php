@props([
    'title' => null,
    'description' => 'Centralized School Management System offering structured in-campus, online, and video-based education.',
])
@php
    $siteName = $siteSettings?->site_name ?: config('app.name', 'Laravel SMS');
    $pageTitle = $title ?: $siteName;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description }}">

    <title>{{ $pageTitle }} — {{ $siteName }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-800 bg-slate-50 antialiased min-h-screen flex flex-col">
    <!-- Top Utility Bar -->
    <div class="bg-slate-900 text-slate-300 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Admissions &amp; Batch 2027 Enrollment Open
                </span>
                <span class="hidden sm:inline text-slate-600">|</span>
                @if ($siteSettings?->contact_email)
                    <a href="mailto:{{ $siteSettings->contact_email }}" class="hidden sm:inline hover:text-white transition">{{ $siteSettings->contact_email }}</a>
                @endif
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('public.about') }}" class="hover:text-white transition">About Us</a>
                <a href="{{ route('public.about') }}#history" class="hover:text-white transition">History</a>
                <a href="{{ route('public.about') }}#faqs" class="hover:text-white transition">FAQs</a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand -->
                <a href="{{ route('public.home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm group-hover:bg-indigo-700 transition overflow-hidden">
                        @if ($siteSettings?->logo_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteSettings->logo_path) }}" alt="{{ $siteName }} logo" class="h-full w-full object-contain bg-white">
                        @else
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                        @endif
                    </div>
                    <div>
                        <span class="block text-base font-bold tracking-tight text-slate-900 leading-none">
                            {{ $siteName }}
                        </span>
                        @if ($siteSettings?->tagline)<span class="block text-[11px] font-medium text-slate-500 mt-0.5">{{ $siteSettings->tagline }}</span>@endif
                    </div>
                </a>

                <!-- Desktop Navigation -->
                @php
                    $navLinks = [
                        ['route' => 'public.home', 'label' => 'Home'],
                        ['route' => 'public.courses', 'label' => 'Courses'],
                        ['route' => 'public.teachers', 'label' => 'Teachers'],
                        ['route' => 'public.activities', 'label' => 'Activities'],
                        ['route' => 'public.news', 'label' => 'News'],
                        ['route' => 'public.about', 'label' => 'About'],
                        ['route' => 'public.contact', 'label' => 'Contact'],
                    ];
                @endphp

                <nav class="hidden lg:flex items-center gap-1">
                    @foreach ($navLinks as $item)
                        @php $isActive = request()->routeIs($item['route']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ $isActive ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Portal CTA + Mobile Toggle -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition">
                            <span>My Portal</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Portal Login</span>
                        </a>
                    @endauth

                    <button type="button"
                            @click="mobileOpen = !mobileOpen"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                            aria-label="Toggle navigation menu">
                        <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-collapse x-cloak class="lg:hidden border-t border-slate-200 bg-white">
            <div class="px-4 py-3 space-y-1">
                @foreach ($navLinks as $item)
                    @php $isActive = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="block px-3 py-2 rounded-lg text-sm font-medium {{ $isActive ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-100' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="pt-2 mt-2 border-t border-slate-100 flex flex-wrap gap-2">
                    <a href="{{ route('public.about') }}#mission-vision" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600">Mission &amp; Vision</a>
                    <a href="{{ route('public.about') }}#history" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600">History</a>
                    <a href="{{ route('public.about') }}#achievements" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600">Achievements</a>
                    <a href="{{ route('public.about') }}#faqs" class="px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-indigo-600">FAQs</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                        <span class="text-lg font-bold text-white">{{ $siteName }}</span>
                    </div>
                    <p class="text-sm text-slate-400 max-w-md leading-relaxed">
                        {{ $siteSettings?->tagline ?: 'Empowering students and faculty with structured in-campus, live online, and self-paced video learning.' }}
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Academics &amp; Campus</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('public.courses') }}" class="hover:text-white transition">Courses Catalog</a></li>
                        <li><a href="{{ route('public.teachers') }}" class="hover:text-white transition">Faculty Directory</a></li>
                        <li><a href="{{ route('public.activities') }}" class="hover:text-white transition">Activities &amp; Events</a></li>
                        <li><a href="{{ route('public.news') }}" class="hover:text-white transition">News &amp; Announcements</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">About &amp; Support</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('public.about') }}" class="hover:text-white transition">About Us &amp; Mission</a></li>
                        <li><a href="{{ route('public.about') }}#history" class="hover:text-white transition">School History</a></li>
                        <li><a href="{{ route('public.about') }}#achievements" class="hover:text-white transition">Achievements</a></li>
                        <li><a href="{{ route('public.about') }}#faqs" class="hover:text-white transition">FAQs</a></li>
                        <li><a href="{{ route('public.contact') }}" class="hover:text-white transition">Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
                <p>Student &amp; Staff accounts are issued by School Administration.</p>
            </div>
        </div>
    </footer>
</body>
</html>
