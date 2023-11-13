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
