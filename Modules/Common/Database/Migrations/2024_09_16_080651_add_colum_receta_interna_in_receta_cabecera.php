<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumRecetaInternaInRecetaCabecera extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->boolean('RecetaInterna')->default(false);
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->dropColumn('RecetaInterna');
        });
    }
}
