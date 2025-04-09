<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddForeignToHisRespuesta extends Migration
{

    public function up()
    {
        Schema::table('HisRespuesta', function (Blueprint $table) {
            $table->unsignedInteger('IdHis')->change();
            $table->unsignedInteger('IdEmpleado')->nullable();
            $table->dateTime('Fecha')->nullable();
            $table->foreign('IdHis')->references('Id')->on('HisAtenciones');
        });
    }


    public function down()
    {
        Schema::table('HisRespuesta', function (Blueprint $table) {
            $table->dropForeign(['IdHis']);
            $table->dropColumn('IdEmpleado');
            $table->dropColumn('Fecha');
        });
    }
}
