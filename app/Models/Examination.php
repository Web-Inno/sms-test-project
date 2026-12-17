<?php

namespace App\Models;

use App\Enums\ExamStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Examination extends Model
{
    protected $attributes = [
        'status' => ExamStatus::Draft->value,
    ];

    protected $fillable = [
        'class_section_id',
        'batch_id',
        'title',
        'exam_type',
        'exam_date',
        'max_marks',
        'passing_marks',
        'status',
        'verified_by',
        'published_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'exam_date' => 'date',
            'max_marks' => 'float',
            'passing_marks' => 'float',
            'status' => ExamStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function classSection(): BelongsTo
    {
        return $this->belongsTo(ClassSection::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(ExamResult::class);
    }
}
