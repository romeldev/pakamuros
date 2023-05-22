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
            $table->decimal('anterior_litros', 10, 2);
            $table->decimal('actual_litros', 10, 2);
            $table->decimal('cantidad_litros', 10, 2);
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
