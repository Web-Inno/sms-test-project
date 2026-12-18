<x-admin-layout title="Edit Assignment">
    <x-admin.page-header title="Edit Teaching Assignment" :backRoute="route('admin.teaching-assignments.show', $teachingAssignment)" backLabel="Assignment Details" />

    <x-admin.card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.teaching-assignments.update', $teachingAssignment) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <x-admin.checkbox name="is_primary" label="Primary Instructor" :checked="$teachingAssignment->is_primary" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.teaching-assignments.show', $teachingAssignment)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Assignment</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
