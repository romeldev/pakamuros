<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEmpleadosRhTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            $table->boolean('Asistencial')->default(false);
            $table->integer('IdDistrito')->nullable();

            $table->foreign('IdDistrito')->references('IdDistrito')->on('Distritos');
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
        Schema::connection('sigh')->table('Empleados', function (Blueprint $table) {
            $table->dropColumn('Asistencial');
            $table->dropForeign(['IdDistrito']);
            $table->dropColumn('IdDistrito');
        });
    }

    public function seed()
    {
        DB::connection('sigh')->statement("UPDATE e
                SET e.Asistencial = CASE 
                    WHEN m.idEmpleado IS NOT NULL THEN 1
                    ELSE 0
                END
            FROM Empleados e
            LEFT JOIN Medicos m ON m.idEmpleado = e.IdEmpleado
        ");
    }
}
