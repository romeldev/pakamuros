<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxReporteDetallesLvcsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_Reporte_Detalles_LVCS', function (Blueprint $table) {
            $table->id('IdReporteDetalle');
            $table->foreignId('IdReporte'); // asumiendo tabla relacionada
            $table->text('Contenido');
            $table->enum('Tipo', ['entrada', 'pausa', 'salida']);
            $table->boolean('Estado')->default(true); // Si es un estado binario (activo/inactivo)
    
            $table->dateTime('FechaCreacion')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_Reporte_Detalles_LVCS');
    }
}
