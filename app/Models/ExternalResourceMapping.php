<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalResourceMapping extends Model
{
    protected $fillable = [
        'local_type',
        'local_id',
        'provider',
        'external_id',
        'metadata_json',
    ];

    protected function casts(): array
    {
        return ['metadata_json' => 'array'];
    }
}
