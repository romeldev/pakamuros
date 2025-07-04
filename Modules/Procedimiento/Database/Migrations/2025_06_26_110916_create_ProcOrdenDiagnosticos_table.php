<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcOrdenDiagnosticosTable extends Migration
{

    public function up()
    {
        Schema::create('ProcOrdenDiagnosticos', function (Blueprint $table) {

            $table->id('IdOrdenDiagnostico');
            $table->foreignId('IdOrden')->references('IdOrden')->on('ProcOrdenes')->onDelete('cascade');
            $table->foreignId('IdOrdenDx')->nullable();
            $table->foreignId('IdDiagnostico');
            $table->foreignId('IdClasificacionDx');
            $table->foreignId('IdSubclasificacionDx');

        });
    }


    public function down()
    {
        Schema::dropIfExists('ProcOrdenDiagnosticos');
    }
}
