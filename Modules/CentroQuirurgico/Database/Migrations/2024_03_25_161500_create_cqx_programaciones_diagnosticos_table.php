<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxProgramacionesDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_programaciones_diagnosticos', function (Blueprint $table) {
            $table->id('IdProgramacionDiagnostico');
            $table->foreignId('IdProgramacion')->constrained('cqx_programaciones', 'IdProgramacion', 'IdProgramacion');
            $table->foreignId('IdDiagnostico');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_programaciones_diagnosticos');
    }
}
