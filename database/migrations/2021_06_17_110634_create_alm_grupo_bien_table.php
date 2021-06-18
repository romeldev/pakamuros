<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmGrupoBienTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_grupos_bien', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('alcance');
            $table->boolean('estado')->default(true);
            $table->dateTime('fecha_alta');
            $table->dateTime('fecha_act');
            $table->dateTime('fecha_baja');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_grupos_bien');
    }
}
