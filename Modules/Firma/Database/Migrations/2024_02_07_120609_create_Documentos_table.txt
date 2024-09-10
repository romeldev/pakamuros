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
        if (!Schema::connection('doc')->hasTable('Documentos')) {
            Schema::connection('doc')->create('Documentos', function (Blueprint $table) {
                $table->id('IdDocumento');
                $table->datetime('FechaCreacion');
                $table->datetime('FechaActualizacion')->nullable();
                $table->text('Original')->nullable();
                $table->text('Firmado')->nullable();
                $table->string('DocumentableId')->nullable();
                $table->text('DocumentableType')->nullable();
                $table->json('Config')->nullable();
                $table->string('Uuid')->nullable();
            });
        }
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
