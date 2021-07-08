<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvFamiliasBienTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_familias_bien', function (Blueprint $table) {
            $table->string('id_grupo', 2);
            $table->string('id_clase', 2);
            $table->string('nombre');
            $table->string('alcance');
            $table->dateTime('fecha_alta', 0)->useCurrent();
            $table->dateTime('fecha_act', 0)->useCurrent();
            $table->dateTime('fecha_baja', 0)->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_familias_bien');
    }
}
