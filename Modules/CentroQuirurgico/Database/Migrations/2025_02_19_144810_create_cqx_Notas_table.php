<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxNotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_Notas', function (Blueprint $table) {
            $table->id('IdNota');
            $table->foreignId('IdAtencion');
            //  $table->foreignId('IdServicio');
            //  $table->foreignId('SecEstancia')->nullable(); //secuencia de la estancia
            //  $table->foreignId('IdEstanciaHospitalaria');
            $table->foreignId('IdReporteAnestesiologo');
            $table->foreignId('IdResponsable');
            $table->datetime('FechaApertura');
            $table->datetime('FechaCierre')->nullable();
            $table->string('DatosSubjetivos')->nullable();
            $table->string('DatosObjetivos')->nullable();
            $table->integer('Estado')->nullable();
            $table->string('Apreciacion')->nullable();
            $table->string('PlanPreanestesica')->nullable();
            // $table->string('Observacion')->nullable();
            // $table->boolean('CierreFinal')->nullable()->default(false);
            //  $table->foreignId('IdSignoVital')->nullable()->constrained('cqx_signos_vitales', 'IdSignoVital');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_Notas');
    }
}
