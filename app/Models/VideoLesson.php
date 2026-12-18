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
        'duration_hours',
        'duration_minutes',
        'available_from',
        'available_until',
        'is_required',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'available_from' => 'datetime',
            'available_until' => 'datetime',
            'is_required' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function isAvailableNow(): bool
    {
        if (! $this->is_published) {
            return false;
        }

        $now = now();

        return $this->available_from !== null
            && $this->available_from->lessThanOrEqualTo($now)
            && $this->available_until !== null
            && $this->available_until->greaterThanOrEqualTo($now);
    }

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(VideoLessonProgress::class);
    }

    public function getFormattedDurationAttribute(): ?string
    {
        $hours = (int) ($this->duration_hours ?? 0);
        $minutes = (int) ($this->duration_minutes ?? 0);

        if ($hours === 0 && $minutes === 0) {
            return null;
        }

        $parts = [];
        if ($hours > 0) {
            $parts[] = $hours.' '.($hours === 1 ? 'hr' : 'hrs');
        }
        if ($minutes > 0) {
            $parts[] = $minutes.' '.($minutes === 1 ? 'min' : 'mins');
        }

        return implode(' ', $parts);
    }
}
