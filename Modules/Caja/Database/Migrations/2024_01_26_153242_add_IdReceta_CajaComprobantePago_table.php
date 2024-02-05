<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdRecetaCajaComprobantePagoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CajaComprobantesPago', function (Blueprint $table) {
            $table->integer('IdReceta')->nullable()->after('IdOrdenPago');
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
            $table->dropColumn('IdReceta');
        });
    }
}
