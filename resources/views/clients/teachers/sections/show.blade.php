{{-- Teacher section roster: GET /teacher/sections/{section} (teacher.sections.show). Shows section details, assigned teachers, and confirmed students with live attendance and video completion percentages. --}}
<x-portal-layout role="teacher" title="{{ $section->name }}">
    <x-admin.page-header
        :title="$section->courseOffering?->course?->title ?? 'Section'"
        :subtitle="$section->name . ' · ' . ($section->courseOffering?->course?->code ?? '')"
        :backRoute="route('teacher.sections.index')"
        backLabel="My Sections"
    ></x-admin.page-header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-7">
        <x-admin.card padding="p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Confirmed Students</p>
            <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $roster->count() }}</p>
        </x-admin.card>
        <x-admin.card padding="p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Capacity</p>
            <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $section->capacity }}</p>
        </x-admin.card>
        <x-admin.card padding="p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Delivery Mode</p>
            <p class="mt-1 text-lg font-bold text-slate-900">{{ ucfirst(str_replace('_', ' ', $section->delivery_mode?->value ?? 'in_campus')) }}</p>
        </x-admin.card>
    </div>

    <x-admin.card class="mb-6">
        <h2 class="text-base font-bold text-slate-900 mb-3">Section Information</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Room</dt>
                <dd class="mt-1 font-medium text-slate-800">{{ $section->room?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Batch</dt>
                <dd class="mt-1 font-medium text-slate-800">{{ $section->courseOffering?->batch?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Assigned Teachers</dt>
                <dd class="mt-1 font-medium text-slate-800">
                    {{ $section->teachers->map(fn ($teacher) => $teacher->user?->name)->filter()->join(', ') ?: '—' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status</dt>
                <dd class="mt-1">
                    <x-admin.badge :tone="$section->is_active ? 'success' : 'neutral'">{{ $section->is_active ? 'Active' : 'Inactive' }}</x-admin.badge>
                </dd>
            </div>
        </dl>
    </x-admin.card>

    <h2 class="text-lg font-bold text-slate-900 mb-3 px-1">Student Roster</h2>
    <x-admin.table :items="$roster">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Student</th>
                <th class="px-6 py-3.5">Student No.</th>
                <th class="px-6 py-3.5">Live Attendance</th>
                <th class="px-6 py-3.5">Video Completion</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($roster as $enrollment)
                @php
                    $stats = $progressStats->get($enrollment->student_id, ['live_attendance' => 0, 'video_completion' => 0]);
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $enrollment->student?->user?->name ?? 'Student' }}</p>
                        <p class="text-xs text-slate-500">{{ $enrollment->student?->user?->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">{{ $enrollment->student?->student_code ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="(float) $stats['live_attendance'] >= 75 ? 'success' : 'warning'">
                            {{ number_format((float) $stats['live_attendance'], 1) }}%
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="(float) $stats['video_completion'] >= 75 ? 'success' : 'warning'">
                            {{ number_format((float) $stats['video_completion'], 1) }}%
                        </x-admin.badge>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-500">No confirmed students in this section yet.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-portal-layout>
