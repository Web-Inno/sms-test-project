<x-admin-layout title="Attendance Policy Details">
    <x-admin.page-header :title="$attendancePolicy->batch?->name ?? 'Global Default Policy'" :backRoute="route('admin.attendance-policies.index')" backLabel="All Policies">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.attendance-policies.edit', $attendancePolicy)">Edit Policy</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Late Weight</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $attendancePolicy->late_weight }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Excused Counts As</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ ucfirst($attendancePolicy->excused_counts_as) }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Teacher Edit Window</dt>
                <dd class="mt-1 text-slate-700">{{ $attendancePolicy->teacher_edit_window_hours }} hours</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Minimum Attendance</dt>
                <dd class="mt-1 text-slate-700">{{ $attendancePolicy->min_attendance_percentage }}%</dd>
            </div>
        </dl>
    </x-admin.card>
</x-admin-layout>
