<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamenFisicoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_examenFisico', function (Blueprint $table) {
            $table->id();

            $table->float('valor1');
            $table->float('valor2');
            $table->bigInteger('idbs_solicitudes');
            $table->bigInteger('idbs_signosVitales');
            $table->bigInteger('idbs_especialista_evalua');

            $table->timestamps();
            
            $table->foreign('idbs_solicitudes')->references('id')->on('bs_solicitudes') ;
            $table->foreign('idbs_signosVitales')->references('id')->on('bs_signosVitales') ;
            $table->foreign('idbs_especialista_evalua')->references('id')->on('bs_especialista') ;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_examenFisico');
    }
}
