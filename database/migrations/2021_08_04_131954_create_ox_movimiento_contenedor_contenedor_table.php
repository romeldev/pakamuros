<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxMovimientoContenedorContenedorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_movimiento_contenedor_contenedor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('movimiento_contenedor_id');
            $table->unsignedBigInteger('contenedor_id');
            $table->boolean('recepcionado')->default(false);
            $table->dateTime('fecha_recepcion', 0)->useCurrent();
            $table->foreign('movimiento_contenedor_id')->references('id')->on('ox_movimientos_contenedor');
            $table->foreign('contenedor_id')->references('id')->on('ox_contenedor');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_movimiento_contenedor_contenedor');
    }
}
