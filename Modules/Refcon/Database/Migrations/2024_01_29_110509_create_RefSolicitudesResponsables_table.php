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
            $table->integer('Tipo');
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdTipoDocumento')->nullable()->constrained('RefTiposDocumento', 'IdTipoDocumento');
            $table->string('NroDocumento')->nullable();
            $table->string('ApellidoPaterno')->nullable();
            $table->string('ApellidoMaterno')->nullable();
            $table->string('Nombres')->nullable();
            $table->foreignId('IdProfesion')->nullable()->constrained('RefProfesiones', 'IdProfesion');
            $table->foreignId('IdColegio')->nullable()->constrained('RefColegios', 'IdColegio');
            $table->foreignId('IdTipoSexo')->nullable()->constrainted('RefTiposSexo', 'IdTipoSexo');
            $table->datetime('FechaNacimiento')->nullable();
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
