<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterSaldoCalcView2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement(
            "ALTER VIEW SaldoCalcView AS
        WITH Registros AS (
                SELECT DET.Cantidad, DET.MovTipo, DET.idProducto, DET.Lote, DET.IdTipoSalidaBienInsumo, DET.FechaVencimiento, DET.Precio,
								MOV.idAlmacenDestino, MOV.idAlmacenOrigen
                FROM farmMovimientoDetalle AS DET
                INNER JOIN farmMovimiento AS MOV
                ON MOV.MovNumero = DET.MovNumero AND MOV.MovTipo = DET.MovTipo
                WHERE  MOV.idEstadoMovimiento = 1
        ), Ingresos AS (
                SELECT SUM(Cantidad) as Total, MovTipo, idProducto, Lote, IdTipoSalidaBienInsumo, idAlmacenDestino, FechaVencimiento
                FROM Registros
                WHERE  MovTipo = 'E'
                GROUP BY MovTipo, idProducto, idAlmacenDestino, Lote, IdTipoSalidaBienInsumo, FechaVencimiento
        ), Egresos AS (
                SELECT SUM(Cantidad) as Total, MovTipo, idProducto, Lote, IdTipoSalidaBienInsumo, idAlmacenOrigen, FechaVencimiento
                FROM Registros
                WHERE  MovTipo = 'S'
                GROUP BY MovTipo, idProducto, idAlmacenOrigen, Lote, IdTipoSalidaBienInsumo, FechaVencimiento
        )
        SELECT (Ingresos.Total - ISNULL(Egresos.Total, 0)) AS Saldo, Ingresos.idAlmacenDestino AS IdAlmacen, Ingresos.idProducto, Ingresos.Lote, Ingresos.FechaVencimiento,
				Ingresos.IdTipoSalidaBienInsumo, Ingresos.Total as Ingreso, ISNULL(Egresos.Total, 0) as Egreso
        FROM Ingresos
        LEFT JOIN Egresos ON Ingresos.idAlmacenDestino = Egresos.idAlmacenOrigen
									AND  Ingresos.idProducto = Egresos.idProducto
									AND Ingresos.IdTipoSalidaBienInsumo = Egresos.IdTipoSalidaBienInsumo
									AND Ingresos.Lote = Egresos.Lote
                                    AND Ingresos.FechaVencimiento = Egresos.FechaVencimiento;"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("ALTER VIEW SaldoCalcView AS
        WITH Registros AS (
                SELECT DET.Cantidad, DET.MovTipo, DET.idProducto, DET.Lote, DET.IdTipoSalidaBienInsumo, MOV.idAlmacenDestino,
		MOV.idAlmacenOrigen, MOV.fechaCreacion, DET.Precio
                FROM farmMovimientoDetalle AS DET
                INNER JOIN farmMovimiento AS MOV
                ON MOV.MovNumero = DET.MovNumero AND MOV.MovTipo = DET.MovTipo
                WHERE  MOV.idEstadoMovimiento = 1
        ), Ingresos AS (
                SELECT SUM(Cantidad) as Total, MovTipo, idProducto, Lote, IdTipoSalidaBienInsumo, idAlmacenDestino
                FROM Registros
                WHERE  MovTipo = 'E'
                GROUP BY MovTipo, idProducto, idAlmacenDestino, Lote, IdTipoSalidaBienInsumo
        ), Egresos AS (
                SELECT SUM(Cantidad) as Total, MovTipo, idProducto, Lote, IdTipoSalidaBienInsumo, idAlmacenOrigen
                FROM Registros
                WHERE  MovTipo = 'S'
                GROUP BY MovTipo, idProducto, idAlmacenOrigen, Lote, IdTipoSalidaBienInsumo
        )

        SELECT (Ingresos.Total - ISNULL(Egresos.Total, 0)) AS Saldo, Ingresos.idAlmacenDestino AS IdAlmacen, Ingresos.idProducto, Ingresos.Lote,
				Ingresos.IdTipoSalidaBienInsumo, Ingresos.Total as Ingreso, ISNULL(Egresos.Total, 0) as Egreso
        FROM Ingresos
        LEFT JOIN Egresos ON Ingresos.idAlmacenDestino = Egresos.idAlmacenOrigen
									AND  Ingresos.idProducto = Egresos.idProducto
									AND Ingresos.IdTipoSalidaBienInsumo = Egresos.IdTipoSalidaBienInsumo
									AND Ingresos.Lote = Egresos.Lote;");
    }
}
