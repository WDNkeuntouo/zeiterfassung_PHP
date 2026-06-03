<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Monat extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'MonatStunde',
    ];

    public function arbeitszeiten(): BelongsTo
    {
        return $this->belongsTo(Arbeitszeit::class);
    }

    public function jahren(): BelongsToMany
    {
        return $this->belongsToMany(Jahr::class);
    }
}
