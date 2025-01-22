<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSolicitudesResponsablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefSolicitudesResponsables', function (Blueprint $table) {
            $table->id('IdSolicitudResponsable');
            $table->foreignId('IdSolicitud')->constrained('RefSolicitudes', 'IdSolicitud')->onDelete('cascade');
            $table->string('Tipo', 10);
            $table->foreignId('IdEmpleado')->nullable();
            $table->string('CodigoDocumento', 2)->nullable();
            $table->string('NroDocumento', 15)->nullable();
            $table->string('ApellidoPaterno')->nullable();
            $table->string('ApellidoMaterno')->nullable();
            $table->string('Nombres')->nullable();
            $table->string('CodigoProfesion', 2)->nullable();
            $table->string('CodigoColegio', 2)->nullable();
            $table->string('CodigoSexo', 2)->nullable();
            $table->datetime('FechaNacimiento')->nullable();

            $table->foreign('CodigoDocumento')->references('Codigo')->on('RefDocumentos');
            $table->foreign('CodigoSexo')->references('Codigo')->on('RefSexos');
            $table->foreign('CodigoProfesion')->references('Codigo')->on('RefProfesiones');
            $table->foreign('CodigoColegio')->references('Codigo')->on('RefColegios');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefSolicitudesResponsables');
    }
}
