<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'start_time',
        'location',
        'end_time',
        'break_minutes',
        'activity',
        'note',
        'work_hours',
        'month_id',
        'year_id'
    ];

    public function month(): BelongsTo
    {
        return $this->belongsTo(Month::class);
    }

    public function year(): BelongsTo
    {
        return $this->belongsTo(Year::class);
    }
}
