<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UserController extends Controller
{
    /**
     * Listar todos los usuarios que no han sido eliminados.
     */
    public function index()
    {
        $users = User::all();
        return response()->json($users, Response::HTTP_OK);
    }

    /**
     * Obtener un usuario específico por ID.
     */
    public function show($id)
    {
        $user = User::find($id);
        if (! $user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }
        return response()->json($user, Response::HTTP_OK);
    }

    /**
     * Crear un nuevo usuario.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);

        return response()->json($user, Response::HTTP_CREATED);
    }

    /**
     * Actualizar un usuario existente.
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (! $user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'name'     => 'sometimes|required|string|max:255',
            'email'    => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|nullable|string|min:8|confirmed',
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json($user, Response::HTTP_OK);
    }

    /**
     * Eliminar un usuario (soft delete).
     */
    public function destroy($id)
    {
        $user = User::find($id);
        if (! $user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $user->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Restaurar usuario eliminado.
     */
    public function restore($id)
    {
        $user = User::withTrashed()->find($id);
        if (! $user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        if (! $user->trashed()) {
            return response()->json([
                'message' => 'Usuario no está eliminado'
            ], Response::HTTP_BAD_REQUEST);
        }

        $user->restore();

        return response()->json($user, Response::HTTP_OK);
    }

    /**
     * Eliminación permanente (opcional).
     */
    public function forceDelete($id)
    {
        $user = User::withTrashed()->find($id);
        if (! $user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $user->forceDelete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
