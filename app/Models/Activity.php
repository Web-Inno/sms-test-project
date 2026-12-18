<?php

namespace App\Models;

use App\Enums\ActivityStage;
use App\Enums\ContentVisibility;
use App\Enums\UserRole;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Builder;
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

    public function scopeVisibleTo(Builder $query, ?\App\Models\User $user): Builder
    {
        if (! $user) {
            return $query->publishedPublic();
        }

        if ($user->role === UserRole::Admin) {
            return $query;
        }

        $targets = match ($user->role) {
            UserRole::Student => ['all', 'students'],
            UserRole::Teacher => ['all', 'teachers'],
            default => ['all'],
        };

        return $query
            ->where('is_published', true)
            ->where(function (Builder $q) use ($targets): void {
                $q->where('visibility', ContentVisibility::Public->value)
                    ->orWhereIn('target_audience', $targets);
            });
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
