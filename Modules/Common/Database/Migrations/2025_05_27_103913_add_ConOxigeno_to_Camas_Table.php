<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddConOxigenoToCamasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('camas', function (Blueprint $table) {
            $table->boolean('ConOxigeno')->nullable();
            $table->boolean('ConVentilador')->nullable();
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
            $table->dropColumn('ConOxigeno');
            $table->dropColumn('ConVentilador');
        });
    }
}
