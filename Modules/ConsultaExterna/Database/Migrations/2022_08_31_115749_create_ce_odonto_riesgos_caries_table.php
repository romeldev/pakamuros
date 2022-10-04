<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontoRiesgosCariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odonto_riesgos_caries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluacion_id')->constrained('ce_odont_evaluaciones');
            $table->foreignId('cons_azucar_id')->constrained('ce_odonto_niveles_cons_azucar');
            $table->foreignId('estado_higiene_id')->constrained('ce_odonto_niveles_estado_higiene');
            $table->foreignId('exp_caries_id')->constrained('ce_odonto_niveles_exp_caries');
            $table->foreignId('nivel_riesgo')->constrained('ce_odonto_niveles_riesgo_caries');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odonto_riesgos_caries');
    }
}
