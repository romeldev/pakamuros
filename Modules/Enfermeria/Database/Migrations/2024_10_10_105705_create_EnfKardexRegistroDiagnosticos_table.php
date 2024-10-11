<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexRegistroDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexRegistroDiagnosticos', function (Blueprint $table) {
            $table->id('IdRegistroDiagnostico');
            $table->foreignId('IdRegistro')->references('IdKardex')->on('EnfKardex');
            $table->unsignedBigInteger('IdClasificacionDx');
            $table->unsignedBigInteger('IdDiagnostico');
            $table->unsignedBigInteger('IdSubClasificacionDx');
            $table->unsignedBigInteger('IdOrdenDx');

            $table->dateTime('FechaRegistro')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexRegistroDiagnosticos');
    }
}
