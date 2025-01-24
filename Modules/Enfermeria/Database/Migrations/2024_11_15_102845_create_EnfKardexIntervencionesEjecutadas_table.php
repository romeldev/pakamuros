<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexIntervencionesEjecutadasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexIntervencionesEjecutadas', function (Blueprint $table) {
            $table->id('IdIntervencionEjecutada');
            $table->foreignId('IdSeguimiento')->references('IdSeguimiento')->on('EnfKardexSeguimientos');
            $table->unsignedBigInteger('IdTipoFinanciamiento');
            $table->unsignedBigInteger('IdFrecuencia')->nullable();
            $table->string('FrecuenciaPersonalizada')->nullable();
            $table->foreignId('IdTipo')->references('IdTipoIntervencion')->on('EnfKardexTiposIntervenciones');
            $table->unsignedBigInteger('IdProducto')->nullable();
            $table->foreignId('IdTurno')->references('Id')->on('enfTurnos');
            $table->foreignId('IdEstado')->references('IdEstado')->on('EnfKardexEstadosEjecucion');
            $table->unsignedBigInteger('IdEmpleado');
            $table->longText('Valor')->nullable();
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
        Schema::dropIfExists('EnfKardexIntervencionesEjecutadas');
    }
}
