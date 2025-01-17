<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSolicitudesCitasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefSolicitudesCitas', function (Blueprint $table) {
            $table->id('IdSolicitudCita');
            $table->foreignId('IdSolicitud')->constrained('RefSolicitudes', 'IdSolicitud')->onDelete('cascade');
            $table->string('IdSiaSis')->nullable();
            $table->string('CodigoFinanciador', 2);
            $table->string('CodigoSeguro', 3)->nullable();
            $table->string('NroSeguro')->nullable();
            $table->datetime('FechaVenceSeguro')->nullable();
            $table->text('ResumenAnamnesis')->nullable();
            $table->text('ResumenExamenFisico')->nullable();
            $table->string('Temperatura')->nullable();
            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Presion')->nullable();
            $table->string('FrecuenciaCardiaca')->nullable();
            $table->string('FrecuenciaRespiratoria')->nullable();

            $table->foreign('CodigoFinanciador')->references('Codigo')->on('RefFinanciadores');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefSolicitudesCitas');
    }
}
