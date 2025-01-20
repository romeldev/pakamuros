<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumEstadoHisAtenciones extends Migration
{

    public function up()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->dropColumn('Estado');
        });

        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->unsignedInteger('IdEstado')->default(1);

            $table->foreign('IdEstado')->references('Id')->on('HisEstados');
        });
    }

    public function down()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->dropColumn('IdEstado');
        });

        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->string('Estado',1)->default('1');
        });
    }
}
