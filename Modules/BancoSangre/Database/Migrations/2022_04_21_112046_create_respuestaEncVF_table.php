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
            $table->bigInteger('idbs_respuestaVF');
            $table->bigInteger('idbs_preguntasVF');
            $table->bigInteger('idbs_especialista_entrev');
            $table->bigInteger('idbs_solicitudes');
            $table->bigInteger('idbs_especialista_validador');

            $table->timestamps();

            $table->foreign('idbs_respuestaVF')->references('id')->on('bs_respuestaVF') ;
            $table->foreign('idbs_preguntasVF')->references('id')->on('bs_preguntasVF') ; 
            $table->foreign('idbs_especialista_entrev')->references('id')->on('bs_especialista') ; 
            $table->foreign('idbs_solicitudes')->references('id')->on('bs_solicitudes') ; 
            $table->foreign('idbs_especialista_validador')->references('id')->on('bs_especialista') ; 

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
