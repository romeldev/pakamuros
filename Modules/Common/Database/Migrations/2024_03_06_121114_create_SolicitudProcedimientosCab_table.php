<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSolicitudProcedimientosCabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('SolicitudProcedimientosCab', function (Blueprint $table) {
            $table->bigIncrements('IdCab');
            $table->dateTime('Fecha');
            $table->date('FechaCaducidad');
            $table->foreignId('IdEstado')->references('IdEstado')->on('SolicitudProcedimientoCabEstados');
            $table->foreignId('IdEvolucion')->nullable()->references('IdEvolucion')->on('SolicitudProcedimientoCabEvolucion');
            $table->text('Indicaciones');
            $table->unsignedBigInteger('IdCuenta');
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedBigInteger('IdUsuario');
            $table->dateTime('FechaRegistro');
            $table->dateTime('FechaModificacion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('SolicitudProcedimientosCab');
    }
}
