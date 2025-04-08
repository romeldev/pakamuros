<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccionToHisRespuesta extends Migration
{

    public function up()
    {
        Schema::table('HisRespuesta', function (Blueprint $table) {
            $table->dropPrimary(['Id']);
            $table->string('Accion',1)->default('R');
        });
    }


    public function down()
    {
        Schema::table('HisRespuesta', function (Blueprint $table) {          
            $table->dropColumn('Accion');
            $table->primary('Id');
        });
    }
}
