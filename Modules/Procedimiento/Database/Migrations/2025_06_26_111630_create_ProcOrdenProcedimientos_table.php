<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcOrdenProcedimientosTable extends Migration
{

    public function up()
    {
        Schema::create('ProcOrdenProcedimientos', function (Blueprint $table) {

            $table->id('IdOrdenProcedimento');
            $table->foreignId('IdOrden')->references('IdOrden')->on('ProcOrdenes')->onDelete('cascade');
            $table->foreignId('IdProducto')->index();
            $table->foreignId('IdDiagnostico')->index();
            $table->integer('CantidadSolicitada');
            $table->integer('CantidadEjecutada');
            $table->dateTime('FechaRegistro');
            $table->string('Resultado',50);

            $table->foreignId('IdResponsable');

        });
    }

    public function down()
    {
        Schema::dropIfExists('ProcOrdenProcedimientos');
    }
}
