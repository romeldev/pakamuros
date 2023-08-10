<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePeriodosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('periodos', function (Blueprint $table) {
            $table->id('IdPeriodo');
            $table->string('Anio');
            $table->string('Mes');
            $table->string('FechaApertura');
            $table->string('FechaCierre')->nullable();
            $table->foreignId('IdUsuarioApertura')->nullable();
            $table->foreignId('IdUsuarioCierre')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('periodos');
    }
}
