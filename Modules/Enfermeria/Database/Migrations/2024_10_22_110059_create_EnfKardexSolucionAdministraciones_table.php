<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexSolucionAdministracionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexSolucionAdministraciones', function (Blueprint $table) {
            $table->id('IdSolucionAdministracion');
            $table->foreignId('IdSeguimiento')->references('IdSeguimiento')->on('EnfKardexSeguimientos');
            $table->foreignId('IdSolucion')->references('IdSolucion')->on('EnfKardexSoluciones');
            $table->foreignId('IdTurno')->references('Id')->on('enfTurnos');
            $table->foreignId('IdEstado')->references('IdEstado')->on('EnfKardexEstadosEjecucion');
            $table->dateTime('FechaHoraEjecucion')->useCurrent();
            $table->dateTime('FechaHoraInicio')->nullable();
            $table->dateTime('FechaHoraFin')->nullable();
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
        Schema::dropIfExists('EnfKardexSolucionAdministraciones');
    }
}
