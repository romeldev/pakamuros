<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexRegistrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexRegistros', function (Blueprint $table) {
            $table->id('IdRegistro');
            $table->unsignedBigInteger('IdKardex');
            $table->string('TipoRecurso');
            $table->unsignedBigInteger('IdRecurso');
            $table->unsignedBigInteger('IdItem');
            $table->unsignedBigInteger('IdEmpleado');
            $table->dateTime('Fecha');
            $table->time('Hora');
            $table->integer('Cantidad');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexRegistros');
    }
}
