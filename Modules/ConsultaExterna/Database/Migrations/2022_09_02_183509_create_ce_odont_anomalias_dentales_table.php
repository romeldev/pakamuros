<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontAnomaliasDentalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_anomalias_dentales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluacion_id')->nullable()->constrained('ce_odont_evaluaciones');
            $table->foreignId('diente_id')->nullable()->constrained('ce_odont_dientes');
            $table->foreignId('seccion_id')->nullable()->constrained('ce_odont_tipos_secciones_dentales');
            $table->foreignId('tipo_anomalia_id')->nullable()->constrained('ce_odont_tipos_anomalias_dentales');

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
        Schema::dropIfExists('ce_odont_anomalias_dentales');
    }
}
