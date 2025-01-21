<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSolicitudesTratamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefSolicitudesTratamientos', function (Blueprint $table) {
            $table->id('IdSolicitudTratamiento');
            $table->foreignId('IdSolicitud')->constrained('RefSolicitudes', 'IdSolicitud')->onDelete('cascade');
            $table->integer('Numero');
            $table->string('Codigo');
            $table->integer('Cantidad')->nullable();
            $table->string('Frecuencia')->nullable();
            $table->integer('Periodo')->nullable();
            $table->string('CodigoUnidad', 2)->nullable();
            $table->string('CodigoDx', 8);
            $table->integer('NumeroDx');

            $table->foreign('CodigoUnidad')->references('Codigo')->on('RefUnidades');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefSolicitudesTratamientos');
    }
}
