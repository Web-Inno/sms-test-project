<x-admin-layout title="Dashboard">
    <!-- Greeting -->
    <div class="mb-6 flex items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">Welcome</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ now()->format('l, d M Y') }} &middot; Signed in as {{ Auth::user()->name }}
            </p>
        </div>
        <div class="hidden sm:flex items-center gap-2">
            <x-admin.button variant="secondary" :href="route('admin.students.create')">+ Add Student</x-admin.button>
            <x-admin.button :href="route('admin.sessions.index')">Sessions</x-admin.button>
        </div>
    </div>

    <!-- Hero Highlight Card (Sample-inspired) -->
    <div class="relative overflow-hidden rounded-3xl glass-panel p-6 sm:p-7 mb-7 bg-gradient-to-r from-white/75 via-[#f4f5f9]/70 to-[#dde2ec]/75 dark:from-[#1e293b]/75 dark:via-[#0f172a]/70 dark:to-[#0f172a]/75">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <span class="w-2 h-2 rounded-full {{ $nextSession ? 'bg-emerald-500' : 'bg-indigo-500' }}"></span>
                    {{ $nextSession ? 'Next Scheduled Session' : 'Academy Operations Overview' }}
                </span>

                @if ($nextSession)
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                        {{ $nextSession->classSection?->courseOffering?->course?->title ?? 'Class Session' }}
                        <span class="text-slate-500 font-medium text-lg">({{ $nextSession->classSection?->name }})</span>
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Instructor: {{ $nextSession->teacher?->user?->name ?? 'Unassigned' }}
                    </p>
                @else
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                        {{ $stats['active_offerings'] }} Active Course Offerings
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $stats['active_students'] }} enrolled students &middot; {{ $stats['active_teachers'] }} active faculty members.
                    </p>
                @endif
            </div>

            <!-- Decorative Academic Crest / Quick Link -->
            <div class="shrink-0 flex items-center gap-3">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-slate-800 to-indigo-900 text-white flex flex-col items-center justify-center shadow-lg">
                    <span class="text-2xl font-extrabold leading-none">{{ $stats['today_sessions'] }}</span>
                    <span class="text-[10px] uppercase tracking-wider text-slate-300 mt-1">Today</span>
                </div>
            </div>
        </div>

        <!-- Bottom Frosted Info Strip -->
        <div class="mt-6 rounded-2xl admin-hero-strip backdrop-blur-md px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm text-slate-800">
            <div class="flex flex-wrap items-center gap-4">
                @if ($nextSession)
                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-800">
                        <svg class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $nextSession->session_date?->format('D, d M Y') }} &middot; {{ substr((string) $nextSession->start_time, 0, 5) }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-slate-700">
                        <svg class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                        {{ $nextSession->room_name ?: ucfirst(str_replace('_', ' ', $nextSession->delivery_mode?->value ?? 'campus')) }}
                    </span>
                @else
                    <span class="font-medium text-slate-800">{{ $stats['pending_enrollments'] }} pending enrollments &middot; {{ $stats['results_awaiting_approval'] }} exams awaiting publish</span>
                @endif
            </div>
            <a href="{{ $nextSession ? route('admin.sessions.show', $nextSession) : route('admin.timetables.create') }}"
               class="font-semibold text-indigo-700 hover:text-indigo-900 underline underline-offset-4">
                {{ $nextSession ? 'Inspect Session →' : 'Schedule Timetable →' }}
            </a>
        </div>
    </div>

    <!-- 6 Quick Action Grid Cards -->
    @php
        $quickActions = [
            ['label' => 'Students', 'route' => 'admin.students.index', 'icon' => 'users'],
            ['label' => 'Enrollments', 'route' => 'admin.enrollments.index', 'icon' => 'clipboard'],
            ['label' => 'Courses', 'route' => 'admin.courses.index', 'icon' => 'book'],
            ['label' => 'Teachers', 'route' => 'admin.teachers.index', 'icon' => 'user-check'],
            ['label' => 'Timetable', 'route' => 'admin.timetables.index', 'icon' => 'clock'],
            ['label' => 'Reports', 'route' => 'admin.reports.progress', 'icon' => 'chart'],
        ];
    @endphp
    <div class="admin-quick-grid mb-8">
        @foreach ($quickActions as $qa)
            <a href="{{ route($qa['route']) }}"
               class="group glass-tile rounded-2xl px-3 py-4 flex flex-col items-center justify-center gap-2.5 text-center hover:bg-white hover:shadow-md hover:-translate-y-0.5 transition-all duration-150">
                <span class="w-11 h-11 rounded-full bg-white/85 border border-white flex items-center justify-center text-slate-700 shadow-xs group-hover:bg-slate-900 group-hover:text-white transition-colors duration-150 shrink-0">
                    <x-admin.nav-icon :name="$qa['icon']" class="w-5 h-5" />
                </span>
                <span class="text-xs font-semibold text-slate-700 group-hover:text-slate-900">{{ $qa['label'] }}</span>
            </a>
        @endforeach
    </div>

    <!-- Two-Column Bottom Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Card: Action Queue -->
        <div>
            <div class="flex items-center justify-between mb-3 px-1">
                <h2 class="text-lg font-bold text-slate-900">Action Queue</h2>
                <a href="{{ route('admin.enrollments.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">View all &rarr;</a>
            </div>
            <x-admin.card padding="p-4" class="space-y-3">
                <a href="{{ route('admin.enrollments.index') }}" class="flex items-center gap-3.5 p-2.5 rounded-2xl hover:bg-white/70 transition">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100/90 text-amber-700 flex items-center justify-center shrink-0">
                        <x-admin.nav-icon name="clipboard" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-900">Pending Enrollments ({{ $stats['pending_enrollments'] }})</p>
                        <p class="text-xs text-slate-500 truncate">Review and approve student section requests.</p>
                    </div>
                </a>

                <a href="{{ route('admin.examinations.index') }}" class="flex items-center gap-3.5 p-2.5 rounded-2xl hover:bg-white/70 transition">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-100/90 text-indigo-700 flex items-center justify-center shrink-0">
                        <x-admin.nav-icon name="award" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-900">Results Awaiting Publish ({{ $stats['results_awaiting_approval'] }})</p>
                        <p class="text-xs text-slate-500 truncate">Verify submitted marks and publish to students.</p>
                    </div>
                </a>

                <a href="{{ $stats['sync_errors'] > 0 ? route('admin.reports.sync-logs') : route('admin.contact-messages.index') }}" class="flex items-center gap-3.5 p-2.5 rounded-2xl hover:bg-white/70 transition">
                    <div class="w-12 h-12 rounded-2xl {{ $stats['sync_errors'] > 0 ? 'bg-rose-100/90 text-rose-700' : 'bg-emerald-100/90 text-emerald-700' }} flex items-center justify-center shrink-0">
                        <x-admin.nav-icon :name="$stats['sync_errors'] > 0 ? 'refresh' : 'mail'" class="w-5 h-5" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-slate-900">
                            Sync Errors: {{ $stats['sync_errors'] }} &middot; Inbox: {{ $newMessagesCount }}
                        </p>
                        <p class="text-xs text-slate-500 truncate">Monitor Google sync jobs and visitor inquiries.</p>
                    </div>
                </a>
            </x-admin.card>
        </div>

        <!-- Right Card: Recent Activity & History -->
        <div>
            <div class="flex items-center justify-between mb-3 px-1">
                <h2 class="text-lg font-bold text-slate-900">Recent Activity</h2>
                <a href="{{ route('admin.reports.audit-logs') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">Audit logs &rarr;</a>
            </div>
            <x-admin.card padding="p-5" class="space-y-4">
                @forelse ($recentLogs as $log)
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium text-slate-500 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ $log->user?->name ?? 'System' }}
                            </p>
                            <p class="text-sm font-bold text-slate-900 truncate mt-0.5">
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </p>
                        </div>
                        <span class="text-xs text-slate-400 shrink-0">{{ $log->created_at?->format('d M Y') }}</span>
                    </div>
                @empty
                    @forelse ($recentPosts as $post)
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[11px] font-medium text-slate-500 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                    {{ ucfirst($post->type?->value ?? 'post') }}
                                </p>
                                <p class="text-sm font-bold text-slate-900 truncate mt-0.5">{{ $post->title }}</p>
                            </div>
                            <span class="text-xs text-slate-400 shrink-0">{{ $post->created_at?->format('d M Y') }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No recent audit logs or posts recorded yet.</p>
                    @endforelse
                @endforelse
            </x-admin.card>
        </div>
    </div>

    <!-- Right Directory & Live Pulse Panel (Sample-inspired) -->
    <x-slot name="rightPanel">
        @php
            $directoryTiles = [
                ['label' => 'Levels', 'route' => 'admin.levels.index', 'icon' => 'layers'],
                ['label' => 'Batches', 'route' => 'admin.batches.index', 'icon' => 'calendar'],
                ['label' => 'Offerings', 'route' => 'admin.offerings.index', 'icon' => 'sparkles'],
                ['label' => 'Sections', 'route' => 'admin.sections.index', 'icon' => 'building'],
                ['label' => 'Sessions', 'route' => 'admin.sessions.index', 'icon' => 'video'],
                ['label' => 'Holidays', 'route' => 'admin.holidays.index', 'icon' => 'sun'],
                ['label' => 'Policies', 'route' => 'admin.attendance-policies.index', 'icon' => 'shield'],
                ['label' => 'Grades', 'route' => 'admin.grade-scales.index', 'icon' => 'sliders'],
                ['label' => 'Integrations', 'route' => 'admin.integrations.index', 'icon' => 'plug'],
                ['label' => 'Manage rooms', 'route' => 'admin.rooms.index', 'icon' => 'building'],
                ['label' => 'Site settings', 'route' => 'admin.site-settings.edit', 'icon' => 'sliders'],
            ];
        @endphp

        <x-admin.card padding="p-5" x-data="{ search: '', cols: 3 }" class="space-y-5">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="text-lg font-bold text-slate-900">Quick Directory</h2>
                    <div class="inline-flex items-center rounded-full bg-white/75 border border-white p-0.5 text-[11px] font-semibold">
                        <button type="button" @click="cols = 2"
                                :class="cols === 2 ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-2.5 py-1 rounded-full transition">
                            2&times;2
                        </button>
                        <button type="button" @click="cols = 3"
                                :class="cols === 3 ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                class="px-2.5 py-1 rounded-full transition">
                            3&times;3
                        </button>
                    </div>
                </div>
                <div class="relative">
                    <input type="text"
                           x-model="search"
                           placeholder="Filter modules..."
                           class="w-full rounded-2xl bg-white/85 border border-white px-4 py-2.5 pr-10 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                    <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- 2x2 / 3x3 Module Grid -->
            <div :class="cols === 2 ? 'admin-dir-grid-2' : 'admin-dir-grid-3'">
                @foreach ($directoryTiles as $tile)
                    <a href="{{ route($tile['route']) }}"
                       x-show="search === '' || '{{ strtolower($tile['label']) }}'.includes(search.toLowerCase())"
                       class="glass-tile rounded-2xl p-3 flex flex-col items-center justify-center text-center gap-1.5 hover:bg-white hover:shadow-sm transition">
                        <x-admin.nav-icon :name="$tile['icon']" class="w-5 h-5 text-slate-700" />
                        <span class="text-[11px] font-semibold text-slate-700 leading-tight">{{ $tile['label'] }}</span>
                    </a>
                @endforeach
            </div>

            <!-- Bottom Live Snapshot -->
            <div class="pt-3 border-t border-white/70">
                <h3 class="text-base font-bold text-slate-900 mb-3">Campus Snapshot</h3>

                <div class="rounded-2xl bg-white/80 border border-white px-3.5 py-2.5 mb-3 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] text-slate-500 font-medium">Primary Role</p>
                        <p class="text-sm font-bold text-slate-900">
                            {{ $featuredTeachers->first()?->user?->name ?? 'System Administrator' }}
                        </p>
                    </div>
                    <a href="{{ route('admin.teachers.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">
                        Faculty &rsaquo;
                    </a>
                </div>

                <div class="grid grid-cols-3 admin-dir-grid-3 gap-2.5">
                    <a href="{{ route('admin.students.index') }}" class="rounded-2xl bg-white/70 border border-white p-3 text-center hover:bg-white transition">
                        <span class="block text-[11px] text-slate-500 font-medium">Students</span>
                        <span class="block text-base font-extrabold text-slate-900 mt-0.5">{{ $stats['active_students'] }}</span>
                    </a>
                    <a href="{{ route('admin.teachers.index') }}" class="rounded-2xl bg-white/70 border border-white p-3 text-center hover:bg-white transition">
                        <span class="block text-[11px] text-slate-500 font-medium">Teachers</span>
                        <span class="block text-base font-extrabold text-slate-900 mt-0.5">{{ $stats['active_teachers'] }}</span>
                    </a>
                    <a href="{{ route('admin.offerings.index') }}" class="rounded-2xl bg-white/70 border border-white p-3 text-center hover:bg-white transition">
                        <span class="block text-[11px] text-slate-500 font-medium">Offerings</span>
                        <span class="block text-base font-extrabold text-slate-900 mt-0.5">{{ $stats['active_offerings'] }}</span>
                    </a>
                </div>
            </div>
        </x-admin.card>
    </x-slot>
</x-admin-layout>
