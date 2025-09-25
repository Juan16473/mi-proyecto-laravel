<?php

namespace App\Http\Controllers;

use App\Models\Tratamiento;
use Illuminate\Http\Request;

class TratamientoController extends Controller
{
    public function index()
    {
        return Tratamiento::with(['cerdo', 'veterinario'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cerdo_id' => 'required|exists:cerdos,id',
            'veterinario_id' => 'required|exists:veterinarios,id',
            'descripcion' => 'required|string|min:10',
            'fecha' => 'required|date|before_or_equal:today',
            'resultado' => 'nullable|string|max:255',
        ]);

        $tratamiento = Tratamiento::create($validated);

        return response()->json($tratamiento, 201);
    }

    public function show(Tratamiento $tratamiento)
    {
        return $tratamiento->load(['cerdo', 'veterinario']);
    }

    public function update(Request $request, Tratamiento $tratamiento)
    {
        $tratamiento->update($request->all());
        return response()->json($tratamiento);
    }

    public function destroy(Tratamiento $tratamiento)
    {
        $tratamiento->delete();
        return response()->json(null, 204);
    }
    public function porCerdo($cerdoId)
{
    $tratamientos = Tratamiento::with('veterinario')
        ->where('cerdo_id', $cerdoId)
        ->orderBy('fecha', 'desc')
        ->get();

    return response()->json($tratamientos);
}

}
