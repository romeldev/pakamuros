<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexInterconsultasEjecutadasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexInterconsultasEjecutadas', function (Blueprint $table) {
            $table->id('IdInterconsultaEjecutada');
            $table->foreignId('IdSeguimiento')->references('IdSeguimiento')->on('EnfKardexSeguimientos');
            $table->unsignedBigInteger('IdInterconsulta')->nullable();
            $table->foreignId('IdTurno')->references('Id')->on('enfTurnos');
            $table->foreignId('IdEstado')->references('IdEstado')->on('EnfKardexEstadosEjecucion');
            $table->dateTime('FechaHoraEjecucion')->useCurrent();
            $table->dateTime('FechaHoraRegistro')->useCurrent();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexInterconsultasEjecutadas');
    }
}
