<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesAcDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_ac_diagnosticos', function (Blueprint $table) {
            $table->id('IdReporteAcDiagnostico');
            $table->foreignId("IdReporteAc")->constrained("cqx_reportes_ac", 'IdReporteAc');
            $table->foreignId("IdDiagnostico");
            $table->string("Contexto")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_reportes_ac_diagnosticos');
    }
}
