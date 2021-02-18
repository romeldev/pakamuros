<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFechaHoraTomaPruebaToExamenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->date('FechaTomaPrueba')->nullable();
            $table->time('HoraTomaPrueba')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->dropColumn('FechaTomaPrueba');
            $table->dropColumn('HoraTomaPrueba');
        });
    }
}
