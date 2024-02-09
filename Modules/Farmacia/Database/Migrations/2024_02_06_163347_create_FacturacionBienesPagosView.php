<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFacturacionBienesPagosView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //create view FacturacionBienesPagosView
        DB::connection('sigh')->statement("CREATE VIEW FacturacionBienesPagosView AS
                        SELECT det.*, cab.MovNumero, cab.MovTipo
                        FROM FacturacionBienesPagos AS det
                        INNER JOIN FactOrdenesBienes AS cab ON det.IdOrden = cab.idOrden;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW FacturacionBienesPagosView");
    }
}
