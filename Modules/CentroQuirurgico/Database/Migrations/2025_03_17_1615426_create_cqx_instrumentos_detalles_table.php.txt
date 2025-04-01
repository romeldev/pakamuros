<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxInstrumentosDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_instrumento_detalles', function (Blueprint $table) {
            $table->id('IdInstrumentoDetalle');
            $table->foreignId('IdProgramacion');
            $table->foreignId('IdInstrumento');
            $table->foreignId('IdTipoInstrumento');
            $table->Integer('Cantidad')->nullable();
            $table->string('Observaciones'); 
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
        Schema::dropIfExists('cqx_instrumento_detalles');
    }
}
