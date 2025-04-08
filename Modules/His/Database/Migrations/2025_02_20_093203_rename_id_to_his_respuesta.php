<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameIdToHisRespuesta extends Migration
{

    public function up()
    {
        Schema::table('HisRespuesta', function (Blueprint $table) {
            $table->renameColumn('Id','IdHis');
        });
    
    }


    public function down()
    {
        Schema::table('HisRespuesta', function (Blueprint $table) {
            $table->renameColumn('IdHis','Id');
        });
    }
}
