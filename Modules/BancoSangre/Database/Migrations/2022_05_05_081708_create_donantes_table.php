<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDonantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_donantes', function (Blueprint $table) {
            $table->id();

            $table->string('codigo')->unique();
            $table->date('fechaConsentimiento');
            $table->bigInteger('consentimiento_id');
            $table->bigInteger('postulante_id');
            $table->bigInteger('especialista_id');
            $table->bigInteger('solicitud_id');

            $table->timestamps();

            $table->foreign('consentimiento_id')->references('id')->on('bs_consentimientos') ;
            $table->foreign('postulante_id')->references('id')->on('bs_postulantes') ;
            $table->foreign('especialista_id')->references('id')->on('bs_especialistas') ;
            $table->foreign('solicitud_id')->references('id')->on('bs_solicitudes') ;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_donantes');
    }
}
