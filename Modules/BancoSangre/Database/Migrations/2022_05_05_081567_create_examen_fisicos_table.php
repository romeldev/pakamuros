<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamenFisicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_examenes_fisicos', function (Blueprint $table) {
            $table->id();

            $table->float('valor1');
            $table->float('valor2');
            $table->bigInteger('solicitud_id');
            $table->bigInteger('signos_vitales_id');
            $table->bigInteger('especialista_id');

            $table->timestamps();

            $table->foreign('solicitud_id')->references('id')->on('bs_solicitudes') ;
            $table->foreign('signos_vitales_id')->references('id')->on('bs_signos_vitales') ;
            $table->foreign('especialista_id')->references('id')->on('bs_especialistas') ;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_examenes_fisicos');
    }
}
