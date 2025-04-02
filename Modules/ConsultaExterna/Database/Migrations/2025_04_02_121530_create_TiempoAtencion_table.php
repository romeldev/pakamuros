<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTiempoAtencionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('TiempoAtencion', function (Blueprint $table) {
            $table->increments('IdTiempoAtencion');
            $table->string('TipoRecurso');
            $table->integer('IdRecurso');
            $table->boolean('UsuarioUnico')->default(true);
            $table->integer('IdUsuarioInicio');
            $table->dateTime('FechaInicio');
            $table->integer('IdUsuarioFin')->nullable();
            $table->dateTime('FechaFin')->nullable();
            $table->integer('Duracion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('TiempoAtencion');
    }
}
