<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsNotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('ObsNotas', function (Blueprint $table) {
            $table->id('IdNota');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('SecEstancia')->nullable(); //secuencia de la estancia
            $table->foreignId('IdResponsable')->nullable();
            $table->datetime('FechaApertura');
            $table->datetime('FechaCierre')->nullable();
             $table->text('Observacion')->nullable();
                  $table->datetime('IdSignoVital')->nullable();
                    $table->integer('Estado')->nullable();
                    $table->foreignId('IdMedico')->nullable();
                    $table->foreignId('IdEstanciaHospitalaria')->nullable();


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsNotas');
    }
}
