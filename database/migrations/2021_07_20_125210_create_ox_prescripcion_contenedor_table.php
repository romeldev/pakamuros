<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxPrescripcionContenedorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_prescripcion_contenedor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_ox_contenedor')->nullable();
            $table->unsignedBigInteger('id_ox_prescripcion')->nullable();

            $table->foreign('id_ox_contenedor')->references('id')->on('ox_contenedor');
            $table->foreign('id_ox_prescripcion')->references('id')->on('ox_prescripciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_prescripcion_contenedor');
    }
}
