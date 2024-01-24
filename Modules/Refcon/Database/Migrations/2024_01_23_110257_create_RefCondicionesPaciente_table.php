<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefCondicionesPacienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefCondicionesPaciente', function (Blueprint $table) {
            $table->string('IdCondicionPaciente');
            $table->string('Descripcion');

            $table->primary('IdCondicionPaciente');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefCondicionesPaciente');
    }
}
