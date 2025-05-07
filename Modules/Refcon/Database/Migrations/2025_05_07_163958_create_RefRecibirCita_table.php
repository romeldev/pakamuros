<?php

use Doctrine\DBAL\Schema\Index;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefRecibirCitaTable extends Migration
{

    public function up()
    {
        Schema::create('RefRecibirCita', function (Blueprint $table) {
            $table->increments('IdRecibirCita');
            $table->string('CodigoIpress', 8);
            $table->unsignedInteger('IdReferencia');
            $table->unsignedInteger('IdServicio');
            $table->date('Fecha');
            $table->string('Hora', 5);
            $table->string('Turno', 1);
            $table->unsignedInteger('IdMedico');
            $table->unsignedInteger('IdEmpleado');
            $table->text('Trama');
            $table->dateTime('FechaRegistro');

            $table->index('IdReferencia');
            $table->index('IdServicio');
            $table->index('IdEmpleado');
        });
    }


    public function down()
    {
        Schema::dropIfExists('RefRecibirCita');
    }
}
