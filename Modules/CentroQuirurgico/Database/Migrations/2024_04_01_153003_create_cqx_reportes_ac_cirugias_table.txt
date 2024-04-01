<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesAcCirugiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_ac_cirugias', function (Blueprint $table) {
            $table->id('IdReporteAcCirugia');
            $table->foreignId("IdReporteAc")->constrained("cqx_reportes_ac", 'IdReporteAc');
            $table->foreignId("IdProducto");
            $table->foreignId("IdDiagnostico");
            $table->string("Tipo");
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
        Schema::dropIfExists('cqx_reportes_ac_cirugias');
    }
}
