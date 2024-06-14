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
        Schema::create('BhDetalle', function (Blueprint $table) {
            $table->bigIncrements('IdBhDetalle');
            $table->unsignedBigInteger('IdBalanceHIdrico');
            $table->integer('IdParametro');
            $table->string('Descripcion');
            $table->integer('Valor');
            $table->string('Turno',1);
            $table->dateTime('Fecha');
            $table->integer('IdUsuario');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('BhDetalle');
    }
}
