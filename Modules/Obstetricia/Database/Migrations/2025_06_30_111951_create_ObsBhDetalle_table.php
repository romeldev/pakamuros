<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsBhDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsBhDetalle', function (Blueprint $table) {
            $table->bigIncrements('IdBhDetalle');
            $table->unsignedBigInteger('IdBalanceHidrico');
            $table->integer('IdParametro');
            $table->string('Descripcion');
            $table->decimal('Valor', 9, 3); 
            $table->string('Turno',1);
            $table->dateTime('Fecha');
            $table->integer('IdUsuario');
            $table->foreign('IdBalanceHidrico')->references('IdBalanceHidrico')->on('ObsBalanceHidrico')->onDelete('cascade');
            $table->foreign('IdParametro')->references('IdParametro')->on('ObsBhParametros'); 

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsBhDetalle');
    }
}
