<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmBienesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_bienes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedBigInteger('id_familia');
            $table->unsignedBigInteger('id_uni_medida');
            $table->unsignedBigInteger('id_marca');
            $table->boolean('estado')->default(true);
            $table->dateTime('fecha_alta');
            $table->dateTime('fecha_act');
            $table->dateTime('fecha_baja');

            $table->foreign('id_familia')->references('id')->on('alm_familias_bien');
            $table->foreign('id_marca')->references('id')->on('alm_marcas');
            $table->foreign('id_uni_medida')->references('id')->on('alm_unidades_medida');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_bienes');
    }
}
