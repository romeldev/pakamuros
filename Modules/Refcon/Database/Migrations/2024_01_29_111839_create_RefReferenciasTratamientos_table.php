<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefReferenciasTratamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefReferenciasTratamientos', function (Blueprint $table) {
            $table->id('IdReferenciaTratamiento');
            $table->foreignId('IdReferencia')->constrained('RefReferencias', 'IdReferencia')->onDelete('cascade');
            $table->integer('Numero');
            $table->string('Codigo');
            $table->integer('Cantidad')->nullable();
            $table->string('Frecuencia')->nullable();
            $table->integer('Periodo')->nullable();
            $table->foreignId('IdUnidadTiempo')->nullable()->constrained('RefUnidadesTiempo', 'IdUnidadTiempo');
            $table->string('CodigoDx');
            $table->integer('NumeroDx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefReferenciasTratamientos');
    }
}
