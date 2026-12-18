<x-admin-layout title="Edit Student">
    <x-admin.page-header :title="'Edit ' . ($student->user?->name ?? $student->student_code)" :backRoute="route('admin.students.show', $student)" backLabel="Student Profile" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.students.update', $student) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Full Name" name="name" required>
                    <x-admin.input id="name" name="name" value="{{ old('name', $student->user?->name) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Phone" name="phone">
                    <x-admin.input id="phone" name="phone" value="{{ old('phone', $student->phone) }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Login Email" name="email">
                    <x-admin.input id="email" name="email" type="email" value="{{ old('email', $student->user?->email) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Google Email" name="google_email">
                    <x-admin.input id="google_email" name="google_email" type="email" value="{{ old('google_email', $student->google_email) }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Level" name="level_id">
                    <x-admin.select id="level_id" name="level_id">
                        <option value="">None</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected(old('level_id', $student->level_id) == $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Batch" name="batch_id">
                    <x-admin.select id="batch_id" name="batch_id">
                        <option value="">None</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(old('batch_id', $student->batch_id) == $batch->id)>{{ $batch->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Academic Status" name="academic_status" required>
                    <x-admin.select id="academic_status" name="academic_status" required>
                        @foreach (['active', 'graduated', 'suspended', 'withdrawn'] as $status)
                            <option value="{{ $status }}" @selected(old('academic_status', $student->academic_status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Account Status" name="account_status" required>
                    <x-admin.select id="account_status" name="account_status" required>
                        @foreach (['active', 'inactive'] as $accStatus)
                            <option value="{{ $accStatus }}" @selected(old('account_status', $student->user?->status?->value) === $accStatus)>{{ ucfirst($accStatus) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.students.show', $student)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Student</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
