<x-admin-layout title="Batch Details">
    <x-admin.page-header :title="$batch->name" :subtitle="'Code: ' . $batch->code" :backRoute="route('admin.batches.index')" backLabel="All Batches">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.batches.edit', $batch)">Edit Batch</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Code</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $batch->code }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status</dt>
                <dd class="mt-1">
                    <x-admin.badge :tone="$batch->is_active ? 'success' : 'neutral'">
                        {{ $batch->is_active ? 'Active' : 'Inactive' }}
                    </x-admin.badge>
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Start Date</dt>
                <dd class="mt-1 text-slate-700">{{ $batch->start_date?->format('M d, Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">End Date</dt>
                <dd class="mt-1 text-slate-700">{{ $batch->end_date?->format('M d, Y') ?? 'Ongoing' }}</dd>
            </div>
        </dl>
    </x-admin.card>
</x-admin-layout>
