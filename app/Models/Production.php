<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    // Permitir asignación masiva para estos campos
    protected $fillable = [
        'name', 
        'classification', 
        'release_date', 
        'review', 
        'season'
    ];

    public function characters()
    {
        return $this->belongsToMany(Character::class);
    }
}