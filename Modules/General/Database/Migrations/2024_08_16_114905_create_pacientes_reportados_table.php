<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePacientesReportadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('PacientesReportados', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('IdPaciente');
            $table->text('Observacion');
            $table->text('Respuesta')->nullable();
            //$table->boolean('Atendido')->default(false);
            $table->integer('Estado')->default(1);// Registrado=1 ; Resuelto=2; No resuelto=3
            
            $table->unsignedBigInteger('IdUsuarioCrea');
            $table->unsignedBigInteger('IdUsuarioAutoriza');
            $table->unsignedBigInteger('IdUsuarioResuelve')->nullable();
            $table->dateTime('FechaRegistro');
            $table->dateTime('FechaResolucion')->nullable();

            $table->index('IdPaciente');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('PacientesReportados');
    }
}
