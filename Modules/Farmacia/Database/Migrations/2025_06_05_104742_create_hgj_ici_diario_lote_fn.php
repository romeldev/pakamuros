<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateHgjIciDiarioLoteFn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            CREATE FUNCTION hgj_ici_diario_lote_fn(@FechaInicio DATETIME, @FechaFin DATETIME, @idAlmacen INT)
            RETURNS TABLE
            AS
            RETURN
            (
                WITH
                    _alm_es_donacion AS (
                                SELECT CASE WHEN idTipoSuministro = '02' THEN 1  ELSE 0 END AS EsDonacion, idAlmacen  from SIGH.DBO.farmAlmacen where idAlmacen = @idAlmacen
                        ),
                    -- MOVIMIENTOS
                    _movimientos AS (
                                SELECT m.MovTipo, m.MovNumero, d.idProducto as IdProducto, d.RegistroSanitario, d.Lote, CAST(d.FechaVencimiento as DATE) as FechaVencimiento, d.Cantidad,
                                m.idTipoConcepto, m.idAlmacenOrigen, m.idAlmacenDestino, m.fechaCreacion
                                from SIGH.DBO.farmMovimiento m inner join SIGH.DBO.farmMovimientoDetalle d on (m.MovNumero=d.MovNumero and m.MovTipo = d.MovTipo)
                                WHERE m.idEstadoMovimiento = 1
                    ),
                    -- SALIDAS GENERALES
                    _salidas_gen AS (
                            SELECT IdProducto, RegistroSanitario,  Lote, FechaVencimiento, Cantidad, idTipoConcepto as IdTipoConcepto, idAlmacenOrigen as IdAlmacen
                            from _movimientos
                            WHERE MovTipo = 'S' AND fechaCreacion BETWEEN @FechaInicio AND @FechaFin AND idAlmacenOrigen = @idAlmacen
                    ),
                    -- SALIDAS GENERALES DONACION
                    _salidas_gen_don AS (
                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, Cantidad, IdTipoConcepto, IdAlmacen
                            from _salidas_gen
                            WHERE EXISTS (SELECT * FROM _alm_es_donacion WHERE EsDonacion = 1)
                    ),
                    -- SALIDAS GENERALES NO DONACION
                    _salidas_gen_not_don AS (
                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, Cantidad, IdTipoConcepto, IdAlmacen
                            from _salidas_gen
                            WHERE EXISTS (SELECT * FROM _alm_es_donacion WHERE EsDonacion = 0)
                    ),
                    --CATALOGOS
                    _catalogo AS (select c.IdProducto, c.Codigo, c.Nombre, c.FormaFarmaceutica, c.PrecioCompra, d.RegistroSanitario, d.Lote, CAST(d.FechaVencimiento as DATE) as FechaVencimiento
                            FROM SIGH.DBO.FactCatalogoBienesInsumos AS c
							INNER JOIN _movimientos AS d ON c.IdProducto = d.idProducto AND ((d.MovTipo = 'S' AND d.idAlmacenOrigen = @idAlmacen) OR (d.MovTipo = 'E' AND d.idAlmacenDestino = @idAlmacen))
                            GROUP BY c.IdProducto, c.Codigo, c.Nombre, c.FormaFarmaceutica, c.PrecioCompra, d.RegistroSanitario, d.Lote, d.FechaVencimiento
                    ),
                    --ENTRADAS
                    _entradas_gen AS (
                            SELECT m.IdProducto, m.RegistroSanitario, m.Lote, m.FechaVencimiento, m.Cantidad, m.idTipoConcepto as IdTipoConcepto,
                            m.idAlmacenDestino as IdAlmacen, m.fechaCreacion as FechaCreacion, a.idTipoSuministro, m.MovNumero, m.MovTipo
                            from _movimientos as m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenDestino = a.idAlmacen
                            WHERE m.MovTipo = 'E' AND m.fechaCreacion BETWEEN @FechaInicio AND @FechaFin AND m.idAlmacenDestino = @idAlmacen
                    ),
                    _dev_pacientes AS (
			        SELECT e.IdProducto, e.RegistroSanitario, e.Lote, e.FechaVencimiento, e.Cantidad, e.IdTipoConcepto, e.IdAlmacen, e.FechaCreacion, n.idFuenteFinanciamiento AS IdFuenteFinanciamiento
                                FROM _entradas_gen AS e
                                INNER JOIN SIGH.DBO.farmMovimientoNotaIngreso as n on (e.MovNumero=n.MovNumero and e.MovTipo = n.MovTipo)
                                WHERE n.idFuenteFinanciamiento IS NOT NULL
	                ),
                    -- DEVOLUCIONES PACIENTES PARTICULAR
                    _dev_pacientes_particular AS (
                                SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                                FROM _dev_pacientes
                                WHERE IdFuenteFinanciamiento = 1
                                GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                    ),
                    --DEVOLUCIONES PACIENTES SIS
                        _dev_pacientes_sis AS (
                                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        WHERE IdFuenteFinanciamiento = 3
                                        GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                        ),
                    --DEVOLUCIONES PACIENTES SOAT
                        _dev_pacientes_soat AS (
                                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        WHERE IdFuenteFinanciamiento = 4
                                        GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                        ),
                     --DEVOLUCIONES PACIENTES CREDHOSP
                        _dev_pacientes_credhosp AS (
                                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        WHERE IdFuenteFinanciamiento = 5
                                        GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                        ),
                      --DEVOLUCIONES PACIENTES OTR_CONV
                        _dev_pacientes_otr_conv AS (
                                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        WHERE IdFuenteFinanciamiento IN (6, 7)
                                        GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                        ),
                        --DEVOLUCINO PACIENTES TOTAL
                        _dev_pacientes_total AS (
                                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                                        FROM _dev_pacientes
                                        GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                        ),
                    --ENTRADAS
                    _entradas AS (
                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                            FROM _entradas_gen
                            WHERE idTipoSuministro = '01'
                            GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                    )
                    , _ventas AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 10
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ), _sis AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 13
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ), _intersan AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 16
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: FACTOR PERDIDA [FAC_PERD] (NO IMPLEMENTADO EN SISGALENPLUS)
                    _facperd AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 999
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: DEFENSA NACIONAL [DEFNAC]
                    _defnac AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 22
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: EXONERACIONES [EXO]
                    _exo AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 15
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: SOAT [SOAT]
                    _soat AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 14
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: CREDITOS HOSPITALARIOS [CREDHOSP]
                    _credhosp AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 17
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: OTROS CONVENIOS [OTR_CONV]
                    _otr_conv AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto in (18, 23, 26)
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: DEVOLUCIONES [DEVOL] DEVOLUCION POR SOBRESTOCK
                    _devol_stk AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 7
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: VENCIDO [VENCIDO] -> SEGUN LOGICA DE SISGALENPLUS, ESTE VALOR SIEMPRE SE ENVIA EN 0.
                    _vencido AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 999
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: MERMA [MERMA] -> SEGUN LOGICA DE SISGALENPLUS, ESTE VALOR SIEMPRE SE ENVIA EN 0.
                    _merma AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 999
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: DISTRIBUCION [DISTRI]
                    _distri AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 4
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: TRANSFERENCIAS [TRANSF]
                    _transf AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto in(8, 9)
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: VENTA INSTITUCIONAL [VENTAINST]
                    _ventainst AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 12
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: DEVOLUCION VENCIMIENTO [DEV_VEN]
                    _dev_ven AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 5
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: DEVOLUCION MERMA [DEV_MERMA]
                    _dev_merma AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 6
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDAS: OTRAS SALIDAS [OTRAS_SAL]
                    _otr_sal AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_not_don s
                            WHERE s.IdTipoConcepto = 20
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- TOTAL: TOTAL DE SALIDAS (SUMARIZADO)
                    _total_salidas AS (
                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                            FROM _salidas_gen_not_don
                            GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                    ),
                    -- INGRESOS
                    _ingresos_previos AS (
                            SELECT IdProducto, m.RegistroSanitario, m.Lote, m.FechaVencimiento, SUM(m.Cantidad) as Cantidad, a.idTipoSuministro, MovTipo
                            from _movimientos AS m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenDestino = a.idAlmacen
                            WHERE MovTipo = 'E'
                            AND fechaCreacion < DATEADD(s, 1, @FechaInicio)
                            AND idAlmacenDestino = @idAlmacen
                            GROUP BY IdProducto, m.RegistroSanitario, m.Lote, m.FechaVencimiento, a.idTipoSuministro, MovTipo
                    ),
                    -- SALIDAS
                    _egresos_previos AS (
                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(m.Cantidad) as Cantidad, a.idTipoSuministro, MovTipo
                            from _movimientos AS m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenOrigen = a.idAlmacen
                            WHERE MovTipo = 'S'
                            AND fechaCreacion < DATEADD(s, 1, @FechaInicio)
                            AND idAlmacenOrigen = @idAlmacen
                            GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento, a.idTipoSuministro, MovTipo
                    ),
                    -- SALDO PREVIO: SALDO ANTERIOR DE PRODUCTOS EN STOCK
                    _saldo_previo AS (
                        SELECT
                            IdProducto,
                            RegistroSanitario,
                            Lote,
                            FechaVencimiento,
                            SUM(CASE WHEN MovTipo = 'E' THEN Cantidad ELSE 0 END) -
                            SUM(CASE WHEN MovTipo = 'S' THEN Cantidad ELSE 0 END) AS Cantidad
                        FROM (
                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, Cantidad, MovTipo
                            FROM _ingresos_previos
                            WHERE idTipoSuministro != '02'

                            UNION ALL

                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, Cantidad, MovTipo
                            FROM _egresos_previos
                            WHERE idTipoSuministro != '02'
                        ) AS movimientos
                        GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                    ),
                    -- SALDO PREVIO DON: SALDO ANTERIOR DE PRODUCTOS EN STOCK
                    _saldo_previo_don AS (
                        SELECT
                            IdProducto,
                            RegistroSanitario,
                            Lote,
                            FechaVencimiento,
                            SUM(CASE WHEN MovTipo = 'E' THEN Cantidad ELSE 0 END) -
                            SUM(CASE WHEN MovTipo = 'S' THEN Cantidad ELSE 0 END) AS Cantidad
                        FROM (
                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, Cantidad, MovTipo
                            FROM _ingresos_previos
                            WHERE idTipoSuministro = '02'

                            UNION ALL

                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, Cantidad, MovTipo
                            FROM _egresos_previos
                            WHERE idTipoSuministro = '02'
                        ) AS movimientos
                        GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                    ),
                    -- INGRESOS
                    _ingresos_fin AS (
                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(m.Cantidad) as Cantidad, a.idTipoSuministro, MovTipo
                            from _movimientos AS m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenDestino = a.idAlmacen
                            WHERE MovTipo = 'E'
                            AND fechaCreacion < DATEADD(s, 1, @FechaFin)
                            AND idAlmacenDestino = @idAlmacen
                            GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento, a.idTipoSuministro, MovTipo
                    ),
                    -- SALIDAS
                    _egresos_fin AS (
                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(m.Cantidad) as Cantidad, a.idTipoSuministro, MovTipo
                            from _movimientos AS m
                            INNER JOIN SIGH.DBO.farmAlmacen AS a ON m.idAlmacenOrigen = a.idAlmacen
                            WHERE MovTipo = 'S'
                            AND fechaCreacion < DATEADD(s, 1, @FechaFin)
                            AND idAlmacenOrigen = @idAlmacen
                            GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento, a.idTipoSuministro, MovTipo
                    ),
                    -- SALDO ANTERIOR: SALDO ANTERIOR DE PRODUCTOS EN STOCK
                    _saldo_fin AS (
                    SELECT
                        IdProducto,
                        RegistroSanitario,
                        Lote,
                        FechaVencimiento,
                        SUM(CASE WHEN MovTipo = 'E' THEN Cantidad ELSE 0 END) -
                        SUM(CASE WHEN MovTipo = 'S' THEN Cantidad ELSE 0 END) AS Cantidad
                    FROM (
                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, Cantidad, MovTipo
                        FROM _ingresos_fin
                        WHERE idTipoSuministro = '01'

                        UNION ALL

                        SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, Cantidad, MovTipo
                        FROM _egresos_fin
                        WHERE idTipoSuministro = '01'
                    ) AS movimientos
                    GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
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
                            SELECT i.IdProducto, i.RegistroSanitario, i.Lote, i.FechaVencimiento, (COALESCE(i.Cantidad, 0) - COALESCE(s.Cantidad, 0)) as Cantidad
                            FROM _ingresos_fin i
                            LEFT JOIN _egresos_fin s ON i.IdProducto = s.IdProducto AND i.Lote = s.Lote AND i.RegistroSanitario = s.RegistroSanitario AND i.FechaVencimiento = s.FechaVencimiento
                            WHERE i.idTipoSuministro = '02'
                    ),
                    --- DONACION ENTRADAS
                    _entradas_donacion AS (
                            SELECT IdProducto, RegistroSanitario, Lote, FechaVencimiento, SUM(Cantidad) as Cantidad
                            FROM _entradas_gen
                            WHERE idTipoSuministro = '02'
                            GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento
                    ),
                    -- SALIDA: DONACION [DO_CON]
                    _salida_donacion AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_don s
                            -- 3 = DONACION | 27 = DONACION POR PACIENTE
                            WHERE s.IdTipoConcepto in(3, 27)
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- SALIDA: TOTAL DE OTRAS SALIDAS DE MEDICAMENTOS POR DONACIONES [DO_CON]
                    _otr_donacion AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_don s
                            -- 4 = DISTRIBUCION | 20 = AJUSTE DE INVENTARIO
                            WHERE s.IdTipoConcepto in(4, 20)
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
                    ),
                    -- TOTAL: TOTAL DE SALIDAS POR DONACION (SUMARIZADO)
                    _total_salidas_donacion AS (
                            SELECT s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, SUM(s.Cantidad) as Cantidad, s.IdTipoConcepto, s.IdAlmacen
                            FROM _salidas_gen_don s
                            -- 4 = DISTRIBUCION | 20 = AJUSTE DE INVENTARIO
                            WHERE s.IdTipoConcepto in(3, 27, 4, 20)
                            GROUP BY s.IdProducto, s.RegistroSanitario, s.Lote, s.FechaVencimiento, s.IdTipoConcepto, s.IdAlmacen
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
                            SELECT IdProducto, RegistroSanitario, Lote, CAST(MAX(FechaVencimiento) as DATE) as FechaVencimiento
                            FROM _movimientos
                            WHERE  ( (idAlmacenOrigen = @idAlmacen and MovTipo = 'S') or (idAlmacenDestino = @idAlmacen and MovTipo = 'E') )
                            AND fechaCreacion BETWEEN @FechaInicio AND @FechaFin
                            GROUP BY IdProducto, RegistroSanitario, Lote
                    ),
                    _fecha_expiracion_saldo AS (
                            select CAST(MIN(FechaVencimiento) as DATE) as FechaVencimiento, IdProducto, RegistroSanitario, Lote
                            from SIGH.DBO.farmSaldoDetallado where idAlmacen = @IdAlmacen
                            and FechaVencimiento >= GETDATE()
                            GROUP BY IdProducto, RegistroSanitario, Lote
                    ),
                    _fecha_expiracion AS (
                        -- if fecha_expiracion_mov is null, then use fecha_expiracion_saldo
                        SELECT COALESCE(f.FechaVencimiento, s.FechaVencimiento, CAST(GETDATE() as DATE)) as FechaVencimiento,
                                COALESCE(f.IdProducto, s.IdProducto) as IdProducto,
                                COALESCE(f.Lote, s.Lote) as Lote,
                                COALESCE(f.RegistroSanitario, s.RegistroSanitario) as RegistroSanitario
                        FROM _fecha_expiracion_mov f
                        FULL JOIN _fecha_expiracion_saldo s ON f.IdProducto = s.IdProducto
								AND f.Lote = s.Lote COLLATE Modern_Spanish_CI_AS
								AND f.RegistroSanitario = s.RegistroSanitario COLLATE Modern_Spanish_CI_AS
                        WHERE EXISTS (SELECT * FROM _alm_es_donacion WHERE EsDonacion = 0)
                    ),
                    _fecha_expiracion_don_salida AS (
                            SELECT IdProducto, RegistroSanitario, Lote, CAST(MAX(FechaVencimiento) as DATE) as FechaVencimiento
                            FROM _movimientos
                            WHERE  idAlmacenOrigen = @idAlmacen and MovTipo = 'S'
                            AND fechaCreacion BETWEEN @FechaInicio AND @FechaFin
                            GROUP BY IdProducto, RegistroSanitario, Lote
                    ),
                    _fecha_expiracion_don_todas AS (
                            SELECT IdProducto, RegistroSanitario, Lote, CAST(MAX(FechaVencimiento) as DATE) as FechaVencimiento
                            FROM _movimientos
                            WHERE  ( (idAlmacenOrigen = @idAlmacen) or (idAlmacenDestino = @idAlmacen) )
                            GROUP BY IdProducto, RegistroSanitario, Lote
                    ),
                    _fecha_expiracion_don AS (
                        -- if fecha_expiracion_mov is null, then use fecha_expiracion_saldo
                        SELECT COALESCE(f.FechaVencimiento, s.FechaVencimiento, CAST(GETDATE() as DATE)) as FechaVencimiento,
                                COALESCE(f.IdProducto, s.IdProducto) as IdProducto,
                                COALESCE(f.Lote, s.Lote) as Lote,
                                COALESCE(f.RegistroSanitario, s.RegistroSanitario) as RegistroSanitario
                        FROM _fecha_expiracion_don_salida f
                        FULL JOIN _fecha_expiracion_don_todas s ON f.IdProducto = s.IdProducto
                            AND f.Lote = s.Lote
                            AND f.RegistroSanitario = s.RegistroSanitario
                        WHERE EXISTS (SELECT * FROM _alm_es_donacion WHERE EsDonacion = 1)
                    )

            SELECT c.IdProducto,
                    c.RegistroSanitario,
                    c.Lote,
                    c.FechaVencimiento,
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
                    COALESCE(dstk.Cantidad, 0) as DevStock,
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
                    --fe.FechaVencimiento as FechaVencimiento,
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
                        WHEN COALESCE(sf.Cantidad, 0) <> 0 OR COALESCE(e.Cantidad, 0) <> 0 OR COALESCE(v.Cantidad, 0) <> 0 OR COALESCE(dp.Cantidad, 0) <> 0 OR
                            COALESCE(s.Cantidad, 0) <> 0 OR COALESCE(ds.Cantidad, 0) <> 0 OR COALESCE(i.Cantidad, 0) <> 0 OR COALESCE(f.Cantidad, 0) <> 0 OR
                            COALESCE(dn.Cantidad, 0) <> 0 OR COALESCE(ex.Cantidad, 0) <> 0 OR COALESCE(so.Cantidad, 0) <> 0 OR COALESCE(dso.Cantidad, 0) <> 0 OR
                            COALESCE(ch.Cantidad, 0) <> 0 OR COALESCE(dch.Cantidad, 0) <> 0 OR COALESCE(oc.Cantidad, 0) <> 0 OR COALESCE(doc.Cantidad, 0) <> 0 OR
                            COALESCE(dstk.Cantidad, 0) <> 0 OR COALESCE(venc.Cantidad, 0) <> 0 OR COALESCE(m.Cantidad, 0) <> 0 OR COALESCE(dist.Cantidad, 0) <> 0 OR
                            COALESCE(t.Cantidad, 0) <> 0 OR COALESCE(vi.Cantidad, 0) <> 0 OR COALESCE(dv.Cantidad, 0) <> 0 OR COALESCE(dm.Cantidad, 0) <> 0 OR
                            COALESCE(os.Cantidad, 0) <> 0 OR COALESCE(dt.Cantidad, 0) <> 0 OR COALESCE(ts.Cantidad, 0) <> 0 OR COALESCE(sfd.Cantidad, 0) <> 0 OR
                            COALESCE(ed.Cantidad, 0) <> 0 OR COALESCE(sd.Cantidad, 0) <> 0 OR COALESCE(od.Cantidad, 0) <> 0 OR COALESCE(tsd.Cantidad, 0) <> 0 OR
                            COALESCE(sfd.Cantidad, 0) <> 0 OR COALESCE(sp.Cantidad, 0) <> 0 OR COALESCE(spd.Cantidad, 0) <> 0
                        THEN 1
                        ELSE 0
                    END AS TuvoActividad
            FROM _catalogo AS c
            LEFT JOIN _saldo_previo AS sp ON sp.IdProducto = c.IdProducto AND sp.Lote = c.Lote AND sp.RegistroSanitario = c.RegistroSanitario AND sp.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _precio_operacion AS pu ON c.IdProducto = pu.IdProducto
            LEFT JOIN _ventas AS v ON c.IdProducto = v.IdProducto AND v.Lote = c.Lote AND v.RegistroSanitario = c.RegistroSanitario AND v.FechaVencimiento = c.FechaVencimiento
			LEFT JOIN _dev_pacientes_particular AS dp ON c.IdProducto = dp.IdProducto AND dp.Lote = c.Lote AND dp.RegistroSanitario = c.RegistroSanitario AND dp.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _sis AS s ON c.IdProducto = s.IdProducto AND s.Lote = c.Lote AND s.RegistroSanitario = c.RegistroSanitario AND s.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _dev_pacientes_sis AS ds ON c.IdProducto = ds.IdProducto AND ds.Lote = c.Lote AND ds.RegistroSanitario = c.RegistroSanitario AND ds.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _intersan AS i ON c.IdProducto = i.IdProducto AND i.Lote = c.Lote AND i.RegistroSanitario = c.RegistroSanitario AND i.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _facperd AS f ON c.IdProducto = f.IdProducto AND f.Lote = c.Lote AND f.RegistroSanitario = c.RegistroSanitario AND f.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _defnac AS dn ON c.IdProducto = dn.IdProducto AND dn.Lote = c.Lote AND dn.RegistroSanitario = c.RegistroSanitario AND dn.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _exo AS ex ON c.IdProducto = ex.IdProducto AND ex.Lote = c.Lote AND ex.RegistroSanitario = c.RegistroSanitario AND ex.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _soat AS so ON c.IdProducto = so.IdProducto AND so.Lote = c.Lote AND so.RegistroSanitario = c.RegistroSanitario AND so.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _dev_pacientes_soat AS dso ON c.IdProducto = dso.IdProducto AND dso.Lote = c.Lote AND dso.RegistroSanitario = c.RegistroSanitario AND dso.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _credhosp AS ch ON c.IdProducto = ch.IdProducto AND ch.Lote = c.Lote AND ch.RegistroSanitario = c.RegistroSanitario AND ch.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _dev_pacientes_credhosp AS dch ON c.IdProducto = dch.IdProducto AND dch.Lote = c.Lote AND dch.RegistroSanitario = c.RegistroSanitario AND dch.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _otr_conv AS oc ON c.IdProducto = oc.IdProducto AND oc.Lote = c.Lote AND oc.RegistroSanitario = c.RegistroSanitario AND oc.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _dev_pacientes_otr_conv AS doc ON c.IdProducto = doc.IdProducto AND doc.Lote = c.Lote AND doc.RegistroSanitario = c.RegistroSanitario AND doc.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _devol_stk AS dstk ON c.IdProducto = dstk.IdProducto AND dstk.Lote = c.Lote AND dstk.RegistroSanitario = c.RegistroSanitario AND dstk.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _vencido AS venc ON c.IdProducto = venc.IdProducto AND venc.Lote = c.Lote AND venc.RegistroSanitario = c.RegistroSanitario AND venc.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _merma AS m ON c.IdProducto = m.IdProducto AND m.Lote = c.Lote AND m.RegistroSanitario = c.RegistroSanitario AND m.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _distri AS dist ON c.IdProducto = dist.IdProducto AND dist.Lote = c.Lote AND dist.RegistroSanitario = c.RegistroSanitario AND dist.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _transf AS t ON c.IdProducto = t.IdProducto AND t.Lote = c.Lote AND t.RegistroSanitario = c.RegistroSanitario AND t.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _ventainst AS vi ON c.IdProducto = vi.IdProducto AND vi.Lote = c.Lote AND vi.RegistroSanitario = c.RegistroSanitario AND vi.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _dev_ven AS dv ON c.IdProducto = dv.IdProducto AND dv.Lote = c.Lote AND dv.RegistroSanitario = c.RegistroSanitario AND dv.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _dev_merma AS dm ON c.IdProducto = dm.IdProducto AND dm.Lote = c.Lote AND dm.RegistroSanitario = c.RegistroSanitario AND dm.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _otr_sal AS os ON c.IdProducto = os.IdProducto AND os.Lote = c.Lote AND os.RegistroSanitario = c.RegistroSanitario AND os.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _total_salidas AS ts ON c.IdProducto = ts.IdProducto AND ts.Lote = c.Lote AND ts.RegistroSanitario = c.RegistroSanitario AND ts.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _dev_pacientes_total AS dt ON c.IdProducto = dt.IdProducto AND dt.Lote = c.Lote AND dt.RegistroSanitario = c.RegistroSanitario AND dt.FechaVencimiento = c.FechaVencimiento
            --_stock_fin is same as _saldo_fin
            --LEFT JOIN _fecha_expiracion AS fe ON c.IdProducto = fe.IdProducto AND fe.Lote = c.Lote AND fe.RegistroSanitario = c.RegistroSanitario
            LEFT JOIN _fecha_expiracion_don AS fed ON c.IdProducto = fed.IdProducto AND fed.Lote = c.Lote AND fed.RegistroSanitario = c.RegistroSanitario AND fed.FechaVencimiento = c.FechaVencimiento

            --REQUERIMIENTO is same as _total_salidas
            LEFT JOIN _saldo_previo_don AS spd ON spd.IdProducto = c.IdProducto AND spd.Lote = c.Lote AND spd.RegistroSanitario = c.RegistroSanitario AND spd.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _saldo_fin_donacion AS sfd ON c.IdProducto = sfd.IdProducto AND sfd.Lote = c.Lote AND sfd.RegistroSanitario = c.RegistroSanitario AND sfd.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _entradas_donacion AS ed ON c.IdProducto = ed.IdProducto AND ed.Lote = c.Lote AND ed.RegistroSanitario = c.RegistroSanitario AND ed.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _salida_donacion AS sd ON c.IdProducto = sd.IdProducto AND sd.Lote = c.Lote AND sd.RegistroSanitario = c.RegistroSanitario AND sd.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _otr_donacion AS od ON c.IdProducto = od.IdProducto AND od.Lote = c.Lote AND od.RegistroSanitario = c.RegistroSanitario AND od.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _total_salidas_donacion AS tsd ON c.IdProducto = tsd.IdProducto AND tsd.Lote = c.Lote AND tsd.RegistroSanitario = c.RegistroSanitario AND tsd.FechaVencimiento = c.FechaVencimiento
            --_stock_fin_donacion is same as _saldo_fin_donacion
            LEFT JOIN _saldo_fin AS sf ON c.IdProducto = sf.IdProducto AND sf.Lote = c.Lote AND sf.RegistroSanitario = c.RegistroSanitario AND sf.FechaVencimiento = c.FechaVencimiento
            LEFT JOIN _entradas AS e ON c.IdProducto = e.IdProducto AND e.Lote = c.Lote AND e.RegistroSanitario = c.RegistroSanitario AND e.FechaVencimiento = c.FechaVencimiento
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
        DB::statement("DROP FUNCTION hgj_ici_diario_lote_fn");
    }
}
