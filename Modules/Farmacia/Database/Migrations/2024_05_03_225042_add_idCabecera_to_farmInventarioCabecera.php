<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdCabeceraToFarmInventarioCabecera extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FarmInventarioCabecera', function (Blueprint $table) {
            $table->bigInteger('idCabecera')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FarmInventarioCabecera', function (Blueprint $table) {
            $table->dropColumn('idCabecera');
        });
    }
}
