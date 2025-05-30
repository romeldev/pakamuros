<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxEquiposBiomedicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_EquiposBiomedicosDetalles', function (Blueprint $table) {
            $table->id('IdEquipoBiomedicoDetalle');
            $table->foreignId('IdInstrumentoEnfermeria');
            $table->Integer('Cantidad')->nullable();
            $table->string('Observaciones')->nullable();
            $table->string('Nombre')->nullable();
            $table->Integer('TotalPiezas')->nullable();
            $table->dateTime('FechaCreacion')->nullable();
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
        Schema::dropIfExists('cqx_EquiposBiomedicosDetalles');
    }
}
