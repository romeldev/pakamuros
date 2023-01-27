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
            $table->foreignId('IdPaciente');
            $table->integer('Estado');

            $table->foreignId('IdServicioS');
            $table->foreignId('IdEspecialidadS');
            $table->foreignId('IdMedicoS');
            $table->text('ResumenS')->nullable();
            $table->foreignId('IdInterconsultaMotivo')->constrained('interconsulta_motivos', 'IdInterconsultaMotivo');;
            $table->datetime('FechaS');

            $table->foreignId('IdEspecialidadR')->nullable();
            $table->foreignId('IdMedicoR')->nullable();
            $table->datetime('FechaR')->nullable();
            $table->text('ConsultaR')->nullable();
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
