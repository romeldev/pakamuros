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
        Schema::create('ce_odont_riesgos_caries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluacion_id')->nullable();
            $table->foreignId('cons_azucar_id')->nullable()->constrained('ce_odont_niveles_cons_azucar');
            $table->foreignId('estado_higiene_id')->nullable()->constrained('ce_odont_niveles_estado_higiene');
            $table->foreignId('exp_caries_id')->nullable()->constrained('ce_odont_niveles_exp_caries');
            $table->foreignId('nivel_riesgo_id')->nullable()->constrained('ce_odont_niveles_riesgo_caries');
            $table->float('indice_pb', 8, 2)->nullable();
            $table->float('indice_pc', 8, 2)->nullable();
            $table->float('iho_s', 8, 2)->nullable();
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
        Schema::dropIfExists('ce_odont_riesgos_caries');
    }
}
