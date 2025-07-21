<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsHabitosNocivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsHabitosNocivos', function (Blueprint $table) {
            $table->id('IdHabitoNocivo');
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdResponsable')->nullable();
            $table->string('Tabaco')->nullable();
            $table->string('Cafe')->nullable();
            $table->string('Alcohol')->nullable();
            $table->string('Drogas')->nullable();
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
        Schema::dropIfExists('ObsHabitosNocivos');
    }
}
