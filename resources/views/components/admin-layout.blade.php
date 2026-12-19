@props([
    'title' => 'Admin Portal',
])

@php
    $themePreference = Auth::user()?->resolvedThemePreference() ?? 'system';

    $navGroups = [
        [
            'label' => 'Overview',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'grid'],
            ],
        ],
        [
            'label' => 'People & Enrollment',
            'items' => [
                ['label' => 'Students', 'route' => 'admin.students.index', 'active' => 'admin.students.*', 'icon' => 'users'],
                ['label' => 'Teachers', 'route' => 'admin.teachers.index', 'active' => 'admin.teachers.*', 'icon' => 'user-check'],
                ['label' => 'Enrollments', 'route' => 'admin.enrollments.index', 'active' => 'admin.enrollments.*', 'icon' => 'clipboard'],
            ],
        ],
        [
            'label' => 'Academics',
            'items' => [
                ['label' => 'Levels', 'route' => 'admin.levels.index', 'active' => 'admin.levels.*', 'icon' => 'layers'],
                ['label' => 'Batches', 'route' => 'admin.batches.index', 'active' => 'admin.batches.*', 'icon' => 'calendar'],
                ['label' => 'Courses', 'route' => 'admin.courses.index', 'active' => 'admin.courses.*', 'icon' => 'book'],
                ['label' => 'Offerings', 'route' => 'admin.offerings.index', 'active' => 'admin.offerings.*', 'icon' => 'sparkles'],
                ['label' => 'Class Sections', 'route' => 'admin.sections.index', 'active' => 'admin.sections.*', 'icon' => 'building'],
                ['label' => 'Teaching Assign.', 'route' => 'admin.teaching-assignments.index', 'active' => 'admin.teaching-assignments.*', 'icon' => 'link'],
            ],
        ],
        [
            'label' => 'Schedule & Study',
            'items' => [
                ['label' => 'Timetables', 'route' => 'admin.timetables.index', 'active' => 'admin.timetables.*', 'icon' => 'clock'],
                ['label' => 'Class Sessions', 'route' => 'admin.sessions.index', 'active' => 'admin.sessions.*', 'icon' => 'video'],
                ['label' => 'Examinations', 'route' => 'admin.examinations.index', 'active' => 'admin.examinations.*', 'icon' => 'award'],
                ['label' => 'Class Materials', 'route' => 'admin.materials.index', 'active' => 'admin.materials.*', 'icon' => 'file'],
                ['label' => 'Video Lessons', 'route' => 'admin.video-lessons.index', 'active' => 'admin.video-lessons.*', 'icon' => 'play'],
                ['label' => 'Holidays', 'route' => 'admin.holidays.index', 'active' => 'admin.holidays.*', 'icon' => 'sun'],
            ],
        ],
        [
            'label' => 'Rules & Grading',
            'items' => [
                ['label' => 'Attendance Policy', 'route' => 'admin.attendance-policies.index', 'active' => 'admin.attendance-policies.*', 'icon' => 'shield'],
                ['label' => 'Grade Scales', 'route' => 'admin.grade-scales.index', 'active' => 'admin.grade-scales.*', 'icon' => 'sliders'],
            ],
        ],
        [
            'label' => 'Campus & CMS',
            'items' => [
                ['label' => 'Posts & News', 'route' => 'admin.posts.index', 'active' => 'admin.posts.*', 'icon' => 'megaphone'],
                ['label' => 'Activities', 'route' => 'admin.activities.index', 'active' => 'admin.activities.*', 'icon' => 'flag'],
                ['label' => 'Achievements', 'route' => 'admin.achievements.index', 'active' => 'admin.achievements.*', 'icon' => 'trophy'],
                ['label' => 'CMS Pages', 'route' => 'admin.cms-pages.index', 'active' => 'admin.cms-pages.*', 'icon' => 'layout'],
                ['label' => 'FAQs', 'route' => 'admin.faqs.index', 'active' => 'admin.faqs.*', 'icon' => 'help'],
                ['label' => 'Contact Inbox', 'route' => 'admin.contact-messages.index', 'active' => 'admin.contact-messages.*', 'icon' => 'mail'],
            ],
        ],
        [
            'label' => 'Reports & Sync',
            'items' => [
                ['label' => 'Progress Report', 'route' => 'admin.reports.progress', 'active' => 'admin.reports.progress', 'icon' => 'chart'],
                ['label' => 'Audit Logs', 'route' => 'admin.reports.audit-logs', 'active' => 'admin.reports.audit-logs', 'icon' => 'list'],
                ['label' => 'Sync Logs', 'route' => 'admin.reports.sync-logs', 'active' => 'admin.reports.sync-logs*', 'icon' => 'refresh'],
                ['label' => 'Integrations', 'route' => 'admin.integrations.index', 'active' => 'admin.integrations.*', 'icon' => 'plug'],
            ],
        ],
    ];

    $activeNavGroup = 'Overview';
    foreach ($navGroups as $group) {
        if (collect($group['items'])->contains(fn (array $item): bool => request()->routeIs($item['active']))) {
            $activeNavGroup = $group['label'];
            break;
        }
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      data-theme-portal="admin"
      data-theme-preference="{{ $themePreference }}"
      @class(['dark' => $themePreference === 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — {{ config('app.name', 'Horizon Academy') }}</title>

    <x-theme-init portal="admin" :preference="$themePreference" :update-url="route('preferences.theme.update')" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-900 glass-canvas min-h-screen">
    <div x-data="{
        sidebarOpen: false,
        sidebarCollapsed: false,
        openNavGroup: @js($activeNavGroup),
        selectedNavGroup: @js($activeNavGroup),
        navSearch: '',
        sidebarTooltip: { text: '', top: 0, left: 80 },
        showSidebarTooltip(event, text) {
            const rect = event.currentTarget.getBoundingClientRect();
            this.sidebarTooltip = { text, top: rect.top + rect.height / 2, left: Math.max(rect.right + 8, 80) };
        },
        clearSidebarTooltip() {
            this.sidebarTooltip.text = '';
        }
    }" class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Header -->
        <div class="lg:hidden sticky top-0 z-30 glass-panel border-b border-white/70 px-4 py-3 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-400/80 to-slate-500/80 flex items-center justify-center text-white shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </span>
                <span class="font-bold text-slate-900 tracking-tight">{{ config('app.name', 'Academy SMS') }}</span>
            </a>

            <button type="button" @click="sidebarOpen = !sidebarOpen; sidebarCollapsed = false"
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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#9896c4] via-[#b4b7cf] to-[#8ea4b8] p-1.5 shadow-sm flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
        <aside :class="[
                   sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
                   sidebarCollapsed ? 'lg:w-[72px]' : 'lg:w-64'
               ]"
               class="fixed lg:sticky top-0 left-0 z-50 lg:z-20 flex h-screen w-[304px] shrink-0 flex-col border-r border-slate-200/80 bg-white text-slate-800 transition-[transform,width] duration-200 ease-out">
            <header class="shrink-0 border-b border-slate-100 p-4">
                <div :class="sidebarCollapsed ? 'justify-center' : 'justify-between'"
                     class="flex min-w-0 items-center gap-2">
                    <a href="{{ route('admin.dashboard') }}" aria-label="Go to dashboard"
                       x-show="!sidebarCollapsed"
                       x-cloak
                       class="flex min-w-0 items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </span>
                        <span x-show="!sidebarCollapsed" x-cloak class="min-w-0">
                            <span class="block truncate text-sm font-bold text-slate-800">Academics</span>
                            <span class="mt-0.5 block text-[10px] font-medium uppercase tracking-wider text-slate-400">Admin navigation</span>
                        </span>
                    </a>
                    <button type="button"
                            @click="sidebarCollapsed = !sidebarCollapsed; navSearch = ''; clearSidebarTooltip()"
                            :aria-label="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                            :title="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                            :aria-expanded="!sidebarCollapsed"
                            class="hidden h-10 w-10 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors duration-200 hover:bg-slate-100 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 lg:inline-flex">
                        <svg x-show="!sidebarCollapsed" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                        </svg>
                        <svg x-show="sidebarCollapsed" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                    <button type="button" @click="sidebarOpen = false"
                            aria-label="Close navigation"
                            class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 lg:hidden">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
                        </svg>
                    </button>
                </div>

                <label x-show="!sidebarCollapsed" x-cloak class="relative mt-4 block">
                    <span class="sr-only">Search navigation</span>
                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-4-4" />
                    </svg>
                    <input type="search" x-model.debounce.120ms="navSearch" placeholder="Search navigation..."
                           class="w-full rounded-lg border border-slate-200 bg-white py-2 pl-9 pr-3 text-xs text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                </label>
            </header>

            <nav aria-label="Admin navigation" class="admin-sidebar-nav min-h-0 flex-1 px-3 py-3">
                @foreach ($navGroups as $group)
                    <section x-data="{ group: @js($group['label']), itemLabels: @js(array_column($group['items'], 'label')) }"
                             x-show="!navSearch || group.toLowerCase().includes(navSearch.toLowerCase()) || itemLabels.some(label => label.toLowerCase().includes(navSearch.toLowerCase()))"
                             class="mb-2">
                        <button type="button"
                                x-show="!sidebarCollapsed"
                                @click="selectedNavGroup = group; openNavGroup = openNavGroup === group ? null : group"
                                :aria-expanded="openNavGroup === group"
                                aria-controls="admin-nav-group-{{ $loop->index }}"
                                :class="openNavGroup === group ? 'text-blue-700' : 'text-slate-600 hover:text-slate-900'"
                                class="flex w-full items-center justify-between rounded-md px-2 py-2 text-left text-xs font-semibold transition">
                            <span class="truncate">{{ $group['label'] }}</span>
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" d="M12 5v14M5 12h14" x-show="openNavGroup !== group && !navSearch" />
                                <path stroke-linecap="round" d="M5 12h14" x-show="openNavGroup === group || navSearch" />
                            </svg>
                        </button>
                        <ul id="admin-nav-group-{{ $loop->index }}"
                            x-show="sidebarCollapsed || openNavGroup === group || navSearch"
                            x-cloak
                            :class="sidebarCollapsed ? 'space-y-1' : 'ml-2 mt-1 space-y-1 border-l border-slate-200 pl-2'">
                            @foreach ($group['items'] as $item)
                                @php $isActive = request()->routeIs($item['active']); @endphp
                                <li x-data="{ itemLabel: @js($item['label']) }"
                                    x-show="!navSearch || group.toLowerCase().includes(navSearch.toLowerCase()) || itemLabel.toLowerCase().includes(navSearch.toLowerCase())"
                                    :class="sidebarCollapsed ? '' : 'relative pl-2 before:absolute before:left-[-9px] before:top-1/2 before:w-2 before:border-t before:border-slate-200'">
                                    <a href="{{ route($item['route']) }}"
                                       @mouseenter="if (sidebarCollapsed) showSidebarTooltip($event, @js($item['label']))"
                                       @mouseleave="clearSidebarTooltip()"
                                       @focus="if (sidebarCollapsed) showSidebarTooltip($event, @js($item['label']))"
                                       @blur="clearSidebarTooltip()"
                                       aria-label="{{ $item['label'] }}"
                                       :class="sidebarCollapsed ? 'justify-center px-0' : 'gap-2 px-2'"
                                       class="flex items-center rounded-md py-2 text-[11px] transition {{ $isActive ? 'font-semibold text-blue-700 bg-blue-50' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                        <x-admin.nav-icon :name="$item['icon']" class="h-4 w-4 shrink-0 {{ $isActive ? 'text-blue-600' : 'text-slate-400' }}" />
                                        <span x-show="!sidebarCollapsed" x-cloak class="truncate">{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </nav>

            <!-- Bottom User & Quick Exit -->
            <div class="pt-4 mt-3 border-t border-white/60 space-y-1.5">
                <div class="px-1.5 pb-2">
                    <x-theme-toggle :preference="$themePreference" />
                </div>
            <div class="shrink-0 space-y-1 border-t border-slate-200 px-3 py-3">
                <a href="{{ route('public.home') }}"
                   @mouseenter="if (sidebarCollapsed) showSidebarTooltip($event, 'Public Website')"
                   @mouseleave="clearSidebarTooltip()"
                   @focus="if (sidebarCollapsed) showSidebarTooltip($event, 'Public Website')"
                   @blur="clearSidebarTooltip()"
                   aria-label="Public Website"
                   :class="sidebarCollapsed ? 'justify-center px-0' : 'gap-2 px-2.5'"
                   class="flex items-center rounded-md py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-50 hover:text-blue-700">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span x-show="!sidebarCollapsed" x-cloak>Public Website</span>
                </a>
                <a href="{{ route('profile.edit') }}"
                   @mouseenter="if (sidebarCollapsed) showSidebarTooltip($event, @js(Auth::user()->name))"
                   @mouseleave="clearSidebarTooltip()"
                   @focus="if (sidebarCollapsed) showSidebarTooltip($event, @js(Auth::user()->name))"
                   @blur="clearSidebarTooltip()"
                   aria-label="Edit profile"
                   :class="sidebarCollapsed ? 'justify-center px-0' : 'gap-2 px-2.5'"
                   class="flex items-center rounded-md py-2 text-xs font-medium text-slate-600 transition hover:bg-slate-50 hover:text-blue-700">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span x-show="!sidebarCollapsed" x-cloak class="truncate">{{ Auth::user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            @mouseenter="if (sidebarCollapsed) showSidebarTooltip($event, 'Sign Out')"
                            @mouseleave="clearSidebarTooltip()"
                            @focus="if (sidebarCollapsed) showSidebarTooltip($event, 'Sign Out')"
                            @blur="clearSidebarTooltip()"
                            aria-label="Sign Out"
                            :class="sidebarCollapsed ? 'justify-center px-0' : 'gap-2 px-2.5'"
                            class="flex w-full items-center rounded-md py-2 text-left text-xs font-medium text-rose-600 transition hover:bg-rose-50 hover:text-rose-700">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span x-show="!sidebarCollapsed" x-cloak>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <div x-show="sidebarCollapsed && sidebarTooltip.text"
             x-cloak
             x-transition.opacity.duration.150ms
             :style="{ top: sidebarTooltip.top + 'px', left: sidebarTooltip.left + 'px', transform: 'translateY(-50%)' }"
             role="tooltip"
             class="pointer-events-none fixed z-[100] whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white shadow-lg">
            <span x-text="sidebarTooltip.text"></span>
        </div>

        <!-- Main Workspace + Optional Right Panel -->
        <div class="flex-1 min-w-0 flex flex-col xl:flex-row gap-6 p-4 sm:p-6 lg:p-8">
            <main class="flex-1 min-w-0">
                @if (session('status'))
                    <div class="mb-5 glass-panel rounded-2xl px-4 py-3 flex items-center justify-between gap-3 border-emerald-200/80 bg-emerald-50/70 text-emerald-900 text-sm">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="font-medium">{{ ucwords(str_replace('-', ' ', session('status'))) }}</span>
                        </div>
                        <span class="text-xs text-emerald-700">Saved</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 glass-panel rounded-2xl px-4 py-3 border-rose-200/80 bg-rose-50/80 text-rose-900 text-sm">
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

            @isset($rightPanel)
                <aside class="w-full xl:w-[330px] shrink-0 space-y-6">
                    {{ $rightPanel }}
                </aside>
            @endisset
        </div>
    </div>
</body>
</html>
