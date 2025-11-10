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
        Schema::create('horario_de_trabajos', function (Blueprint $table) {
            $table->id('id_Horario');
            $table->time('Hora_de_inicio')->nullable();
            $table->time('Hora_de_salida')->nullable();
            $table->string('Duracion', 50)->nullable();
            $table->string('Descripcion', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horario_de_trabajos');
    }
};
