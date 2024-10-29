<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexProcedimientoAdministracionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexProcedimientoAdministracion', function (Blueprint $table) {
            $table->id('IdProcedimientoAdministracion');
            $table->foreignId('IdSeguimiento')->references('IdSeguimiento')->on('EnfKardexSeguimientos');
            $table->unsignedBigInteger('IdProcedimiento');
            $table->foreignId('IdTurno')->references('Id')->on('enfTurnos');
            $table->foreignId('IdEstado')->references('IdEstado')->on('EnfKardexEstadosEjecucion');
            $table->dateTime('FechaHoraAdministracion')->useCurrent();
            $table->dateTime('FechaHoraRegistro')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexProcedimientoAdministracion');
    }
}
