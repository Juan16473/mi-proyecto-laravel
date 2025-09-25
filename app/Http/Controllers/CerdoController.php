<?php

namespace App\Http\Controllers;

use App\Models\Cerdo;
use Illuminate\Http\Request;

class CerdoController extends Controller
{
    public function index()
    {
        return Cerdo::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'raza' => 'required|string|max:255',
            'peso' => 'nullable|numeric',
            'fecha_nacimiento' => 'nullable|date',
            'estado_salud' => 'nullable|string',
        ]);

        $cerdo = Cerdo::create($validated);

        return response()->json($cerdo, 201);
    }

    public function show(Cerdo $cerdo)
    {
        return $cerdo;
    }

    public function update(Request $request, Cerdo $cerdo)
    {
        $cerdo->update($request->all());
        return response()->json($cerdo);
    }

    public function destroy(Cerdo $cerdo)
    {
        $cerdo->delete();
        return response()->json(null, 204);
    }
}
