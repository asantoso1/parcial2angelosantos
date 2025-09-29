<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            
            // Relación con la tabla 'usuarios_umg' (asumiendo que es el nombre de la tabla de usuarios)
            // Usamos 'usuarios_umg' en lugar de 'usuarios' para coincidir con tu configuración
            $table->foreignId('usuario_id')
                  ->constrained('usuarios_umg')
                  ->cascadeOnDelete(); 

            $table->string('titulo', 150);
            $table->text('descripcion')->nullable();
            
            // Estado con valores predefinidos y valor por defecto
            $table->enum('estado', ['pendiente', 'en progreso', 'completada'])->default('pendiente');
            
            $table->date('fecha_vencimiento')->nullable();
            
            $table->timestamps(); // Crea created_at y updated_at
            
            $table->index('usuario_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};