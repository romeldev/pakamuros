<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcOrdenProcedimientosTable extends Migration
{

    public function up()
    {
        Schema::create('ProcOrdenProcedimientos', function (Blueprint $table) {

            $table->id('IdOrdenProcedimiento');
            $table->foreignId('IdOrden')->references('IdOrden')->on('ProcOrdenes')->onDelete('cascade');
            $table->foreignId('IdProducto')->index();
            $table->foreignId('IdDiagnostico')->index();
            $table->integer('CantidadSolicitada');
            $table->integer('CantidadEjecutada')->nullable();
            $table->dateTime('FechaRegistro');
            $table->text('Observacion')->nullable();
            $table->string('Resultado',50)->nullable();

            $table->foreignId('IdResponsable');

        });
    }

    public function down()
    {
        Schema::dropIfExists('ProcOrdenProcedimientos');
    }
}
