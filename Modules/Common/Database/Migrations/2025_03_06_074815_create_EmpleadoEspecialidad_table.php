<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmpleadoEspecialidadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('EmpleadoEspecialidad', function (Blueprint $table) {
            $table->integer('IdEmpleado');
            $table->integer('IdEspecialidad');
            $table->foreign('IdEmpleado')->references('IdEmpleado')->on('Empleados')->onDelete('cascade');
            $table->foreign('IdEspecialidad')->references('IdEspecialidad')->on('Especialidades');
            $table->primary(['IdEmpleado', 'IdEspecialidad']);
        });

        $this->seed();

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('EmpleadoEspecialidad');
    }

    public function seed()
    {
        DB::connection('sigh')->statement("DELETE FROM EmpleadoEspecialidad;");
        DB::connection('sigh')->statement("INSERT INTO EmpleadoEspecialidad(IdEmpleado, IdEspecialidad)
            SELECT DISTINCT m.IdEmpleado, me.IdEspecialidad FROM MedicosEspecialidad AS me
            LEFT JOIN Medicos AS m ON m.IdMedico = me.IdMedico
            LEFT JOIN Empleados AS e ON e.IdEmpleado = m.IdEmpleado;"
        );
    }
}
