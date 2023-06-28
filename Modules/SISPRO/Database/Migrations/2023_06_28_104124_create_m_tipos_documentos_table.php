<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\TipoDocumentoTableSeeder;

class CreateMTiposDocumentosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_tipos_documentos', function (Blueprint $table) {
            $table->id('IdTipoDocumento');
            $table->string('Descripcion');
        });

        (new TipoDocumentoTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_tipos_documentos');
    }
}
