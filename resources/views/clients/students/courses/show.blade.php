{{-- Student course offering detail and enrollment: GET /student/courses/{offering} (student.courses.show). Shows offering details, prerequisites, section availability, current enrollment status, and enroll/withdraw actions. --}}
<x-portal-layout role="student" title="{{ $offering->title }}">
    <x-admin.page-header
        :title="$offering->title"
        :subtitle="$offering->course?->title . ' · ' . ($offering->batch?->name ?? 'No batch')"
        :backRoute="route('student.courses.index')"
        backLabel="All Offerings"
    ></x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="lg:col-span-2">
            <h2 class="text-base font-bold text-slate-900 mb-3">Offering Details</h2>
            <p class="text-sm text-slate-600">{{ $offering->course?->short_description }}</p>

            @if ($offering->course?->syllabus)
                <div class="mt-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Syllabus</h3>
                    <p class="text-sm text-slate-600 whitespace-pre-line">{{ $offering->course->syllabus }}</p>
                </div>
            @endif

            @if ($offering->course?->learning_outcomes)
                <div class="mt-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Learning Outcomes</h3>
                    <p class="text-sm text-slate-600 whitespace-pre-line">{{ $offering->course->learning_outcomes }}</p>
                </div>
            @endif

            @if ($offering->course?->prerequisites?->isNotEmpty())
                <div class="mt-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Prerequisites</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($offering->course->prerequisites as $prerequisite)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-white/80 border border-white text-slate-700">
                                {{ $prerequisite->code }} · {{ $prerequisite->title }}
                            </span>
                        @endforeach
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">Prerequisites must be completed before enrollment is confirmed.</p>
                </div>
            @endif

            @if ($offering->batch?->end_date)
                <p class="mt-4 text-xs text-slate-500">Batch runs until {{ $offering->batch->end_date->format('d M Y') }}.</p>
            @endif
        </x-admin.card>

        <x-admin.card class="space-y-3 text-sm">
            <h2 class="text-base font-bold text-slate-900">Enrollment Window</h2>
            <div class="flex items-center justify-between gap-2">
                <span class="text-slate-500">Status</span>
                <x-admin.badge :tone="$offering->isEnrollmentOpen() ? 'success' : 'neutral'">
                    {{ $offering->isEnrollmentOpen() ? 'Open' : 'Closed' }}
                </x-admin.badge>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-slate-500">Opens</span>
                <span class="font-medium text-slate-700">{{ $offering->enrollment_opens_at?->format('d M Y H:i') ?? 'Immediately' }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-slate-500">Closes</span>
                <span class="font-medium text-slate-700">{{ $offering->enrollment_closes_at?->format('d M Y H:i') ?? 'No deadline' }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-slate-500">Approval</span>
                <span class="font-medium text-slate-700">{{ $offering->approval_mode === 'admin' ? 'Admin review' : 'Automatic' }}</span>
            </div>
        </x-admin.card>
    </div>

    <div class="mt-6">
        <h2 class="text-lg font-bold text-slate-900 mb-3 px-1">Sections</h2>

        @forelse ($offering->sections as $section)
            @php
                $enrollment = $enrollments->get($section->id);
                $status = $enrollment?->status?->value;
                $activeStatuses = ['pending', 'confirmed', 'waitlisted'];
                $isActiveEnrollment = in_array($status, $activeStatuses, true);
                $confirmedCount = (int) ($confirmedCounts->get($section->id) ?? 0);
                $isFull = $confirmedCount >= $section->capacity;
                $canEnroll = $offering->isEnrollmentOpen() && $section->is_active && ! $isActiveEnrollment && $status !== 'completed';
                $statusTone = match ($status) {
                    'confirmed', 'completed' => 'success',
                    'waitlisted', 'pending' => 'warning',
                    'rejected', 'cancelled' => 'danger',
                    default => 'neutral',
                };
            @endphp
            <x-admin.card class="mb-4">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900">{{ $section->name }}</h3>
                            <x-admin.badge :tone="$section->is_active ? 'success' : 'neutral'">{{ $section->is_active ? 'Active' : 'Inactive' }}</x-admin.badge>
                            @if ($enrollment)
                                <x-admin.badge :tone="$statusTone">{{ ucfirst($status ?? 'pending') }}</x-admin.badge>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ ucfirst(str_replace('_', ' ', $section->delivery_mode?->value ?? 'in_campus')) }}
                            · {{ $confirmedCount }} / {{ $section->capacity }} confirmed
                            @if ($isFull) · Waitlist available @endif
                        </p>
                        @if ($section->room?->name)
                            <p class="mt-0.5 text-xs text-slate-500">Room: {{ $section->room->name }}</p>
                        @endif
                        @if ($section->meeting_url)
                            <p class="mt-0.5 text-xs text-slate-500">Meeting link provided after enrollment.</p>
                        @endif
                        <div class="mt-2 flex flex-wrap gap-2">
                            @forelse ($section->teachers as $teacher)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-white/80 border border-white text-slate-700">
                                    {{ $teacher->user?->name ?? 'Instructor' }}
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">Instructor not assigned yet</span>
                            @endforelse
                        </div>

                        @if ($enrollment?->status?->value === 'rejected' && $enrollment->rejection_reason)
                            <p class="mt-2 text-xs text-rose-600">Reason: {{ $enrollment->rejection_reason }}</p>
                        @endif
                        @if ($enrollment?->status?->value === 'withdrawn' && $enrollment->rejection_reason)
                            <p class="mt-2 text-xs text-slate-500">Note: {{ $enrollment->rejection_reason }}</p>
                        @endif
                    </div>

                    <div class="flex flex-col items-stretch md:items-end gap-2 shrink-0">
                        @if ($isActiveEnrollment)
                            <form method="POST" action="{{ route('student.enrollments.destroy', $enrollment) }}"
                                  onsubmit="return confirm('Withdraw from this section?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-xs sm:text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition">
                                    Withdraw
                                </button>
                            </form>
                        @elseif ($canEnroll)
                            <form method="POST" action="{{ route('student.courses.enroll', $section) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-xs sm:text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10 transition">
                                    {{ $isFull ? 'Join Waitlist' : 'Enroll' }}
                                </button>
                            </form>
                        @elseif (! $section->is_active)
                            <span class="text-xs text-slate-500">Section is inactive.</span>
                        @elseif (! $offering->isEnrollmentOpen())
                            <span class="text-xs text-slate-500">Enrollment is closed for this offering.</span>
                        @elseif ($status === 'completed')
                            <span class="text-xs text-slate-500">Section completed.</span>
                        @endif
                    </div>
                </div>
            </x-admin.card>
        @empty
            <x-admin.card class="text-center py-10">
                <p class="text-sm text-slate-500">No sections have been created for this offering yet.</p>
            </x-admin.card>
        @endforelse
    </div>
</x-portal-layout>
