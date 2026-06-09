<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'arbeit_stunden',
        'monat_id',
        'jahr_id'
    ];

    public function monat(): BelongsTo  // ← BelongsTo, car il a monat_id
    {
        return $this->belongsTo(Monat::class);
    }
    public function jahr(): BelongsTo
    {
        return $this->belongsTo(Jahr::class);
    }
}
