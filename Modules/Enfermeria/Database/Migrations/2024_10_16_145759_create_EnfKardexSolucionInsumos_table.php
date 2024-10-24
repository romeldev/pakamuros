<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexSolucionInsumosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexSolucionInsumos', function (Blueprint $table) {
            $table->id('IdSolucionInsumo');
            $table->foreignId('IdSolucion')->references('IdSolucion')->on('EnfKardexSoluciones');
            $table->unsignedBigInteger('IdInsumo');
            $table->float('Cantidad');
            $table->string('Unidad');
            $table->float('Precio');
            $table->float('Total');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexSolucionInsumos');
    }
}
