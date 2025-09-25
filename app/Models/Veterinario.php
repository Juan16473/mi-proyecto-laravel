<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veterinario extends Model
{
    public function tratamientos()
{
    return $this->hasMany(Tratamiento::class);
}

}
