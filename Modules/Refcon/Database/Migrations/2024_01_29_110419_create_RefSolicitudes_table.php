<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefSolicitudes', function (Blueprint $table) {
            $table->id('IdSolicitud');
            $table->string('Tipo'); // R = Referencia, C = Contrareferencia
            $table->string('Numero')->nullable();
            $table->foreignId('IdEstabOrigen');
            $table->foreignId('IdEstabDestino');
            $table->string('IdServicioOrigen');
            $table->string('IdServicioDestino');
            $table->datetime('FechaHora');
            $table->foreignId('IdEstado')->constrained('RefEstadosSolicitud', 'IdEstado');
            $table->foreignId('IdTipoAtencion')->constrained('RefTiposAtencion', 'IdTipoAtencion');
            $table->foreignId('IdTipoEnvio')->constrained('RefTiposEnvio', 'IdTipoEnvio');
            $table->foreignId('IdTipoRegistro')->constrainted('RefTiposRegistro', 'IdTipoRegistro');
            $table->foreignId('IdEspecialidad')->constrained('RefEspecialidades', 'IdEspecialidad');
            $table->foreignId('IdCondicionPaciente')->constrained('RefCondicionesPaciente', 'IdCondicionPaciente');
            $table->foreignId('IdMotivoReferencia')->constrained('RefMotivosReferencia', 'IdMotivoReferencia');
            $table->text('DetalleMotivo')->nullable();
            $table->text('Notas')->nullable();
            $table->text('DescServicioOrigen')->nullable();
            $table->text('DescServicioDestino')->nullable();

            $table->string('Estado')->nullable();
            $table->json('ResEnvio')->nullable();
            $table->json('ResConsulta')->nullable();

            $table->datetime('FechaEnvio')->nullable();
            $table->datetime('FechaConsulta')->nullable();

            $table->foreignId('IdAtencion')->nullable();
            $table->string('IdRefcon')->nullable(); // id de referencia y contrareferencia
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefSolicitudes');
    }
}
