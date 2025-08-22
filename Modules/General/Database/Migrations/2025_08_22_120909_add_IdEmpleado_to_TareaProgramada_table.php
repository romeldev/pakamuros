<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdEmpleadoToTareaProgramadaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('TareasProgramadas', function (Blueprint $table) {
            if(!Schema::hasColumn('TareasProgramadas','IdEmpleado')){
                $table->unsignedBigInteger('IdEmpleado')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('TareasProgramadas', function (Blueprint $table) {
            if(!Schema::hasColumn('TareasProgramadas','IdEmpleado')){
                $table->dropColumn('IdEmpleado');
            }
        });
    }
}
