<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumInHisDiagnosticos extends Migration
{

    public function up()
    {
        Schema::table('HisDiagnosticos', function (Blueprint $table) {
            $table->string('TipoItem',10)->nullable();
            $table->string('CodigoLote',20)->nullable();
        });
    }


    public function down()
    {
        Schema::table('HisDiagnosticos', function (Blueprint $table) {
            $table->dropColumn('TipoItem');
            $table->dropColumn('CodigoLote');
        });
    }
}
