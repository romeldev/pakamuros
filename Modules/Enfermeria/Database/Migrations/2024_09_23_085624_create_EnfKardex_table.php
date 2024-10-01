<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardex', function (Blueprint $table) {
            $table->id('IdKardex');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdEmpleado');
            $table->unsignedBigInteger('IdServicio');
            $table->integer('Secuencia');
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
        Schema::dropIfExists('EnfKardex');
    }
}
