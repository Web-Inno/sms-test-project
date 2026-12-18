<x-admin-layout title="Edit Activity">
    <x-admin.page-header :title="'Edit ' . $activity->title" :backRoute="route('admin.activities.show', $activity)" backLabel="Activity Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.activities.update', $activity) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Title" name="title" required>
                    <x-admin.input id="title" name="title" value="{{ old('title', $activity->title) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Category" name="category">
                    <x-admin.input id="category" name="category" value="{{ old('category', $activity->category) }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Stage" name="stage" required>
                    <x-admin.select id="stage" name="stage" required>
                        <option value="pre" @selected(old('stage', $activity->stage?->value) === 'pre')>Pre-Event</option>
                        <option value="post" @selected(old('stage', $activity->stage?->value) === 'post')>Post-Event</option>
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Visibility" name="visibility" required>
                    <x-admin.select id="visibility" name="visibility" required>
                        <option value="public" @selected(old('visibility', $activity->visibility?->value) === 'public')>Public</option>
                        <option value="private" @selected(old('visibility', $activity->visibility?->value) === 'private')>Private</option>
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Target Audience" name="target_audience" required>
                    <x-admin.select id="target_audience" name="target_audience" required>
                        @foreach (['all', 'students', 'teachers'] as $aud)
                            <option value="{{ $aud }}" @selected(old('target_audience', $activity->target_audience) === $aud)>{{ ucfirst($aud) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Start At" name="start_at" required>
                    <x-admin.input id="start_at" name="start_at" type="datetime-local" value="{{ old('start_at', $activity->start_at?->format('Y-m-d\TH:i')) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="End At" name="end_at">
                    <x-admin.input id="end_at" name="end_at" type="datetime-local" value="{{ old('end_at', $activity->end_at?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Registration Deadline" name="registration_deadline">
                    <x-admin.input id="registration_deadline" name="registration_deadline" type="datetime-local" value="{{ old('registration_deadline', $activity->registration_deadline?->format('Y-m-d\TH:i')) }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Venue" name="venue">
                    <x-admin.input id="venue" name="venue" value="{{ old('venue', $activity->venue) }}" />
                </x-admin.form-field>

                <x-admin.form-field label="Max Participants" name="max_participants">
                    <x-admin.input id="max_participants" name="max_participants" type="number" min="1" value="{{ old('max_participants', $activity->max_participants) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.form-field label="Description" name="description" required>
                <x-admin.textarea id="description" name="description" rows="4" required>{{ old('description', $activity->description) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.form-field label="Outcome Summary" name="outcome_summary">
                <x-admin.textarea id="outcome_summary" name="outcome_summary" rows="2">{{ old('outcome_summary', $activity->outcome_summary) }}</x-admin.textarea>
            </x-admin.form-field>

            <x-admin.checkbox name="is_published" label="Published" :checked="$activity->is_published" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.activities.show', $activity)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Activity</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
