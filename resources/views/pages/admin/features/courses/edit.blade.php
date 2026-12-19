<x-admin-layout title="Edit Course">
    <x-admin.page-header :title="'Edit ' . $course->title" :backRoute="route('admin.courses.show', $course)" backLabel="Course Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <x-admin.form-field label="Course Code" name="code" required>
                    <x-admin.input id="code" name="code" value="{{ old('code', $course->code) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Level" name="level_id">
                    <x-admin.select id="level_id" name="level_id">
                        <option value="">All Levels</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected(old('level_id', $course->level_id) == $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Duration" name="duration_value">
                    <x-admin.input id="duration_value" name="duration_value" type="number" min="1" value="{{ old('duration_value', $course->duration_value) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Duration Unit" name="duration_unit">
                    <x-admin.select id="duration_unit" name="duration_unit">
                        <option value="">None</option>
                        @foreach (\App\Enums\DurationUnit::cases() as $unit)
                            <option value="{{ $unit->value }}" @selected(old('duration_unit', $course->duration_unit?->value) === $unit->value)>{{ $unit->label() }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Course Title" name="title" required>
                <x-admin.input id="title" name="title" value="{{ old('title', $course->title) }}" required />
            </x-admin.form-field>

            <x-admin.form-field label="Short Description" name="short_description" required>
                <x-admin.textarea id="short_description" name="short_description" rows="2" required>{{ old('short_description', $course->short_description) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.form-field label="Syllabus" name="syllabus">
                <x-admin.textarea id="syllabus" name="syllabus" rows="4">{{ old('syllabus', $course->syllabus) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.form-field label="Learning Outcomes" name="learning_outcomes">
                <x-admin.textarea id="learning_outcomes" name="learning_outcomes" rows="3">{{ old('learning_outcomes', $course->learning_outcomes) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Publish on Public Catalog" :checked="$course->is_published" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <x-admin.checkbox name="is_featured" label="Feature on homepage" description="Show in the Featured Courses row when published with an open offering and active section." :checked="$course->is_featured" />

                <x-admin.form-field label="Showcase Display Order" name="showcase_order">
                    <x-admin.input id="showcase_order" name="showcase_order" type="number" min="1" max="65535" value="{{ old('showcase_order', $course->showcase_order) }}" placeholder="1" />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.courses.show', $course)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Course</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
