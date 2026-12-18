<x-admin-layout title="Create Enrollment">
    <x-admin.page-header title="Enroll Student" subtitle="Assign a student into a class section." :backRoute="route('admin.enrollments.index')" backLabel="All Enrollments" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.enrollments.store') }}" class="space-y-5">
            @csrf

            <x-admin.form-field label="Student" name="student_id" required>
                <x-admin.select id="student_id" name="student_id" required>
                    <option value="">Select Student</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                            {{ $student->student_code }} &mdash; {{ $student->user?->name }}
                        </option>
                    @endforeach
                </x-admin.select>
            </x-admin.form-field>

            <x-admin.form-field label="Class Section" name="class_section_id" required>
                <x-admin.select id="class_section_id" name="class_section_id" required>
                    <option value="">Select Section</option>
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}" @selected(old('class_section_id') == $section->id)>
                            {{ $section->courseOffering?->course?->title }} &mdash; {{ $section->name }} (Cap: {{ $section->capacity }})
                        </option>
                    @endforeach
                </x-admin.select>
            </x-admin.form-field>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.enrollments.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Enroll Student</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
