<x-admin-layout title="Assign Teacher">
    <x-admin.page-header title="Assign Teacher" :backRoute="route('admin.teaching-assignments.index')" backLabel="All Assignments" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.teaching-assignments.store') }}" class="space-y-5">
            @csrf

            <x-admin.form-field label="Teacher" name="teacher_id" required>
                <x-admin.select id="teacher_id" name="teacher_id" required>
                    <option value="">Select Teacher</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(old('teacher_id') == $teacher->id)>{{ $teacher->user?->name }} ({{ $teacher->teacher_code }})</option>
                    @endforeach
                </x-admin.select>
            </x-admin.form-field>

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

            <x-admin.checkbox name="is_primary" label="Primary Instructor" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.teaching-assignments.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Assignment</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
