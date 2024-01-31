<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmpleadosEspecialidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EmpleadosEspecialidades', function (Blueprint $table) {
            $table->foreignId('IdEmpleado');
            $table->foreignId('IdEspecialidad')->constrained('CatalogoEspecialidades', 'IdEspecialidad');
            $table->primary(['IdEmpleado', 'IdEspecialidad']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EmpleadosEspecialidades');
    }
}
