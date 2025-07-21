<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsFisiologicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsFisiologicos', function (Blueprint $table) {
            $table->id('IdFisiologico');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdResponsable')->nullable();
            $table->string('Menarquia')->nullable();
            $table->string('RegimenCatamenial')->nullable();
            $table->string('Dismenorrea')->nullable();
            $table->string('Disparunia')->nullable();
            $table->string('Colporragia')->nullable();
            $table->string('PRelacionSexual')->nullable();
            $table->string('ParejaSexual')->nullable();
            $table->string('URelacionSexual')->nullable();
            $table->string('MetodosAnticonceptivos')->nullable();
            $table->string('VacunaAntitetanica')->nullable();
            $table->string('Papanicolau')->nullable();
            $table->string('AtencionPreNatal')->nullable();
            $table->string('EstablecimientoAtencionAPN')->nullable();
            $table->string('ManipEmpirica')->nullable();
            $table->datetime('FechaRegistro')->nullable();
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
        Schema::dropIfExists('ObsFisiologicos');
    }
}
