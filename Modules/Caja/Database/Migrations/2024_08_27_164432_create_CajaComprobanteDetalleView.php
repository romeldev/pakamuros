<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCajaComprobanteDetalleView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        DB::connection("sigh")->statement("
        CREATE VIEW CajaComprobanteDetalleView AS
            SELECT d.*,
            CASE WHEN d.Tipo = 'B' THEN b.Nombre ELSE s.Nombre END AS Nombre,
            CASE WHEN d.Tipo = 'B' THEN b.Codigo ELSE s.Codigo END AS Codigo
            FROM CajaComprobanteDetalles AS d
            LEFT JOIN FactCatalogoBienesInsumos as b ON d.IdProducto = b.IdProducto  AND d.Tipo = 'B'
            LEFT JOIN FactCatalogoServicios AS s ON d.IdProducto = s.IdProducto AND d.Tipo = 'S'
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection("sigh")->statement("DROP VIEW CajaComprobanteDetalleView");
    }
}
