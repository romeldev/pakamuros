<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddConOxiConVentiToCamasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('camas', function (Blueprint $table) {
            $table->integer('IdCamasConOxigeno')->nullable();
            $table->integer('IdCamasConVentilador')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('camas', function (Blueprint $table) {
            $table->dropColumn('IdCamasConOxigeno');
            $table->dropColumn('IdCamasConVentilador');
        });
    }
}
