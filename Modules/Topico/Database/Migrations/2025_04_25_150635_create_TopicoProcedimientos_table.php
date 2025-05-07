<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateTopicoProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('TopicoProcedimientos', function (Blueprint $table) {
            $table->id('IdTopicoProcedimiento');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdProducto');
            $table->unsignedBigInteger('IdDiagnostico');
            $table->unsignedBigInteger('IdSubclasificacionDx')->nullable();;

            $table->integer('CantidadEjecutada');
            $table->integer('CantidadSolicitada');
            $table->string('Observacion')->nullable();
            $table->unsignedBigInteger('IdResponsable');
            $table->dateTime('FechaRegistro');
            $table->unsignedBigInteger('IdEvolucion')->nullable();
            $table->string('Resultado')->nullable();

            $table->unsignedBigInteger('IdHisLab')->nullable();
            $table->unsignedBigInteger('IdHisLab2')->nullable();
            $table->unsignedBigInteger('IdHisLab3')->nullable();
            $table->string('ValorNumericoLabs',11)->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('TopicoProcedimientos');
    }
}
