<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCajaNumeroDocumentoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('caja_numero_documento', function (Blueprint $table) {

            $table->id('idNumDocumento');
            $table->unsignedBigInteger('IdCajaCaja'); // Clave foránea
            $table->unsignedBigInteger('IdTipoComprobante'); // Clave foránea

            $table->string('nroSerie');
            $table->string('nroDocumento');

            $table->string('nroDocInicial')->nullable();
            $table->string('nroDocFinal')->nullable();
            $table->string('seImprime')->nullable();

            $table->string('facturaSinIGV');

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
        Schema::dropIfExists('caja_numero_documento');
    }
}
