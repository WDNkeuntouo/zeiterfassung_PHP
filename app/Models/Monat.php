<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Monat extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function arbeitszeiten(): HasMany  // ← HasMany, pas BelongsTo
    {
        return $this->hasMany(Arbeitszeit::class);
    }

    public function jahren(): BelongsToMany
    {
        return $this->belongsToMany(Jahr::class, 'jahr_monat')->withPivot('monat_stunden');
    }
}
