<?php

namespace App\Models\Concerns;

use App\Enums\ContentVisibility;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait HasVisibility
{
    public function scopePublishedPublic(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where('visibility', ContentVisibility::Public->value);
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->publishedPublic();
        }

        if ($user->role === UserRole::Admin) {
            return $query;
        }

        return $query->where('is_published', true);
    }
}
