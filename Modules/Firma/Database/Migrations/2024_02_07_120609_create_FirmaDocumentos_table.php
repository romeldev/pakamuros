<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFirmaDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('FirmaDocumentos', function (Blueprint $table) {
            $table->id('IdDocumento');
            $table->datetime('FechaCreacion');
            $table->datetime('FechaActualizacion')->nullable();
            $table->binary('Original')->nullable();
            // ->charset('binary');
            $table->binary('Firmado')->nullable();
            $table->string('DocumentableId')->nullable();
            $table->string('DocumentableType')->nullable();
        });


        // DB::statement('ALTER TABLE FirmaDocumentos ALTER COLUMN Original VARBINARY(MAX)');
        // DB::statement('ALTER TABLE FirmaDocumentos ALTER COLUMN Firmado VARBINARY(MAX)');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('FirmaDocumentos');
    }
}
