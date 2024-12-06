<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmpleadoLugarTrabajoAreaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('EmpleadoLugarTrabajoArea', function (Blueprint $table) {
            $table->integer('EmpleadoId'); // FK del empleado
            $table->unsignedBigInteger('IdAreaTrabajo')->nullable(); // FK del área de trabajo
            $table->unsignedBigInteger('IdNivelArea')->nullable(); // FK del área de trabajo

            // Claves foráneas
            $table->foreign('EmpleadoId')->references('IdEmpleado')->on('Empleados')->onDelete('cascade');
            $table->foreign('IdAreaTrabajo')->references('IdNodo')->on('Organigrama')->onDelete('cascade');
            // $table->foreign('IdNivelArea')->references('IdTipoArea')->on('TipoArea')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('EmpleadoLugarTrabajoArea');
    }
}
