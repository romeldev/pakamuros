<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxProgramacionesProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_programaciones_procedimientos', function (Blueprint $table) {
            $table->id('IdProgramacionProcedimiento');
            $table->foreignId('IdProgramacion')->constrained('cqx_programaciones', 'IdProgramacion', 'IdProgramacion');
            $table->foreignId('IdProducto');
            $table->foreignId('IdDiagnostico');
            $table->string('Tipo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_programaciones_procedimientos');
    }
}
