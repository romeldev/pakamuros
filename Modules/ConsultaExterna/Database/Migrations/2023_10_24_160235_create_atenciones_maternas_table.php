<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAtencionesMaternasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('atenciones_maternas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('IdAtencion');
            $table->boolean('TieneEcografia')->nullable();
            $table->integer('EcoCantSemanas')->nullable();
            $table->integer('EcoCantDias')->nullable();
            $table->date('FechaEcografica')->nullable();
            $table->date('Fum')->nullable();
            $table->date('Fpp')->nullable();
            $table->string('FppCalculo')->nullable();
            $table->boolean('EmbarazoGemelar')->nullable();
            $table->integer('EmbarazoGemelarCant')->nullable();
            $table->string('PesoPreGestacional')->nullable();
            $table->integer('NroPartos')->nullable();
            $table->integer('NroPartosPretermino')->nullable();
            $table->integer('NroAbortos')->nullable();
            $table->integer('NroHijosVivos')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('atenciones_maternas');
    }
}
