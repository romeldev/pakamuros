<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefReferenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefReferencias', function (Blueprint $table) {
            $table->id('IdReferencia');
            $table->string('Numero')->nullable();
            $table->foreignId('IdEstabOrigen');
            $table->foreignId('IdEstabDestino');
            $table->string('IdServicioOrigen');
            $table->string('IdServicioDestino');
            $table->datetime('FechaHora');
            $table->foreignId('IdEstado')->constrained('RefEstadosReferencia', 'IdEstado');
            $table->foreignId('IdTipoAtencion')->constrained('RefTiposAtencion', 'IdTipoAtencion');
            $table->foreignId('IdTipoEnvio')->constrained('RefTiposEnvio', 'IdTipoEnvio');
            $table->foreignId('IdTipoRegistro')->constrainted('RefTiposRegistro', 'IdTipoRegistro');
            $table->foreignId('IdEspecialidad')->constrained('RefEspecialidades', 'IdEspecialidad');
            $table->foreignId('IdCondicionPaciente')->constrained('RefCondicionesPaciente', 'IdCondicionPaciente');
            $table->foreignId('IdMotivoReferencia')->constrained('RefMotivosReferencia', 'IdMotivoReferencia');
            $table->text('Notas')->nullable();
            $table->text('DescServicioOrigen')->nullable();
            $table->text('DescServicioDestino')->nullable();

            $table->string('Estado')->nullable();
            $table->foreignId('IdEstabOrigen')->nullable();
            $table->json('ResEnvio')->nullable();
            $table->json('ResConsulta')->nullable();

            $table->datetime('FechaEnvio')->nullable();
            $table->datetime('FechaConsulta')->nullable();

            $table->foreignId('IdAtencion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefReferencias');
    }
}
