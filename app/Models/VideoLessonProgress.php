<?php

namespace App\Models;

use App\Enums\VideoProgressStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoLessonProgress extends Model
{
    protected $table = 'video_lesson_progress';

    protected $fillable = [
        'video_lesson_id',
        'student_id',
        'status',
        'first_accessed_at',
        'completed_at',
        'checkpoint_score',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => VideoProgressStatus::class,
            'first_accessed_at' => 'datetime',
            'completed_at' => 'datetime',
            'checkpoint_score' => 'float',
        ];
    }

    public function videoLesson(): BelongsTo
    {
        return $this->belongsTo(VideoLesson::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
