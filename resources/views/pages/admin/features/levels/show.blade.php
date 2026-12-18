<x-admin-layout title="Level Details">
    <x-admin.page-header :title="$level->name" :subtitle="'Code: ' . $level->code" :backRoute="route('admin.levels.index')" backLabel="All Levels">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.levels.edit', $level)">Edit Level</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="max-w-2xl">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Code</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $level->code }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Name</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $level->name }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sort Order</dt>
                <dd class="mt-1 text-slate-700">{{ $level->sort_order ?? 0 }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status</dt>
                <dd class="mt-1">
                    <x-admin.badge :tone="$level->is_active ? 'success' : 'neutral'">
                        {{ $level->is_active ? 'Active' : 'Inactive' }}
                    </x-admin.badge>
                </dd>
            </div>
        </dl>
    </x-admin.card>
</x-admin-layout>
