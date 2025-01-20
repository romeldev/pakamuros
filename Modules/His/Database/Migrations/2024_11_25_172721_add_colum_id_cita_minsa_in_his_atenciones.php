<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumIdCitaMinsaInHisAtenciones extends Migration
{

    public function up()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->string('IdCitaMinsa',20)->nullable();
        });
    }

    public function down()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->dropColumn('IdCitaMinsa');
        });
    }
}
