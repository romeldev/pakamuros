<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePacienteVinculosTable extends Migration
{

    public function up()
    {
        Schema::create('PacienteVinculos', function (Blueprint $table) {
            $table->increments('IdPacienteVinculo');
            $table->unsignedInteger('IdPaciente');
            $table->unsignedInteger('IdVinculoRol');
            $table->unsignedInteger('IdParentesco');
            $table->unsignedInteger('IdTipoDoc');
            $table->string('NroDocumento',12);
            $table->string('ApellidoPaterno',40);
            $table->string('ApellidoMaterno',40);
            $table->string('Nombres',80);
            $table->string('Telefono',10)->nullable();
            $table->string('Email',50)->nullable();
            $table->unsignedInteger('IdDistrito')->nullable();
            $table->string('Direccion',100)->nullable();
            $table->boolean('Activo');

            $table->foreign('IdVinculoRol')->references('IdVinculoRol')->on('PacienteVinculoRol');
            $table->foreign('IdParentesco')->references('IdParentesco')->on('PacienteParentesco');
            $table->index('IdPaciente');
        });
    }


    public function down()
    {
        Schema::dropIfExists('PacienteVinculos');
    }
}
