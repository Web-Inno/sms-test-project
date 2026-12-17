<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamResult extends Model
{
    protected $fillable = [
        'examination_id',
        'student_id',
        'obtained_marks',
        'grade',
        'result_status',
        'remarks',
        'entered_by',
        'verified_by',
    ];

    protected function casts(): array
    {
        return ['obtained_marks' => 'float'];
    }

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
