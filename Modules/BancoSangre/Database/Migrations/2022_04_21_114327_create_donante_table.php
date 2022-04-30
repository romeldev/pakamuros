<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDonanteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_donante', function (Blueprint $table) {
            $table->id();

            $table->string('codigo')->unique();
            $table->date('fechaConsentimiento');
            $table->bigInteger('id_consentimiento');
            $table->bigInteger('id_postulante');
            $table->bigInteger('id_especialista');
            $table->bigInteger('id_solicitudes');

            $table->timestamps();

            $table->foreign('id_consentimiento')->references('id')->on('bs_consentimiento') ;
            $table->foreign('id_postulante')->references('id')->on('bs_postulante') ;
            $table->foreign('id_especialista')->references('id')->on('bs_especialista') ;
            $table->foreign('id_solicitudes')->references('id')->on('bs_solicitudes') ;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_donante');
    }
}
