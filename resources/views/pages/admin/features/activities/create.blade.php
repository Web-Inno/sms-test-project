<x-admin-layout title="Create Activity">
    <x-admin.page-header title="Create Activity" :backRoute="route('admin.activities.index')" backLabel="All Activities" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.activities.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Category" name="category">
                    <x-admin.input id="category" name="category" value="{{ old('category') }}" placeholder="STEM, Sports, Workshop" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Stage" name="stage" required>
                    <x-admin.select id="stage" name="stage" required>
                        <option value="pre" @selected(old('stage') === 'pre')>Pre-Event</option>
                        <option value="post" @selected(old('stage') === 'post')>Post-Event</option>
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Visibility" name="visibility" required>
                    <x-admin.select id="visibility" name="visibility" required>
                        <option value="public" @selected(old('visibility') === 'public')>Public</option>
                        <option value="private" @selected(old('visibility') === 'private')>Private</option>
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Target Audience" name="target_audience" required>
                    <x-admin.select id="target_audience" name="target_audience" required>
                        @foreach (['all', 'students', 'teachers'] as $aud)
                            <option value="{{ $aud }}" @selected(old('target_audience') === $aud)>{{ ucfirst($aud) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Start At" name="start_at" required>
                    <x-admin.input id="start_at" name="start_at" type="datetime-local" value="{{ old('start_at') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="End At" name="end_at">
                    <x-admin.input id="end_at" name="end_at" type="datetime-local" value="{{ old('end_at') }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Registration Deadline" name="registration_deadline">
                    <x-admin.input id="registration_deadline" name="registration_deadline" type="datetime-local" value="{{ old('registration_deadline') }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Venue" name="venue">
                    <x-admin.input id="venue" name="venue" value="{{ old('venue') }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Max Participants" name="max_participants">
                    <x-admin.input id="max_participants" name="max_participants" type="number" min="1" value="{{ old('max_participants') }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Description" name="description" required>
                <x-admin.textarea id="description" name="description" rows="4" required>{{ old('description') }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.form-field label="Outcome Summary (Post-Event)" name="outcome_summary">
                <x-admin.textarea id="outcome_summary" name="outcome_summary" rows="2">{{ old('outcome_summary') }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Published" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.activities.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Activity</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
