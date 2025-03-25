<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateDepartamentosHospitalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('DepartamentosHospital', function (Blueprint $table) {
            $table->integer('IdJefe')->nullable();
            $table->foreign('IdJefe')->references('IdEmpleado')->on('Empleados');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('DepartamentosHospital', function (Blueprint $table) {
            $table->dropForeign(['IdJefe']);
            $table->dropColumn('IdJefe');
        });
    }
}
