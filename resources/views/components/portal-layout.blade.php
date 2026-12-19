@props([
    'role' => 'student',
    'title' => 'Portal',
])

@php
    $isStudent = $role === 'student';
    $dashboardRoute = $isStudent ? 'student.dashboard' : 'teacher.dashboard';
    $themePreference = Auth::user()?->resolvedThemePreference() ?? 'system';

    $navGroups = $isStudent
        ? [
            [
                'label' => 'Overview',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'student.dashboard', 'active' => 'student.dashboard', 'icon' => 'grid'],
                ],
            ],
            [
                'label' => 'Learning',
                'items' => [
                    ['label' => 'Courses', 'route' => 'student.courses.index', 'active' => 'student.courses.*', 'icon' => 'book'],
                    ['label' => 'Timetable', 'route' => 'student.timetable.index', 'active' => 'student.timetable.*', 'icon' => 'clock'],
                    ['label' => 'Materials', 'route' => 'student.materials.index', 'active' => 'student.materials.*', 'icon' => 'file'],
                    ['label' => 'Video Lessons', 'route' => 'student.video-lessons.index', 'active' => 'student.video-lessons.*', 'icon' => 'play'],
                ],
            ],
            [
                'label' => 'Progress & Community',
                'items' => [
                    ['label' => 'Results', 'route' => 'student.results.index', 'active' => 'student.results.*', 'icon' => 'award'],
                    ['label' => 'Activities', 'route' => 'student.activities.index', 'active' => 'student.activities.*', 'icon' => 'flag'],
                ],
            ],
        ]
        : [
            [
                'label' => 'Overview',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'teacher.dashboard', 'active' => 'teacher.dashboard', 'icon' => 'grid'],
                ],
            ],
            [
                'label' => 'Teaching',
                'items' => [
                    ['label' => 'My Sections', 'route' => 'teacher.sections.index', 'active' => 'teacher.sections.*', 'icon' => 'building'],
                    ['label' => 'Attendance', 'route' => 'teacher.attendance.index', 'active' => 'teacher.attendance.*', 'icon' => 'clipboard'],
                    ['label' => 'Examinations', 'route' => 'teacher.examinations.index', 'active' => 'teacher.examinations.*', 'icon' => 'award'],
                    ['label' => 'Timetable', 'route' => 'teacher.timetable.index', 'active' => 'teacher.timetable.*', 'icon' => 'clock'],
                    ['label' => 'Class Materials', 'route' => 'teacher.materials.index', 'active' => 'teacher.materials.*', 'icon' => 'file'],
                ],
            ],
        ];

    $portalLabel = $isStudent ? 'Student Portal' : 'Teacher Portal';
    $brandGradient = $isStudent
        ? 'from-indigo-400/80 to-slate-500/80'
        : 'from-emerald-400/80 to-teal-600/80';
    $notificationsSupported = \Illuminate\Support\Facades\Route::has('notifications.index')
        && \Illuminate\Support\Facades\View::exists('pages.client.features.notifications.index');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      data-theme-portal="{{ $role }}"
      data-theme-preference="{{ $themePreference }}"
      @class(['dark' => $themePreference === 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — {{ config('app.name', 'Horizon Academy') }}</title>

    <x-theme-init :portal="$role" :preference="$themePreference" :update-url="route('preferences.theme.update')" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-900 glass-canvas min-h-screen">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Header -->
        <div class="lg:hidden sticky top-0 z-30 glass-panel border-b border-white/70 px-4 py-3 flex items-center justify-between">
            <a href="{{ route($dashboardRoute) }}" class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-gradient-to-br {{ $brandGradient }} flex items-center justify-center text-white shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </span>
                <span class="font-bold text-slate-900 tracking-tight">{{ config('app.name', 'Academy SMS') }}</span>
            </a>

            <button type="button" @click="sidebarOpen = !sidebarOpen"
                    class="p-2 rounded-full bg-white/80 text-slate-700 shadow-sm border border-white"
                    aria-label="Toggle Menu">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/20 backdrop-blur-xs lg:hidden"></div>

        <!-- Left Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:sticky top-0 left-0 z-50 lg:z-20 h-screen w-64 shrink-0 transition-transform duration-200 ease-out flex flex-col justify-between px-4 py-6 bg-[#e9edf4]/90 dark:bg-[#0f172a]/90 lg:bg-transparent dark:lg:bg-transparent backdrop-blur-xl lg:backdrop-blur-none border-r border-white/40 lg:border-r-0">
            <!-- Brand -->
            <div class="flex items-center justify-between px-2 mb-5">
                <a href="{{ route($dashboardRoute) }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $brandGradient }} p-1.5 shadow-sm flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-base font-bold tracking-tight text-slate-900 leading-none">{{ config('app.name', 'Horizon SMS') }}</span>
                        <span class="block text-[11px] font-medium text-slate-500 mt-1">{{ $portalLabel }}</span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-full text-slate-500 hover:bg-white/60" aria-label="Close menu">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Scrollable Nav -->
            <nav class="flex-1 overflow-y-auto admin-scrollbar pr-1 space-y-5" aria-label="{{ $portalLabel }} navigation">
                @foreach ($navGroups as $group)
                    <div>
                        <p class="px-3 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                            {{ $group['label'] }}
                        </p>
                        <ul class="space-y-1">
                            @foreach ($group['items'] as $item)
                                @php $isActive = request()->routeIs($item['active']); @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}"
                                       @if ($isActive) aria-current="page" @endif
                                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-full text-[13px] transition-all duration-150 {{ $isActive ? 'glass-pill-active text-slate-900 font-semibold' : 'text-slate-600 font-medium hover:bg-white/50 hover:text-slate-900' }}">
                                        <x-admin.nav-icon :name="$item['icon']" class="w-4 h-4 shrink-0 {{ $isActive ? 'text-slate-900' : 'text-slate-500' }}" />
                                        <span class="truncate">{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <!-- Bottom User & Quick Exit -->
            <div class="pt-4 mt-3 border-t border-white/60 space-y-1.5">
                <div class="px-1.5 pb-2">
                    <x-theme-toggle :preference="$themePreference" />
                </div>
                @if ($notificationsSupported)
                    <a href="{{ route('notifications.index') }}"
                       class="flex items-center gap-2.5 px-3.5 py-2 rounded-full text-xs font-medium text-slate-600 hover:bg-white/55 hover:text-slate-900 transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span>Notifications</span>
                    </a>
                @endif
                <a href="{{ route('public.home') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-full text-xs font-medium text-slate-600 hover:bg-white/55 hover:text-slate-900 transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Public Website</span>
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2.5 px-3.5 py-2 rounded-full text-xs font-medium text-slate-600 hover:bg-white/55 hover:text-slate-900 transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="truncate">{{ Auth::user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2.5 px-3.5 py-2 rounded-full text-xs font-medium text-rose-600 hover:bg-rose-50/80 transition text-left">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8">
            <main class="min-w-0 max-w-6xl">
                @if (session('status'))
                    <div role="status" class="mb-5 glass-panel rounded-2xl px-4 py-3 flex items-center justify-between gap-3 border-emerald-200/80 bg-emerald-50/70 text-emerald-900 text-sm">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="font-medium">{{ ucwords(str_replace('-', ' ', session('status'))) }}</span>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 glass-panel rounded-2xl px-4 py-3 border-rose-200/80 bg-rose-50/80 text-rose-900 text-sm">
                        <p class="font-semibold mb-1">Please fix the following errors:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
