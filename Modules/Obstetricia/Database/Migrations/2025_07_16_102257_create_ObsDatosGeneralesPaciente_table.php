<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsDatosGeneralesPacienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsDatosGeneralesPaciente', function (Blueprint $table) {
            $table->id('IdDatoGeneralPaciente');
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdResponsable')->nullable();
            $table->foreignId('IdGradoInstruccionPaciente')->nullable();
            $table->foreignId('IdGradoInstruccionPareja')->nullable();
            $table->foreignId('IdTipoOcupacionPaciente')->nullable();
            $table->foreignId('IdTipoOcupacionPareja')->nullable();
            $table->integer('EdadPareja')->nullable();
            $table->string('DatosFamiliares')->nullable();
            $table->string('DatosEconomicos')->nullable();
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
        Schema::dropIfExists('ObsDatosGeneralesPaciente');
    }
}
