<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumEsProcedimientoInServiciosTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->boolean('EsProcedimiento')->default(false);
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->dropColumn('EsProcedimiento')->default(false);
        });
    }
}
