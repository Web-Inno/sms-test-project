<x-admin-layout title="Add Teacher">
    <x-admin.page-header title="Add Teacher" subtitle="Create a faculty account and teaching profile." :backRoute="route('admin.teachers.index')" backLabel="All Teachers" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.teachers.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="School ID" name="school_id" required>
                    <x-admin.input id="school_id" name="school_id" value="{{ old('school_id') }}" placeholder="TCH2027001" required />
                </x-admin.form-field>

                <x-admin.form-field label="Full Name" name="name" required>
                    <x-admin.input id="name" name="name" value="{{ old('name') }}" required />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Google Email" name="google_email" required>
                    <x-admin.input id="google_email" name="google_email" type="email" value="{{ old('google_email') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Login Email (Optional)" name="email">
                    <x-admin.input id="email" name="email" type="email" value="{{ old('email') }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Hire Date" name="hire_date" required>
                    <x-admin.input id="hire_date" name="hire_date" type="date" value="{{ old('hire_date', now()->toDateString()) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Specialization" name="specialization">
                    <x-admin.input id="specialization" name="specialization" value="{{ old('specialization') }}" placeholder="e.g. Computer Science" />
                </x-admin.form-field>

                <x-admin.form-field label="Temporary Password" name="temporary_password">
                    <x-admin.input id="temporary_password" name="temporary_password" type="password" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Qualifications" name="qualifications">
                <x-admin.textarea id="qualifications" name="qualifications" rows="3">{{ old('qualifications') }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_public" label="Show on Public Faculty Directory" :checked="true" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <x-admin.checkbox name="is_featured" label="Feature on homepage" description="Show in the Featured Educators row when public and actively employed." :checked="false" />

                <x-admin.form-field label="Showcase Display Order" name="showcase_order">
                    <x-admin.input id="showcase_order" name="showcase_order" type="number" min="1" max="65535" value="{{ old('showcase_order') }}" placeholder="1" />
                </x-admin.form-field>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.teachers.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Create Teacher</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
