<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Raza extends Model
{
  public function cerdos()
{
    return $this->hasMany(Cerdo::class);
}

}
