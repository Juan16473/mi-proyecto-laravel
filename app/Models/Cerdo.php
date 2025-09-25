<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cerdo extends Model
{
    public function tratamientos()
{
    return $this->hasMany(Tratamiento::class);
}
public function raza()
{
    return $this->belongsTo(Raza::class);
}

}
