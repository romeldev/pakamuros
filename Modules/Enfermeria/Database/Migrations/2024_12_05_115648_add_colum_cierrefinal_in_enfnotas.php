<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumCierreFinalInEnfNotas extends Migration
{

    public function up()
    {
            Schema::table('EnfNotas', function (Blueprint $table) {
                $table->boolean('CierreFinal')->nullable()->default(false);

        });
    }


    public function down()
    {
        Schema::table('EnfNotas', function (Blueprint $table) {
            $table->dropColumn('CierreFinal');
        });
    }
}
