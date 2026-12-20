@props([
    'title' => null,
    'description' => 'Centralized School Management System offering structured in-campus, online, and video-based education.',
])
@php
    $siteName = $siteSettings?->site_name ?: config('app.name', 'Laravel SMS');
    $pageTitle = $title ?: $siteName;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-public-site class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description }}">

    <title>{{ $pageTitle }} — {{ $siteName }}</title>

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

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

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

        html.dark body,
        html.dark .public-canvas {
            background:
                linear-gradient(
                    120deg,
                    #073545 0%,
                    #0D2142 35%,
                    #181E4B 65%,
                    #09382E 100%
                );
            background-repeat: no-repeat;
            background-size: 300% 300%;
            background-position: 0% 50%;
            background-attachment: fixed;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-800 dark:text-slate-100 public-canvas antialiased min-h-screen flex flex-col overflow-x-clip">
    <x-navbar />

    <!-- Main Content -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
