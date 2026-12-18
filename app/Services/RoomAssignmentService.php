<?php

namespace App\Services;

use App\Enums\DeliveryMode;
use App\Models\ClassSection;
use App\Models\Room;
use Illuminate\Validation\ValidationException;

class RoomAssignmentService
{
    public function assertSectionRoom(ClassSection $section, ?int $roomId, ?int $currentRoomId = null): void
    {
        if ($section->delivery_mode === DeliveryMode::InCampus && ! $roomId) {
            throw ValidationException::withMessages([
                'room_id' => 'Select a room for an in-campus section.',
            ]);
        }

        if (! $roomId) {
            return;
        }

        $room = Room::query()->find($roomId);
        $isCurrentRoom = $currentRoomId !== null && (int) $roomId === $currentRoomId;

        if (! $isCurrentRoom && (! $room || ! $room->is_active)) {
            throw ValidationException::withMessages([
                'room_id' => 'Select an active room.',
            ]);
        }

        if ($room && $room->capacity !== null && $section->capacity > $room->capacity) {
            throw ValidationException::withMessages([
                'room_id' => 'The selected room capacity is smaller than the section capacity.',
            ]);
        }
    }

    public function assertTimetableRoom(ClassSection $section, ?int $roomId): void
    {
        if ($section->delivery_mode !== DeliveryMode::InCampus) {
            return;
        }

        if (! $roomId) {
            throw ValidationException::withMessages([
                'room_id' => 'Select a room for an in-campus timetable entry.',
            ]);
        }

        if ($section->room_id && (int) $section->room_id !== (int) $roomId) {
            throw ValidationException::withMessages([
                'room_id' => 'The timetable room must match the class section room.',
            ]);
        }
    }
}
