<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRespuestaRePreguntasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('respuesta_re_preguntas', function (Blueprint $table) {
            $table->id();
            $table->string('respuesta',200);
            $table->string('codigo',20)->nullable();
            $table->bigInteger('pregunta_vf_id');
            $table->bigInteger('respuestas_enc_vf_id');

            $table->timestamps();

            $table->foreign('pregunta_vf_id')->references('id')->on('bs_preguntas_vf') ;
            $table->foreign('respuestas_enc_vf_id')->references('id')->on('bs_respuestas_enc_vf') ;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('respuesta_re_preguntas');
    }
}
