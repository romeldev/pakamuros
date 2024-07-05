<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBhDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfBhDetalle', function (Blueprint $table) {
            $table->bigIncrements('IdBhDetalle');
            $table->unsignedBigInteger('IdBalanceHidrico');
            $table->integer('IdParametro');
            $table->string('Descripcion');
            $table->decimal('Valor', 8, 2); 
            $table->string('Turno',1);
            $table->dateTime('Fecha');
            $table->integer('IdUsuario');

            $table->foreign('IdBalanceHidrico')->references('IdBalanceHidrico')->on('EnfBalanceHidrico')->onDelete('cascade');
            $table->foreign('IdParametro')->references('IdParametro')->on('EnfBhParametros'); 

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfBhDetalle');
    }
}
