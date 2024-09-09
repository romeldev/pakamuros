<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddInconsistenciasToSPICIMensualFarmTurbo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        DB::statement("
            ALTER PROCEDURE sp_ici_mensual_farm_turbo
                (@idAlmacen INT, @pFechaInicio VARCHAR(10), @pFechaFin VARCHAR(10), @regenerar VARCHAR(2))
            AS
            BEGIN
                -- Declaración de variables
                DECLARE @FechaInicio DATETIME = CAST(@pFechaInicio + ' 00:00:00' AS DATETIME);
                DECLARE @FechaFin DATETIME = CAST(@pFechaFin + ' 23:59:59' AS DATETIME);
                DECLARE @codigoFarmacia VARCHAR(12) = (SELECT codigoSISMED FROM SIGH.DBO.farmAlmacen WHERE idAlmacen = @idAlmacen);
                DECLARE @periodoActual VARCHAR(8) = (SELECT dbo.v_sismed_periodo_mensual(@FechaInicio));
                DECLARE @periodoAnterior VARCHAR(8) = (SELECT dbo.v_sismed_periodo_mensual_anterior(@FechaInicio, -1));
                DECLARE @tipoSuministro CHAR(1) = (SELECT CASE idTipoSuministro WHEN '01' THEN 'S' ELSE 'D' END FROM SIGH.DBO.farmAlmacen WHERE idAlmacen = @IdAlmacen);

                -- Verificar si se ha indicado la opción regenerar
                IF @regenerar = 'SI'
                BEGIN
                    DELETE FROM ici_mensual WHERE annomes = @periodoActual AND codigo_pre = @codigoFarmacia AND tipsum = @tipoSuministro;
                END;

                -- Verificar que si existen datos para el periodo actual e idAlmacen ya no genere datos.
                IF EXISTS (SELECT 1 FROM ici_mensual WHERE annomes = @periodoActual AND CODIGO_PRE = @codigoFarmacia AND tipsum = @tipoSuministro)
                BEGIN
                    RETURN;
                END;

                -- Crear la tabla temporal para optimizar la inserción de datos
                CREATE TABLE #hgj_ici_diario (
                    IdProducto INT,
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
                    Devol INT,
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
                    FechaVencimiento DATE,
                    DonacionFechaVencimiento DATE,
                    Requerimiento INT,
                    DonacionSaldoPrevio INT,
                    DonacionSaldo INT,
                    DonacionIngreso INT,
                    DonacionSalida INT,
                    DonacionOtroSalida INT,
                    DonacionTotalSalida INT,
                    StockFinDonacion INT
                );

                -- Llenar la tabla temporal con los datos de la función
                INSERT INTO #hgj_ici_diario
                SELECT * FROM SISJAEN.dbo.hgj_ici_diario_fn(@FechaInicio, @FechaFin, @idAlmacen)
                WHERE Saldo > 0 OR Entradas > 0 OR Ventas > 0 OR DevPart > 0 OR SIS > 0 OR DevSis > 0 OR Intersan > 0
                        OR FacPerd > 0 OR DefNac > 0 OR Exo > 0 OR Soat > 0 OR DevSoat > 0 OR CredHosp > 0 OR DevCredHosp > 0 OR OtrConv > 0
                        OR DevOtrConv > 0 OR Devol > 0 OR Vencido > 0 OR Merma > 0 OR Distribucion > 0 OR Transferencia > 0 OR VentaInst > 0 OR DevVen > 0
                        OR DevMerma > 0 OR OtrSal > 0 OR DevPacTotal > 0 OR TotalSalidas > 0 OR StockFin > 0 OR DonacionSaldo > 0
                        OR DonacionIngreso > 0 OR DonacionSalida > 0 OR DonacionOtroSalida > 0 OR DonacionTotalSalida > 0 OR StockFinDonacion > 0;

                -- Insertar en la tabla ici_mensual usando los datos de la tabla temporal
                INSERT INTO ici_mensual (
                    codigo_eje, codigo_pre, tipsum, annomes, codigo_med, saldo, precio, INGRE, REINGRE, VENTA, SIS, INTERSAN,
                    FAC_PERD, DEFNAC, EXO, SOAT, CREDHOSP, OTR_CONV, DEVOL, VENCIDO, MERMA, DISTRI, TRANSF,
                    VENTAINST, DEV_VEN, DEV_MERMA, OTRAS_SAL, stock_fin, stock_fin1, req, total, FEC_EXP,
                    DO_SALDO, DO_INGRE, DO_CON, DO_OTR, DO_TOT, DO_STK, DO_FECEXP, fecha, usuario, indiproc, sit, indisiga, dstkcero,
                    mptorepo, idproducto, inconsistencia, obs
                )
                SELECT
                    (SELECT valorTexto FROM h_farmacia_config WHERE clave = 'CODIGO_DISA' AND tipo = 'text') AS CODIGO_EJE,
                    @codigoFarmacia AS CODIGO_PRE,
                    @tipoSuministro AS TIPSUM,
                    @periodoActual AS ANNOMES,
                    currents.Codigo AS CODIGO_MED,
                    currents.SaldoPrevio AS SALDO,
                    currents.PrecioOperacion AS PRECIO,
                    currents.Entradas AS INGRE,
                    0 AS REINGRE, -- Puede ajustarse si es necesario
                    currents.Ventas AS VENTA,
                    currents.SIS AS SIS,
                    currents.Intersan AS INTER_SAN,
                    currents.FacPerd AS FAC_PERD,
                    currents.DefNac AS DEFNAC,
                    currents.Exo AS EXO,
                    currents.Soat AS SOAT,
                    currents.CredHosp AS CREDHOSP,
                    currents.OtrConv AS OTR_CONV,
                    currents.Devol AS DEVOL,
                    currents.Vencido AS VENCIDO,
                    currents.Merma AS MERMA,
                    currents.Distribucion AS DISTRI,
                    currents.Transferencia AS TRANSF,
                    currents.VentaInst AS VENTAINST,
                    currents.DevVen AS DEV_VEN,
                    currents.DevMerma AS DEV_MERMA,
                    currents.OtrSal AS OTRAS_SAL,
                    currents.StockFin AS STOCK_FIN,
                    currents.StockFin AS STOCK_FIN1,
                    currents.Requerimiento AS REQ,
                    currents.TotalSalidas AS TOTAL,
                    currents.FechaVencimiento AS FEC_EXP,
                    currents.DonacionSaldo AS DO_SALDO,
                    currents.DonacionIngreso AS DO_INGRE,
                    currents.DonacionSalida AS DO_CON,
                    currents.DonacionOtroSalida AS DO_OTR,
                    currents.DonacionTotalSalida AS DO_TOT,
                    currents.StockFinDonacion AS DO_STK,
                    currents.DonacionFechaVencimiento AS DO_FECEXP,
                    CAST(GETDATE() AS DATE) AS FECHA,
                    NULL AS USUARIO,
                    NULL AS INDIPROC,
                    1 AS SIT,
                    NULL AS INDISIGA,
                    0 AS DSTKCERO,
                    0 AS MPTOREPO,
                    currents.IdProducto,
                    CASE WHEN previous.idproducto IS NOT NULL THEN
                        CASE WHEN @tipoSuministro = 'S' THEN
                            CASE WHEN previous.stock_fin = currents.SaldoPrevio THEN 0 ELSE 1 END
                        ELSE
                            CASE WHEN previous.do_stk = currents.DonacionSaldoPrevio THEN 0 ELSE 1 END
                        END
                    ELSE
                        0
                    END AS inconsistencia,
                    CASE WHEN previous.idproducto IS NOT NULL THEN
                        CASE WHEN @tipoSuministro = 'S' THEN
                            CASE WHEN previous.stock_fin = currents.SaldoPrevio THEN NULL ELSE 'DIFERENCIA DE SALDO' END
                        ELSE
                            CASE WHEN previous.do_stk = currents.DonacionSaldoPrevio THEN NULL ELSE 'DIFERENCIA DE SALDO' END
                        END
                    ELSE
                        NULL
                    END AS obs
                FROM #hgj_ici_diario AS currents
                LEFT JOIN ici_mensual AS previous
                ON previous.annomes = @periodoAnterior AND previous.codigo_pre = @codigoFarmacia
                AND previous.tipsum = @tipoSuministro AND previous.codigo_med = currents.Codigo And previous.idproducto = currents.IdProducto;

                -- ELIMINAR AQUELLOS REGISTROS QUE NO TENGAN MOVIMIENTOS EN EL PERIODO SOLICITADO
                delete from ici_mensual where
                annomes = @periodoActual and CODIGO_PRE = @codigoFarmacia and tipsum = @tipoSuministro
                and SALDO = 0 AND INGRE = 0 AND
                REINGRE = 0 AND VENTA = 0 AND SIS = 0 AND INTERSAN = 0 AND FAC_PERD = 0 AND DEFNAC = 0 AND EXO = 0 AND SOAT = 0 AND
                CREDHOSP = 0 AND OTR_CONV = 0 AND DEVOL = 0 AND VENCIDO = 0 AND MERMA = 0 AND DISTRI = 0 AND TRANSF = 0 AND VENTAINST = 0 AND
                DEV_VEN = 0 AND DEV_MERMA = 0 AND OTRAS_SAL = 0 AND STOCK_FIN = 0
                AND DO_SALDO = 0 AND DO_INGRE = 0 AND DO_CON = 0 AND DO_OTR = 0 AND DO_TOT = 0 AND DO_STK = 0;

                -- Actualizar columna inconsistencias de aquellos registros de esta lista.

                IF @tipoSuministro = 'S' begin
                    update ici_mensual set inconsistencia = 1
                    where annomes = @periodoActual and codigo_pre = @codigoFarmacia and tipsum = @tipoSuministro
                    and codigo_med in
                    (
                        select codigo_med from ici_mensual
                        where annomes = @periodoActual and codigo_pre = @codigoFarmacia and tipsum = @tipoSuministro
                        and
                        (
                            (
                            saldo+ingre+reingre-venta-sis-intersan-fac_perd-defnac-exo-soat-credhosp
                            -otr_conv-devol-vencido-merma-distri-transf-ventainst-dev_ven-dev_merma-otras_sal
                            ) != stock_fin or stock_fin <0 or saldo < 0
                        )
                    );
                end
                else begin
                    update ici_mensual set inconsistencia = 1
                    where annomes = @periodoActual and codigo_pre = @codigoFarmacia and tipsum = @tipoSuministro
                    and codigo_med in
                    (
                        select codigo_med from ici_mensual
                        where annomes = @periodoActual and codigo_pre = @codigoFarmacia and tipsum = @tipoSuministro
                        and
                        (
                            (
                            do_saldo + do_ingre - do_con - do_otr
                            ) != do_stk or do_stk <0 or do_saldo < 0
                        )
                    );
                end;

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
        Schema::table('', function (Blueprint $table) {});
    }
}
