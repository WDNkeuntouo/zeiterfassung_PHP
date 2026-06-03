<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Arbeitszeit extends Model
{
    use HasFactory;
    protected $fillable = [
        'datum',
        'beginn',
        'ort',
        'ende',
        'pause',
        'taetigkeit',
        'notiz',
        'arbeitStunden',
    ];

    public function Monat(): HasMany
    {
        return $this->hasMany(Monat::class);
    }
}
