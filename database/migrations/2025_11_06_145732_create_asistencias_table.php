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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id('id_asistencia'); // Define 'id_asistencia' como la PK
            $table->dateTime('Hora_ingreso')->nullable();
            $table->dateTime('Hora_salida')->nullable();
            $table->date('Fecha');
            $table->foreignId('id_usuario')->constrained(
                table: 'usuarios', column: 'id_usuario'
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
        Schema::dropIfExists('asistencias');
    }
};
