<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRespuestaEncVFsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_respuestas_enc_vf', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('respuestavf_id');
            $table->bigInteger('preguntavf_id');
            $table->bigInteger('especialista_entrev_id');
            $table->bigInteger('id_solicitudes');
            $table->bigInteger('especialista_validador_id');

            $table->timestamps();

            $table->foreign('respuestavf_id')->references('id')->on('bs_respuestas_vf') ;
            $table->foreign('preguntavf_id')->references('id')->on('bs_preguntas_vf') ;
            $table->foreign('especialista_entrev_id')->references('id')->on('bs_especialistas') ;
            $table->foreign('id_solicitudes')->references('id')->on('bs_solicitudes') ;
            $table->foreign('especialista_validador_id')->references('id')->on('bs_especialistas') ;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_respuestas_enc_vf');
    }
}
