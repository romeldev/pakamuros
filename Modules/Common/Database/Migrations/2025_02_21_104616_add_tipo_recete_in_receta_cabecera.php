<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoReceteInRecetaCabecera extends Migration
{
    public function up()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->unsignedInteger('IdTipoRecetaAtencion')->nullable();
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            $table->dropColumn('IdTipoRecetaAtencion');
        });
    }
}
