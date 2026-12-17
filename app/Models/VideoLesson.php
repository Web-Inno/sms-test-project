<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VideoLesson extends Model
{
    protected $fillable = [
        'class_section_id',
        'title',
        'description',
        'drive_file_id',
        'duration_minutes',
        'available_from',
        'available_until',
        'is_required',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'available_from' => 'datetime',
            'available_until' => 'datetime',
            'is_required' => 'boolean',
        ];
    }

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(VideoLessonProgress::class);
    }
}
