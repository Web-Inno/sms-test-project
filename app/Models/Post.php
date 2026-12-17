<?php

namespace App\Models;

use App\Enums\ContentVisibility;
use App\Enums\EnrollmentStatus;
use App\Enums\PostType;
use App\Enums\UserRole;
use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasVisibility;

    protected $fillable = [
        'type',
        'title',
        'slug',
        'summary',
        'body',
        'cover_image',
        'visibility',
        'audience_type',
        'audience_id',
        'priority',
        'is_pinned',
        'is_published',
        'publish_at',
        'expires_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => PostType::class,
            'visibility' => ContentVisibility::class,
            'is_pinned' => 'boolean',
            'is_published' => 'boolean',
            'publish_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublishedPublic(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where('visibility', ContentVisibility::Public->value)
            ->where(fn (Builder $q) => $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->publishedPublic();
        }

        if ($user->role === UserRole::Admin) {
            return $query;
        }

        return $query
            ->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->where(function (Builder $q) use ($user): void {
                $q->where('visibility', ContentVisibility::Public->value)
                    ->orWhere('audience_type', 'all');

                if ($user->role === UserRole::Student && $user->student) {
                    $student = $user->student;
                    $sectionIds = $student->enrollments()
                        ->where('status', EnrollmentStatus::Confirmed)
                        ->pluck('class_section_id');
                    $offeringIds = ClassSection::whereIn('id', $sectionIds)->pluck('course_offering_id');

                    $q->orWhere('audience_type', 'students')
                        ->orWhere(fn (Builder $sq) => $sq->where('audience_type', 'batch')->where('audience_id', $student->batch_id))
                        ->orWhere(fn (Builder $sq) => $sq->where('audience_type', 'class_section')->whereIn('audience_id', $sectionIds))
                        ->orWhere(fn (Builder $sq) => $sq->where('audience_type', 'course_offering')->whereIn('audience_id', $offeringIds));
                }

                if ($user->role === UserRole::Teacher && $user->teacher) {
                    $sectionIds = $user->teacher->classSections()->pluck('class_sections.id');
                    $q->orWhere('audience_type', 'teachers')
                        ->orWhere(fn (Builder $tq) => $tq->where('audience_type', 'class_section')->whereIn('audience_id', $sectionIds));
                }
            });
    }
}
