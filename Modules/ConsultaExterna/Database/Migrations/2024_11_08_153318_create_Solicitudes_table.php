<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Solicitudes', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('IdAtencion');
            $table->integer('IdEmpleado');
            $table->integer('Estado')->nullable();
            $table->datetime('FechaTermino')->nullable();

           

            $table->index('IdAtencion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Solicitudes');
    }
}
