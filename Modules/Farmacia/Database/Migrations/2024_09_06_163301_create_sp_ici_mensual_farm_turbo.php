<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateSpIciMensualFarmTurbo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE PROCEDURE sp_ici_mensual_farm_turbo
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
                mptorepo, idproducto
            )
            SELECT
                (SELECT valorTexto FROM h_farmacia_config WHERE clave = 'CODIGO_DISA' AND tipo = 'text') AS CODIGO_EJE,
                @codigoFarmacia AS CODIGO_PRE,
                @tipoSuministro AS TIPSUM,
                @periodoActual AS ANNOMES,
                Codigo AS CODIGO_MED,
                SaldoPrevio AS SALDO,
                PrecioOperacion AS PRECIO,
                Entradas AS INGRE,
                0 AS REINGRE, -- Puede ajustarse si es necesario
                Ventas AS VENTA,
                SIS AS SIS,
                Intersan AS INTER_SAN,
                FacPerd AS FAC_PERD,
                DefNac AS DEFNAC,
                Exo AS EXO,
                Soat AS SOAT,
                CredHosp AS CREDHOSP,
                OtrConv AS OTR_CONV,
                Devol AS DEVOL,
                Vencido AS VENCIDO,
                Merma AS MERMA,
                Distribucion AS DISTRI,
                Transferencia AS TRANSF,
                VentaInst AS VENTAINST,
                DevVen AS DEV_VEN,
                DevMerma AS DEV_MERMA,
                OtrSal AS OTRAS_SAL,
                StockFin AS STOCK_FIN,
                StockFin AS STOCK_FIN1,
                Requerimiento AS REQ,
                TotalSalidas AS TOTAL,
                FechaVencimiento AS FEC_EXP,
                DonacionSaldo AS DO_SALDO,
                DonacionIngreso AS DO_INGRE,
                DonacionSalida AS DO_CON,
                DonacionOtroSalida AS DO_OTR,
                DonacionTotalSalida AS DO_TOT,
                StockFinDonacion AS DO_STK,
                DonacionFechaVencimiento AS DO_FECEXP,
                CAST(GETDATE() AS DATE) AS FECHA,
                NULL AS USUARIO,
                NULL AS INDIPROC,
                1 AS SIT,
                NULL AS INDISIGA,
                0 AS DSTKCERO,
                0 AS MPTOREPO,
                IdProducto
            FROM #hgj_ici_diario;

            -- MARCAR INCONSISTENCIAS CON SALDOS ANTERIORES
            -- DECLARE @IdProducto INT;
            -- DECLARE InconsistenciasCursor CURSOR FOR
            -- SELECT IdProducto FROM #hgj_ici_diario;
            -- OPEN InconsistenciasCursor;
            -- FETCH NEXT FROM InconsistenciasCursor INTO @IdProducto;
            -- WHILE @@FETCH_STATUS = 0
            -- BEGIN
            --     IF EXISTS (select * from ici_mensual where annomes = @periodoAnterior and codigo_pre = @codigoFarmacia and idproducto = @IdProducto and tipsum = @tipoSuministro) BEGIN
            -- 		declare @saldo int			= 0;
            -- 		declare @stockAnterior int	= 0;

            -- 		-- SI: Tipo de suministro es (S):
            -- 		if @tipoSuministro = 'S' begin
            -- 			set @saldo			= (select SaldoPrevio from #hgj_ici_diario where IdProducto = @IdProducto);
            -- 			set @stockAnterior	= (select top 1 stock_fin from ici_mensual where annomes = @periodoAnterior and codigo_pre = @codigoFarmacia and idproducto = @IdProducto AND tipsum = @tipoSuministro);
            -- 		end
            -- 		-- SINO: Donacion (D)
            -- 		else begin
            -- 			set @saldo			= (select dbo.v_saldo_anterior_donacion(@FechaInicio, @IdProducto, @IdAlmacen));
            -- 			set @stockAnterior	= (select top 1 do_stk from ici_mensual where annomes = @periodoAnterior and codigo_pre = @codigoFarmacia and idproducto = @IdProducto AND tipsum = @tipoSuministro);
            -- 		end;
            -- 		-- Si stock anterior existe y los saldos son diferentes:
            -- 		IF (@stockAnterior is not null) AND (@saldo <> @stockAnterior) BEGIN
            -- 			update ici_mensual set inconsistencia = 1, obs = 'DIFERENCIA DE SALDO' where annomes = @periodoActual and codigo_pre = @codigoFarmacia and idproducto = @IdProducto and tipsum = @tipoSuministro;
            -- 		END;
            -- 	END;
            --     FETCH NEXT FROM InconsistenciasCursor INTO @IdProducto;
            -- END;
            -- CLOSE InconsistenciasCursor;
            -- DEALLOCATE InconsistenciasCursor;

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
        DB::statement("DROP PROCEDURE sp_ici_mensual_farm_turbo;");
    }
}
