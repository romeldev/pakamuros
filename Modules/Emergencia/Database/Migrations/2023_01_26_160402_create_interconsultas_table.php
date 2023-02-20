<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterconsultasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interconsultas', function (Blueprint $table) {
            $table->id('IdInterconsulta');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdEvolucion')->nullable();
            $table->foreignId('IdPaciente');
            $table->integer('Estado');

            $table->foreignId('IdServicio');
            $table->foreignId('IdEspecialidadSolicitante');
            $table->foreignId('IdMedicoSolicitante');
            $table->text('Resumen')->nullable();
            $table->foreignId('IdMotivoInterconsulta')->constrained('motivos_interconsulta', 'IdMotivoInterconsulta');
            $table->datetime('FechaSolicitud')->nullable();

            $table->foreignId('IdEspecialidadSolicitada')->nullable();
            $table->foreignId('IdMedicoSolicitado')->nullable();
            $table->datetime('FechaRespuesta')->nullable();
            $table->text('Hallazgos')->nullable();
            $table->text('Sugerencias')->nullable();
            $table->foreignId('IdTipoInterconsulta')->nullable()->constrained('tipos_interconsulta', 'IdTipoInterconsulta');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('interconsultas');
    }
}
