@php
    $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
@endphp
<x-admin-layout title="Create Timetable Entry">
    <x-admin.page-header title="Create Timetable Entry" subtitle="Automatically validates teacher and room conflicts." :backRoute="route('admin.timetables.index')" backLabel="All Timetables" />

    <x-admin.card class="max-w-3xl">
        <form method="POST" action="{{ route('admin.timetables.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Class Section" name="class_section_id" required>
                    <x-admin.select id="class_section_id" name="class_section_id" required>
                        <option value="">Select Section</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" @selected(old('class_section_id') == $section->id)>
                                {{ $section->courseOffering?->course?->title }} &mdash; {{ $section->name }}
                            </option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Teacher" name="teacher_id" required>
                    <x-admin.select id="teacher_id" name="teacher_id" required>
                        <option value="">Select Teacher</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected(old('teacher_id') == $teacher->id)>
                                {{ $teacher->user?->name }} ({{ $teacher->teacher_code }})
                            </option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <x-admin.form-field label="Day of Week" name="day_of_week" required>
                    <x-admin.select id="day_of_week" name="day_of_week" required>
                        @foreach ($days as $num => $name)
                            <option value="{{ $num }}" @selected(old('day_of_week', 1) == $num)>{{ $name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Start Time" name="start_time" required>
                    <x-admin.input id="start_time" name="start_time" type="time" value="{{ old('start_time', '09:00') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="End Time" name="end_time" required>
                    <x-admin.input id="end_time" name="end_time" type="time" value="{{ old('end_time', '10:30') }}" required />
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
                    <x-admin.input id="meeting_url" name="meeting_url" type="url" value="{{ old('meeting_url') }}" />
                </x-admin.form-field>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form-field label="Effective From" name="effective_from" required>
                    <x-admin.input id="effective_from" name="effective_from" type="date" value="{{ old('effective_from') }}" required />
                </x-admin.form-field>

                <x-admin.form-field label="Effective Until" name="effective_until" required>
                    <x-admin.input id="effective_until" name="effective_until" type="date" value="{{ old('effective_until') }}" required />
                </x-admin.form-field>
            </div>

            <x-admin.checkbox name="is_published" label="Publish &amp; Generate Class Sessions" :checked="true" />

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-admin.button variant="secondary" :href="route('admin.timetables.index')">Cancel</x-admin.button>
                <x-admin.button type="submit">Save Schedule</x-admin.button>
            </div>
        </form>
    </x-admin.card>
</x-admin-layout>
