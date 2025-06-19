<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumCodigoHisInFactCatalogoServicios extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('FactCatalogoServicios', function (Blueprint $table) {
            $table->string('CodigoHis',10)->nullable()->index();

        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('FactCatalogoServicios', function (Blueprint $table) {
            $table->dropColumn('CodigoHis');
        });
    }
}
