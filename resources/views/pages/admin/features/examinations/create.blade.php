<x-admin-layout title="Create Examination">
    <x-admin.page-header title="Create Examination" :backRoute="route('admin.examinations.index')" backLabel="All Examinations" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.examinations.store') }}" class="space-y-5">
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

                <x-admin.form-field label="Batch" name="batch_id" required>
                    <x-admin.select id="batch_id" name="batch_id" required>
                        <option value="">Select Batch</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(old('batch_id') == $batch->id)>{{ $batch->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title') }}" placeholder="Midterm Exam" required />
                </x-admin.form-field>

                <x-admin.form-field label="Exam Type" name="exam_type" required>
                    <x-admin.select id="exam_type" name="exam_type" required>
                        @foreach (['quiz', 'midterm', 'final', 'assignment', 'practical'] as $type)
                            <option value="{{ $type }}" @selected(old('exam_type') === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Exam Date" name="exam_date" required>
                    <x-admin.input id="exam_date" name="exam_date" type="date" value="{{ old('exam_date') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Max Marks" name="max_marks" required>
                    <x-admin.input id="max_marks" name="max_marks" type="number" step="0.01" min="1" value="{{ old('max_marks', 100) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Passing Marks" name="passing_marks">
                    <x-admin.input id="passing_marks" name="passing_marks" type="number" step="0.01" min="0" value="{{ old('passing_marks', 50) }}" />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.examinations.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Create Examination</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
