<?php

namespace App\Services;

use App\Models\GradeScale;
use Illuminate\Validation\ValidationException;

class GradeScaleService
{
    /**
     * Grade scale bands must never overlap so a percentage resolves to exactly
     * one deterministic grade.
     */
    public function assertNoOverlap(float $minPercentage, float $maxPercentage, ?int $ignoreId = null): void
    {
        $overlap = GradeScale::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('min_percentage', '<=', $maxPercentage)
            ->where('max_percentage', '>=', $minPercentage)
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'min_percentage' => 'This grade range overlaps an existing grade scale.',
            ]);
        }
    }

    /**
     * Resolve a grade deterministically even if legacy data contains overlapping
     * bands. Highest minimum, then highest maximum, then lowest id wins.
     */
    public function resolve(float $percentage): ?GradeScale
    {
        return GradeScale::query()
            ->where('min_percentage', '<=', $percentage)
            ->where('max_percentage', '>=', $percentage)
            ->orderByDesc('min_percentage')
            ->orderByDesc('max_percentage')
            ->orderBy('id')
            ->first();
    }
}
