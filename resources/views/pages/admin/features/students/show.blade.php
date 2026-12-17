<x-admin-layout title="Student Profile">
    <x-admin.page-header :title="$student->user?->name ?? $student->student_code" :subtitle="'Student ID: ' . $student->student_code" :backRoute="route('admin.students.index')" backLabel="All Students">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.students.edit', $student)">Edit Student</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="lg:col-span-1">
            <h2 class="text-base font-bold text-slate-900 mb-4">Profile Details</h2>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Account Status</dt>
                    <dd class="mt-1">
                        <x-admin.badge :tone="$student->user?->isActive() ? 'success' : 'danger'">
                            {{ ucfirst($student->user?->status?->value ?? 'active') }}
                        </x-admin.badge>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Academic Status</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ ucfirst($student->academic_status) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Google Email</dt>
                    <dd class="mt-1 text-slate-700">{{ $student->google_email ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Level / Batch</dt>
                    <dd class="mt-1 text-slate-700">{{ $student->level?->name ?? '—' }} &middot; {{ $student->batch?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Admission Date</dt>
                    <dd class="mt-1 text-slate-700">{{ $student->admission_date?->format('M d, Y') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Phone</dt>
                    <dd class="mt-1 text-slate-700">{{ $student->phone ?? '—' }}</dd>
                </div>
            </dl>
        </x-admin.card>

        <x-admin.card class="lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Section Enrollments</h2>
                <x-admin.button variant="secondary" :href="route('admin.enrollments.create')">+ Enroll</x-admin.button>
            </div>
            <div class="divide-y divide-slate-200/50">
                @forelse ($student->enrollments as $enrollment)
                    <div class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <p class="font-semibold text-slate-900">
                                {{ $enrollment->classSection?->courseOffering?->course?->title ?? 'Course' }}
                                ({{ $enrollment->classSection?->name }})
                            </p>
                            <p class="text-xs text-slate-500">Enrolled {{ $enrollment->enrolled_at?->format('M d, Y') }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-admin.badge :tone="$enrollment->status?->value === 'confirmed' ? 'success' : 'warning'">
                                {{ ucfirst($enrollment->status?->value ?? 'pending') }}
                            </x-admin.badge>
                            <a href="{{ route('admin.enrollments.show', $enrollment) }}" class="text-xs font-semibold text-indigo-600">Details</a>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No section enrollments yet.</p>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
