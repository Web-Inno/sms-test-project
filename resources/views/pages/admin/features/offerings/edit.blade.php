<x-admin-layout title="Edit Course Offering">
    <x-admin.page-header :title="'Edit ' . $offering->title" :backRoute="route('admin.offerings.show', $offering)" backLabel="Offering Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.offerings.update', $offering) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Offering Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title', $offering->title) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Approval Mode" name="approval_mode" required>
                    <x-admin.select id="approval_mode" name="approval_mode" required>
                        <option value="auto" @selected(old('approval_mode', $offering->approval_mode) === 'auto')>Auto Confirm</option>
                        <option value="admin" @selected(old('approval_mode', $offering->approval_mode) === 'admin')>Admin Approval</option>
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Enrollment Opens" name="enrollment_opens_at">
                    <x-admin.input id="enrollment_opens_at" name="enrollment_opens_at" type="datetime-local" value="{{ old('enrollment_opens_at', $offering->enrollment_opens_at?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Enrollment Closes" name="enrollment_closes_at">
                    <x-admin.input id="enrollment_closes_at" name="enrollment_closes_at" type="datetime-local" value="{{ old('enrollment_closes_at', $offering->enrollment_closes_at?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Course Starts" name="starts_at">
                    <x-admin.input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $offering->starts_at?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Course Ends" name="ends_at">
                    <x-admin.input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $offering->ends_at?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_published" label="Published for Enrollment" :checked="$offering->is_published" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.offerings.show', $offering)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Offering</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
