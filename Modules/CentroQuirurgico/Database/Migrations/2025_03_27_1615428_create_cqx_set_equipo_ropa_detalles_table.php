<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxSetEquipoRopaDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_SetEquipoRopaDetalles', function (Blueprint $table) {
            $table->id('IdSetEquipoRopaDetalles');
          //  $table->foreignId('IdSetMateriales');
            $table->foreignId('IdInstrumentoEnfermeria');
            $table->Integer('Cantidad')->nullable();
            $table->string('Contenido')->nullable();
            $table->string('Observaciones')->nullable();
            $table->string('Nombre')->nullable();
            $table->Integer('TotalPiezas')->nullable();
            $table->dateTime('FechaCreacion')->nullable();
            $table->foreignId('IdSetEquipoRopa')->nullable();
            $table->string('Procedencia')->nullable();
           // $table->foreignId('IdInstrumento');
         //   $table->foreignId('IdProcedencia');
           // $table->foreignId('IdTipoInstrumento');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_SetEquipoRopaDetalles');
    }
}
