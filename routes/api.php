<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Ruta de prueba
Route::get('/ping', function () {
    return response()->json([
        'message' => 'API funcionando correctamente 🚀',
    ]);
});

// Login ejemplo
Route::post('/login', function (Request $request) {
    $email = $request->input('email');
    $password = $request->input('password');

    return response()->json([
        'status' => 'ok',
        'email' => $email,
        'password' => $password,
    ]);
});

// Rutas CRUD para “users”
Route::prefix('users')->group(function () {
    // Obtener todos los usuarios
    Route::get('/', [UserController::class, 'index']);

    // Obtener un usuario por id
    Route::get('/{id}', [UserController::class, 'show']);

    // Crear usuario
    Route::post('/', [UserController::class, 'store']);

    // Actualizar usuario (PUT y PATCH)
    Route::match(['put', 'patch'], '/{id}', [UserController::class, 'update']);

    // Eliminar usuario
    Route::delete('/{id}', [UserController::class, 'destroy']);
});
