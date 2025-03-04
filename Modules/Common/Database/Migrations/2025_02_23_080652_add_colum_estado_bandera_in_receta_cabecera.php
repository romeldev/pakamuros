<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumEstadoBanderaInRecetaCabecera extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->integer('EstadoBandera')->default(false);
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->dropColumn('EstadoBandera');
        });
    }
}
