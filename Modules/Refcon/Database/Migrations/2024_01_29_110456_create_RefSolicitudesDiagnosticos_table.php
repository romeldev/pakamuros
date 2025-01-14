<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSolicitudesDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefSolicitudesDiagnosticos', function (Blueprint $table) {
            $table->id('IdSolicitudDiagnostico');
            $table->foreignId('IdSolicitud')->constrained('RefSolicitudes', 'IdSolicitud')->onDelete('cascade');
            $table->string('Tipo', 2);
            $table->string('Codigo', 8);
            $table->string('CodigoTipoDx', 2);
            $table->integer('NumeroDx');

            $table->foreign('CodigoTipoDx')->references('Codigo')->on('RefTiposDx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefSolicitudesDiagnosticos');
    }
}
