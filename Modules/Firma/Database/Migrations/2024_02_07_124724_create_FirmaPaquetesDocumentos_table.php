<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFirmaPaquetesDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FirmaPaquetesDocumentos', function (Blueprint $table) {
            $table->id('IdPaqueteDocumento');
            $table->foreignId('IdPaquete')->constrained('FirmaPaquetes', 'IdPaquete');
            $table->foreignId('IdDocumento')->constrained('FirmaDocumentos', 'IdDocumento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('FirmaPaquetesDocumentos');
    }
}
