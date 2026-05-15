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
        Schema::create('respuestas_examen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_resultado');
            $table->unsignedBigInteger('id_pregunta');
            $table->unsignedBigInteger('id_aprendiz');
            $table->unsignedBigInteger('id_opcion_respuesta');
            $table->foreign('id_resultado')->references('id')->on('resultados_examen');
            $table->foreign('id_pregunta')->references('id')->on('preguntas');
            $table->foreign('id_aprendiz')->references('id')->on('aprendices');
            $table->foreign('id_opcion_respuesta')->references('id')->on('opciones_respuestas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestas_examen');
    }
};
