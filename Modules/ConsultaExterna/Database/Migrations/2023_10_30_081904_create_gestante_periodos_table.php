<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGestantePeriodosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gestante_periodos', function (Blueprint $table) {
            $table->id('IdPeriodo');
            $table->datetime('FechaApertura');
            $table->datetime('FechaCierre')->nullable();
            $table->foreignId('IdAtencionApertura');
            $table->foreignId('IdAtencionCierre')->nullable();
            $table->foreignId('IdPaciente')->nullable();

            // entrevista
            $table->datetime('Fur')->nullable();
            $table->datetime('FechaEcografia')->nullable();
            $table->string('CalculoEg')->nullable();
            $table->integer('EgSem')->nullable();
            $table->integer('EgDia')->nullable();
            $table->string('CalculoFpp')->nullable();
            $table->datetime('Fpp')->nullable();
            $table->boolean('EsEmbarazoGemelar')->default(false);
            $table->integer('EmbarazoGemelarCant')->nullable();
            $table->string('PesoPreGestacional')->nullable();
            $table->integer('NroPartos')->nullable();
            $table->integer('NroPartosPretermino')->nullable();
            $table->integer('NroAbortos')->nullable();
            $table->integer('NroHijosVivos')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gestante_periodos');
    }
}
