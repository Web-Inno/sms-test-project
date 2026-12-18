<x-admin-layout title="Edit Examination">
    <x-admin.page-header :title="'Edit ' . $examination->title" :backRoute="route('admin.examinations.show', $examination)" backLabel="Examination Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.examinations.update', $examination) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title', $examination->title) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Exam Type" name="exam_type" required>
                    <x-admin.select id="exam_type" name="exam_type" required>
                        @foreach (['quiz', 'midterm', 'final', 'assignment', 'practical'] as $type)
                            <option value="{{ $type }}" @selected(old('exam_type', $examination->exam_type) === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Exam Date" name="exam_date" required>
                    <x-admin.input id="exam_date" name="exam_date" type="date" value="{{ old('exam_date', $examination->exam_date?->format('Y-m-d')) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Max Marks" name="max_marks" required>
                    <x-admin.input id="max_marks" name="max_marks" type="number" step="0.01" min="1" value="{{ old('max_marks', $examination->max_marks) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Passing Marks" name="passing_marks">
                    <x-admin.input id="passing_marks" name="passing_marks" type="number" step="0.01" min="0" value="{{ old('passing_marks', $examination->passing_marks) }}" />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.examinations.show', $examination)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Examination</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
