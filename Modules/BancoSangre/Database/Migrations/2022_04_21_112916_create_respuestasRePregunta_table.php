<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRespuestasRePreguntaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_respuestasRePregunta', function (Blueprint $table) {
            $table->id();
            $table->string('respuesta',200);
            $table->string('codigo',20);
            $table->bigInteger('id_preguntasVF');
            $table->bigInteger('id_respuestaEncVF');

            $table->timestamps();

            $table->foreign('id_preguntasVF')->references('id')->on('bs_preguntasVF') ;
            $table->foreign('id_respuestaEncVF')->references('id')->on('bs_respuestaEncVF') ;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_respuestasRePregunta');
    }
}
