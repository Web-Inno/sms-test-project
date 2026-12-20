@php
    $themePreference = Auth::user()?->resolvedThemePreference() ?? 'system';
    $themePortal = Auth::user()?->role?->portalPrefix();
    $siteName = $siteSettings?->site_name ?: config('app.name', 'SchoolMS');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      @if ($themePortal)
          data-theme-portal="{{ $themePortal }}"
          data-theme-preference="{{ $themePreference }}"
          @class(['dark' => $themePreference === 'dark'])
      @endif>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $siteName }}</title>

        @if ($themePortal)
            <x-theme-init :portal="$themePortal" :preference="$themePreference" />
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 dark:text-slate-100 glass-canvas">
        <div class="min-h-screen glass-canvas">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="glass-panel border-b border-white/70 dark:border-cyan-300/20">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
