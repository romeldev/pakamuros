<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddComplicacionesReportesCirujano extends Migration  
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
            $table->string('TratamientoSOP')->nullable();
            $table->string('ComplicacionesSOP')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cqx_reportes_cirujano', function (Blueprint $table) {
            $table->dropColumn('TratamientoSOP');
            $table->dropColumn('ComplicacionesSOP');
        });
    }
}
