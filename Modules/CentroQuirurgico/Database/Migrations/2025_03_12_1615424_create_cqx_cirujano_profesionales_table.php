<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxCirujanoProfesionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_cirujano_profesionales', function (Blueprint $table) {
            $table->id('IdCirujanoProfesional');
            $table->foreignId('IdReporteCirujano')->constrained('cqx_reportes_cirujano', 'IdReporteCirujano', 'IdReporteCirujano');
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
        Schema::dropIfExists('cqx_cirujano_profesionales');
    }
}
