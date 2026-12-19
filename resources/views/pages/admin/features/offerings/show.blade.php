<x-admin-layout title="Offering Details">
    <x-admin.page-header :title="$offering->title" :subtitle="$offering->course?->title . ' · ' . $offering->batch?->name" :backRoute="route('admin.offerings.index')" backLabel="All Offerings">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.offerings.edit', $offering)">Edit Offering</x-admin.button>
            <x-admin.button :href="route('admin.sections.create')">+ Add Section</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="space-y-3 text-sm">
            <h2 class="text-base font-bold text-slate-900">Configuration</h2>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Approval Mode</span>
                <p class="font-semibold text-slate-800">{{ ucfirst($offering->approval_mode) }}</p>
            </div>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Course Schedule</span>
                <p class="text-slate-700">
                    {{ $offering->starts_at?->format('M d, Y H:i') ?? 'TBD' }}
                    &ndash;
                    {{ $offering->ends_at?->format('M d, Y H:i') ?? 'TBD' }}
                </p>
            </div>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Enrollment Window</span>
                <p class="text-slate-700">
                    {{ $offering->enrollment_opens_at?->format('M d, Y H:i') ?? 'Open immediately' }}
                    &ndash;
                    {{ $offering->enrollment_closes_at?->format('M d, Y H:i') ?? 'No closing date' }}
                </p>
            </div>
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Status</span>
                <div class="mt-1">
                    <x-admin.badge :tone="$offering->is_published ? 'success' : 'neutral'">
                        {{ $offering->is_published ? 'Published' : 'Draft' }}
                    </x-admin.badge>
                </div>
            </div>
        </x-admin.card>

        <x-admin.card class="lg:col-span-2">
            <h2 class="text-base font-bold text-slate-900 mb-4">Class Sections</h2>
            <div class="divide-y divide-slate-200/50">
                @forelse ($offering->sections as $section)
                    <div class="py-3 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-semibold text-slate-900">Section {{ $section->name }}</p>
                            <p class="text-xs text-slate-500">
                                {{ ucfirst(str_replace('_', ' ', $section->delivery_mode?->value ?? 'in_campus')) }}
                                &middot; Capacity {{ $section->capacity }}
                            </p>
                        </div>
                        <a href="{{ route('admin.sections.show', $section) }}" class="text-xs font-semibold text-indigo-600">Manage &rarr;</a>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No sections created for this offering yet.</p>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
