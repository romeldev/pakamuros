<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecetaDatosAdicionalesTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->create('RecetaDatosAdicionales', function (Blueprint $table) {
            $table->unsignedInteger('IdReceta')->primary();
            $table->foreignId('IdTipoDocumento');
            $table->string('NroDocumento');
            $table->string('ApellidosNombre');
            $table->string('Direccion');

            
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('RecetaDatosAdicionales');
    }
}
