<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsNotasDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsNotasDiagnosticos', function (Blueprint $table) {
            $table->id('IdNotaDiagnostico');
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
        Schema::dropIfExists('ObsNotasDiagnosticos');
    }
}
