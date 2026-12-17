<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Objectif extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titre',
        'description',
        'categorie',
        'date_limite',
        'progression',
        'latitude',
        'longitude',
        'is_public',
    ];

    protected $casts = [
        'date_limite' => 'datetime',
        'is_public' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function etapes()
    {
        return $this->hasMany(Etape::class)->orderBy('ordre');
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'objectif_utilisateurs')
            ->withPivot('role')
            ->withTimestamps();
    }

    // Recalcule le pourcentage d'étapes terminées (0 s'il n'y a aucune étape)
    public function updateProgression()
    {
        $total = $this->etapes()->count();
        $done = $this->etapes()->where('complete', true)->count();

        $this->progression = $total > 0 ? (int) round($done / $total * 100) : 0;
        $this->save();
    }
}
