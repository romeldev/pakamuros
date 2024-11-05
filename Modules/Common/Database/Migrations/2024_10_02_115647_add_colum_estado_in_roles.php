<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumEstadoInRoles extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('Roles', function (Blueprint $table) {
            $table->boolean('Estado')->default(true);
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('roles', function (Blueprint $table) {
            $table->dropColumn('Estado');
        });
    }
}
