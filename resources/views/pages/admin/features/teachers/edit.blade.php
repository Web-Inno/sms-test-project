<x-admin-layout title="Edit Teacher">
    <x-admin.page-header :title="'Edit ' . ($teacher->user?->name ?? $teacher->teacher_code)" :backRoute="route('admin.teachers.show', $teacher)" backLabel="Teacher Profile" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Full Name" name="name" required>
                    <x-admin.input id="name" name="name" value="{{ old('name', $teacher->user?->name) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Specialization" name="specialization">
                    <x-admin.input id="specialization" name="specialization" value="{{ old('specialization', $teacher->specialization) }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Login Email" name="email">
                    <x-admin.input id="email" name="email" type="email" value="{{ old('email', $teacher->user?->email) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Google Email" name="google_email">
                    <x-admin.input id="google_email" name="google_email" type="email" value="{{ old('google_email', $teacher->google_email) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Qualifications" name="qualifications">
                <x-admin.textarea id="qualifications" name="qualifications" rows="3">{{ old('qualifications', $teacher->qualifications) }}</x-admin.textarea>
            </x-admin.form-field>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Employment Status" name="employment_status" required>
                    <x-admin.select id="employment_status" name="employment_status" required>
                        @foreach (['active', 'on_leave', 'resigned', 'terminated'] as $empStatus)
                            <option value="{{ $empStatus }}" @selected(old('employment_status', $teacher->employment_status) === $empStatus)>
                                {{ ucfirst(str_replace('_', ' ', $empStatus)) }}
                            </option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Account Status" name="account_status" required>
                    <x-admin.select id="account_status" name="account_status" required>
                        @foreach (['active', 'inactive'] as $accStatus)
                            <option value="{{ $accStatus }}" @selected(old('account_status', $teacher->user?->status?->value) === $accStatus)>{{ ucfirst($accStatus) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_public" label="Show on Public Faculty Directory" :checked="$teacher->is_public" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <x-admin.checkbox name="is_featured" label="Feature on homepage" description="Show in the Featured Educators row when public and actively employed." :checked="$teacher->is_featured" />

                <x-admin.form-field label="Showcase Display Order" name="showcase_order">
                    <x-admin.input id="showcase_order" name="showcase_order" type="number" min="1" max="65535" value="{{ old('showcase_order', $teacher->showcase_order) }}" placeholder="1" />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.teachers.show', $teacher)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Teacher</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
