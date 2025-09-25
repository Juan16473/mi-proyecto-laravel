<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{
    public function cerdo()
{
    return $this->belongsTo(Cerdo::class);
}

public function veterinario()
{
    return $this->belongsTo(Veterinario::class);
}

}
