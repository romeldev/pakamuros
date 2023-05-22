<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfSolicitudesInsumosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_solicitudes_insumos', function (Blueprint $table) {
            $table->id('IdSolicitudInsumo');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdEmpleado');
            $table->foreignId('SecuenciaEstancia');
            $table->datetime('Fecha');
            $table->text('Observacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_solicitudes_insumos');
    }
}
