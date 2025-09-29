<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    use HasFactory;
    
    // Nombre de la tabla
    protected $table = 'tareas'; 

    // Campos permitidos para asignación masiva (Mass Assignment)
    protected $fillable = [
        'usuario_id',
        'titulo',
        'descripcion',
        'estado',
        'fecha_vencimiento',
    ];

    /**
     * Definir la relación: Una Tarea pertenece a un Usuario.
     * Asumimos que tu modelo de usuario es 'Usuario' y la FK es 'usuario_id'.
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}