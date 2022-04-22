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
            $table->bigInteger('idbs_consentimiento');
            $table->bigInteger('idbs_postulante');
            $table->bigInteger('idbs_especialista');
            $table->bigInteger('idbs_solicitudes');

            $table->timestamps();
            
            $table->foreign('idbs_consentimiento')->references('id')->on('bs_consentimiento') ;
            $table->foreign('idbs_postulante')->references('id')->on('bs_postulante') ;
            $table->foreign('idbs_especialista')->references('id')->on('bs_especialista') ;
            $table->foreign('idbs_solicitudes')->references('id')->on('bs_solicitudes') ;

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
