<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterconsultasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interconsultas', function (Blueprint $table) {
            $table->id('IdInterconsulta');
            $table->foreignId('IdAtencion');
            $table->integer('Estado');
            $table->foreignId('IdEstancia');
            $table->foreignId('IdServicio');
            $table->foreignId('IdMedico');
            $table->text('MotivoSolicitud')->nullable();
            $table->text('MotivoRespuesta')->nullable();
            $table->datetime('FechaSolicitud');
            $table->datetime('FechaRespuesta')->nullable();
            $table->json('Consulta')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('interconsultas');
    }
}
