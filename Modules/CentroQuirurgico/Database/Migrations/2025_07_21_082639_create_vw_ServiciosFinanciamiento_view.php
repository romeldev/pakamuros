<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVwServiciosFinanciamientoView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement(
            "CREATE VIEW vw_ServiciosFinanciamiento AS
            SELECT
                ff.IdFuenteFinanciamiento,
                ff.IdTipoFinanciamiento,
                fact.Codigo,
                fact.Nombre
            FROM dbo.FuentesFinanciamiento AS ff
            INNER JOIN dbo.TiposFinanciamiento AS tf
                ON tf.IdTipoFinanciamiento = ff.IdTipoFinanciamiento
            INNER JOIN dbo.FactCatalogoServiciosHosp AS facthosp
                ON facthosp.IdTipoFinanciamiento = tf.IdTipoFinanciamiento
            INNER JOIN dbo.FactCatalogoServicios AS fact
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
        DB::connection('sigh')->statement('DROP VIEW IF EXISTS vw_ServiciosFinanciamiento');
    }
}
