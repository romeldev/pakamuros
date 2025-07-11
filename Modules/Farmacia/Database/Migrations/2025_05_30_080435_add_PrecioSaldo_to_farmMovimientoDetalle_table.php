<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPrecioSaldoToFarmMovimientoDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //add raw column type money to farmMovimientoDetalle table nullable
        DB::connection('sigh')->statement('ALTER TABLE farmMovimientoDetalle ADD PrecioSaldo MONEY NULL');
        DB::connection('sigh')->statement('ALTER TABLE farmMovimientoDetalle ADD PrecioIngresado MONEY NULL');
        DB::connection('sigh')->table('farmMovimientoDetalle')->update(['PrecioSaldo' => DB::raw('Precio'), 'PrecioIngresado' => DB::raw('Precio')]);
        DB::connection('sigh')->statement('ALTER TABLE farmMovimientoDetalle ALTER COLUMN PrecioSaldo MONEY NOT NULL');
        DB::connection('sigh')->statement('ALTER TABLE farmMovimientoDetalle ALTER COLUMN PrecioIngresado MONEY NOT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //remove column PrecioSaldo from farmMovimientoDetalle table
        Schema::connection('sigh')->table('farmMovimientoDetalle', function (Blueprint $table) {
            $table->dropColumn(['PrecioSaldo', 'PrecioIngresado']);
        });
    }
}
