<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConsentimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('Consentimientos', function (Blueprint $table) {
            $table->id('IdConsentimiento');
            $table->string('Tipo');
            $table->dateTime('Fecha');
            $table->integer('IdPaciente');
            $table->integer('IdAtencion')->nullable();
            $table->integer('IdEmpleado');
            
            $table->string('TipoAutorizante');
            $table->integer('IdTipoDocumento');
            $table->string('NroDocumento');
            $table->string('Nombres');
            $table->string('Apellidos');
            $table->text('Respuesta')->nullable();
            $table->text('Extra')->nullable();
            $table->text('Huella')->nullable();

            $table->foreign('IdPaciente')->references('IdPaciente')->on('Pacientes');
            $table->foreign('IdAtencion')->references('IdAtencion')->on('Atenciones');
            $table->foreign('IdEmpleado')->references('IdEmpleado')->on('Empleados');
            $table->foreign('IdTipoDocumento')->references('IdDocIdentidad')->on('TiposDocIdentidad');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('Consentimientos');
    }
}
