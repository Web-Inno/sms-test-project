<x-admin-layout title="Edit Batch">
    <x-admin.page-header :title="'Edit ' . $batch->name" :backRoute="route('admin.batches.index')" backLabel="All Batches" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.batches.update', $batch) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Code" name="code" required>
                    <x-admin.input id="code" name="code" value="{{ old('code', $batch->code) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Name" name="name" required>
                    <x-admin.input id="name" name="name" value="{{ old('name', $batch->name) }}" required />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Start Date" name="start_date" required>
                    <x-admin.input id="start_date" name="start_date" type="date" value="{{ old('start_date', $batch->start_date?->format('Y-m-d')) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="End Date" name="end_date">
                    <x-admin.input id="end_date" name="end_date" type="date" value="{{ old('end_date', $batch->end_date?->format('Y-m-d')) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_active" label="Active Batch" :checked="$batch->is_active" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.batches.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Batch</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
