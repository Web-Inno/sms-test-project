<?php

namespace App\Models;

use App\Enums\DurationUnit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Course extends Model
{
    protected $fillable = [
        'level_id',
        'code',
        'title',
        'slug',
        'short_description',
        'syllabus',
        'learning_outcomes',
        'duration_value',
        'duration_unit',
        'duration_days',
        'thumbnail_path',
        'is_published',
        'is_featured',
        'showcase_order',
    ];

    protected function casts(): array
    {
        return [
            'duration_unit' => DurationUnit::class,
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'showcase_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Course $course): void {
            $course->duration_days = $course->duration_value && $course->duration_unit
                ? $course->duration_value * $course->duration_unit->days()
                : null;
        });
    }

    public function durationLabel(): ?string
    {
        if (! $this->duration_value || ! $this->duration_unit) {
            return null;
        }

        $unit = $this->duration_value === 1
            ? $this->duration_unit->label()
            : $this->duration_unit->pluralLabel();

        return $this->duration_value.' '.Str::lower($unit);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_prerequisites', 'course_id', 'prerequisite_course_id')
            ->withTimestamps();
    }

    public function offerings(): HasMany
    {
        return $this->hasMany(CourseOffering::class);
    }

    public function scopeFeaturedForHomepage(Builder $query): Builder
    {
        return $query
            ->where('is_featured', true)
            ->where('is_published', true)
            ->whereHas('offerings', function (Builder $offeringQuery): void {
                $offeringQuery
                    ->openForEnrollment()
                    ->whereHas('sections', fn (Builder $sectionQuery) => $sectionQuery->where('is_active', true));
            })
            ->orderByRaw('CASE WHEN showcase_order IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('showcase_order')
            ->orderBy('id');
    }
}
