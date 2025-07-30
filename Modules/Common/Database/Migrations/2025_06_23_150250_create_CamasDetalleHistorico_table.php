<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCamasDetalleHistoricoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('CamasDetalleHistorico', function (Blueprint $table) {
            $table->id('IdCamasDetalleHistorico'); // Clave primaria
            $table->boolean('ConOxigeno')->nullable();
            $table->boolean('ConVentilador')->nullable();
            $table->boolean('EquipoMulti')->nullable();
            $table->boolean('MonitorFetal')->nullable();
            $table->boolean('BombaInfusion')->nullable();
            $table->unsignedBigInteger('IdCamasConOxigeno')->nullable();
            $table->unsignedBigInteger('IdCamasConVentilador')->nullable();
            $table->unsignedBigInteger('IdEstanciaHospitalaria')->nullable(); //Agregar IdCama por si las dudas
            $table->unsignedBigInteger('IdCama')->nullable(); 
            $table->unsignedBigInteger('IdAtencion')->nullable(); 
            $table->dateTime('FechaRegistro')->nullable();
            $table->unsignedBigInteger('IdUsuario')->nullable();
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
        Schema::connection('sigh')->dropIfExists('CamasDetalleHistorico');
    }
}
