<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRQExamenesFisicoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQExamenesFisico', function (Blueprint $table) {
            $table->id('IdExamenFisico');
            $table->foreignId('IdSeguimiento')->constrained('CqxRQSeguimientos','IdSeguimiento');
            $table->longText('CitaExamenClinico')->nullable();
            $table->string('TriajeEdad')->nullable();
            $table->string('TriajePresion')->nullable();
            $table->string('TriajeTalla')->nullable();
            $table->string('TriajeTemperatura')->nullable();
            $table->string('TriajePeso')->nullable();
            $table->dateTime('TriajeFecha')->nullable();
            $table->string('TriajePulso')->nullable();
            $table->string('TriajeFrecRespiratoria')->nullable();
            $table->string('TriajePerimCefalico')->nullable();
            $table->string('TriajeFrecCardiaca')->nullable();
            $table->string('TriajeSaturacion')->nullable();
            $table->unsignedBigInteger('CondicionMaterna')->default(0);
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
        Schema::dropIfExists('CqxRQExamenesFisico');
    }
}
