<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPlantillaToOrdenLaboratorio extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->unsignedBigInteger('ExamenPlantilla_id')->nullable();
            $table->boolean('child')->default(true);
            $table->foreign('ExamenPlantilla_id')->references('IdExamenPlantilla')->on('ExamenPlantillas');
        });
        Schema::table('Examenes', function (Blueprint $table) {
            $table->unsignedBigInteger('examen_id')->nullable();
            $table->boolean('child')->default(true);
            $table->foreign('examen_id')->references('IdExamen')->on('Examenes');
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
            $table->dropForeign(['ExamenPlantilla_id']);
            $table->dropColumn('ExamenPlantilla_id');
            $table->dropColumn('child');
        });
        Schema::table('Examenes', function (Blueprint $table) {
            $table->dropForeign(['examen_id']);
            $table->dropColumn('examen_id');
            $table->dropColumn('child');
        });
    }
}
