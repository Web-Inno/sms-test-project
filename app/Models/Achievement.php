<?php

namespace App\Models;

use App\Enums\ContentVisibility;
use App\Models\Concerns\HasVisibility;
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

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
