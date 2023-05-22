<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReportePersonalizadoToOrdenLaboratorio extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ExamenPlantillas', function (Blueprint $table) {
            $table->string('custom_view')->nullable();
        });
        Schema::table('Examenes', function (Blueprint $table) {
            $table->string('custom_view')->nullable();
            $table->string('clave_e')->nullable();
        });
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->string('clave_p')->nullable();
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
            $table->dropColumn('custom_view');
        });
        Schema::table('Examenes', function (Blueprint $table) {
            $table->dropColumn('custom_view');
            $table->dropColumn('clave_e')->nullable();
        });
        Schema::table('Pruebas', function (Blueprint $table) {
            $table->dropColumn('clave_p')->nullable();
        });
    }
}
