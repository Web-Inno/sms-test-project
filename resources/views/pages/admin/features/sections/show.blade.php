<x-admin-layout title="Class Section Details">
    <x-admin.page-header :title="'Section ' . $section->name" :subtitle="$section->courseOffering?->course?->title" :backRoute="route('admin.sections.index')" backLabel="All Sections">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.sections.edit', $section)">Edit Section</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="space-y-3 text-sm">
            <h2 class="text-base font-bold text-slate-900">Section Info</h2>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Delivery Mode</span>
                <p class="font-semibold text-slate-800">{{ ucfirst(str_replace('_', ' ', $section->delivery_mode?->value ?? 'in_campus')) }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Capacity</span>
                <p class="text-slate-700">{{ $section->capacity }} seats</p>
            </div>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Room / Link</span>
                <p class="text-slate-700">{{ $section->room?->name ?? $section->meeting_url ?? '—' }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Assigned Teachers</span>
                <ul class="mt-1 space-y-1">
                    @forelse ($section->teachers as $teacher)
                        <li class="text-slate-700">{{ $teacher->user?->name }}</li>
                    @empty
                        <li class="text-slate-400">None assigned</li>
                    @endforelse
                </ul>
            </div>
        </x-admin.card>

        <x-admin.card class="lg:col-span-2">
            <h2 class="text-base font-bold text-slate-900 mb-4">Enrolled Students</h2>
            <div class="divide-y divide-slate-200/50">
                @forelse ($section->enrollments as $enrollment)
                    <div class="py-3 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $enrollment->student?->user?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $enrollment->student?->student_code }}</p>
                        </div>
                        <x-admin.badge :tone="$enrollment->status?->value === 'confirmed' ? 'success' : 'warning'">
                            {{ ucfirst($enrollment->status?->value ?? 'pending') }}
                        </x-admin.badge>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No enrollments yet.</p>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
