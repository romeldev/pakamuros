<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxTrasiegoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_trasiego', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_contenedor');
            $table->foreign('id_contenedor')->references('id')->on('ox_contenedor');
            $table->date('fecha');
            $table->time('hora');
            $table->float('cantidad_m3');
            $table->float('cantidad_litros');
            $table->unsignedInteger('estado');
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
        Schema::dropIfExists('ox_trasiego');
    }
}
