<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixFarmSaldoDetalladoView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("ALTER VIEW FarmSaldoDetalladoView AS
        SELECT *, RTRIM(Lote) as LoteTrim
        FROM farmSaldoDetallado;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("ALTER VIEW FarmSaldoDetalladoView AS
        SELECT *, RTRIM(Lote) as LoteTrim
        FROM farmMovimientoDetalle;");
    }
}
