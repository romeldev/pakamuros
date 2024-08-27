<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRQSeguimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQSeguimientos', function (Blueprint $table) {
            $table->id('IdSeguimiento');
            $table->foreignId('IdTipo')->constrained('CqxRQTipos','IdTipo');
            $table->unsignedBigInteger('IdCuenta');
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedBigInteger('IdEspecialidadMed');
            $table->unsignedBigInteger('IdEspecialidadQX');
            $table->unsignedBigInteger('IdDiagnostico');
            $table->unsignedBigInteger('IdProcedimiento');
            $table->foreignId('IdTipoRiesgoCardio')->nullable()->constrained('CqxRQTiposRiesgos','IdTipoRiesgo');
            $table->foreignId('IdTipoRiesgoEndocrino')->nullable()->constrained('CqxRQTiposRiesgos','IdTipoRiesgo');
            $table->foreignId('IdTipoRiesgoNeumo')->nullable()->constrained('CqxRQTiposRiesgos','IdTipoRiesgo');
            $table->foreignId('IdTipoRiesgo')->nullable()->constrained('CqxRQTiposRiesgos','IdTipoRiesgo');
            $table->boolean('Apto')->default(0);
            $table->boolean('ProtesisDental')->nullable();
            $table->longText('DescripcionEKG')->nullable();
            $table->foreignId('IdPlanAnestesico')->nullable()->constrained('CqxRQPlanesAnestesicos','IdPlan');
            $table->longText('Indicaciones')->nullable();
            $table->string('ASA')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CqxRQSeguimientos');
    }
}
