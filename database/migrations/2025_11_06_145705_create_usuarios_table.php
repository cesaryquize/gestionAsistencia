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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('Nombre', 100);
            $table->string('apellido', 100);
            $table->string('Ci', 20)->unique();
            $table->string('Correo', 100)->unique()->nullable();
            $table->foreignId('id_cargo')->constrained(
                table: 'cargos', column: 'id_Cargo'
            );
            $table->foreignId('id_area')->constrained(
                table: 'areas', column: 'id_area'
            );
            $table->foreignId('id_horario')->constrained(
                table: 'horario_de_trabajos', column: 'id_Horario'
            );
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
