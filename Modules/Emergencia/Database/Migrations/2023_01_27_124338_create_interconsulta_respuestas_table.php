<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterconsultaRespuestasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interconsulta_respuestas', function (Blueprint $table) {
            $table->id('IdInterconsultaRespuesta');
            $table->foreignId('IdInterconsulta')->constrained('interconsultas', 'IdInterconsulta');
            $table->datetime('Fecha')->nullable();
            $table->text('Hallazgos')->nullable();
            $table->text('Sugerencias')->nullable();
            $table->foreignId('IdMedico');
            $table->foreignId('IdTipoInterconsulta');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('interconsulta_respuestas');
    }
}
