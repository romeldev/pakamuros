<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxAnestesiologoProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_anestesiologo_profesionales', function (Blueprint $table) {
            $table->id('IdAnestesiologoProfesional');
            $table->foreignId('IdReporteAnestesiologo')->constrained('cqx_reportes_anestesiologo', 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
            $table->foreignId('IdEmpleado');
            $table->string('Tipo'); // cirujano, anestesiologo, enfermeros, tec. enfermeros
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_anestesiologo_profesionales');
    }
}
