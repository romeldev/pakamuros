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
            $table->foreignId('preguntavf_id')->constrained('bs_preguntas_vf');
            $table->foreignId('solicitud_id')->constrained('bs_solicitudes');
            $table->bigInteger('respuestavf_id')->nullable();
            $table->string('respuesta')->nullable();

            $table->timestamps();

            $table->foreign('respuestavf_id')->references('id')->on('bs_respuestas_vf') ;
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
