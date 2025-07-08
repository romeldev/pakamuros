<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsAnamnesisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      
        Schema::create('ObsAnamnesis', function (Blueprint $table) {
              $table->id('IdAnamnesis');
             $table->foreignId('IdNota')->nullable();
                $table->datetime('FechaUltimaMenstruacion')->nullable();
                $table->integer('EdadGestacionalSemanas')->nullable();
                $table->integer('EdadGestacionalDias')->nullable();
                $table->datetime('FechaProbableParto')->nullable();
                $table->integer('NroPartos')->nullable();
                $table->integer('NroCesareas')->nullable();
                $table->integer('NroAPN')->nullable();
                $table->string('Establecimiento')->nullable();
                $table->string('MotivoIngreso')->nullable();
                $table->string('AntecedentesObstetricosImportantes')->nullable();
                $table->string('AlergiaMedicamentos')->nullable();
                $table->string('AntecedentesPatologicos')->nullable();
                $table->string('G')->nullable();
                $table->integer('Paridad')->nullable();
                $table->integer('NroCesarea')->nullable();
                $table->integer('Menarquia')->nullable();
                $table->integer('RC')->nullable();
                $table->string('Dispareunia')->nullable();
                $table->string('Dismenorrea')->nullable();
                $table->datetime('PAP')->nullable();
                $table->string('EvolucionObstetrica')->nullable();
                $table->integer('CondicionMaterna')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsAnamnesis');
    }
}
