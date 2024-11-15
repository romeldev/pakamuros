<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Solicitudes', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('IdAtencion')->nullable();
            $table->integer('IdEmpleado')->nullable();
            $table->string('documentoEmpleado',20)->nullable();
            $table->integer('IdPaciente')->nullable();
            $table->string('documentoPaciente',20)->nullable();
            $table->datetime('FechaInicio')->nullable();
            $table->datetime('FechaTermino')->nullable();
            $table->string('IdSolicitud', 100)->nullable();
            $table->integer('IdCita')->nullable();
            $table->integer('IdProgramacion')->nullable();
            $table->boolean('Estado')->default(1);
            $table->index('IdAtencion'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Solicitudes');
    }
}
