<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrigenToHgjFacturacionElectronicaControl extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_sigh')->table('HGJ_FACTURACION_ELECTRONICA_CONTROL', function (Blueprint $table) {
            $table->string('origen')
                ->after('id')
                ->default('CAJA')
                ->comment('Origen del comprobante');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_sigh')->table('HGJ_FACTURACION_ELECTRONICA_CONTROL', function (Blueprint $table) {
            $table->dropColumn('origen');
        });
    }
}
