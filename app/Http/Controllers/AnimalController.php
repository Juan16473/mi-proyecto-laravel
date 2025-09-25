<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animal;
use Spatie\SimpleExcel\SimpleExcelWriter;

class AnimalController extends Controller
{
    /**
     * Mostrar listado de animales (web).
     */
    public function index(Request $request)
    {
        // Puedes usar paginación
        $animales = Animal::orderBy('id', 'desc')->paginate(10);

        return view('animales.index', compact('animales'));
    }

    /**
     * Mostrar formulario para crear un animal.
     */
    public function create()
    {
        return view('animales.create');
    }

    /**
     * Almacenar nuevo animal.
     */
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:animales,codigo|max:50',
            'raza' => 'required|string|max:100',
            'sexo' => 'required|in:macho,hembra',
            'peso' => 'nullable|numeric|min:0',
            'fecha_nacimiento' => 'nullable|date',
            'estado' => 'required|in:activo,inactivo',
        ]);

        Animal::create($request->only([
            'codigo',
            'raza',
            'sexo',
            'peso',
            'fecha_nacimiento',
            'estado',
        ]));

        return redirect()
            ->route('animales.index')
            ->with('success', 'Animal registrado correctamente ✅');
    }

    /**
     * Mostrar un animal específico (web).
     */
    public function show($id)
    {
        $animal = Animal::findOrFail($id);
        return view('animales.show', compact('animal'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit($id)
    {
        $animal = Animal::findOrFail($id);
        return view('animales.edit', compact('animal'));
    }

    /**
     * Actualizar animal existente.
     */
    public function update(Request $request, $id)
    {
        $animal = Animal::findOrFail($id);

        $request->validate([
            'codigo' => 'required|max:50|unique:animales,codigo,' . $animal->id,
            'raza' => 'required|string|max:100',
            'sexo' => 'required|in:macho,hembra',
            'peso' => 'nullable|numeric|min:0',
            'fecha_nacimiento' => 'nullable|date',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $animal->update($request->only([
            'codigo',
            'raza',
            'sexo',
            'peso',
            'fecha_nacimiento',
            'estado',
        ]));

        return redirect()
            ->route('animales.index')
            ->with('success', 'Animal actualizado correctamente ✅');
    }

    /**
     * Eliminar un animal.
     */
    public function destroy($id)
    {
        $animal = Animal::findOrFail($id);
        $animal->delete();

        return redirect()
            ->route('animales.index')
            ->with('success', 'Animal eliminado correctamente ✅');
    }

    /**
     * Exportar animales a Excel.
     */
    public function exportarExcel()
    {
        $animales = Animal::all();

        return SimpleExcelWriter::streamDownload('animales.xlsx')
            ->addHeader([
                'ID', 'Código', 'Raza', 'Sexo', 'Peso (kg)', 'Fecha Nacimiento', 'Estado'
            ])
            ->addRows(
                $animales->map(function ($animal) {
                    return [
                        $animal->id,
                        $animal->codigo,
                        $animal->raza,
                        $animal->sexo,
                        $animal->peso,
                        optional($animal->fecha_nacimiento)->format('Y-m-d'),
                        $animal->estado,
                    ];
                })
            );
    }
}
