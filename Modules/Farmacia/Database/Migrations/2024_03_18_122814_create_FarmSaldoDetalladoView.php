<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFarmSaldoDetalladoView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE VIEW FarmSaldoDetalladoView AS
        SELECT *, RTRIM(Lote) as LoteTrim
        FROM farmMovimientoDetalle;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW FarmSaldoDetalladoView");
    }
}
