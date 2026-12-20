@php
    $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
@endphp
@csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <x-admin.form-field label="Class Section" name="class_section_id" required>
        <x-admin.select id="class_section_id" name="class_section_id" required>
            @foreach ($sections as $section)
                <option value="{{ $section->id }}" @selected((string) old('class_section_id', $timetable->class_section_id ?? '') === (string) $section->id)>
                    {{ $section->courseOffering?->course?->title ? $section->courseOffering->course->title.' — ' : '' }}{{ $section->name }}
                </option>
            @endforeach
        </x-admin.select>
    </x-admin.form-field>

    <x-admin.form-field label="Teacher" name="teacher_id" required>
        <x-admin.select id="teacher_id" name="teacher_id" required>
            @foreach ($teachers as $teacher)
                <option value="{{ $teacher->id }}" @selected((string) old('teacher_id', $timetable->teacher_id ?? '') === (string) $teacher->id)>
                    {{ $teacher->user?->name }}
                </option>
            @endforeach
        </x-admin.select>
    </x-admin.form-field>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <x-admin.form-field label="Day of Week" name="day_of_week" required>
        <x-admin.select id="day_of_week" name="day_of_week" required>
            @foreach ($days as $num => $name)
                <option value="{{ $num }}" @selected((string) old('day_of_week', $timetable->day_of_week ?? 1) === (string) $num)>{{ $name }}</option>
            @endforeach
        </x-admin.select>
    </x-admin.form-field>

    <x-admin.form-field label="Start Time" name="start_time" required>
        <x-admin.input id="start_time" name="start_time" type="time" value="{{ old('start_time', isset($timetable) ? substr((string) $timetable->start_time, 0, 5) : '09:00') }}" required />
    </x-admin.form-field>

    <x-admin.form-field label="End Time" name="end_time" required>
        <x-admin.input id="end_time" name="end_time" type="time" value="{{ old('end_time', isset($timetable) ? substr((string) $timetable->end_time, 0, 5) : '10:30') }}" required />
    </x-admin.form-field>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <x-admin.form-field label="Room" name="room_id">
        <x-admin.select id="room_id" name="room_id">
            <option value="">No physical room</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected((string) old('room_id', $timetable->room_id ?? '') === (string) $room->id)>
                    {{ $room->code }} &mdash; {{ $room->name }}{{ $room->is_active ? '' : ' (Inactive)' }}
                </option>
            @endforeach
        </x-admin.select>
    </x-admin.form-field>

    <x-admin.form-field label="Meeting URL" name="meeting_url">
        <x-admin.input id="meeting_url" name="meeting_url" type="url" value="{{ old('meeting_url', $timetable->meeting_url ?? '') }}" />
    </x-admin.form-field>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <x-admin.form-field label="Effective From" name="effective_from" required>
        <x-admin.input id="effective_from" name="effective_from" type="date" value="{{ old('effective_from', isset($timetable) ? $timetable->effective_from?->format('Y-m-d') : '') }}" required />
    </x-admin.form-field>

    <x-admin.form-field label="Effective Until" name="effective_until" required>
        <x-admin.input id="effective_until" name="effective_until" type="date" value="{{ old('effective_until', isset($timetable) ? $timetable->effective_until?->format('Y-m-d') : '') }}" required />
    </x-admin.form-field>
</div>

@error('schedule')
    <p role="alert" class="text-xs font-semibold text-rose-600">{{ $message }}</p>
@enderror

<x-admin.checkbox name="is_published" label="Published" :checked="old('is_published', $timetable->is_published ?? false)" />

<div class="flex items-center justify-end gap-3 pt-2">
    <x-admin.button variant="secondary" :href="route('admin.timetables.index')">Cancel</x-admin.button>
    <x-admin.button type="submit">Save timetable</x-admin.button>
</div>
