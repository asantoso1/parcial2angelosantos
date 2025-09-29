<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tarea;
use Illuminate\Database\QueryException;

class TareaController extends Controller
{
    /**
     * Endpoint para listar tareas, incluyendo el nombre del usuario asignado (Punto 4).
     */
    public function index()
    {
        try {
            // Usamos ->with('usuario') para cargar la relación y obtener el nombre del usuario
            $tareas = Tarea::with('usuario:id,nombre')->get();

            // Transformamos el resultado para incluir el nombre del usuario directamente
            $data = $tareas->map(function ($tarea) {
                return [
                    'id' => $tarea->id,
                    'titulo' => $tarea->titulo,
                    'descripcion' => $tarea->descripcion,
                    'estado' => $tarea->estado,
                    'fecha_vencimiento' => $tarea->fecha_vencimiento,
                    'usuario_asignado' => $tarea->usuario->nombre ?? 'N/A',
                    'created_at' => $tarea->created_at->format('Y-m-d H:i:s'),
                ];
            });

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener la lista de tareas', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Endpoint para crear una nueva tarea (Punto 4).
     */
    public function store(Request $request)
    {
        try {
            // Validación de los campos
            $validated = $request->validate([
                'usuario_id' => 'required|exists:usuarios_umg,id', // Verifica que el usuario exista
                'titulo' => 'required|string|max:150',
                'descripcion' => 'nullable|string',
                'estado' => 'nullable|in:pendiente,en progreso,completada',
                'fecha_vencimiento' => 'nullable|date',
            ]);

            // Crear la tarea en la base de datos
            $tarea = Tarea::create($validated);

            return response()->json([
                'message' => 'Tarea creada y asignada exitosamente.',
                'tarea' => $tarea
            ], 201); // 201 Created
            
        } catch (QueryException $e) {
             return response()->json(['message' => 'Error de base de datos al crear la tarea.', 'error' => $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error de validación o servidor.', 'error' => $e->getMessage()], 422);
        }
    }
}