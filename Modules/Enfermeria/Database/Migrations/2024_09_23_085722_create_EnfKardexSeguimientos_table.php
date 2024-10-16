<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexSeguimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexSeguimientos', function (Blueprint $table) {
            $table->id('IdSeguimiento');
            $table->foreignId('IdKardex')->references('IdKardex')->on('EnfKardex');
            $table->unsignedBigInteger('IdEmpleado');
            // $table->foreignId('IdTurno')->references('id')->on('EnfTurnos');
            $table->longText('Dieta')->nullable();
            $table->dateTime('FechaApertura');
            $table->dateTime('FechaCierre')->nullable();
            $table->dateTime('FechaRegistro')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexSeguimientos');
    }
}
