<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesAcDrenajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_ac_drenajes', function (Blueprint $table) {
            $table->id('IdReporteAcDrenaje');
            $table->foreignId("IdReporteAc")->constrained("cqx_reportes_ac", 'IdReporteAc');
            $table->foreignId("IdTipoDrenaje")->constrained("cqx_tipos_drenaje", 'IdTipoDrenaje');
            $table->integer("Cantidad")->nullable();
            $table->text("Observacion")->nullable();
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
        Schema::dropIfExists('cqx_reportes_ac_drenajes');
    }
}
