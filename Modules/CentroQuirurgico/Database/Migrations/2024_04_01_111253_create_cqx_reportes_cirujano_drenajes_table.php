<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesCirujanoDrenajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_cirujano_drenajes', function (Blueprint $table) {
            $table->id('IdCirujanoDrenaje');
          //  $table->id('IdDetalle');
            $table->foreignId("IdReporteCirujano")->constrained("cqx_reportes_cirujano", 'IdReporteCirujano')->cascadeOnDelete();
            $table->foreignId("IdTipoDrenaje")->constrained("cqx_tipos_drenaje", 'IdTipoDrenaje');
            $table->integer("Cantidad")->nullable();
            $table->text("Observacion")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_reportes_cirujano_drenajes');
    }
}
