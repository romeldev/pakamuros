<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOdontoEvaluacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OdontoEvaluaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuenta_id');
            $table->unsignedInteger('cariados')->default(0);
            $table->unsignedInteger('obturados')->default(0);
            $table->unsignedInteger('extraer')->default(0);
            $table->unsignedInteger('perdidos')->default(0);
            $table->unsignedInteger('cpod_ceod')->default(0);
            $table->foreignId('oclusion_id')->constrained('OdontoOclusiones');
            $table->foreignId('exp_caries_id')->constrained('OdontoExperienciasCaries');
            $table->foreignId('cons_azucar_id')->constrained('OdontoConsumosAzucar');
            $table->foreignId('estado_higiene_id')->constrained('OdontoEstadosHigiene');
            $table->foreignId('nivel_riesgo_id')->constrained('OdontoRiesgosCaries');
            $table->float('indice_pb', 8, 2)->nullable();
            $table->float('indice_pc', 8, 2)->nullable();
            $table->float('iho_s', 8, 2)->nullable();
            $table->text('observaciones')->nullable();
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
        Schema::dropIfExists('OdontoEvaluaciones');
    }
}
