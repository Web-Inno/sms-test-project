<x-admin-layout title="Edit Level">
    <x-admin.page-header :title="'Edit ' . $level->name" :backRoute="route('admin.levels.index')" backLabel="All Levels" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.levels.update', $level) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Code" name="code" required>
                    <x-admin.input id="code" name="code" value="{{ old('code', $level->code) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Sort Order" name="sort_order">
                    <x-admin.input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $level->sort_order) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Level Name" name="name" required>
                <x-admin.input id="name" name="name" value="{{ old('name', $level->name) }}" required />
            </x-admin.form-field>

            <x-admin.checkbox name="is_active" label="Active Level" :checked="$level->is_active" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.levels.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Level</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
