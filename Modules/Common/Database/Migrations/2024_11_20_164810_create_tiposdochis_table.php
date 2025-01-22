<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTiposdochisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TiposDocHIS', function (Blueprint $table) {
            $table->integer('IdDocHis')->primary();
            $table->string('Codigo', 50);
            $table->string('Descripcion', 255);
            $table->integer('fg_estado');
            $table->integer('longitud')->nullable();
            $table->integer('TipoCaracter')->nullable();
            $table->integer('TipoLongitud')->nullable();
            $table->integer('IdFuncion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tiposdochis');
    }
}
