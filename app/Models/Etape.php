<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etape extends Model
{
    use HasFactory;

    protected $fillable = [
        'objectif_id',
        'titre',
        'description',
        'complete',
        'date_limite',
        'ordre',
    ];

    protected $casts = [
        'complete' => 'boolean',
        'date_limite' => 'datetime',
    ];

    public function objectif()
    {
        return $this->belongsTo(Objectif::class);
    }
}