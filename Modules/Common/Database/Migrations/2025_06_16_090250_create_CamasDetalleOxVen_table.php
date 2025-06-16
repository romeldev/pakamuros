<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCamasDetalleOxVenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('CamasDetalleOxVen', function (Blueprint $table) {
            $table->id('IdCamasDetalleOxVen'); // Clave primaria
            $table->unsignedBigInteger('IdCamasConOxigeno');
            $table->unsignedBigInteger('IdCamasConVentilador');
            $table->unsignedBigInteger('IdEstanciaHospitalaria'); //Agregar IdCama por si las dudas
            $table->unsignedBigInteger('IdCama'); 
            $table->unsignedBigInteger('IdAtencion'); 
            $table->dateTime('FechaRegistro');
            $table->unsignedBigInteger('IdUsuario');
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
        Schema::connection('sigh')->dropIfExists('CamasDetalleOxVen');
    }
}
