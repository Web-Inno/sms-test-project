<?php

namespace App\Models;

use App\Enums\DeliveryMode;
use App\Enums\SessionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassSession extends Model
{
    protected $fillable = [
        'timetable_entry_id',
        'class_section_id',
        'teacher_id',
        'session_date',
        'start_time',
        'end_time',
        'delivery_mode',
        'room_id',
        'room_name',
        'meeting_url',
        'status',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'delivery_mode' => DeliveryMode::class,
            'status' => SessionStatus::class,
        ];
    }

    public function timetableEntry(): BelongsTo
    {
        return $this->belongsTo(TimetableEntry::class);
    }

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
