<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePacienteRepresentantesTable extends Migration
{

    public function up()
    {
        Schema::create('PacienteRepresentantes', function (Blueprint $table) {
            $table->increments('IdRepresentante');
            $table->unsignedBigInteger('IdPaciente');
            $table->string('ApellidoPaterno',40);
            $table->string('ApellidoMaterno',40);
            $table->string('PrimerNombre',40);
            $table->string('SegundoNombre',40)->nullable();
            $table->unsignedBigInteger('IdTipoDoc');
            $table->string('NroDocumento',12);
            $table->timestamps();

            $table->index('IdPaciente');
        });

    }


    public function down()
    {
        Schema::dropIfExists('PacienteRepresentantes');
    }
}
