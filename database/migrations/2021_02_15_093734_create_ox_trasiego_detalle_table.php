<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxTrasiegoDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_trasiego_detalle', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_trasiego');
            $table->unsignedBigInteger('id_contenedor');
            $table->float('anterior_litros');
            $table->float('actual_litros');
            $table->float('cantidad_litros');
            $table->foreign('id_trasiego')->references('id')->on('ox_trasiego');
            $table->foreign('id_contenedor')->references('id')->on('ox_contenedor');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_trasiego_detalle');
    }
}
