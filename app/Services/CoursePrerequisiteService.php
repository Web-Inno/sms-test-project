<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Validation\ValidationException;

class CoursePrerequisiteService
{
    /**
     * @param  array<int, int|string>  $prerequisiteIds
     */
    public function sync(Course $course, array $prerequisiteIds): void
    {
        $ids = array_values(array_unique(array_map('intval', $prerequisiteIds)));

        if (in_array($course->id, $ids, true)) {
            throw ValidationException::withMessages([
                'prerequisite_ids' => 'A course cannot be a prerequisite of itself.',
            ]);
        }

        if (Course::query()->whereIn('id', $ids)->count() !== count($ids)) {
            throw ValidationException::withMessages([
                'prerequisite_ids' => 'One or more prerequisite courses do not exist.',
            ]);
        }

        foreach ($ids as $prerequisiteId) {
            if ($this->dependsOn($prerequisiteId, $course->id)) {
                throw ValidationException::withMessages([
                    'prerequisite_ids' => 'This would create a circular prerequisite chain.',
                ]);
            }
        }

        $course->prerequisites()->sync($ids);
    }

    private function dependsOn(int $courseId, int $targetCourseId, array $visited = []): bool
    {
        if ($courseId === $targetCourseId) {
            return true;
        }

        if (in_array($courseId, $visited, true)) {
            return false;
        }

        $visited[] = $courseId;

        $course = Course::query()->with('prerequisites:id')->find($courseId);
        if (! $course) {
            return false;
        }

        foreach ($course->prerequisites as $prerequisite) {
            if ($this->dependsOn((int) $prerequisite->id, $targetCourseId, $visited)) {
                return true;
            }
        }

        return false;
    }
}
