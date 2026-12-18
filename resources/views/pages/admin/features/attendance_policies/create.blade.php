<x-admin-layout title="Create Attendance Policy">
    <x-admin.page-header title="Create Attendance Policy" :backRoute="route('admin.attendance-policies.index')" backLabel="All Policies" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.attendance-policies.store') }}" class="space-y-5">
            @csrf

            <x-admin.form-field label="Batch (Leave blank for Global Default)" name="batch_id">
                <x-admin.select id="batch_id" name="batch_id">
                    <option value="">Global Default Policy</option>
                    @foreach ($batches as $batch)
                        <option value="{{ $batch->id }}" @selected(old('batch_id') == $batch->id)>{{ $batch->name }}</option>
                    @endforeach
                </x-admin.select>
            </x-admin.form-field>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Late Weight (0 to 1)" name="late_weight" required>
                    <x-admin.input id="late_weight" name="late_weight" type="number" step="0.05" min="0" max="1" value="{{ old('late_weight', 0.5) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Excused Counts As" name="excused_counts_as" required>
                    <x-admin.select id="excused_counts_as" name="excused_counts_as" required>
                        @foreach (['exclude', 'present', 'absent'] as $opt)
                            <option value="{{ $opt }}" @selected(old('excused_counts_as', 'exclude') === $opt)>{{ ucfirst($opt) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Teacher Edit Window (Hours)" name="teacher_edit_window_hours" required>
                    <x-admin.input id="teacher_edit_window_hours" name="teacher_edit_window_hours" type="number" min="1" value="{{ old('teacher_edit_window_hours', 24) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Minimum Attendance %" name="min_attendance_percentage" required>
                    <x-admin.input id="min_attendance_percentage" name="min_attendance_percentage" type="number" step="0.5" min="0" max="100" value="{{ old('min_attendance_percentage', 75) }}" required />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.attendance-policies.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Policy</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
