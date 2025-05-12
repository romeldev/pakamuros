<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxAnestesiologoProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_anestesiologo_procedimientos', function (Blueprint $table) {
            $table->id('IdAnestesiologoProcedimiento');
            $table->foreignId('IdReporteAnestesiologo')->constrained('cqx_reportes_anestesiologo', 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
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
        Schema::dropIfExists('cqx_anestesiologo_procedimientos');
    }
}
