<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVwServiciosFinanciamientoReportesActualView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("
        IF NOT EXISTS (
            SELECT * FROM sys.views WHERE object_id = OBJECT_ID(N'[dbo].[vw_ServiciosFinanciamiento]')
        )
        EXEC('
            CREATE VIEW [dbo].[vw_ServiciosFinanciamiento] AS
            SELECT
                ff.IdFuenteFinanciamiento,
                ff.IdTipoFinanciamiento,
                fact.IdProducto,
                fact.Codigo,
                fact.Nombre
            FROM dbo.FuentesFinanciamiento AS ff
            INNER JOIN dbo.FuentesFinanciamientoTarifas AS tf
                ON tf.idFuenteFinanciamiento = ff.idFuenteFinanciamiento
            INNER JOIN dbo.FactCatalogoServiciosHosp AS facthosp
                ON facthosp.IdTipoFinanciamiento = tf.IdTipoFinanciamiento
            INNER JOIN dbo.FactCatalogoServicios AS fact
                ON fact.IdProducto = facthosp.IdProducto
        ')
    ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')
            ->statement('DROP VIEW IF EXISTS vw_ServiciosFinanciamiento');
    }
}
