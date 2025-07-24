<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterVwServiciosFinanciamientoReportesView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER VIEW [dbo].[vw_ServiciosFinanciamiento] AS
            SELECT
                 ff.IdFuenteFinanciamiento,
                    ff.IdTipoFinanciamiento,
                    fact.IdProducto,
                    fact.Codigo,
                    fact.Nombre
            FROM sigh..FuentesFinanciamiento AS ff
            INNER JOIN sigh..FuentesFinanciamientoTarifas AS tf
                ON tf.idFuenteFinanciamiento = ff.idFuenteFinanciamiento
            INNER JOIN sigh..FactCatalogoServiciosHosp AS facthosp
                ON facthosp.IdTipoFinanciamiento = tf.IdTipoFinanciamiento
            INNER JOIN CatalogoServiciosV AS fact
                ON fact.IdProducto = facthosp.IdProducto');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
