<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumToleranciaVigenciaRecetaInServicios extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->integer('ToleranciaVigenciaReceta')->default(0);
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('Servicios', function (Blueprint $table) {
            $table->dropColumn('ToleranciaVigenciaReceta');
        });
    }
}
