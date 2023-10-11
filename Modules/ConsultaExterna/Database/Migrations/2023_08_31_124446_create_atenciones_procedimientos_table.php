<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAtencionesProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('atenciones_procedimientos', function (Blueprint $table) {
            $table->id('IdAtencionProcedimiento');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdProducto');
            $table->foreignId('IdDiagnostico');
            $table->integer('CantidadSolicitada');
            $table->integer('CantidadEjecutada')->nullable();
            $table->text('Observacion')->nullable();
            $table->integer('IdResponsable')->nullable();
            $table->datetime('FechaRegistro')->nullable();
            $table->integer('IdEvolucion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('atenciones_procedimientos');
    }
}
