<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontoIndicesHigieneOralSimplTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_indices_higiene_oral_simpl', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plantilla_id')->constrained('ce_odont_plantilla_indice_higiene_oral_simpl');
            $table->foreignId('riesgo_caries_id')->constrained('ce_odont_riesgos_caries');
            $table->tinyInteger('resultado')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_indices_higiene_oral_simpl');
    }
}
