<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGestanteEntrevistasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gestante_entrevistas', function (Blueprint $table) {
            $table->id('IdEntrevista');
            $table->foreignId('IdPeriodo')->constrained('gestante_periodos', 'IdPeriodo')->onUpdate('cascade')->onDelete('cascade');
            $table->boolean('TieneEcografia')->default(false);
            $table->integer('EcoCantSemanas')->nullable();
            $table->integer('EcoCantDias')->nullable();
            $table->datetime('FechaEcografica')->nullable();
            $table->datetime('FechaUltimRegla')->nullable();
            $table->datetime('Fpp')->nullable();
            $table->string('FppTipoCalculo')->nullable();
            $table->boolean('EsEmbarazoGemelar')->default(false);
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
        Schema::dropIfExists('gestante_entrevistas');
    }
}
