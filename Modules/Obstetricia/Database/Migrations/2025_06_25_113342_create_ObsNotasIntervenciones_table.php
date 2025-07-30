<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsNotasIntervencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsNotasIntervenciones', function (Blueprint $table) {
            $table->id('IdNotaIntervencion');
            $table->foreignId('IdNota')->nullable();
            $table->datetime('FechaRegistro');
            $table->text('Descripcion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsNotasIntervenciones');
    }
}
