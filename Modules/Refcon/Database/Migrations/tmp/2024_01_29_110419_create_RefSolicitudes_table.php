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
        // dd('RefSolicitudes');

        Schema::create('RefSolicitudes', function (Blueprint $table) {
            $table->id('IdSolicitud');
            $table->string('Tipo', 1);    // R = Referencia, C = Contrareferencia
            $table->foreignId('IdAtencion')->nullable();
            $table->string('IdRefcon')->nullable(); // Id de referencia y contrareferencia (asignado por el API REFCON)
            $table->string('Numero')->nullable();
            $table->string('Correlativo')->nullable();

            // datos de la referencia de origen (requerido para contrareferir)
            $table->foreignId('IdReferenciaOrigen')->nullable();
            $table->string('NroReferenciaOrigen')->nullable();

            $table->string('CodigoIpressOrigen', 8);
            $table->string('CodigoIpressDestino', 8);
            $table->string('CodigoUpssOrigen', 8);
            $table->string('CodigoUpssDestino', 8);
            $table->foreignId('IdEstado');
            $table->string('CodigoTipoAtencion', 1);    // R = Referencia, C = Contrareferencia
            $table->string('CodigoTipoEnvio', 1);       // R = Referencia, C = Contrareferencia
            $table->string('CodigoTipoRegistro', 2);
            $table->string('CodigoEspecialidad', 10)->nullable();
            $table->string('CodigoCondicion')->nullable();
            
            $table->text('NotasObs')->nullable();
            $table->text('Recomendaciones')->nullable();
            $table->string('CodigoMotivo', 2)->nullable();
            $table->text('MotivoDesripcion')->nullable();
            $table->string('CodigoCalificacion', 2)->nullable();
            $table->text('CalificacionDescripcion')->nullable();

            $table->string('EstadoDescripcion')->nullable();
            $table->json('ResEnvio')->nullable();
            $table->json('ResConsulta')->nullable();
            
            $table->datetime('FechaCreacion')->nullable();
            $table->datetime('FechaEnvio')->nullable();
            $table->datetime('FechaAceptacion')->nullable();
            $table->datetime('FechaConsulta')->nullable();
            $table->datetime('FechaRegistro')->nullable(); //sistema

            $table->foreign('CodigoTipoAtencion')->references('Codigo')->on('RefTiposAtencion');
            $table->foreign('CodigoTipoEnvio')->references('Codigo')->on('RefTiposEnvio');
            $table->foreign('CodigoTipoRegistro')->references('Codigo')->on('RefTiposRegistro');
            $table->foreign('CodigoEspecialidad')->references('Codigo')->on('RefEspecialidades');
            $table->foreign('CodigoCondicion')->references('Codigo')->on('RefCondiciones');
            $table->foreign('CodigoMotivo')->references('Codigo')->on('RefMotivos');
            $table->foreign('CodigoCalificacion')->references('Codigo')->on('RefCalificaciones');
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
