<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexRegistrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexRegistros', function (Blueprint $table) {
            $table->id('IdRegistro');
            $table->unsignedBigInteger('IdKardex');
            $table->foreignId('IdTurno')->references('id')->on('EnfTurnos');
            $table->longText('Dieta')->nullable();
            //
            $table->dateTime('FechaRegistro')->useCurrent();
            $table->dateTime('FechaApertura');
            $table->dateTime('FechaCierre')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexRegistros');
    }
}
