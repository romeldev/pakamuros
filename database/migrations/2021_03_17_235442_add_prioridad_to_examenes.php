<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrioridadToExamenes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->integer('prioridad')->default(1);
        });
        Schema::table('Examenes', function (Blueprint $table) {
            $table->integer('prioridad')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->dropColumn('prioridad');
        });
        Schema::table('Examenes', function (Blueprint $table) {
            $table->dropColumn('prioridad');
        });
    }
}
