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
        Schema::create('resultados_examen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_aprendiz');
            $table->foreign('id_aprendiz')->references('id')->on('aprendices');
            $table->date('fecha_presentacion');
            $table->float('puntaje');
            $table->integer('nivel_resultado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resultados_examen');
    }
};
