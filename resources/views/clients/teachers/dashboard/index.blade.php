{{-- Teacher dashboard: GET /teacher/dashboard (teacher.dashboard). Displays assigned sections, today's and upcoming sessions, upcoming examinations, and recently added materials. --}}
<x-portal-layout role="teacher" title="Teacher Dashboard">
    <x-admin.page-header
        :title="'Welcome, ' . Auth::user()->name"
        :subtitle="now()->format('l, d M Y') . ' · Teacher Portal'"
    >
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('teacher.sections.index')">My Sections</x-admin.button>
            <x-admin.button :href="route('teacher.materials.create')">+ Add Material</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    @if (! $teacher)
        <x-admin.card class="text-center py-12">
            <h2 class="text-lg font-bold text-slate-900">Teacher profile not linked</h2>
            <p class="mt-1 text-sm text-slate-500">Please contact the administration office to complete your teacher profile.</p>
        </x-admin.card>
    @else
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Assigned Sections</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $assignedSections->count() }}</p>
            </x-admin.card>
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Today's Sessions</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $todaySessions->count() }}</p>
            </x-admin.card>
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Upcoming Exams</p>
                <p class="mt-1 text-2xl font-extrabold text-amber-700">{{ $upcomingExams->count() }}</p>
            </x-admin.card>
            <x-admin.card padding="p-4">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Recent Materials</p>
                <p class="mt-1 text-2xl font-extrabold text-indigo-700">{{ $recentMaterials->count() }}</p>
            </x-admin.card>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <x-admin.card>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Today's Sessions</h2>
                    <a href="{{ route('teacher.attendance.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">Attendance &rarr;</a>
                </div>
                @forelse ($todaySessions as $session)
                    @php
                        $statusValue = $session->status?->value ?? 'scheduled';
                        $tone = match ($statusValue) {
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
                                · {{ $session->room?->name ?? $session->room_name ?? 'Room TBA' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <x-admin.badge :tone="$tone">{{ ucfirst($statusValue) }}</x-admin.badge>
                            <a href="{{ route('teacher.attendance.show', $session) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Attendance &rarr;</a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No sessions scheduled for today.</p>
                @endforelse
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Upcoming Sessions</h2>
                    <a href="{{ route('teacher.timetable.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">Timetable &rarr;</a>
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
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-admin.card>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Examinations In Progress</h2>
                    <a href="{{ route('teacher.examinations.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">All exams &rarr;</a>
                </div>
                @forelse ($upcomingExams as $exam)
                    @php $examTone = $exam->status?->value === 'submitted' ? 'info' : 'neutral'; @endphp
                    <div class="py-2.5 border-b border-slate-200/60 last:border-b-0 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $exam->title }}</p>
                            <p class="text-xs text-slate-500 truncate">
                                {{ $exam->classSection?->courseOffering?->course?->title }}
                                · {{ $exam->exam_date?->format('D, d M Y') }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <x-admin.badge :tone="$examTone">{{ ucfirst($exam->status?->value ?? 'draft') }}</x-admin.badge>
                            <a href="{{ route('teacher.examinations.show', $exam) }}" class="text-xs font-semibold text-indigo-700 hover:text-indigo-900">Marks &rarr;</a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No examinations awaiting marks entry.</p>
                @endforelse
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900">Recent Materials</h2>
                    <a href="{{ route('teacher.materials.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">All materials &rarr;</a>
                </div>
                @forelse ($recentMaterials as $material)
                    <div class="py-2.5 border-b border-slate-200/60 last:border-b-0 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $material->title }}</p>
                            <p class="text-xs text-slate-500 truncate">
                                {{ $material->classSection?->courseOffering?->course?->title }}
                                · {{ $material->classSection?->name }}
                            </p>
                        </div>
                        <span class="text-xs text-slate-500 shrink-0">{{ $material->created_at?->format('d M Y') }}</span>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No materials added yet.</p>
                @endforelse
            </x-admin.card>
        </div>
    @endif
</x-portal-layout>
