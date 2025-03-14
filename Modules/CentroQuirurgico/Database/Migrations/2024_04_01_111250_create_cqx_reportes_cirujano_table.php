<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReportesCirujanoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_reportes_cirujano', function (Blueprint $table) {
            $table->id('IdReporteCirujano');
            $table->foreignId("IdProgramacion")->constrained("cqx_programaciones", 'IdProgramacion')->nullable();
            $table->text("HallazgosQuirurgicos")->nullable();
            $table->text("ProcedimientoQuirurgico")->nullable();
            $table->foreignId("IdTipoRecuentoGasa")->constrained("cqx_tipos_recuentos_gasas", 'IdTipoRecuentoGasa')->nullable();
            $table->string("RecuentoGasasObservacion")->nullable();
            $table->boolean("TieneMuestraQuirurgica")->nullable();
            $table->text("Observaciones")->nullable();
            $table->string('TratamientoSOP')->nullable();
            $table->string('ComplicacionesSOP')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_reportes_cirujano');
    }
}
