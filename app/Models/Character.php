<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    // Permitir asignación masiva
    protected $fillable = ['name', 'image', 'description'];

    public function productions()
    {
        return $this->belongsToMany(Production::class);
    }
}