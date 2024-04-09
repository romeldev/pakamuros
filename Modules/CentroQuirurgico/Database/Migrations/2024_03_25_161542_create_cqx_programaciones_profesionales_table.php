<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxProgramacionesProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_programaciones_profesionales', function (Blueprint $table) {
            $table->id('IdProgramacionProfesional');
            $table->foreignId('IdProgramacion')->constrained('cqx_programaciones', 'IdProgramacion', 'IdProgramacion');
            $table->foreignId('IdEmpleado');
            $table->string('Tipo'); // cirujano, anestesiologo
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_programaciones_profesionales');
    }
}
