<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvolucionFuncionesBiologicasTable extends Migration
{

    public function up()
    {
        Schema::create('evolucion_funciones_biologicas', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedInteger('IdEvolucion');
            $table->unsignedInteger('IdFuncionBiologica');
            $table->unsignedInteger('IdFbValor')->nullable();
            $table->string('Resultado');

            $table->foreign('IdFbValor')->references('Id')->on('FbValores');
            $table->foreign('IdFuncionBiologica')->references('Id')->on('FuncionesBiologicas');

            $table->index('IdEvolucion');
        });
    }

    public function down()
    {
        Schema::dropIfExists('evolucion_funciones_biologicas');
    }
}
