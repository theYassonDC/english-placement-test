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
        Schema::create('preguntas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_competencia');
            $table->unsignedBigInteger('id_opcion_respuesta_correcta');
            $table->text('enunciado');
            $table->foreign('id_competencia')->references('id')->on('competencia');
            $table->foreign('id_opcion_respuesta_correcta')->references('id')->on('opciones_respuestas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preguntas');
    }
};
