<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxAnestesiologoDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_anestesiologo_diagnosticos', function (Blueprint $table) {
            $table->id('IdAnestesiologoDiagnostico');
            $table->foreignId('IdReporteAnestesiologo')->constrained('cqx_reportes_anestesiologo', 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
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
        Schema::dropIfExists('cqx_anestesiologo_diagnosticos');
    }
}
