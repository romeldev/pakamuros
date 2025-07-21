<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFechaUltimoResultadoHbInHisAtencion extends Migration
{

    public function up()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->date('FechaUltimoResultadoHb')->nullable();
            $table->unsignedBigInteger('IdPrueba')->nullable();
        });
    }


    public function down()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->dropColumn('FechaUltimoResultadoHb');
            $table->dropColumn('IdPrueba');
        });
    }
}
