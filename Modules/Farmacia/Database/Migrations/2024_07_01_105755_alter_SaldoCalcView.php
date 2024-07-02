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
        ALTER VIEW SaldoCalcView AS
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
        -- , LastRecord AS (
        --         SELECT OneRecords.* FROM Registros AS OneRecords
        --         LEFT JOIN Registros AS TwoRecords
        --         ON OneRecords.idAlmacenDestino = TwoRecords.idAlmacenDestino
        --         AND OneRecords.idProducto = TwoRecords.idProducto
        --         AND OneRecords.Lote = TwoRecords.Lote
        --         AND OneRecords.IdTipoSalidaBienInsumo = TwoRecords.IdTipoSalidaBienInsumo
        --         AND OneRecords.MovTipo = TwoRecords.MovTipo
        --         AND OneRecords.fechaCreacion < OneRecords.fechaCreacion
        --         WHERE OneRecords.MovTipo = 'E' AND TwoRecords.fechaCreacion IS NULL
        -- )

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
