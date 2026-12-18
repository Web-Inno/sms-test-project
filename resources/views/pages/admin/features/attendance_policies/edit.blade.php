<x-admin-layout title="Edit Attendance Policy">
    <x-admin.page-header :title="'Edit ' . ($attendancePolicy->batch?->name ?? 'Global Policy')" :backRoute="route('admin.attendance-policies.show', $attendancePolicy)" backLabel="Policy Details" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.attendance-policies.update', $attendancePolicy) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Late Weight (0 to 1)" name="late_weight" required>
                    <x-admin.input id="late_weight" name="late_weight" type="number" step="0.05" min="0" max="1" value="{{ old('late_weight', $attendancePolicy->late_weight) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Excused Counts As" name="excused_counts_as" required>
                    <x-admin.select id="excused_counts_as" name="excused_counts_as" required>
                        @foreach (['exclude', 'present', 'absent'] as $opt)
                            <option value="{{ $opt }}" @selected(old('excused_counts_as', $attendancePolicy->excused_counts_as) === $opt)>{{ ucfirst($opt) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Teacher Edit Window (Hours)" name="teacher_edit_window_hours" required>
                    <x-admin.input id="teacher_edit_window_hours" name="teacher_edit_window_hours" type="number" min="1" value="{{ old('teacher_edit_window_hours', $attendancePolicy->teacher_edit_window_hours) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Minimum Attendance %" name="min_attendance_percentage" required>
                    <x-admin.input id="min_attendance_percentage" name="min_attendance_percentage" type="number" step="0.5" min="0" max="100" value="{{ old('min_attendance_percentage', $attendancePolicy->min_attendance_percentage) }}" required />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.attendance-policies.show', $attendancePolicy)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Policy</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
