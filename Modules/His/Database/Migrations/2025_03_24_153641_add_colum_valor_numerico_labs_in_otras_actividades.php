<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumValorNumericoLabsInOtrasActividades extends Migration
{

    public function up()
    {
        Schema::table('OtrasActividades', function (Blueprint $table) {
            $table->string('ValorNumericoLabs',11)->nullable();
        });
    }

    public function down()
    {
        Schema::table('OtrasActividades', function (Blueprint $table) {
            $table->dropColumn('ValorNumericoLabs');
        });
    }
}
