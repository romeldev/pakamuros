<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVwServiciosFinanciamientoReportesView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            "CREATE VIEW vw_ServiciosFinanciamiento AS
            SELECT
                 ff.IdFuenteFinanciamiento,
                    ff.IdTipoFinanciamiento,
                    fact.IdProducto,
                    fact.Codigo,
                    fact.Nombre
            FROM sigh..FuentesFinanciamiento AS ff
            INNER JOIN sigh..TiposFinanciamiento AS tf
                ON tf.IdTipoFinanciamiento = ff.IdTipoFinanciamiento
            INNER JOIN sigh..FactCatalogoServiciosHosp AS facthosp
                ON facthosp.IdTipoFinanciamiento = tf.IdTipoFinanciamiento
            INNER JOIN CatalogoServiciosV AS fact
                ON fact.IdProducto = facthosp.IdProducto"
        );
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Verifica la compatibilidad de DROP VIEW IF EXISTS con tu versión de SQL Server
        DB::statement('DROP VIEW IF EXISTS vw_ServiciosFinanciamiento');
    }
}
