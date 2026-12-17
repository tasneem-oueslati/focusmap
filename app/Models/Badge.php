<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'description', 'icone', 'condition'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_badges');
    }
}
?>