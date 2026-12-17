<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeScale extends Model
{
    protected $fillable = [
        'name',
        'min_percentage',
        'max_percentage',
        'grade_letter',
        'gpa_point',
        'is_passing',
    ];

    protected function casts(): array
    {
        return [
            'min_percentage' => 'float',
            'max_percentage' => 'float',
            'gpa_point' => 'float',
            'is_passing' => 'boolean',
        ];
    }
}
