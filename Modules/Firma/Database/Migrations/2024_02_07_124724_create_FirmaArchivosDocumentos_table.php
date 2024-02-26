<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFirmaArchivosDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FirmaArchivosDocumentos', function (Blueprint $table) {
            $table->id('IdArchivoDocumento');
            $table->foreignId('IdArchivo')->constrained('FirmaArchivos', 'IdArchivo');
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
        Schema::dropIfExists('FirmaArchivosDocumentos');
    }
}
