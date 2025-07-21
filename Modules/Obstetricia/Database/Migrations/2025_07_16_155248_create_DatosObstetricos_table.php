<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDatosObstetricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DatosObstetricos', function (Blueprint $table) {
            $table->id('IdDatoObstetrico');
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdResponsable')->nullable();
            $table->foreignId('IdCondicionMaterna')->nullable();
            $table->datetime('FechaUltimaMenstruacion')->nullable();
            $table->integer('EdadGestacionalSemanas')->nullable();
            $table->integer('EdadGestacionalDias')->nullable();
            $table->datetime('FechaProbableParto')->nullable();
            $table->string('NroPartos')->nullable();
            $table->string('NroCesareas')->nullable();
            $table->string('Gesta')->nullable();
            $table->string('Paridad')->nullable();
            $table->datetime('FechaUltimaParto')->nullable();
            $table->string('AntecedentesObstetricosImportantes')->nullable();
            $table->datetime('FechaRegistro')->nullable();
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
        Schema::dropIfExists('DatosObstetricos');
    }
}
