<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOdontoDienteSeccionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OdontoDienteSeccion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_seccion_id')->constrained('OdontoSeccionesDentales');
            $table->foreignId('diente_id')->constrained('OdontoDientes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('OdontoDienteSeccion');
    }
}
