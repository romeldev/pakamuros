<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexSolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexSoluciones', function (Blueprint $table) {
            $table->id('IdSolucion');
            $table->foreignId('IdSeguimiento')->references('IdSeguimiento')->on('EnfKardexSeguimientos');
            $table->string('Solucion');
            $table->unsignedBigInteger('IdViaAdministracion');
            $table->string('DosisUnitaria')->nullable();
            $table->string('UnidadMedida')->nullable();
            $table->unsignedBigInteger('IdFrecuencia');
            $table->string('FrecuenciaPersonalizada')->nullable();
            $table->string('DuracionTratamiento')->nullable();
            $table->dateTime('FechaRegistro')->useCurrent();
            $table->unsignedBigInteger('IdEmpleado');
            $table->text('Observaciones')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexSoluciones');
    }
}
