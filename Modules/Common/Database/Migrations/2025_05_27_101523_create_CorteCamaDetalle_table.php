<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCorteCamaDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('CorteCamaDetalle', function (Blueprint $table) {
            $table->id('IdCorteCamaDetalle'); // Clave primaria
            $table->unsignedBigInteger('IdCorteCama');
            $table->unsignedBigInteger('IdCama');
            $table->unsignedBigInteger('IdEstadoCama')->nullable();
            $table->unsignedBigInteger('IdServicioPropietario')->nullable();
            $table->unsignedBigInteger('IdServicioUbicacionActual')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('CorteCamaDetalle');
    }
}
