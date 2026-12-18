<x-admin-layout title="Add Video Lesson">
    <x-admin.page-header title="Add Video Lesson" subtitle="Confirmed students are granted Drive access automatically." :backRoute="route('admin.video-lessons.index')" backLabel="All Video Lessons" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.video-lessons.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Class Section" name="class_section_id" required>
                    <x-admin.select id="class_section_id" name="class_section_id" required>
                        <option value="">Select Section</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" @selected(old('class_section_id') == $section->id)>
                                {{ $section->courseOffering?->course?->title }} &mdash; {{ $section->name }}
                            </option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Google Drive File ID" name="drive_file_id" required>
                    <x-admin.input id="drive_file_id" name="drive_file_id" value="{{ old('drive_file_id') }}" required />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Lesson Title" name="title" required>
                <x-admin.input id="title" name="title" value="{{ old('title') }}" required />
            </x-admin.form-field>

            <x-admin.form-field label="Description" name="description">
                <x-admin.textarea id="description" name="description" rows="3">{{ old('description') }}</x-admin.textarea>
            </x-admin.form-field>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <x-admin.form-field label="Duration (Min)" name="duration_minutes">
                    <x-admin.input id="duration_minutes" name="duration_minutes" type="number" min="1" value="{{ old('duration_minutes', 30) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Sort Order" name="sort_order">
                    <x-admin.input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Available From" name="available_from" required>
                    <x-admin.input id="available_from" name="available_from" type="datetime-local" value="{{ old('available_from') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Available Until" name="available_until" required>
                    <x-admin.input id="available_until" name="available_until" type="datetime-local" value="{{ old('available_until') }}" required />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_required" label="Required for Video Completion %" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.video-lessons.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Video Lesson</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
