<x-admin-layout title="Edit Holiday">
    <x-admin.page-header :title="'Edit ' . $holiday->title" :backRoute="route('admin.holidays.show', $holiday)" backLabel="Holiday Details" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.holidays.update', $holiday) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Date" name="date" required>
                    <x-admin.input id="date" name="date" type="date" value="{{ old('date', $holiday->date?->format('Y-m-d')) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Batch (Optional)" name="batch_id">
                    <x-admin.select id="batch_id" name="batch_id">
                        <option value="">All Batches</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(old('batch_id', $holiday->batch_id) == $batch->id)>{{ $batch->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Holiday Title" name="title" required>
                <x-admin.input id="title" name="title" value="{{ old('title', $holiday->title) }}" required />
            </x-admin.form-field>

            <x-admin.form-field label="Description" name="description">
                <x-admin.textarea id="description" name="description" rows="3">{{ old('description', $holiday->description) }}</x-admin.textarea>
            </x-admin.form-field>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.holidays.show', $holiday)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Holiday</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
