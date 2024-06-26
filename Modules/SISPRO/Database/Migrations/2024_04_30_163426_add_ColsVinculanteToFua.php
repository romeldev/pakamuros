<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColsVinculanteToFua extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            $table->string('VincUdrAuto')->nullable();
            $table->string('VincLoteAuto')->nullable();
            $table->string('VincNroAuto')->nullable();
            $table->string('VincDisaFua')->nullable();
            $table->string('VincLoteFua')->nullable();
            $table->string('VincNroFua')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('', function (Blueprint $table) {
            $table->dropColumn('VincUdrAuto');
            $table->dropColumn('VincLoteAuto');
            $table->dropColumn('VincNroAuto');
            $table->dropColumn('VincDisaFua');
            $table->dropColumn('VincLoteFua');
            $table->dropColumn('VincNroFua');
        });
    }
}
