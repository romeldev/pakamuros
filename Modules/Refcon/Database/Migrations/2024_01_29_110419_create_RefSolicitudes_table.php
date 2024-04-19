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

            $table->foreignId('IdReferencia')->nullable();
            $table->string('NroReferencia')->nullable();
            $table->foreignId('IdContrareferencia')->nullable();
            $table->string('NroContrareferencia')->nullable();

            $table->string('Numero')->nullable();
            $table->foreignId('IdEstabOrigen');
            $table->foreignId('IdEstabDestino');
            $table->string('IdServicioOrigen');
            $table->string('IdServicioDestino');
            $table->foreignId('IdEstado')->constrained('RefEstadosSolicitud', 'IdEstado');
            $table->foreignId('IdTipoAtencion')->constrained('RefTiposAtencion', 'IdTipoAtencion');
            $table->foreignId('IdTipoEnvio')->constrained('RefTiposEnvio', 'IdTipoEnvio');
            $table->foreignId('IdTipoRegistro')->constrainted('RefTiposRegistro', 'IdTipoRegistro');
            $table->foreignId('IdEspecialidad')->constrained('RefEspecialidades', 'IdEspecialidad');

            $table->foreignId('IdCondicionPacienteRef')->nullable()->constrained('RefCondicionesPacienteRef', 'IdCondicionPacienteRef');
            $table->foreignId('IdCondicionPacienteCon')->nullable()->constrained('RefCondicionesPacienteCon', 'IdCondicionPacienteCon');
            
            $table->text('NotasObs')->nullable();
            $table->text('DescServicioOrigen')->nullable();
            $table->text('DescServicioDestino')->nullable();
            $table->text('Recomendaciones')->nullable();

            $table->string('EstadoDescripcion')->nullable();
            $table->json('ResEnvio')->nullable();
            $table->json('ResConsulta')->nullable();

            $table->foreignId('IdAtencion')->nullable();
            $table->string('IdRefcon')->nullable(); // id de referencia y contrareferencia

            $table->foreignId('IdMotivoReferencia')->nullable()->constrained('RefMotivosReferencia', 'IdMotivoReferencia');
            $table->text('MotivoReferenciaObs')->nullable();

            $table->foreignId('IdCalificacionReferencia')->nullable()->constrained('RefCalificacionesReferencia', 'IdCalificacionReferencia');
            $table->text('CalificacionReferenciaComentario')->nullable();


            $table->datetime('FechaCreacion')->nullable();
            $table->datetime('FechaEnvio')->nullable();
            $table->datetime('FechaAceptacion')->nullable();
            $table->datetime('FechaConsulta')->nullable();
            $table->datetime('FechaRegistro')->nullable(); //systema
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
