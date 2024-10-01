<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCitasEliminadasTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->create('CitasEliminadas', function (Blueprint $table) {

            $table->unsignedBigInteger('IdCita')->primary();
            $table->date('Fecha');
            $table->string('HoraInicio',5);
            $table->string('HoraFin',5);
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedBigInteger('IdAtencion');
            $table->integer('IdMedico');
            $table->integer('IdEspecialidad');
            $table->integer('IdServicio');
            $table->integer('IdProgramacion');
            $table->integer('IdProducto');
            $table->date('FechaSolicitud');
            $table->string('HoraSolicitud',5);
            $table->boolean('EsCitaAdicional');
            $table->unsignedBigInteger('IdUsuario');
            $table->dateTime('FechaDelete');

            $table->index('IdAtencion');

        });
    }


    public function down()
    {
        Schema::connection('sigh')->dropIfExists('CitasEliminadas');
    }
}
