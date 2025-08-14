<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVentaDatosAdicionalesTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->create('VentaDatosAdicionales', function (Blueprint $table) {
            $table->id('Id');
            $table->foreignId('IdReceta')->nullable();
            $table->foreignId('MovNumero')->nullable()->index('MovNumero_idx');
            $table->foreignId('IdPreVenta')->nullable()->index('IdPreVenta_idx');
            $table->foreignId('IdTipoDocumento');
            $table->string('NroDocumento');
            $table->string('ApellidosNombre');
            $table->string('Direccion');
        });
    }


    public function down()
    {
        Schema::connection('sigh')->dropIfExists('VentaDatosAdicionales');
    }
}
