<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddColorToCajaEstadosComprobanteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CajaEstadosComprobante', function (Blueprint $table) {
            $table->string('Color')->nullable();
        });
        DB::connection('sigh')->table('CajaEstadosComprobante')->where('IdEstadoComprobante', 4)->update(['Color' => '#4caf50']);
        DB::connection('sigh')->table('CajaEstadosComprobante')->where('IdEstadoComprobante', 6)->update(['Color' => '#ff5252']);
        DB::connection('sigh')->table('CajaEstadosComprobante')->where('IdEstadoComprobante', 9)->update(['Color' => '#ff5252']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('CajaEstadosComprobante', function (Blueprint $table) {
            $table->dropColumn('Color');
        });
    }
}
