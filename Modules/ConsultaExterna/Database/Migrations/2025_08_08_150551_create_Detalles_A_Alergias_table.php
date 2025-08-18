<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetallesAAlergiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Detalles_A_Alergias', function (Blueprint $table) {
            $table->id('IdDetalleAlergia');
            $table->foreignId('IdPacienteAntecedente')->nullable();
             $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdTipoAntecedente')->nullable();
            $table->foreignId('IdTipoAlergia')->nullable();
             $table->unsignedBigInteger('Codigo')->nullable();
            $table->string('Descripcion')->nullable();
            $table->foreignId('IdEstado')->nullable();
            $table->datetime('FechaCreacion')->nullable();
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
        Schema::dropIfExists('Detalles_A_Alergias');
    }
}
