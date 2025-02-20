<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeCodigoTurnos extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('Turnos', function (Blueprint $table) {
            $table->string('Codigo',6)->change();
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('Turnos', function (Blueprint $table) {
            $table->string('Codigo',3)->change();
        });
    }
}
