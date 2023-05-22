<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProduccionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_produccion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lote');
            $table->unsignedBigInteger('id_contenedor');
            $table->date('fecha');
            $table->time('hora');
            $table->string('responsable_planta');
            $table->string('quimico_responsable');
            $table->string('registro_sanitario')->nullable();
            $table->float('cantidad_llenado');
            $table->integer('estado');
            $table->foreign('id_contenedor')->references('id')->on('ox_contenedor');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_produccion');
    }
}
