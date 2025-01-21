<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumInHisProcedimientos extends Migration
{

    public function up()
    {
        Schema::table('HisProcedimientos', function (Blueprint $table) {
            $table->string('TipoItem',10)->nullable();
            $table->string('CodigoLote',20)->nullable();
        });
    }


    public function down()
    {
        Schema::table('HisProcedimientos', function (Blueprint $table) {
            $table->dropColumn('TipoItem');
            $table->dropColumn('CodigoLote');
        });
    }
}
