{{-- Student dashboard: GET /student/dashboard (student.dashboard). Displays confirmed enrollments, attendance/video progress, today's and upcoming sessions, announcements, activities, published results, and upcoming exams. --}}
<x-portal-layout role="student" title="Student Dashboard">
    <x-admin.page-header
        :title="'Welcome, ' . Auth::user()->name"
        :subtitle="now()->format('l, d M Y') . ' · Student Portal'"
        :backRoute="null"
    >
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('student.courses.index')">Browse Courses</x-admin.button>
            <x-admin.button :href="route('student.timetable.index')">My Timetable</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    @if (! $student)
        <x-admin.card class="text-center py-12">
            <h2 class="text-lg font-bold text-slate-900">Student profile not linked</h2>
            <p class="mt-1 text-sm text-slate-500">Please contact the administration office to complete your student profile.</p>
        </x-admin.card>
    @else
        @php
            $averageLive = $attendanceStats->isNotEmpty() ? $attendanceStats->avg('live_percentage') : 0;
            $averageVideo = $attendanceStats->isNotEmpty() ? $attendanceStats->avg('video_percentage') : 0;
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-7">
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Confirmed Sections</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $enrollments->count() }}</p>
            </x-admin.card>
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Today's Sessions</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $todaySessions->count() }}</p>
            </x-admin.card>
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Live Attendance</p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-700">{{ number_format((float) $averageLive, 1) }}%</p>
            </x-admin.card>
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Video Completion</p>
                <p class="mt-1 text-2xl font-extrabold text-indigo-700">{{ number_format((float) $averageVideo, 1) }}%</p>
            </x-admin.card>
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Published Results</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $results->count() }}</p>
            </x-admin.card>
        </div>

        @if ($enrollments->isEmpty())
            <x-admin.card class="mb-6 text-center py-10">
                <h2 class="text-lg font-bold text-slate-900">No confirmed sections yet</h2>
                <p class="mt-1 text-sm text-slate-500">Browse course offerings and submit an enrollment request to get started.</p>
                <div class="mt-4">
                    <x-admin.button :href="route('student.courses.index')">Browse Course Offerings</x-admin.button>
                </div>
            </x-admin.card>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <x-admin.card>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">My Sections</h2>
                        <a href="{{ route('student.timetable.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">Timetable &rarr;</a>
                    </div>
                    <div class="divide-y divide-slate-200/60">
                        @foreach ($enrollments as $enrollment)
                            @php
                                $section = $enrollment->classSection;
                                $stats = $attendanceStats->get($section->id);
                            @endphp
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate">
                                        {{ $section->courseOffering->course->title ?? 'Course' }}
                                    </p>
                                    <p class="text-xs text-slate-500 truncate">
                                        {{ $section->name }} · {{ ucfirst(str_replace('_', ' ', $section->delivery_mode?->value ?? 'in_campus')) }}
                                    </p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-xs font-semibold text-emerald-700">Live {{ number_format((float) ($stats['live_percentage'] ?? 0), 0) }}%</p>
                                    <p class="text-xs font-semibold text-indigo-700">Video {{ number_format((float) ($stats['video_percentage'] ?? 0), 0) }}%</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-admin.card>

                <x-admin.card>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">Today's Schedule</h2>
                        <span class="text-xs text-slate-500">{{ now()->format('d M Y') }}</span>
                    </div>
                    @forelse ($todaySessions as $session)
                        @php
                            $statusValue = $session->status?->value ?? 'scheduled';
                            $statusTone = match ($statusValue) {
                                'completed' => 'success',
                                'cancelled' => 'danger',
                                'rescheduled' => 'warning',
                                default => 'info',
                            };
                        @endphp
                        <div class="py-3 border-b border-slate-200/60 last:border-b-0 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">
                                    {{ $session->classSection?->courseOffering?->course?->title ?? 'Session' }}
                                    <span class="text-slate-500 font-normal">({{ $session->classSection?->name }})</span>
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ substr((string) $session->start_time, 0, 5) }}–{{ substr((string) $session->end_time, 0, 5) }}
                                    · {{ $session->room?->name ?? $session->room_name ?? ucfirst(str_replace('_', ' ', $session->delivery_mode?->value ?? '')) }}
                                    @if ($session->teacher?->user?->name)
                                        · {{ $session->teacher->user->name }}
                                    @endif
                                </p>
                                @if ($session->status?->value === 'cancelled' && $session->cancellation_reason)
                                    <p class="text-xs text-rose-600 mt-0.5">{{ $session->cancellation_reason }}</p>
                                @endif
                            </div>
                            <x-admin.badge :tone="$statusTone">{{ ucfirst($statusValue) }}</x-admin.badge>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-slate-500 text-center">No sessions scheduled for today.</p>
                    @endforelse
                </x-admin.card>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <x-admin.card>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">Upcoming Sessions</h2>
                        <a href="{{ route('student.timetable.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">All sessions &rarr;</a>
                    </div>
                    @forelse ($upcomingSessions as $session)
                        <div class="py-2.5 border-b border-slate-200/60 last:border-b-0 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">
                                    {{ $session->classSection?->courseOffering?->course?->title ?? 'Session' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $session->session_date?->format('D, d M Y') }} · {{ substr((string) $session->start_time, 0, 5) }}
                                </p>
                            </div>
                            <span class="text-xs font-medium text-slate-500 shrink-0">{{ $session->classSection?->name }}</span>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-slate-500 text-center">No upcoming sessions.</p>
                    @endforelse
                </x-admin.card>

                <x-admin.card>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-bold text-slate-900">Upcoming Exams</h2>
                        <a href="{{ route('student.results.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">Results &rarr;</a>
                    </div>
                    @forelse ($upcomingExams as $exam)
                        <div class="py-2.5 border-b border-slate-200/60 last:border-b-0 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $exam->title }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $exam->classSection?->courseOffering?->course?->title }}
                                    · {{ $exam->exam_date?->format('D, d M Y') }}
                                </p>
                            </div>
                            <x-admin.badge tone="info">{{ ucfirst($exam->status?->value ?? 'draft') }}</x-admin.badge>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-slate-500 text-center">No upcoming exams scheduled.</p>
                    @endforelse
                </x-admin.card>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-admin.card>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Published Results</h2>
                    <a href="{{ route('student.results.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">View all &rarr;</a>
                </div>
                @forelse ($results as $result)
                    <div class="py-2.5 border-b border-slate-200/60 last:border-b-0 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $result->examination?->title }}</p>
                            <p class="text-xs text-slate-500 truncate">
                                {{ $result->examination?->classSection?->courseOffering?->course?->title }}
                                · {{ $result->obtained_marks !== null ? $result->obtained_marks . '/' . $result->examination?->max_marks : ($result->result_status === 'absent' ? 'Absent' : 'N/A') }}
                            </p>
                        </div>
                        <a href="{{ route('student.results.show', $result) }}" class="text-xs font-semibold text-indigo-700 hover:text-indigo-900 shrink-0">Details &rarr;</a>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No published results yet.</p>
                @endforelse
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Announcements</h2>
                    <span class="text-xs text-slate-500">For you</span>
                </div>
                @forelse ($posts as $post)
                    <div class="py-2.5 border-b border-slate-200/60 last:border-b-0">
                        <div class="flex items-center gap-2">
                            @if ($post->is_pinned)
                                <x-admin.badge tone="warning">Pinned</x-admin.badge>
                            @endif
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $post->title }}</p>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ ucfirst($post->type?->value ?? 'announcement') }}
                            · {{ ($post->publish_at ?? $post->created_at)?->format('d M Y') }}
                        </p>
                        @if ($post->summary)
                            <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $post->summary }}</p>
                        @endif
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No announcements for you right now.</p>
                @endforelse
            </x-admin.card>
        </div>

        <x-admin.card class="mt-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Upcoming Activities</h2>
                <a href="{{ route('student.activities.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">View all &rarr;</a>
            </div>
            @forelse ($activities as $activity)
                <div class="py-2.5 border-b border-slate-200/60 last:border-b-0 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $activity->title }}</p>
                        <p class="text-xs text-slate-500 truncate">
                            {{ $activity->start_at?->format('D, d M Y · H:i') }}
                            @if ($activity->venue) · {{ $activity->venue }} @endif
                        </p>
                    </div>
                    <a href="{{ route('student.activities.index') }}" class="text-xs font-semibold text-indigo-700 hover:text-indigo-900 shrink-0">Register &rarr;</a>
                </div>
            @empty
                <p class="py-6 text-sm text-slate-500 text-center">No upcoming activities available to you.</p>
            @endforelse
        </x-admin.card>
    @endif
</x-portal-layout>
