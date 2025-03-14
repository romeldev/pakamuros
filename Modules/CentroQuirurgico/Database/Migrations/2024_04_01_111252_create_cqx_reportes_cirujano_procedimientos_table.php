<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesCirujanoProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_cirujano_procedimientos', function (Blueprint $table) {
            $table->id('IdCirujanoProcedimiento');
            $table->foreignId("IdReporteCirujano")->constrained("cqx_reportes_cirujano", 'IdReporteCirujano')->cascadeOnDelete();
            $table->foreignId("IdProducto");
            $table->foreignId("IdDiagnostico");
            $table->string("Tipo");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_reportes_cirujano_procedimientos');
    }
}
