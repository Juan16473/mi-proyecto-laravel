<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal; // si necesitas datos de animales u otros modelos

class DashboardController extends Controller
{
    /**
     * Dashboard principal (Home)
     * Muestra vista según rol del usuario autenticado
     */
    public function index()
    {
        $user = auth()->user();

        // Obtener algunas estadísticas si son necesarias
        // Por ejemplo, número total de animales, si el usuario puede verlos
        $totalAnimales = null;
        if (in_array($user->role, ['admin', 'empleado'])) {
            $totalAnimales = Animal::count();
        }

        return view('dashboard.home', [
            'user' => $user,
            'totalAnimales' => $totalAnimales,
        ]);
    }

    /**
     * Dashboard exclusivo de administrador
     */
    public function admin()
    {
        $user = auth()->user();

        // Si quieres estadísticas especiales para admin
        $animalesActivos = Animal::where('estado', 'activo')->count();
        $animalesInactivos = Animal::where('estado', 'inactivo')->count();

        return view('dashboard.admin', [
            'user' => $user,
            ' activos' => $animalesActivos,
            'inactivos' => $animalesInactivos,
        ]);
    }
}
