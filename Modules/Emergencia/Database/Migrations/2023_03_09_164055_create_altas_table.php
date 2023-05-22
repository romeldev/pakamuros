<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAltasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('altas', function (Blueprint $table) {
            $table->id('IdAlta');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdTipo')->nullable();
            $table->foreignId('IdDestino')->nullable();
            $table->foreignId('IdCondicion')->nullable();
            $table->foreignId('IdMedico')->nullable();
            $table->datetime('Fecha')->nullable();
            $table->string('Pronostico')->nullable();
            $table->json('OpQuirurgicas')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('altas');
    }
}
