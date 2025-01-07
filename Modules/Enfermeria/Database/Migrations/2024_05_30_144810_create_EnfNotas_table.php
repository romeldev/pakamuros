<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfNotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfNotas', function (Blueprint $table) {
            $table->id('IdNota');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdServicio');
            $table->foreignId('SecEstancia')->nullable(); //secuencia de la estancia
            $table->foreignId('IdResponsable');
            $table->datetime('FechaApertura');
            $table->datetime('FechaCierre')->nullable();
            // $table->string('DatosSubjetivos')->nullable();
            // $table->string('DatosObjetivos')->nullable();
            // $table->text('Observacion')->nullable();
            // $table->text('DatosSubjetivos')->nullable();
            // $table->text('DatosObjetivos')->nullable();
             $table->text('Observacion')->nullable();
            $table->foreignId('IdSignoVital')->nullable()->constrained('enf_signos_vitales', 'IdSignoVital');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfNotas');
    }
}
