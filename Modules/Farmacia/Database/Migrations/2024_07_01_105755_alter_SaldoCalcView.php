<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterSaldoCalcView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("ALTER VIEW SaldoCalcView AS
        WITH Ingresos AS (
                SELECT SUM(DET.Cantidad) as Total, DET.MovTipo, DET.idProducto, DET.Lote, DET.IdTipoSalidaBienInsumo, MOV.idAlmacenDestino
                FROM farmMovimientoDetalle AS DET
                INNER JOIN farmMovimiento AS MOV
                ON MOV.MovNumero = DET.MovNumero AND MOV.MovTipo = DET.MovTipo
                WHERE  DET.MovTipo = 'E' AND MOV.idEstadoMovimiento = 1
                GROUP BY DET.MovTipo, DET.idProducto, MOV.idAlmacenDestino, DET.Lote, DET.IdTipoSalidaBienInsumo
        ), Egresos AS (
                SELECT SUM(DET.Cantidad) as Total, DET.MovTipo, DET.idProducto, DET.Lote, DET.IdTipoSalidaBienInsumo, MOV.idAlmacenOrigen
                FROM farmMovimientoDetalle AS DET
                INNER JOIN farmMovimiento AS MOV
                ON MOV.MovNumero = DET.MovNumero AND MOV.MovTipo = DET.MovTipo
                WHERE  DET.MovTipo = 'S' AND MOV.idEstadoMovimiento = 1
                GROUP BY DET.MovTipo, DET.idProducto, MOV.idAlmacenOrigen, DET.Lote, DET.IdTipoSalidaBienInsumo
        )

        SELECT (Ingresos.Total - ISNULL(Egresos.Total, 0)) AS Saldo, Ingresos.idAlmacenDestino AS IdAlmacen, Ingresos.idProducto, Ingresos.Lote,
				Ingresos.IdTipoSalidaBienInsumo, Ingresos.Total as Ingreso, ISNULL(Egresos.Total, 0) as Egreso
        FROM Ingresos
        LEFT JOIN Egresos ON Ingresos.idAlmacenDestino = Egresos.idAlmacenOrigen
									AND  Ingresos.idProducto = Egresos.idProducto
									AND Ingresos.IdTipoSalidaBienInsumo = Egresos.IdTipoSalidaBienInsumo
									AND Ingresos.Lote = Egresos.Lote;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("ALTER VIEW SaldoCalcView AS
        WITH Ingresos AS (
                SELECT SUM(DET.Cantidad) as Total, DET.MovTipo, DET.idProducto, DET.Lote, MOV.idAlmacenDestino
                FROM farmMovimientoDetalle AS DET
                INNER JOIN farmMovimiento AS MOV
                ON MOV.MovNumero = DET.MovNumero AND MOV.MovTipo = DET.MovTipo
                WHERE  DET.MovTipo = 'E' AND MOV.idEstadoMovimiento = 1
                GROUP BY DET.MovTipo, DET.idProducto, MOV.idAlmacenDestino, DET.Lote
        ), Egresos AS (
                SELECT SUM(DET.Cantidad) as Total, DET.MovTipo, DET.idProducto, DET.Lote, MOV.idAlmacenOrigen
                FROM farmMovimientoDetalle AS DET
                INNER JOIN farmMovimiento AS MOV
                ON MOV.MovNumero = DET.MovNumero AND MOV.MovTipo = DET.MovTipo
                WHERE  DET.MovTipo = 'S' AND MOV.idEstadoMovimiento = 1
                GROUP BY DET.MovTipo, DET.idProducto, MOV.idAlmacenOrigen, DET.Lote
        )

        SELECT (Ingresos.Total - ISNULL(Egresos.Total, 0)) AS Saldo, Ingresos.idProducto, Ingresos.Lote,
        Ingresos.idAlmacenDestino AS IdAlmacen, Ingresos.Total as Ingreso, ISNULL(Egresos.Total, 0) as Egreso
        FROM Ingresos
        LEFT JOIN Egresos ON Ingresos.idAlmacenDestino = Egresos.idAlmacenOrigen
									AND  Ingresos.idProducto = Egresos.idProducto
									AND Ingresos.Lote = Egresos.Lote;");
    }
}
