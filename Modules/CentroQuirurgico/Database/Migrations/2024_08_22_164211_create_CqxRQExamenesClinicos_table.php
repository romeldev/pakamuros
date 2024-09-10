<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRQExamenesClinicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQExamenesClinicos', function (Blueprint $table) {
            $table->id('IdExamenClinico');
            $table->foreignId('IdSeguimiento')->constrained('CqxRQSeguimientos','IdSeguimiento');
            $table->boolean('AperturaBucal')->nullable();
            $table->string('ProfusionMandibular')->nullable();
            $table->boolean('DistanciaTiromentoniana')->nullable();
            $table->boolean('Retrognatia')->nullable();
            $table->boolean('MovilidadCervical')->nullable();
            $table->string('Mallampati')->nullable();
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
        Schema::dropIfExists('CqxRQExamenesClinicos');
    }
}
