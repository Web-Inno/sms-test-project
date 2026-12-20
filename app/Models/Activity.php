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

        // Registration is limited to the role's target audiences, so listing
        // must use the same audience filter to avoid showing unregistrable items.
        return $query
            ->where('is_published', true)
            ->whereIn('target_audience', $targets);
    }

    /**
     * Registration state used by both the portal listing and the registration endpoint.
     *
     * @return array{allowed: bool, reason: string|null, registered: bool}
     */
    public function registrationEligibility(Student $student): array
    {
        if ($this->stage !== ActivityStage::Pre || ! $this->is_published) {
            return ['allowed' => false, 'reason' => 'Registration is closed for this activity.', 'registered' => false];
        }

        if (! in_array($this->target_audience, ['all', 'students'], true)) {
            return ['allowed' => false, 'reason' => 'You are not eligible to register for this activity.', 'registered' => false];
        }

        if ($student->academic_status !== 'active') {
            return ['allowed' => false, 'reason' => 'Only active students can register for activities.', 'registered' => false];
        }

        $alreadyRegistered = $this->relationLoaded('registrations')
            ? $this->registrations->contains(fn (ActivityRegistration $r) => (int) $r->student_id === (int) $student->id)
            : $this->registrations()->where('student_id', $student->id)->exists();

        if ($alreadyRegistered) {
            return ['allowed' => false, 'reason' => null, 'registered' => true];
        }

        $deadline = $this->registration_deadline ?? $this->start_at;
        if ($deadline && now()->greaterThan($deadline)) {
            return ['allowed' => false, 'reason' => 'Registration deadline has passed.', 'registered' => false];
        }

        if ($this->max_participants !== null) {
            $registeredCount = $this->registrations_count !== null
                ? (int) $this->registrations_count
                : $this->registrations()->count();

            if ($registeredCount >= $this->max_participants) {
                return ['allowed' => false, 'reason' => 'Activity has reached maximum capacity.', 'registered' => false];
            }
        }

        return ['allowed' => true, 'reason' => null, 'registered' => false];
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
