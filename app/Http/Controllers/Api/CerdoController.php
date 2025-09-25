<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cerdo;

class CerdoController extends Controller
{
    public function index()
    {
        return response()->json(Cerdo::all(), 200);
    }

    public function store(Request $request)
    {
        $cerdo = Cerdo::create($request->all());
        return response()->json($cerdo, 201);
    }

    public function show($id)
    {
        $cerdo = Cerdo::find($id);
        return $cerdo
            ? response()->json($cerdo, 200)
            : response()->json(['error' => 'No encontrado'], 404);
    }

    public function update(Request $request, $id)
    {
        $cerdo = Cerdo::find($id);
        if (!$cerdo) {
            return response()->json(['error' => 'No encontrado'], 404);
        }
        $cerdo->update($request->all());
        return response()->json($cerdo, 200);
    }

    public function destroy($id)
    {
        $cerdo = Cerdo::find($id);
        if (!$cerdo) {
            return response()->json(['error' => 'No encontrado'], 404);
        }
        $cerdo->delete();
        return response()->json(null, 204);
    }
}
