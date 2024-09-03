<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFactCatalogoPaqueteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FactCatalogoPaquete', function (Blueprint $table) {

            $table->id('idFactPaquete');

            $table->string('Codigo');
            $table->string('Descripcion');

            $table->string('idTipoFinanciamiento')->nullable();
            $table->date('FechaCreacion')->nullable();
            $table->string('idUsuario')->nullable();

            $table->string('idEstado');
            $table->string('TipoPaquete');
            $table->string('IdPuntoCarga');

            // // Definir la clave foránea
            $table->foreign('IdCajaCaja')->references('idcaja')->on('caja_caja')->onDelete('no action');
            $table->foreign('IdTipoComprobante')->references('id')->on('caja_tipo_comprobante')->onDelete('no action');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('FactCatalogoPaquete');
    }
}
