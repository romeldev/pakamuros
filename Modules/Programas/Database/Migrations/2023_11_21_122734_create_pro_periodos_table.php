<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProPeriodosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pro_periodos', function (Blueprint $table) {
            $table->id('IdPeriodo');
            $table->foreignId('IdPrograma')->constrained('pro_programas', 'IdPrograma');
            $table->datetime('FechaApertura');
            $table->datetime('FechaCierre')->nullable();
            $table->foreignId('IdAtencionApertura');
            $table->foreignId('IdAtencionCierre')->nullable();
            $table->foreignId('IdPaciente')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pro_periodos');
    }
}
