<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VeterinarioController extends Controller
{
    /**
     * Mostrar dashboard para veterinario.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Puedes agregar datos específicos para veterinario, si los necesitas
        // Ejemplo:
        // $misAnimales = Animal::where('veterinario_id', auth()->id())->count();

        return view('dashboard.veterinario', [
            // 'misAnimales' => $misAnimales
        ]);
    }
}
