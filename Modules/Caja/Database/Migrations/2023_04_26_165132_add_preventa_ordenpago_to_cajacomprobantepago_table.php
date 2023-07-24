<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPreventaOrdenpagoToCajacomprobantepagoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CajaComprobantesPago', function (Blueprint $table) {
            $table->string('IdPreventa')->nullable()->after('idFarmacia');
            $table->string('IdOrdenPago')->nullable()->after('IdPreventa');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('CajaComprobantesPago', function (Blueprint $table) {
            $table->dropColumn('IdPreventa');
            $table->dropColumn('IdOrdenPago');
        });
    }
}
