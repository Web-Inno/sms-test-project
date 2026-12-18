<x-admin-layout title="Teacher Profile">
    <x-admin.page-header :title="$teacher->user?->name ?? $teacher->teacher_code" :subtitle="'Teacher ID: ' . $teacher->teacher_code" :backRoute="route('admin.teachers.index')" backLabel="All Teachers">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.teachers.edit', $teacher)">Edit Teacher</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="lg:col-span-1">
            <h2 class="text-base font-bold text-slate-900 mb-4">Faculty Details</h2>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Employment Status</dt>
                    <dd class="mt-1">
                        <x-admin.badge :tone="$teacher->employment_status === 'active' ? 'success' : 'warning'">
                            {{ ucfirst(str_replace('_', ' ', $teacher->employment_status)) }}
                        </x-admin.badge>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Google Email</dt>
                    <dd class="mt-1 text-slate-700">{{ $teacher->google_email ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Specialization</dt>
                    <dd class="mt-1 text-slate-700">{{ $teacher->specialization ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Qualifications</dt>
                    <dd class="mt-1 text-slate-700">{{ $teacher->qualifications ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Hire Date</dt>
                    <dd class="mt-1 text-slate-700">{{ $teacher->hire_date?->format('M d, Y') ?? '—' }}</dd>
                </div>
            </dl>
        </x-admin.card>

        <x-admin.card class="lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Assigned Class Sections</h2>
                <x-admin.button variant="secondary" :href="route('admin.teaching-assignments.create')">+ Assign Section</x-admin.button>
            </div>
            <div class="divide-y divide-slate-200/50">
                @forelse ($teacher->classSections as $section)
                    <div class="py-3 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-semibold text-slate-900">
                                {{ $section->courseOffering?->course?->title ?? 'Course' }} &mdash; {{ $section->name }}
                            </p>
                            <p class="text-xs text-slate-500">
                                {{ $section->pivot?->is_primary ? 'Primary Instructor' : 'Co-Instructor' }}
                            </p>
                        </div>
                        <a href="{{ route('admin.sections.show', $section) }}" class="text-xs font-semibold text-indigo-600">View Section</a>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No class sections assigned yet.</p>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
