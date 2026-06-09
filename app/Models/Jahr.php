<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Jahr extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'jahr_stunden',
    ];

    public function monats(): BelongsToMany
    {
        return $this->belongsToMany(Monat::class, 'jahr_monat')->withPivot('monat_stunden');
    }
}
