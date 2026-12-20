@props(['fullPage' => false])

@php
    $siteName = $siteSettings?->site_name ?: config('app.name', 'SchoolMS');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-public-site>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $siteName }}</title>

        <script>
            (function () {
                try {
                    var stored = localStorage.getItem('schoolms-theme');
                    var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                    if (stored === 'dark' || (!stored && prefersDark)) {
                        document.documentElement.classList.add('dark');
                        document.documentElement.style.colorScheme = 'dark';
                    }
                } catch (e) {}
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-800 dark:text-slate-100 public-canvas antialiased min-h-screen">
        @if ($fullPage)
            {{ $slot }}
        @else
            <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8 public-canvas">
                <div>
                    <a href="{{ route('public.home') }}" class="inline-flex items-center gap-2.5 group">
                        <span class="w-11 h-11 overflow-hidden rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                            <x-site-logo :alt="$siteName" class="h-full w-full object-cover" />
                        </span>
                        <span class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 dark:from-cyan-300 dark:via-sky-400 dark:to-indigo-400 bg-clip-text text-transparent text-2xl font-extrabold tracking-tight">
                            {{ $siteName }}
                        </span>
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-6 py-5 glass-panel overflow-hidden rounded-3xl">
                    {{ $slot }}
                </div>
            </div>
        @endif
    </body>
</html>
