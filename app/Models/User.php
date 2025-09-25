<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',  // agregar “rol” si lo usas
    ];

    // Si quieres que estos campos también aparezcan en JSON
    protected $visible = [
        'id',
        'name',
        'email',
        'email_verified_at',
        'created_at',
        'updated_at',
        'rol',
        'deleted_at',
    ];

    // Oculta lo que no quieras (por ejemplo password)
    protected $hidden = [
        'password',
        'remember_token',  // si lo tienes
    ];
}
