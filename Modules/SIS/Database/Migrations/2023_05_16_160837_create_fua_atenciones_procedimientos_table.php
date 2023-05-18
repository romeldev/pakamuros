<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuaAtencionesProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fua_atenciones_procedimientos', function (Blueprint $table) {
            $table->foreignId('IdAtencion');
            $table->integer('Codigo');
            $table->integer('CantidadPrescrita');
            $table->integer('CantidadEjecutada');
            $table->decimal('PrecioUnitario');
            $table->integer('NumeroDx')->nullable();
            $table->string('CodigoDx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('fua_atenciones_procedimientos');
    }
}
