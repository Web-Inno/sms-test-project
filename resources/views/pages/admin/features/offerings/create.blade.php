<x-admin-layout title="Create Course Offering">
    <x-admin.page-header title="Create Course Offering" :backRoute="route('admin.offerings.index')" backLabel="All Offerings" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.offerings.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Course" name="course_id" required>
                    <x-admin.select id="course_id" name="course_id" required>
                        <option value="">Select Course</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->code }} &mdash; {{ $course->title }}</option>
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

                <x-admin.form-field label="Level (Optional)" name="level_id">
                    <x-admin.select id="level_id" name="level_id">
                        <option value="">Inherit / Any</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}" @selected(old('level_id') == $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Offering Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Web Dev — Batch 2027" required />
                </x-admin.form-field>

                <x-admin.form-field label="Enrollment Approval Mode" name="approval_mode" required>
                    <x-admin.select id="approval_mode" name="approval_mode" required>
                        <option value="auto" @selected(old('approval_mode', 'auto') === 'auto')>Auto Confirm (Capacity Based)</option>
                        <option value="admin" @selected(old('approval_mode') === 'admin')>Admin Approval Required</option>
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Enrollment Opens" name="enrollment_opens_at">
                    <x-admin.input id="enrollment_opens_at" name="enrollment_opens_at" type="datetime-local" value="{{ old('enrollment_opens_at') }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Enrollment Closes" name="enrollment_closes_at">
                    <x-admin.input id="enrollment_closes_at" name="enrollment_closes_at" type="datetime-local" value="{{ old('enrollment_closes_at') }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Course Starts" name="starts_at">
                    <x-admin.input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Course Ends" name="ends_at">
                    <x-admin.input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at') }}" />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_published" label="Published for Enrollment" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.offerings.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Create Offering</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
