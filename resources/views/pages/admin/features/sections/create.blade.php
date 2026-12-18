<x-admin-layout title="Create Class Section">
    <x-admin.page-header title="Create Class Section" :backRoute="route('admin.sections.index')" backLabel="All Sections" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.sections.store') }}" class="space-y-5">
            @csrf

            <x-admin.form-field label="Course Offering" name="course_offering_id" required>
                <x-admin.select id="course_offering_id" name="course_offering_id" required>
                    <option value="">Select Offering</option>
                    @foreach ($offerings as $offering)
                        <option value="{{ $offering->id }}" @selected(old('course_offering_id') == $offering->id)>
                            {{ $offering->title }} ({{ $offering->course?->code }} &middot; {{ $offering->batch?->code }})
                        </option>
                    @endforeach
                </x-admin.select>
            </x-admin.form-field>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Section Name" name="name" required>
                    <x-admin.input id="name" name="name" value="{{ old('name') }}" placeholder="Section A" required />
                </x-admin.form-field>

                <x-admin.form-field label="Delivery Mode" name="delivery_mode" required>
                    <x-admin.select id="delivery_mode" name="delivery_mode" required>
                        <option value="in_campus" @selected(old('delivery_mode') === 'in_campus')>In Campus</option>
                        <option value="online" @selected(old('delivery_mode') === 'online')>Online</option>
                        <option value="video" @selected(old('delivery_mode') === 'video')>Video</option>
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Capacity" name="capacity" required>
                    <x-admin.input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', 30) }}" required />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Room" name="room_id">
                    <x-admin.select id="room_id" name="room_id">
                        <option value="">No physical room</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->code }} &mdash; {{ $room->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Meeting URL" name="meeting_url">
                    <x-admin.input id="meeting_url" name="meeting_url" type="url" value="{{ old('meeting_url') }}" placeholder="https://meet.google.com/..." />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_active" label="Active Section" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.sections.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Create Section</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
