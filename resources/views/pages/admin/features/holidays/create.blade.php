<x-admin-layout title="Add Holiday">
    <x-admin.page-header title="Add School Holiday" :backRoute="route('admin.holidays.index')" backLabel="All Holidays" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.holidays.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Date" name="date" required>
                    <x-admin.input id="date" name="date" type="date" value="{{ old('date') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Batch (Optional)" name="batch_id">
                    <x-admin.select id="batch_id" name="batch_id">
                        <option value="">All Batches</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(old('batch_id') == $batch->id)>{{ $batch->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Holiday Title" name="title" required>
                <x-admin.input id="title" name="title" value="{{ old('title') }}" required />
            </x-admin.form-field>

            <x-admin.form-field label="Description" name="description">
                <x-admin.textarea id="description" name="description" rows="3">{{ old('description') }}</x-admin.textarea>
            </x-admin.form-field>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.holidays.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Holiday</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
