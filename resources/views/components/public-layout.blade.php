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

    {{-- Public pages stay light and never initialize role-portal themes. --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <script>
        (function () {
            try {
                const storedTheme = localStorage.getItem('schoolms-theme');
                const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (storedTheme === 'dark' || (!storedTheme && prefersDark)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        
        body {
            background:
                linear-gradient(
                    120deg,
                    #9AF4FC 0%,
                    #C9DEFB 35%,
                    #BFCFFA 65%,
                    #A8F2D5 100%
                );
            background-repeat: no-repeat;
            background-size: 300% 300%;
            background-position: 0% 50%;
            background-attachment: fixed;
            transition: background 0.35s ease, color 0.25s ease;
        }

        html.dark body {
            background:
                linear-gradient(
                    120deg,
                    #062835 0%,
                    #0B1A33 35%,
                    #13163A 65%,
                    #072B24 100%
                );
            background-repeat: no-repeat;
            background-size: 300% 300%;
            background-position: 0% 50%;
            background-attachment: fixed;
        }

    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-800 dark:text-slate-100 bg-slate-50 dark:bg-slate-950 antialiased min-h-screen flex flex-col">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-800 public-canvas antialiased min-h-screen flex flex-col">
    <x-navbar />

    <!-- Main Content -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
