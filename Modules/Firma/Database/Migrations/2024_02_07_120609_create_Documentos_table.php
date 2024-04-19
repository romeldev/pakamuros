<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('doc')->create('Documentos', function (Blueprint $table) {
            $table->id('IdDocumento');
            $table->datetime('FechaCreacion');
            $table->datetime('FechaActualizacion')->nullable();
            $table->binary('Original')->nullable();
            $table->binary('Firmado')->nullable();
            $table->string('DocumentableId')->nullable();
            $table->string('DocumentableType')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('doc')->dropIfExists('Documentos');
    }
}
