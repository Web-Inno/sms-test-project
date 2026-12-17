<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendancePolicy extends Model
{
    protected $fillable = [
        'batch_id',
        'late_weight',
        'excused_counts_as',
        'teacher_edit_window_hours',
        'min_attendance_percentage',
    ];

    protected function casts(): array
    {
        return [
            'late_weight' => 'float',
            'min_attendance_percentage' => 'float',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }
}
