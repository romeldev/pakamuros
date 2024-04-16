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
            $table->foreignId('IdUnidadTiempo')->nullable()->constrained('RefUnidadesTiempo', 'IdUnidadTiempo');
            $table->string('CodigoDx');
            $table->integer('NumeroDx');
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
