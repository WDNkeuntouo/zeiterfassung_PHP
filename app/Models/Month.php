<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Month extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function workEntries(): HasMany
    {
        return $this->hasMany(WorkEntry::class);
    }

    public function years(): BelongsToMany
    {
        return $this->belongsToMany(Year::class, 'year_month')->withPivot('month_hours');
    }
}
