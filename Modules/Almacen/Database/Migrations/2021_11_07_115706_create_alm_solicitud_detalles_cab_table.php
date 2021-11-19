<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmSolicitudDetallesCabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_solicitud_detalles_cab', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solicitud_id');
            $table->string('TIPO_BIEN');
            $table->string('GRUPO_BIEN');
            $table->string('CLASE_BIEN');
            $table->string('FAMILIA_BIEN');
            $table->string('ITEM_BIEN');
            $table->float('cantidad_solicitada');
            $table->float('cantidad_entregada');
            $table->float('cantidad_faltante')->default(0);
            $table->float('cantidad_sobrante')->default(0);
            $table->float('precio');

            $table->foreign('solicitud_id')->references('id')->on('alm_solicitudes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_solicitud_detalles_cab');
    }
}
