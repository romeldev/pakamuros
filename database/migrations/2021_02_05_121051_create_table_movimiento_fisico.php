<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableMovimientoFisico extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_movimiento_fisico', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_contenedor');
            $table->string('motivo');
            $table->unsignedBigInteger('id_servicio_origen');
            $table->unsignedBigInteger('id_servicio_destino');
            $table->string('servicio_origen');
            $table->string('destino_origen');
            $table->unsignedBigInteger('id_movimiento');

            $table->foreign('id_contenedor')->references('id')->on('ox_contenedor');
            $table->foreign('id_movimiento')->references('id')->on('ox_movimiento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_movimiento_fisico');
    }
}
