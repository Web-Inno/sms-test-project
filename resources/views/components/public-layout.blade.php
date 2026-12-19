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
