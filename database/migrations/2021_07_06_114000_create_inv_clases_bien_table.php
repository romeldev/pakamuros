<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvClasesBienTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_clases_bien', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_grupo');
            $table->string('nombre');
            $table->string('alcance');
            $table->dateTime('fecha_alta', 0)->useCurrent();
            $table->dateTime('fecha_act', 0)->useCurrent();
            $table->dateTime('fecha_baja', 0)->useCurrent();

            $table->foreign('id_grupo')->references('id')->on('inv_grupos_bien');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_clases_bien');
    }
}
