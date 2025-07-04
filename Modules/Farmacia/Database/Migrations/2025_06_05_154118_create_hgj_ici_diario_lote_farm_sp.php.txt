<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateHgjIciDiarioLoteFarmSp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        -- ICI DIARIO POR FARMACIA
        -- PARAMETROS
        -- A) FARMACIA
        -- B) FECHA (DIA)
        -- C) REGENERAR: SI, NO
        CREATE PROCEDURE hgj_ici_diario_lote_farm_sp (@idAlmacen INT, @fecha varchar(10), @regenerar varchar(2)) AS
        BEGIN
            -- Declaración de variables
            DECLARE @FechaInicio DATETIME = CAST(@fecha + ' 00:00:00' AS DATETIME);
            DECLARE @FechaFin DATETIME = CAST(@fecha + ' 23:59:59' AS DATETIME);
            DECLARE @codigoFarmacia VARCHAR(12) = (SELECT codigoSISMED FROM SIGH.DBO.farmAlmacen WHERE idAlmacen = @idAlmacen);
            DECLARE @periodoActual VARCHAR(8) = (SELECT dbo.v_sismed_periodo_diario(@fecha));
            DECLARE @periodoAnterior VARCHAR(8) = (SELECT dbo.v_sismed_periodo_diario_anterior(@fecha, -1));
            DECLARE @tipoSuministro CHAR(1) = (SELECT CASE idTipoSuministro WHEN '01' THEN 'S' ELSE 'D' END FROM SIGH.DBO.farmAlmacen WHERE idAlmacen = @IdAlmacen);
            DECLARE @CodigoEje VARCHAR(3) = (SELECT valorTexto FROM h_farmacia_config WHERE clave = 'CODIGO_DISA' AND tipo = 'text');

            -- Verificar si se ha indicado la opción regenerar
            IF @regenerar = 'SI'
            BEGIN
                DELETE FROM HGJ_ICI_DIARIO_LOTE where Periodo = @periodoActual and CodigoPre = @codigoFarmacia and TipoSum = @tipoSuministro;
            END;

            -- Verificar que si existen datos para el periodo actual e idAlmacen ya no genere datos.
            IF EXISTS (SELECT DISTINCT Periodo FROM HGJ_ICI_DIARIO_LOTE WHERE Periodo = @periodoActual AND CodigoPre = @codigoFarmacia AND TipoSum = @tipoSuministro) BEGIN
                RETURN;
            END;

            -- Crear la tabla temporal para optimizar la inserción de datos
            CREATE TABLE #hgj_ici_diario (
                IdProducto INT,
                RegistroSanitario VARCHAR(50),
                Lote VARCHAR(50),
                FechaVencimiento DATE,
                Codigo VARCHAR(50),
                Nombre VARCHAR(255),
                FormaFarmaceutica VARCHAR(50),
                PrecioCompra DECIMAL(10, 5),
                PrecioOperacion DECIMAL(10, 5),
                SaldoPrevio INT,
                Saldo INT,
                Entradas INT,
                Ventas INT,
                DevPart INT,
                SIS INT,
                DevSis INT,
                Intersan INT,
                FacPerd INT,
                DefNac INT,
                Exo INT,
                Soat INT,
                DevSoat INT,
                CredHosp INT,
                DevCredHosp INT,
                OtrConv INT,
                DevOtrConv INT,
                DevStock INT,
                Vencido INT,
                Merma INT,
                Distribucion INT,
                Transferencia INT,
                VentaInst INT,
                DevVen INT,
                DevMerma INT,
                OtrSal INT,
                DevPacTotal INT,
                TotalSalidas INT,
                StockFin INT,
                DonacionFechaVencimiento DATE,
                Requerimiento INT,
                DonacionSaldoPrevio INT,
                DonacionSaldo INT,
                DonacionIngreso INT,
                DonacionSalida INT,
                DonacionOtroSalida INT,
                DonacionTotalSalida INT,
                StockFinDonacion INT,
                TuvoActividad BIT
            );

            -- Llenar la tabla temporal con los datos de la función
            INSERT INTO #hgj_ici_diario
            SELECT * FROM SISJAEN.dbo.hgj_ici_diario_lote_farm_fn(@FechaInicio, @FechaFin, @idAlmacen)
            WHERE TuvoActividad = 1;

            -- Insertar en la tabla HGJ_ICI_DIARIO_LOTE usando los datos de la tabla temporal
            INSERT INTO HGJ_ICI_DIARIO_LOTE (CodigoEje, CodigoPre, TipoSum, Periodo, CodigoMed, RegistroSanitario,
                                            Lote, FecExp, PrecioAdquisicion, PrecioOperacion, SaldoPrevio, Saldo, Ingreso,
                                            Reingreso, Venta, DevPart, Sis, DevSis, InterSanitaria, FacPerdida, DefNacional,
                                            Exoneraciones, Soat, DevSoat, CredHosp, DevCredHosp, OtroConvenio, DevOtroConvenio,
                                            DevStock, Vencido, Merma, Distribucion, Transferencia, VentaInst, DevVencido, DevMerma,
                                            OtrasSalidas, DevPacTotal, TotalSalidas, StockFin, DoFecExp, Requerimiento, DoSaldoPrevio, DoSaldo,
                                            DoIngreso, DoSalida, DoOtraSalida, DoTotalSalida, DoStockFin, FechaReporte, FechaGenerado,
                                            IdProducto, IdAlmacen, Corregido)
            SELECT
                @CodigoEje AS CodigoEje,
                @codigoFarmacia AS CodigoPre,
                @tipoSuministro AS TipoSum,
                @periodoActual AS Periodo,
                Codigo AS CodigoMed,
                RegistroSanitario AS RegistroSanitario,
                Lote AS Lote,
                FechaVencimiento AS FecExp,
                COALESCE(PrecioCompra, 0) AS PrecioAdquisicion,
                PrecioOperacion AS PrecioOperacion,
                SaldoPrevio AS SaldoPrevio,
                Saldo AS Saldo,
                Entradas AS Ingreso,
                0 AS Reingreso, -- Puede ajustarse si es necesario
                Ventas AS Venta,
                DevPart AS DevPart,
                SIS AS Sis,
                DevSis AS DevSis,
                Intersan AS InterSanitaria,
                FacPerd AS FacPerdida,
                DefNac AS DefNacional,
                Exo AS Exoneraciones,
                Soat AS Soat,
                DevSoat AS DevSoat,
                CredHosp AS CredHosp,
                DevCredHosp AS DevCredHosp,
                OtrConv AS OtroConvenio,
                DevOtrConv AS DevOtroConvenio,
                DevStock AS DevStock,
                Vencido AS Vencido,
                Merma AS Merma,
                Distribucion AS Distribucion,
                Transferencia AS Transferencia,
                VentaInst AS VentaInst,
                DevVen AS DevVencido,
                DevMerma AS DevMerma,
                OtrSal AS OtrasSalidas,
                DevPacTotal AS DevPacTotal,
                TotalSalidas AS TotalSalidas,
                StockFin AS StockFin,
                DonacionFechaVencimiento AS DoFecExp,
                Requerimiento AS Requerimiento,
                DonacionSaldoPrevio AS DoSaldoPrevio,
                DonacionSaldo AS DoSaldo,
                DonacionIngreso AS DoIngreso,
                DonacionSalida AS DoSalida,
                DonacionOtroSalida AS DoOtraSalida,
                DonacionTotalSalida AS DoTotalSalida,
                StockFinDonacion AS DoStockFin,
                @fecha AS FechaReporte,
                CAST(GETDATE() AS DATE) AS FechaGenerado,
                IdProducto AS IdProducto,
                @idAlmacen AS IdAlmacen,
                0 AS Corregido
            FROM #hgj_ici_diario;

            -- MARCAR INCONSISTENCIAS CON SALDOS ANTERIORES

            -- Limpieza final
            DROP TABLE #hgj_ici_diario;
        END;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP PROCEDURE hgj_ici_diario_lote_farm_sp");
    }
}
