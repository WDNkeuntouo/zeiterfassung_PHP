<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Jahr extends Model
{
    protected $fillable = [
        'name',
        'jahreStunden',
    ];

    public function Monaten(): BelongsToMany
    {
        return $this->belongsToMany(Monat::class);
    }
}
