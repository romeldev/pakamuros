<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontEvaluacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_evaluaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cuenta_atencion_id');
            $table->unsignedBigInteger('paciente_id');
            $table->unsignedBigInteger('paciente_hc');
            $table->unsignedBigInteger('riesgo_caries_ini_id')->nullable()->constrained('ce_odont_riesgos_caries');
            $table->unsignedBigInteger('riesgo_caries_fin_id')->nullable()->constrained('ce_odont_riesgos_caries');
            $table->foreignId('etapa_vida_id')->constrained('ce_etapas_vida');
            $table->date('fecha_estimada_parto')->nullable();
            $table->string('edad_text',20)->nullable();
            $table->string('telefono',15)->nullable();
            $table->string('cpn',20)->nullable();
            $table->string('edad_gestacional',20)->nullable();
            $table->dateTime('fecha_ultimo_tratamiento')->useCurrent();
            $table->unsignedBigInteger('especialista_id');
            $table->text('observaciones')->nullable();
            $table->tinyInteger('cariados')->default(0);
            $table->tinyInteger('perdidos')->default(0);
            $table->tinyInteger('obturados')->default(0);
            $table->tinyInteger('indice_cpod_ceod')->default(0);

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
        Schema::dropIfExists('ce_odont_evaluaciones');
    }
}
