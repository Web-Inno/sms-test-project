<?php

namespace App\Models;

use App\Enums\ContentVisibility;
use App\Enums\UserRole;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achievement extends Model
{
    use HasVisibility;

    protected $fillable = [
        'activity_id',
        'title',
        'slug',
        'category',
        'description',
        'achieved_on',
        'image_path',
        'visibility',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'achieved_on' => 'date',
            'visibility' => ContentVisibility::class,
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublishedPublic(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where('visibility', ContentVisibility::Public->value)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeVisibleTo(Builder $query, ?\App\Models\User $user): Builder
    {
        if (! $user) {
            return $query->publishedPublic();
        }

        if ($user->role === UserRole::Admin) {
            return $query;
        }

        return $query
            ->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
