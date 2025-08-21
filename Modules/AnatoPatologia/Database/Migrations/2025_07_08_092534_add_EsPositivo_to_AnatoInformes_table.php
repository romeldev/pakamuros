<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddEsPositivoToAnatoInformesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AnatoInformes', function (Blueprint $table) {
            $table->boolean('EsPositivo')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('AnatoInformes', function (Blueprint $table) {
            $table->dropColumn('EsPositivo');
        });
    }
}
