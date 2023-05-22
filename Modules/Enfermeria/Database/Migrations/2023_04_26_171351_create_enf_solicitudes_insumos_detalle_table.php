<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfSolicitudesInsumosDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_solicitudes_insumos_detalles', function (Blueprint $table) {
            $table->id('IdSolicitudInsumoDetalle');
            $table->foreignId('IdSolicitudInsumo')->constrained('enf_solicitudes_insumos', 'IdSolicitudInsumo');

            $table->foreignId('IdProducto');
            $table->decimal('Cantidad')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_solicitudes_insumos_detalles');
    }
}
