<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumHallazgoInProcOrdenes extends Migration
{

    public function up()
    {
        Schema::table('ProcOrdenes', function (Blueprint $table) {
            $table->text('Hallazgo')->nullable();
        });
    }


    public function down()
    {
        Schema::table('ProcOrdenes', function (Blueprint $table) {
            $table->dropColumn('Hallazgo');
        });
    }
}
