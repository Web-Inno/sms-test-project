<x-admin-layout title="Achievement Details">
    <x-admin.page-header :title="$achievement->title" :subtitle="($achievement->category ?? 'Achievement') . ($achievement->achieved_on ? ' · ' . $achievement->achieved_on->format('M d, Y') : '')" :backRoute="route('admin.achievements.index')" backLabel="All Achievements">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.achievements.edit', $achievement)">Edit</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl space-y-4 text-sm">
        <div class="flex gap-2">
            <x-admin.badge :tone="$achievement->is_published ? 'success' : 'neutral'">{{ $achievement->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
            <x-admin.badge tone="info">{{ ucfirst($achievement->visibility?->value ?? 'public') }}</x-admin.badge>
        </div>
        <p class="text-slate-700 leading-relaxed">{{ $achievement->description }}</p>
    </x-admin.card>
</x-admin-layout>
