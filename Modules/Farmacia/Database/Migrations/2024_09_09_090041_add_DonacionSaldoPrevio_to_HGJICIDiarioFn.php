<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDonacionSaldoPrevioToHGJICIDiarioFn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        ALTER FUNCTION hgj_ici_diario_fn(@FechaInicio DATETIME, @FechaFin DATETIME, @idAlmacen INT)
            RETURNS TABLE
            AS
            RETURN
            (
                WITH
                    _alm_es_donacion AS (
                                SELECT CASE WHEN idTipoSuministro = '02' THEN 1  ELSE 0 END AS EsDonacion, idAlmacen  from SIGH.DBO.farmAlmacen where idAlmacen = @idAlmacen
                        ),
                    _movimientos AS (
                                SELECT m.MovTipo, m.MovNumero, d.idProducto, d.Cantidad, m.idTipoConcepto, m.idAlmacenOrigen, m.idAlmacenDestino, m.fechaCreacion, d.FechaVencimiento
                                from SIGH.DBO.farmMovimiento m inner join SIGH.DBO.farmMovimientoDetalle d on (m.MovNumero=d.MovNumero and m.MovTipo = d.MovTipo)
                                WHERE m.idEstadoMovimiento = 1
                        ),
                    _salidas_gen AS (
                            SELECT idProducto as IdProducto, Cantidad, idTipoConcepto as IdTipoConcepto, idAlmacenOrigen as IdAlmacen, fechaCreacion as FechaCreacion
                            from _movimientos
                            WHERE MovTipo = 'S' AND fechaCreacion BETWEEN @FechaInicio AND @FechaFin AND idAlmacenOrigen = @idAlmacen
                    ),
                    _salidas_gen_don AS (
                            SELECT IdProducto, Cantidad, IdTipoConcepto, IdAlmacen, FechaCreacion
                            from _salidas_gen
                            WHERE EXISTS (SELECT * FROM _alm_es_donacion WHERE EsDonacion = 1)
                    ),
                    _salidas_gen_not_don AS (
                            SELECT IdProducto, Cantidad, IdTipoConcepto, IdAlmacen, FechaCreacion
                            from _salidas_gen
                            WHERE EXISTS (SELECT * FROM _alm_es_donacion WHERE EsDonacion = 0)
                    ),
                    --ENTRADAS
                    _entradas_gen AS (
                            SELECT m.idProducto as IdProducto, m.Cantidad, m.idTipoConcepto as IdTipoConcepto, m.idAlmacenDestino as IdAlmacen, m.fechaCreacion as FechaCreacion,
                            a.idTipoSuministro, m.MovNumero, m.MovTipo
                            from _movimientos as m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenDestino = a.idAlmacen
                            WHERE m.MovTipo = 'E' AND m.fechaCreacion BETWEEN @FechaInicio AND @FechaFin AND m.idAlmacenDestino = @idAlmacen
                    ),
                    _dev_pacientes AS (
			        SELECT e.IdProducto, e.Cantidad, e.IdTipoConcepto, e.IdAlmacen, e.FechaCreacion, n.idFuenteFinanciamiento AS IdFuenteFinanciamiento
                                FROM _entradas_gen AS e
                                INNER JOIN SIGH.DBO.farmMovimientoNotaIngreso as n on (e.MovNumero=n.MovNumero and e.MovTipo = n.MovTipo)
                                WHERE n.idFuenteFinanciamiento IS NOT NULL
	                ),
                    -- DEVOLUCIONES PACIENTES PARTICULAR
                    _dev_pacientes_particular AS (
                                SELECT IdProducto, SUM(Cantidad) as Cantidad
                                FROM _dev_pacientes
                                WHERE IdFuenteFinanciamiento = 1
                                GROUP BY IdProducto
                    ),
                    --DEVOLUCIONES PACIENTES SIS
                        _dev_pacientes_sis AS (
                                        SELECT IdProducto, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        WHERE IdFuenteFinanciamiento = 3
                                        GROUP BY IdProducto
                        ),
                    --DEVOLUCIONES PACIENTES SOAT
                        _dev_pacientes_soat AS (
                                        SELECT IdProducto, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        WHERE IdFuenteFinanciamiento = 4
                                        GROUP BY IdProducto
                        ),
                     --DEVOLUCIONES PACIENTES CREDHOSP
                        _dev_pacientes_credhosp AS (
                                        SELECT IdProducto, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        WHERE IdFuenteFinanciamiento = 5
                                        GROUP BY IdProducto
                        ),
                      --DEVOLUCIONES PACIENTES OTR_CONV
                        _dev_pacientes_otr_conv AS (
                                        SELECT IdProducto, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        WHERE IdFuenteFinanciamiento IN (6, 7)
                                        GROUP BY IdProducto
                        ),
                        --DEVOLUCINO PACIENTES TOTAL
                        _dev_pacientes_total AS (
                                        SELECT IdProducto, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        GROUP BY IdProducto
                        ),
                    --ENTRADAS
                    _entradas AS (
                            SELECT IdProducto, SUM(Cantidad) as Cantidad
                            FROM _entradas_gen
                            WHERE idTipoSuministro = '01'
                            GROUP BY IdProducto
                    )
                    , _ventas AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 10
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ), _sis AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 13
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ), _intersan AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 16
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: FACTOR PERDIDA [FAC_PERD] (NO IMPLEMENTADO EN SISGALENPLUS)
                    _facperd AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 999
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: DEFENSA NACIONAL [DEFNAC]
                    _defnac AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 22
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: EXONERACIONES [EXO]
                    _exo AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 15
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: SOAT [SOAT]
                    _soat AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 14
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: CREDITOS HOSPITALARIOS [CREDHOSP]
                    _credhosp AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 17
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: OTROS CONVENIOS [OTR_CONV]
                    _otr_conv AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto in (18, 23, 26)
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: DEVOLUCIONES [DEVOL] DEVOLUCION POR SOBRESTOCK
                    _devol AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 7
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: VENCIDO [VENCIDO] -> SEGUN LOGICA DE SISGALENPLUS, ESTE VALOR SIEMPRE SE ENVIA EN 0.
                    _vencido AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 999
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: MERMA [MERMA] -> SEGUN LOGICA DE SISGALENPLUS, ESTE VALOR SIEMPRE SE ENVIA EN 0.
                    _merma AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 999
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: DISTRIBUCION [DISTRI]
                    _distri AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 4
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: TRANSFERENCIAS [TRANSF]
                    _transf AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto in(8, 9)
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: VENTA INSTITUCIONAL [VENTAINST]
                    _ventainst AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 12
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: DEVOLUCION VENCIMIENTO [DEV_VEN]
                    _dev_ven AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 5
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: DEVOLUCION MERMA [DEV_MERMA]
                    _dev_merma AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 6
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: OTRAS SALIDAS [OTRAS_SAL]
                    _otr_sal AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 20
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- TOTAL: TOTAL DE SALIDAS (SUMARIZADO)
                    _total_salidas AS (
                            SELECT IdProducto, SUM(Cantidad) as Cantidad
                            FROM _salidas_gen_not_don
                            GROUP BY IdProducto
                    ),
                    -- INGRESOS
                    _ingresos_previos AS (
                            SELECT idProducto as IdProducto, SUM(m.Cantidad) as Cantidad, a.idTipoSuministro
                            from _movimientos AS m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenDestino = a.idAlmacen
                            WHERE MovTipo = 'E'
                            AND fechaCreacion < DATEADD(s, 1, @FechaInicio)
                            AND idAlmacenDestino = @idAlmacen
                            GROUP BY idProducto, a.idTipoSuministro
                    ),
                    -- SALIDAS
                    _egresos_previos AS (
                        SELECT idProducto as IdProducto, SUM(m.Cantidad) as Cantidad, a.idTipoSuministro
                            from _movimientos AS m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenOrigen = a.idAlmacen
                            WHERE MovTipo = 'S'
                            AND fechaCreacion < DATEADD(s, 1, @FechaInicio)
                            AND idAlmacenOrigen = @idAlmacen
                            GROUP BY idProducto, a.idTipoSuministro
                    ),
                    -- SALDO PREVIO: SALDO ANTERIOR DE PRODUCTOS EN STOCK
                    _saldo_previo AS (
                        --ingresos - salidas
                        SELECT i.IdProducto, (COALESCE(i.Cantidad, 0) - COALESCE(s.Cantidad, 0)) as Cantidad
                        FROM _ingresos_previos i
                        LEFT JOIN _egresos_previos s ON i.IdProducto = s.IdProducto
                        WHERE i.idTipoSuministro != '02'
                    ),
                    -- SALDO PREVIO DON: SALDO ANTERIOR DE PRODUCTOS EN STOCK
                    _saldo_previo_don AS (
                        --ingresos - salidas
                        SELECT i.IdProducto, (COALESCE(i.Cantidad, 0) - COALESCE(s.Cantidad, 0)) as Cantidad
                        FROM _ingresos_previos i
                        LEFT JOIN _egresos_previos s ON i.IdProducto = s.IdProducto
                        WHERE i.idTipoSuministro = '02'
                    ),
                    -- INGRESOS
                    _ingresos_fin AS (
                            SELECT idProducto as IdProducto, SUM(m.Cantidad) as Cantidad, a.idTipoSuministro
                            from _movimientos AS m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenDestino = a.idAlmacen
                            WHERE MovTipo = 'E'
                            AND fechaCreacion < DATEADD(s, 1, @FechaFin)
                            AND idAlmacenDestino = @idAlmacen
                            GROUP BY idProducto, a.idTipoSuministro
                    ),
                    -- SALIDAS
                    _egresos_fin AS (
                        SELECT idProducto as IdProducto, SUM(m.Cantidad) as Cantidad, a.idTipoSuministro
                            from _movimientos AS m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenOrigen = a.idAlmacen
                            WHERE MovTipo = 'S'
                            AND fechaCreacion < DATEADD(s, 1, @FechaFin)
                            AND idAlmacenOrigen = @idAlmacen
                            GROUP BY idProducto, a.idTipoSuministro
                    ),
                    -- SALDO ANTERIOR: SALDO ANTERIOR DE PRODUCTOS EN STOCK
                    _saldo_fin AS (
                        --ingresos - salidas
                        SELECT i.IdProducto, (COALESCE(i.Cantidad, 0) - COALESCE(s.Cantidad, 0)) as Cantidad
                        FROM _ingresos_fin i
                        LEFT JOIN _egresos_fin s ON i.IdProducto = s.IdProducto
                        WHERE i.idTipoSuministro = '01'
                    ),
                    -- TOTAL: STOCK FIN
                    _stock_fin AS (
                            SELECT * from _saldo_fin
                    ),
                    --REQUERIMIENTO:
                    _req AS (
                        SELECT * FROM _total_salidas
                    ),
                    -- SALDO ANTERIOR A DONACION
                    _saldo_fin_donacion AS (
                            SELECT i.IdProducto, (COALESCE(i.Cantidad, 0) - COALESCE(s.Cantidad, 0)) as Cantidad
                            FROM _ingresos_fin i
                            LEFT JOIN _egresos_fin s ON i.IdProducto = s.IdProducto
                            WHERE i.idTipoSuministro = '02'
                    ),
                    --- DONACION ENTRADAS
                    _entradas_donacion AS (
                            SELECT IdProducto, SUM(Cantidad) as Cantidad
                            FROM _entradas_gen
                            WHERE idTipoSuministro = '02'
                            GROUP BY IdProducto
                    ),
                    -- SALIDA: DONACION [DO_CON]
                    _salida_donacion AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_don s
                            -- 3 = DONACION | 27 = DONACION POR PACIENTE
                            WHERE s.IdTipoConcepto in(3, 27)
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: TOTAL DE OTRAS SALIDAS DE MEDICAMENTOS POR DONACIONES [DO_CON]
                    _otr_donacion AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_don s
                            -- 4 = DISTRIBUCION | 20 = AJUSTE DE INVENTARIO
                            WHERE s.IdTipoConcepto in(4, 20)
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- TOTAL: TOTAL DE SALIDAS POR DONACION (SUMARIZADO)
                    _total_salidas_donacion AS (
                            SELECT s.IdProducto, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_don s
                            -- 4 = DISTRIBUCION | 20 = AJUSTE DE INVENTARIO
                            WHERE s.IdTipoConcepto in(3, 27, 4, 20)
                            GROUP BY s.IdProducto, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    --STOCK FINAL DONACION
                    _stock_fin_donacion AS (
                            SELECT * from _saldo_fin_donacion
                    ),
                    -- PRECIO UNITARIO
                    _precio_operacion AS (
                            select coalesce(PrecioUnitario, 0) AS PrecioUnitario, IdProducto
                            from SIGH.DBO.FactCatalogoBienesInsumosHosp
                            where IdTipoFinanciamiento = 1
                            GROUP BY IdProducto, PrecioUnitario
                    ),
                    _fecha_expiracion_mov AS (
                            SELECT idProducto as IdProducto, CAST(MAX(FechaVencimiento) as DATE) as FechaVencimiento
                            FROM _movimientos
                            WHERE  ( (idAlmacenOrigen = @idAlmacen and MovTipo = 'S') or (idAlmacenDestino = @idAlmacen and MovTipo = 'E') )
                            AND fechaCreacion BETWEEN @FechaInicio AND @FechaFin
                            GROUP BY IdProducto
                    ),
                    _fecha_expiracion_saldo AS (
                            select CAST(MIN(FechaVencimiento) as DATE) as FechaVencimiento, IdProducto
                            from SIGH.DBO.farmSaldoDetallado where idAlmacen = @IdAlmacen
                            and FechaVencimiento >= GETDATE()
                            GROUP BY IdProducto
                    ),
                    _fecha_expiracion AS (
                        -- if fecha_expiracion_mov is null, then use fecha_expiracion_saldo
                        SELECT COALESCE(f.FechaVencimiento, s.FechaVencimiento, CAST(GETDATE() as DATE)) as FechaVencimiento,
                                COALESCE(f.IdProducto, s.IdProducto) as IdProducto
                        FROM _fecha_expiracion_mov f
                        FULL JOIN _fecha_expiracion_saldo s ON f.IdProducto = s.IdProducto
                        WHERE EXISTS (SELECT * FROM _alm_es_donacion WHERE EsDonacion = 0)
                    ),
                    _fecha_expiracion_don_salida AS (
                            SELECT idProducto as IdProducto, CAST(MAX(FechaVencimiento) as DATE) as FechaVencimiento
                            FROM _movimientos
                            WHERE  idAlmacenOrigen = @idAlmacen and MovTipo = 'S'
                            AND fechaCreacion BETWEEN @FechaInicio AND @FechaFin
                            GROUP BY IdProducto
                    ),
                    _fecha_expiracion_don_todas AS (
                            SELECT idProducto as IdProducto, CAST(MAX(FechaVencimiento) as DATE) as FechaVencimiento
                            FROM _movimientos
                            WHERE  ( (idAlmacenOrigen = @idAlmacen) or (idAlmacenDestino = @idAlmacen) )
                            GROUP BY IdProducto
                    ),
                    _fecha_expiracion_don AS (
                        -- if fecha_expiracion_mov is null, then use fecha_expiracion_saldo
                        SELECT COALESCE(f.FechaVencimiento, s.FechaVencimiento, CAST(GETDATE() as DATE)) as FechaVencimiento,
                                COALESCE(f.IdProducto, s.IdProducto) as IdProducto
                        FROM _fecha_expiracion_don_salida f
                        FULL JOIN _fecha_expiracion_don_todas s ON f.IdProducto = s.IdProducto
                        WHERE EXISTS (SELECT * FROM _alm_es_donacion WHERE EsDonacion = 1)
                    )


            SELECT c.IdProducto,
                    c.Codigo,
                    c.Nombre,
                    c.FormaFarmaceutica,
                    c.PrecioCompra,
                    COALESCE(pu.PrecioUnitario, 0) as PrecioOperacion,
                    COALESCE(sp.Cantidad, 0) as SaldoPrevio,
                    COALESCE(sf.Cantidad, 0) as Saldo,
                    COALESCE(e.Cantidad, 0) as Entradas,
                    COALESCE(v.Cantidad, 0) as Ventas,
                    COALESCE(dp.Cantidad, 0) as DevPart,
                    COALESCE(s.Cantidad, 0) as SIS,
                    COALESCE(ds.Cantidad, 0) as DevSis,
                    COALESCE(i.Cantidad, 0) as Intersan,
                    COALESCE(f.Cantidad, 0) as FacPerd,
                    COALESCE(dn.Cantidad, 0) as DefNac,
                    COALESCE(ex.Cantidad, 0) as Exo,
                    COALESCE(so.Cantidad, 0) as Soat,
                    COALESCE(dso.Cantidad, 0) as DevSoat,
                    COALESCE(ch.Cantidad, 0) as CredHosp,
                    COALESCE(dch.Cantidad, 0) as DevCredHosp,
                    COALESCE(oc.Cantidad, 0) as OtrConv,
                    COALESCE(doc.Cantidad, 0) as DevOtrConv,
                    COALESCE(d.Cantidad, 0) as Devol,
                    COALESCE(venc.Cantidad, 0) as Vencido,
                    COALESCE(m.Cantidad, 0) as Merma,
                    COALESCE(dist.Cantidad, 0) as Distribucion,
                    COALESCE(t.Cantidad, 0) as Transferencia,
                    COALESCE(vi.Cantidad, 0) as VentaInst,
                    COALESCE(dv.Cantidad, 0) as DevVen,
                    COALESCE(dm.Cantidad, 0) as DevMerma,
                    COALESCE(os.Cantidad, 0) as OtrSal,
                    COALESCE(dt.Cantidad, 0) as DevPacTotal,
                    COALESCE(ts.Cantidad, 0) as TotalSalidas,
                    COALESCE(sf.Cantidad, 0) as StockFin,
                    fe.FechaVencimiento as FechaVencimiento,
                    fed.FechaVencimiento as DonacionFechaVencimiento,
                    COALESCE(ts.Cantidad, 0) as Requerimiento,
                    COALESCE(spd.Cantidad, 0) as DonacionSaldoPrevio,
                    COALESCE(sfd.Cantidad, 0) as DonacionSaldo,
                    COALESCE(ed.Cantidad, 0) as DonacionIngreso,
                    COALESCE(sd.Cantidad, 0) as DonacionSalida,
                    COALESCE(od.Cantidad, 0) as DonacionOtroSalida,
                    COALESCE(tsd.Cantidad, 0) as DonacionTotalSalida,
                    COALESCE(sfd.Cantidad, 0) as StockFinDonacion,
                    CASE
                        WHEN COALESCE(sf.Cantidad, 0) > 0 OR COALESCE(e.Cantidad, 0) > 0 OR COALESCE(v.Cantidad, 0) > 0 OR COALESCE(dp.Cantidad, 0) > 0 OR
                            COALESCE(s.Cantidad, 0) > 0 OR COALESCE(ds.Cantidad, 0) > 0 OR COALESCE(i.Cantidad, 0) > 0 OR COALESCE(f.Cantidad, 0) > 0 OR
                            COALESCE(dn.Cantidad, 0) > 0 OR COALESCE(ex.Cantidad, 0) > 0 OR COALESCE(so.Cantidad, 0) > 0 OR COALESCE(dso.Cantidad, 0) > 0 OR
                            COALESCE(ch.Cantidad, 0) > 0 OR COALESCE(dch.Cantidad, 0) > 0 OR COALESCE(oc.Cantidad, 0) > 0 OR COALESCE(doc.Cantidad, 0) > 0 OR
                            COALESCE(d.Cantidad, 0) > 0 OR COALESCE(venc.Cantidad, 0) > 0 OR COALESCE(m.Cantidad, 0) > 0 OR COALESCE(dist.Cantidad, 0) > 0 OR
                            COALESCE(t.Cantidad, 0) > 0 OR COALESCE(vi.Cantidad, 0) > 0 OR COALESCE(dv.Cantidad, 0) > 0 OR COALESCE(dm.Cantidad, 0) > 0 OR
                            COALESCE(os.Cantidad, 0) > 0 OR COALESCE(dt.Cantidad, 0) > 0 OR COALESCE(ts.Cantidad, 0) > 0 OR COALESCE(sfd.Cantidad, 0) > 0 OR
                            COALESCE(ed.Cantidad, 0) > 0 OR COALESCE(sd.Cantidad, 0) > 0 OR COALESCE(od.Cantidad, 0) > 0 OR COALESCE(tsd.Cantidad, 0) > 0 OR
                            COALESCE(sfd.Cantidad, 0) > 0 OR COALESCE(sp.Cantidad, 0) > 0 OR COALESCE(spd.Cantidad, 0) > 0
                        THEN 1
                        ELSE 0
                    END AS TuvoActividad
            FROM SIGH.DBO.FactCatalogoBienesInsumos AS c
            LEFT JOIN _saldo_previo AS sp ON sp.IdProducto = c.IdProducto
            LEFT JOIN _precio_operacion AS pu ON c.IdProducto = pu.IdProducto
            LEFT JOIN _ventas AS v ON c.IdProducto = v.IdProducto
			LEFT JOIN _dev_pacientes_particular AS dp ON c.IdProducto = dp.IdProducto
            LEFT JOIN _sis AS s ON c.IdProducto = s.IdProducto
            LEFT JOIN _dev_pacientes_sis AS ds ON c.IdProducto = ds.IdProducto
            LEFT JOIN _intersan AS i ON c.IdProducto = i.idProducto
            LEFT JOIN _facperd AS f ON c.IdProducto = f.IdProducto
            LEFT JOIN _defnac AS dn ON c.IdProducto = dn.IdProducto
            LEFT JOIN _exo AS ex ON c.IdProducto = ex.IdProducto
            LEFT JOIN _soat AS so ON c.IdProducto = so.IdProducto
            LEFT JOIN _dev_pacientes_soat AS dso ON c.IdProducto = dso.IdProducto
            LEFT JOIN _credhosp AS ch ON c.IdProducto = ch.IdProducto
            LEFT JOIN _dev_pacientes_credhosp AS dch ON c.IdProducto = dch.IdProducto
            LEFT JOIN _otr_conv AS oc ON c.IdProducto = oc.IdProducto
            LEFT JOIN _dev_pacientes_otr_conv AS doc ON c.IdProducto = doc.IdProducto
            LEFT JOIN _devol AS d ON c.IdProducto = d.IdProducto
            LEFT JOIN _vencido AS venc ON c.IdProducto = venc.IdProducto
            LEFT JOIN _merma AS m ON c.IdProducto = m.IdProducto
            LEFT JOIN _distri AS dist ON c.IdProducto = dist.IdProducto
            LEFT JOIN _transf AS t ON c.IdProducto = t.IdProducto
            LEFT JOIN _ventainst AS vi ON c.IdProducto = vi.IdProducto
            LEFT JOIN _dev_ven AS dv ON c.IdProducto = dv.IdProducto
            LEFT JOIN _dev_merma AS dm ON c.IdProducto = dm.IdProducto
            LEFT JOIN _otr_sal AS os ON c.IdProducto = os.IdProducto
            LEFT JOIN _total_salidas AS ts ON c.IdProducto = ts.IdProducto
            LEFT JOIN _dev_pacientes_total AS dt ON c.IdProducto = dt.IdProducto
            --_stock_fin is same as _saldo_fin
            LEFT JOIN _fecha_expiracion AS fe ON c.IdProducto = fe.IdProducto
            LEFT JOIN _fecha_expiracion_don AS fed ON c.IdProducto = fed.IdProducto

            --REQUERIMIENTO is same as _total_salidas
            LEFT JOIN _saldo_previo_don AS spd ON spd.IdProducto = c.IdProducto
            LEFT JOIN _saldo_fin_donacion AS sfd ON c.IdProducto = sfd.IdProducto
            LEFT JOIN _entradas_donacion AS ed ON c.IdProducto = ed.IdProducto
            LEFT JOIN _salida_donacion AS sd ON c.IdProducto = sd.IdProducto
            LEFT JOIN _otr_donacion AS od ON c.IdProducto = od.IdProducto
            LEFT JOIN _total_salidas_donacion AS tsd ON c.IdProducto = tsd.IdProducto
            --_stock_fin_donacion is same as _saldo_fin_donacion
            LEFT JOIN _saldo_fin AS sf ON c.IdProducto = sf.IdProducto
            LEFT JOIN _entradas AS e ON c.IdProducto = e.IdProducto
            )
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
