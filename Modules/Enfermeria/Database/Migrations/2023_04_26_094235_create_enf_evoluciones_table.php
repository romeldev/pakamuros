<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfEvolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_evoluciones', function (Blueprint $table) {
            $table->id('IdEvolucion');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdEmpleado');
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('SecuenciaEstancia');
            $table->datetime('Fecha');
            $table->text('Subjetivo')->nullable();
            $table->text('Objetivo')->nullable();
            $table->text('Evaluacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_evoluciones');
    }
}
