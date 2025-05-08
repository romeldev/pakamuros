<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefRecibirCitaTable extends Migration
{

    public function up()
    {
        Schema::create('RefRecibirCita', function (Blueprint $table) {
            $table->id('IdRecibirCita');
            $table->foreignId('IdCuenta')->nullable();
            $table->string('CodigoIpress', 8);
            $table->foreignId('IdReferencia');
            $table->string('NroReferencia', 20)->nullable();
            $table->foreignId('IdServicio');
            $table->date('Fecha');
            $table->string('Hora', 5);
            $table->string('Turno', 1);
            $table->foreignId('IdEmpleadoMedico');
            $table->foreignId('IdEmpleadoRegistra');
            $table->text('Trama');
            $table->dateTime('FechaRegistro');

        });
    }


    public function down()
    {
        Schema::dropIfExists('RefRecibirCita');
    }
}
