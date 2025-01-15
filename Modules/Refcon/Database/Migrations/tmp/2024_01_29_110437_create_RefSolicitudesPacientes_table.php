<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSolicitudesPacientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefSolicitudesPacientes', function (Blueprint $table) {
            $table->id('IdSolicitudPaciente');
            $table->foreignId('IdSolicitud')->constrained('RefSolicitudes', 'IdSolicitud')->onDelete('cascade');
            $table->foreignId('IdPaciente')->nullable();
            $table->string('CodigoDocumento', 2);
            $table->string('NroDocumento', 15);
            $table->string('NroHistoria');
            $table->string('ApellidoMaterno')->nullable();
            $table->string('ApellidoPaterno');
            $table->string('Nombres');
            $table->string('CodigoSexo', 2);
            $table->string('FechaNacimiento');
            $table->string('Direccion');
            $table->string('UbigeoActual', 6)->nullbale();
            $table->string('UbigeoReniec', 6)->nullable();
            $table->string('Celular', 15)->nullable();

            $table->foreign('CodigoDocumento')->references('Codigo')->on('RefDocumentos');
            $table->foreign('CodigoSexo')->references('Codigo')->on('RefSexos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefSolicitudesPacientes');
    }
}
