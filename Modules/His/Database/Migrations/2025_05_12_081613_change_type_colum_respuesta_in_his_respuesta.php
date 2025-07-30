<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTypeColumRespuestaInHisRespuesta extends Migration
{

    public function up()
    {
        Schema::table('HisRespuesta', function (Blueprint $table) {
            $table->text('Respuesta')->change();
        });
    }


    public function down()
    {
        Schema::table('HisRespuesta', function (Blueprint $table) {
            $table->string('Respuesta')->change();
        });
    }
}
