<x-admin-layout title="Edit Class Section">
    <x-admin.page-header :title="'Edit Section ' . $section->name" :backRoute="route('admin.sections.show', $section)" backLabel="Section Details" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.sections.update', $section) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Section Name" name="name" required>
                    <x-admin.input id="name" name="name" value="{{ old('name', $section->name) }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Delivery Mode" name="delivery_mode" required>
                    <x-admin.select id="delivery_mode" name="delivery_mode" required>
                        @foreach (['in_campus' => 'In Campus', 'online' => 'Online', 'video' => 'Video'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('delivery_mode', $section->delivery_mode?->value) === $val)>{{ $label }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Capacity" name="capacity" required>
                    <x-admin.input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $section->capacity) }}" required />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Room" name="room_id">
                    <x-admin.select id="room_id" name="room_id">
                        <option value="">No physical room</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected(old('room_id', $section->room_id) == $room->id)>{{ $room->code }} &mdash; {{ $room->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Meeting URL" name="meeting_url">
                    <x-admin.input id="meeting_url" name="meeting_url" type="url" value="{{ old('meeting_url', $section->meeting_url) }}" />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_active" label="Active Section" :checked="$section->is_active" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.sections.show', $section)">Cancel</x-admin.button>
                <x-admin.button type="submit">Update Section</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
