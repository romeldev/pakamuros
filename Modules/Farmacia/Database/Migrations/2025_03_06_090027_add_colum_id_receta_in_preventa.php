<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumIdRecetaInPreventa extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('farmPreVenta', function (Blueprint $table) {
            $table->unsignedInteger('IdReceta')->nullable();

            $table->foreign('IdReceta')->references('idReceta')->on('RecetaCabecera');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('farmPreVenta', function (Blueprint $table) {
            $table->dropForeign(['IdReceta']);
            $table->dropColumn('IdReceta');
        });
    }
}
