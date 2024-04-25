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
            $table->foreignId('IdTipoDocumento')->constrainted('RefTiposDocumento', 'IdTipoDocumento');
            $table->string('NroDocumento');
            $table->string('NroHistoria');
            $table->string('ApellidoMaterno')->nullable();
            $table->string('ApellidoPaterno');
            $table->string('Nombres');
            $table->foreignId('IdTipoSexo')->constrained('RefTiposSexo', 'IdTipoSexo');
            $table->string('FechaNacimiento');
            $table->string('Direccion');
            $table->foreignId('IdDistritoActual')->nullbale();
            $table->foreignId('IdDistritoReniec');
            $table->string('Celular')->nullable();
            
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
