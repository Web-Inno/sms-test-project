<x-admin-layout title="Create Course">
    <x-admin.page-header title="Create Course" subtitle="Add a new course to the curriculum catalog." :backRoute="route('admin.courses.index')" backLabel="All Courses" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.courses.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Course Code" name="code" required>
                    <x-admin.input id="code" name="code" value="{{ old('code') }}" placeholder="CS101" required />
                </x-admin.form-field>

                <x-admin.form-field label="Level" name="level_id">
                    <x-admin.select id="level_id" name="level_id">
                        <option value="">All Levels</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected(old('level_id') == $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Duration (Weeks)" name="duration_weeks">
                    <x-admin.input id="duration_weeks" name="duration_weeks" type="number" min="1" value="{{ old('duration_weeks', 12) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Course Title" name="title" required>
                <x-admin.input id="title" name="title" value="{{ old('title') }}" required />
            </x-admin.form-field>

            <x-admin.form-field label="Short Description" name="short_description" required>
                <x-admin.textarea id="short_description" name="short_description" rows="2" required>{{ old('short_description') }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.form-field label="Syllabus" name="syllabus">
                <x-admin.textarea id="syllabus" name="syllabus" rows="4">{{ old('syllabus') }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.form-field label="Learning Outcomes" name="learning_outcomes">
                <x-admin.textarea id="learning_outcomes" name="learning_outcomes" rows="3">{{ old('learning_outcomes') }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Publish on Public Catalog" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.courses.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Course</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
