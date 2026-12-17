<x-admin-layout title="Edit Video Lesson">
    <x-admin.page-header :title="'Edit ' . $videoLesson->title" :backRoute="route('admin.video-lessons.show', $videoLesson)" backLabel="Lesson Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.video-lessons.update', $videoLesson) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Lesson Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title', $videoLesson->title) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Google Drive File ID" name="drive_file_id" required>
                    <x-admin.input id="drive_file_id" name="drive_file_id" value="{{ old('drive_file_id', $videoLesson->drive_file_id) }}" required />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Description" name="description">
                <x-admin.textarea id="description" name="description" rows="3">{{ old('description', $videoLesson->description) }}</x-admin.textarea>
            </x-admin.form-field>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <x-admin.form-field label="Duration (Min)" name="duration_minutes">
                    <x-admin.input id="duration_minutes" name="duration_minutes" type="number" min="1" value="{{ old('duration_minutes', $videoLesson->duration_minutes) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Sort Order" name="sort_order">
                    <x-admin.input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $videoLesson->sort_order) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Available From" name="available_from" required>
                    <x-admin.input id="available_from" name="available_from" type="datetime-local" value="{{ old('available_from', $videoLesson->available_from?->format('Y-m-d\TH:i')) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Available Until" name="available_until" required>
                    <x-admin.input id="available_until" name="available_until" type="datetime-local" value="{{ old('available_until', $videoLesson->available_until?->format('Y-m-d\TH:i')) }}" required />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_required" label="Required for Video Completion %" :checked="$videoLesson->is_required" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.video-lessons.show', $videoLesson)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Video Lesson</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
