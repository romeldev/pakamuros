<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProgramacionGeneralTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('ProgramacionGeneral', function (Blueprint $table) {
            $table->id('IdProgramacionGeneral');
            $table->integer('IdEmpleado');
            $table->integer('IdServicio');
            $table->integer('IdEspecialidad');
            $table->integer('IdDepartamento');
            $table->integer('IdPeriodoProgramacion');
            $table->time('HoraInicio');
            $table->time('HoraFin');
            $table->dateTime('FechaInicio');
            $table->dateTime('FechaFin');
            $table->foreignId('IdEstado');
            $table->boolean('Asistencial')->default(false);
            $table->dateTime('FechaRegistro');
            $table->integer('IdEmpledoRegistra');
            $table->integer('IdTurno')->nullable();
            $table->integer('Minutos')->nullable();

            $table->foreign('IdEmpleado')->references('IdEmpleado')->on('Empleados');
            $table->foreign('IdServicio')->references('IdServicio')->on('Servicios');
            $table->foreign('IdEspecialidad')->references('IdEspecialidad')->on('Especialidades');
            $table->foreign('IdDepartamento')->references('IdDepartamento')->on('DepartamentosHospital');
            $table->foreign('IdPeriodoProgramacion')->references('IdPeriodoProgramacion')->on('PeriodoProgramacion');
            $table->foreign('IdEmpledoRegistra')->references('IdEmpleado')->on('Empleados');
            $table->foreign('IdEstado')->references('IdEstadoProgramacion')->on('EstadoProgramacion');
            $table->foreign('IdTurno')->references('IdTurno')->on('Turnos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('ProgramacionGeneral');
    }

    
}
