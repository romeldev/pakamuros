<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRespuestaEncVFTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_respuestaEncVF', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_respuestaVF');
            $table->bigInteger('id_preguntasVF');
            $table->bigInteger('id_especialista_entrev');
            $table->bigInteger('id_solicitudes');
            $table->bigInteger('id_especialista_validador');

            $table->timestamps();

            $table->foreign('id_respuestaVF')->references('id')->on('bs_respuestaVF') ;
            $table->foreign('id_preguntasVF')->references('id')->on('bs_preguntasVF') ;
            $table->foreign('id_especialista_entrev')->references('id')->on('bs_especialista') ;
            $table->foreign('id_solicitudes')->references('id')->on('bs_solicitudes') ;
            $table->foreign('id_especialista_validador')->references('id')->on('bs_especialista') ;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_respuestaEncVF');
    }
}
