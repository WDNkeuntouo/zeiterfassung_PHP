<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Year extends Model
{

    use HasFactory;

    protected $fillable = [
        'name',
        'year_hours',
    ];

    /**
     * The months that belong to this year.
     */
    public function months(): BelongsToMany
    {
        return $this->belongsToMany(Month::class, 'year_month')->withPivot('month_hours');
    }
}
