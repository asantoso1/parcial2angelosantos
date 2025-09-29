<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TareaController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rutas sin protección (no requieren token)
Route::post('/login', [AuthController::class, 'login']);

// 2. GRUPO DE RUTAS PROTEGIDAS (REQUIERE TOKEN VÁLIDO)
Route::middleware('auth:sanctum')->group(function () {
    
    // Rutas protegidas de autenticación
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // Rutas protegidas de GESTIÓN DE USUARIOS
    Route::prefix('usuarios')->group(function () {
        // GET /api/usuarios (Listar todos los usuarios)
        Route::get('/listUsers', [UsuarioController::class, 'index']); 
        // POST /api/usuarios/addUser (Crear usuario)
        Route::post('/addUser', [UsuarioController::class, 'store']);
        // GET, PUT, DELETE con ID
        Route::get('/getUser/{id}', [UsuarioController::class, 'show']);
        Route::put('/updateUser/{id}', [UsuarioController::class, 'update']);
        Route::delete('/deleteUser/{id}', [UsuarioController::class, 'destroy']);
    });
    
    // 3. NUEVAS RUTAS PROTEGIDAS PARA TAREAS (Punto 4 del proyecto)
    Route::prefix('tareas')->group(function () {
        // GET /api/tareas (Listar tareas con el nombre del usuario asignado)
        Route::get('/', [TareaController::class, 'index']); 
        // POST /api/tareas (Crear nueva tarea y asignarla a un usuario)
        Route::post('/', [TareaController::class, 'store']); 
    });

});
