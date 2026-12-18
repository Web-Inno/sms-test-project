<x-admin-layout title="Holiday Details">
    <x-admin.page-header :title="$holiday->title" :subtitle="$holiday->date?->format('l, M d, Y')" :backRoute="route('admin.holidays.index')" backLabel="All Holidays">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.holidays.edit', $holiday)">Edit</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl space-y-4 text-sm">
        <div>
            <span class="text-xs font-semibold uppercase text-slate-400">Batch Scope</span>
            <p class="font-semibold text-slate-900 mt-1">{{ $holiday->batch?->name ?? 'All Batches' }}</p>
        </div>
        @if ($holiday->description)
            <div>
                <span class="text-xs font-semibold uppercase text-slate-400">Description</span>
                <p class="text-slate-700 mt-1">{{ $holiday->description }}</p>
            </div>
        @endif
    </x-admin.card>
</x-admin-layout>
