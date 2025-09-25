<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Animal extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * Si el nombre de la tabla no es plural “animals” o
     * difiere del nombre del modelo, descomenta la línea de abajo.
     */
    // protected $table = 'animales';

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'codigo',
        'raza',
        'sexo',
        'peso',
        'fecha_nacimiento',
        'estado',
    ];

    /**
     * Si necesitas que se traten fechas como instancias de Carbon,
     * puedes usar cast o la propiedad $dates (aunque $dates está en desuso en versiones modernas).
     */
    protected $casts = [
        'fecha_nacimiento' => 'date',
        'peso' => 'float',
    ];

    /**
     * Opcional: si quieres que al convertir el modelo a JSON
     * ciertos campos no aparezcan.
     */
    // protected $hidden = [
    //     // ej: 'created_at', 'updated_at'
    // ];

    /**
     * Relación ejemplo si necesitas vincular con otro modelo.
     * Por ejemplo, si cada animal tiene un veterinario:
     */
    // public function veterinario()
    // {
    //     return $this->belongsTo(User::class, 'veterinario_id');
    // }
}
