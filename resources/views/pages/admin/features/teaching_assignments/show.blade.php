<x-admin-layout title="Assignment Details">
    <x-admin.page-header title="Teaching Assignment" :subtitle="$teachingAssignment->teacher?->user?->name" :backRoute="route('admin.teaching-assignments.index')" backLabel="All Assignments">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.teaching-assignments.edit', $teachingAssignment)">Edit Role</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Teacher</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $teachingAssignment->teacher?->user?->name }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Class Section</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $teachingAssignment->classSection?->courseOffering?->course?->title }} ({{ $teachingAssignment->classSection?->name }})</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Role</dt>
                <dd class="mt-1"><x-admin.badge tone="info">{{ $teachingAssignment->is_primary ? 'Primary' : 'Co-Teacher' }}</x-admin.badge></dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Assigned At</dt>
                <dd class="mt-1 text-slate-700">{{ $teachingAssignment->assigned_at?->format('M d, Y H:i') ?? '—' }}</dd>
            </div>
        </dl>
    </x-admin.card>
</x-admin-layout>
