<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDocumentosFirmasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('doc')->create('DocumentosFirmas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('IdDocumento')->constrained('Documentos', 'IdDocumento', 'IdDocumento');
            $table->foreignId('IdUsuario');
            $table->json('Info')->nullable();
            $table->datetime('Fecha');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('doc')->dropIfExists('DocumentosFirmas');
    }
}
