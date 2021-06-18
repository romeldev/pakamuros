<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmClaseBienTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_clases_bien', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('alcance');
            $table->unsignedBigInteger('id_grupo_bien');
            $table->boolean('estado')->default(true);
            $table->dateTime('fecha_alta');
            $table->dateTime('fecha_act');
            $table->dateTime('fecha_baja');

            $table->foreign('id_grupo_bien')->references('id')->on('alm_grupos_bien');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_clases_bien');
    }
}
