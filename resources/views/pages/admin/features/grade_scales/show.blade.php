<x-admin-layout title="Grade Scale Details">
    <x-admin.page-header :title="$gradeScale->name . ' — ' . $gradeScale->grade_letter" :backRoute="route('admin.grade-scales.index')" backLabel="All Grade Scales">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.grade-scales.edit', $gradeScale)">Edit</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <dl class="grid grid-cols-2 gap-5 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Range</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $gradeScale->min_percentage }}% &ndash; {{ $gradeScale->max_percentage }}%</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">GPA Point</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $gradeScale->gpa_point ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Passing Status</dt>
                <dd class="mt-1"><x-admin.badge :tone="$gradeScale->is_passing ? 'success' : 'danger'">{{ $gradeScale->is_passing ? 'Passing' : 'Failing' }}</x-admin.badge></dd>
            </div>
        </dl>
    </x-admin.card>
</x-admin-layout>
