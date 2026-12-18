<x-admin-layout title="Edit Grade Scale">
    <x-admin.page-header :title="'Edit ' . $gradeScale->grade_letter" :backRoute="route('admin.grade-scales.show', $gradeScale)" backLabel="Grade Scale Details" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.grade-scales.update', $gradeScale) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Scale Name" name="name" required>
                    <x-admin.input id="name" name="name" value="{{ old('name', $gradeScale->name) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Grade Letter" name="grade_letter" required>
                    <x-admin.input id="grade_letter" name="grade_letter" value="{{ old('grade_letter', $gradeScale->grade_letter) }}" required />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Min %" name="min_percentage" required>
                    <x-admin.input id="min_percentage" name="min_percentage" type="number" step="0.01" min="0" max="100" value="{{ old('min_percentage', $gradeScale->min_percentage) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Max %" name="max_percentage" required>
                    <x-admin.input id="max_percentage" name="max_percentage" type="number" step="0.01" min="0" max="100" value="{{ old('max_percentage', $gradeScale->max_percentage) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="GPA Point" name="gpa_point">
                    <x-admin.input id="gpa_point" name="gpa_point" type="number" step="0.01" min="0" max="5" value="{{ old('gpa_point', $gradeScale->gpa_point) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_passing" label="Counts as Passing Grade" :checked="$gradeScale->is_passing" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.grade-scales.show', $gradeScale)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Grade Band</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
