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
            $table->foreignId('IdFuaAtencion')->constrained('fua_atenciones', 'IdFuaAtencion');
            $table->string('Codigo');
            $table->integer('CantidadPrescrita');
            $table->integer('CantidadEjecutada');
            $table->decimal('PrecioUnitario');
            $table->integer('NumeroDx')->nullable();
            $table->string('CodigoDx');

            $table->string('CodigoCPMS')->nullable();
            $table->string('Resultado')->nullable();
            $table->foreignId('IdTipoDocProf')->nullable();
            $table->string('NroDocProf')->nullable();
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
