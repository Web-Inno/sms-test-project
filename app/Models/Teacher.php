<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'teacher_code',
        'google_email',
        'phone',
        'qualifications',
        'specialization',
        'bio',
        'photo_path',
        'hire_date',
        'employment_status',
        'is_public',
        'is_featured',
        'showcase_order',
    ];

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
            'is_public' => 'boolean',
            'is_featured' => 'boolean',
            'showcase_order' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function teachingAssignments(): HasMany
    {
        return $this->hasMany(TeachingAssignment::class);
    }

    public function classSections(): BelongsToMany
    {
        return $this->belongsToMany(ClassSection::class, 'teaching_assignments')
            ->withPivot(['is_primary', 'assigned_at'])
            ->withTimestamps();
    }

    public function classSessions(): HasMany
    {
        return $this->hasMany(ClassSession::class);
    }

    public function scopePublicDirectory(Builder $query): Builder
    {
        return $query
            ->where('is_public', true)
            ->where('employment_status', 'active');
    }

    public function scopeFeaturedForHomepage(Builder $query): Builder
    {
        return $query
            ->publicDirectory()
            ->where('is_featured', true)
            ->orderByRaw('CASE WHEN showcase_order IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('showcase_order')
            ->orderBy('id');
    }
}
