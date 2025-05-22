<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumTipoServicioInRefSolicitudes extends Migration
{

    public function up()
    {
        Schema::table('RefSolicitudes', function (Blueprint $table) {
            $table->unsignedInteger('TipoServicio')->default(1);
        });
    }


    public function down()
    {
        Schema::table('RefSolicitudes', function (Blueprint $table) {
            $table->dropColumn('TipoServicio');
        });
    }
}
