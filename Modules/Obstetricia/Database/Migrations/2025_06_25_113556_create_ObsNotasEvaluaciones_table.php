<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsNotasEvaluacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsNotasEvaluaciones', function (Blueprint $table) {
            $table->id('IdNotaEvalucion');
            $table->foreignId('IdNota')->nullable();
            $table->datetime('FechaRegistro')->nullable();
            $table->text('Descripcion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsNotasEvaluaciones');
    }
}
