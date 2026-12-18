<x-admin-layout title="Create Level">
    <x-admin.page-header title="Create Level" subtitle="Add a new academic level." :backRoute="route('admin.levels.index')" backLabel="All Levels" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.levels.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Code" name="code" required>
                    <x-admin.input id="code" name="code" value="{{ old('code') }}" placeholder="e.g. L1" required />
                </x-admin.form-field>

                <x-admin.form-field label="Sort Order" name="sort_order">
                    <x-admin.input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Level Name" name="name" required>
                <x-admin.input id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Foundation Year" required />
            </x-admin.form-field>

            <x-admin.checkbox name="is_active" label="Active Level" :checked="true" description="Make this level available for courses and student profiles." />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.levels.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Level</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
