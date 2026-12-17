<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseOffering extends Model
{
    protected $fillable = [
        'course_id',
        'batch_id',
        'level_id',
        'title',
        'approval_mode',
        'enrollment_opens_at',
        'enrollment_closes_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'enrollment_opens_at' => 'datetime',
            'enrollment_closes_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ClassSection::class);
    }

    public function isEnrollmentOpen(): bool
    {
        if (! $this->is_published) {
            return false;
        }

        $now = now();
        if ($this->enrollment_opens_at && $now->lt($this->enrollment_opens_at)) {
            return false;
        }

        if ($this->enrollment_closes_at && $now->gt($this->enrollment_closes_at)) {
            return false;
        }

        return true;
    }
}
