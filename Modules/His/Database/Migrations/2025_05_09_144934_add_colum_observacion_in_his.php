<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumObservacionInHis extends Migration
{

    public function up()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->string('Observacion')->nullable();
        });
    }


    public function down()
    {
        Schema::table('HisAtenciones', function (Blueprint $table) {
            $table->dropColumn('Observacion');
        });
    }
}
