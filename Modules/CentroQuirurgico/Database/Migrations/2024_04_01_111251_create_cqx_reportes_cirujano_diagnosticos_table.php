<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesCirujanoDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_cirujano_diagnosticos', function (Blueprint $table) {
            $table->id('IdCirujanoDiagnostico');
            $table->foreignId("IdReporteCirujano")->constrained("cqx_reportes_cirujano", 'IdReporteCirujano')->cascadeOnDelete();
            $table->foreignId("IdDiagnostico");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_reportes_cirujano_diagnosticos');
    }
}
