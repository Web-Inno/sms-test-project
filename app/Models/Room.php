<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['code', 'name', 'location', 'capacity', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function classSections(): HasMany { return $this->hasMany(ClassSection::class); }
    public function timetableEntries(): HasMany { return $this->hasMany(TimetableEntry::class); }
    public function classSessions(): HasMany { return $this->hasMany(ClassSession::class); }
}
