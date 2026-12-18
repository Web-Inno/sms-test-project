<x-admin-layout title="Admit Student">
    <x-admin.page-header title="Admit Student" subtitle="Create a student user account and academic profile." :backRoute="route('admin.students.index')" backLabel="All Students" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.students.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="School ID" name="school_id" required>
                    <x-admin.input id="school_id" name="school_id" value="{{ old('school_id') }}" placeholder="STU2027001" required />
                </x-admin.form-field>

                <x-admin.form-field label="Full Name" name="name" required>
                    <x-admin.input id="name" name="name" value="{{ old('name') }}" required />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Google Email" name="google_email" required hint="Used for Google Classroom & Drive video access.">
                    <x-admin.input id="google_email" name="google_email" type="email" value="{{ old('google_email') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Login Email (Optional)" name="email" hint="Defaults to Google Email if blank.">
                    <x-admin.input id="email" name="email" type="email" value="{{ old('email') }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Level" name="level_id">
                    <x-admin.select id="level_id" name="level_id">
                        <option value="">Select Level</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected(old('level_id') == $level->id)>{{ $level->name }} ({{ $level->code }})</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Batch" name="batch_id">
                    <x-admin.select id="batch_id" name="batch_id">
                        <option value="">Select Batch</option>
                        @foreach ($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(old('batch_id') == $batch->id)>{{ $batch->name }} ({{ $batch->code }})</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Admission Date" name="admission_date" required>
                    <x-admin.input id="admission_date" name="admission_date" type="date" value="{{ old('admission_date', now()->toDateString()) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Phone" name="phone">
                    <x-admin.input id="phone" name="phone" value="{{ old('phone') }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Temporary Password" name="temporary_password" hint="Defaults to School ID if blank.">
                    <x-admin.input id="temporary_password" name="temporary_password" type="password" />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.students.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Create Student</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
