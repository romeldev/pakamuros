<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCondicionMaternaToAtencionesCE extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_sigh_externa')->table('atencionesCE', function (Blueprint $table) {
            $table->boolean('CondicionMaterna')->default(false);



        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_sigh_externa')->table('atencionesCE', function (Blueprint $table) {
            $table->dropColumn('CondicionMaterna');
        });
    }
}
