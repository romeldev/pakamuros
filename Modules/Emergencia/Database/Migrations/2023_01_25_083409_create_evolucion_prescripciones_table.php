<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvolucionPrescripcionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evolucion_prescripciones', function (Blueprint $table) {
            $table->id('IdPrescripcion');
            $table->foreignId('IdEvolucion')->constrained('evoluciones', 'IdEvolucion');
            $table->integer('Tipo')->nullable();
            $table->json('Descripcion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evolucion_prescripciones');
    }
}
