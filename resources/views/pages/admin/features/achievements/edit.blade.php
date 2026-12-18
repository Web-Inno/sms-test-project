<x-admin-layout title="Edit Achievement">
    <x-admin.page-header :title="'Edit ' . $achievement->title" :backRoute="route('admin.achievements.show', $achievement)" backLabel="Achievement Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.achievements.update', $achievement) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title', $achievement->title) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Category" name="category">
                    <x-admin.input id="category" name="category" value="{{ old('category', $achievement->category) }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Linked Activity" name="activity_id">
                    <x-admin.select id="activity_id" name="activity_id">
                        <option value="">None</option>
                        @foreach ($activities as $activity)
                            <option value="{{ $activity->id }}" @selected(old('activity_id', $achievement->activity_id) == $activity->id)>{{ $activity->title }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Achieved On" name="achieved_on">
                    <x-admin.input id="achieved_on" name="achieved_on" type="date" value="{{ old('achieved_on', $achievement->achieved_on?->format('Y-m-d')) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Visibility" name="visibility" required>
                    <x-admin.select id="visibility" name="visibility" required>
                        <option value="public" @selected(old('visibility', $achievement->visibility?->value) === 'public')>Public</option>
                        <option value="private" @selected(old('visibility', $achievement->visibility?->value) === 'private')>Private</option>
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Description" name="description" required>
                <x-admin.textarea id="description" name="description" rows="4" required>{{ old('description', $achievement->description) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Published" :checked="$achievement->is_published" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.achievements.show', $achievement)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Achievement</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
