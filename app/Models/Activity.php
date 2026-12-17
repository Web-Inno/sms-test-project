<?php

namespace App\Models;

use App\Enums\ActivityStage;
use App\Enums\ContentVisibility;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasVisibility;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'stage',
        'visibility',
        'start_at',
        'end_at',
        'venue',
        'cover_image',
        'registration_deadline',
        'max_participants',
        'target_audience',
        'outcome_summary',
        'gallery_images',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'stage' => ActivityStage::class,
            'visibility' => ContentVisibility::class,
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'registration_deadline' => 'datetime',
            'gallery_images' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(ActivityRegistration::class);
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }
}
