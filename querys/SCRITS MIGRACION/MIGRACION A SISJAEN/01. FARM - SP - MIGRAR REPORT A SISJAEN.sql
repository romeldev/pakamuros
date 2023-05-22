-- Path: 08. MIGRAR FARM REPORT A SISJAEN.sql

--INIT REPORTE: SALDOS POR ALMACEN
CREATE procedure [dbo].[HGJ_FARM_ALMACENES_SELECCIONAR_POR_ID]
(@idAlmacen VARCHAR(MAX))
as select * from SIGH.dbo.farmAlmacen
where idAlmacen IN (SELECT Name FROM dbo.splitstring(@idAlmacen, ','))

GO

CREATE procedure HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN_TODOS_GENERAL (@orden int) AS
BEGIN 
	DECLARE @Tabla as table
	(
		idAlmacen int,
		idProducto int,
		Precio money,
		Codigo varchar(5),
		Nombre varchar(500),
		cantidad int,
		StockMinimo int,
		IdTipoSalidaBienInsumo int,
		TipoProducto int,
		FormaFarmaceutica varchar(255),
		PrecioDistribucion money
	);

	declare @IdAlmacen int;
	declare AlmacenCursor CURSOR FOR
	select idAlmacen from SIGH.dbo.farmAlmacen where idTipoLocales in ('A', 'F') and idEstado = 1 and idAlmacen != 3;

	open AlmacenCursor;
	FETCH NEXT FROM AlmacenCursor INTO @IdAlmacen;
	WHILE @@FETCH_STATUS = 0
	BEGIN
		insert into @Tabla
		exec SISJAEN.dbo.HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN @IdAlmacen, 0, '1', '0';
        
		FETCH NEXT FROM AlmacenCursor INTO @IdAlmacen;
	END;
	CLOSE AlmacenCursor;
	DEALLOCATE AlmacenCursor;

	select 
	idProducto, AVG(Precio) as Precio, Codigo, Nombre, SUM(Cantidad) as cantidad, StockMinimo, IdTipoSalidaBienInsumo,
	TipoProducto, FormaFarmaceutica, PrecioDistribucion 
	from @Tabla
	group by 
	idProducto, PrecioDistribucion, Codigo, Nombre, StockMinimo, IdTipoSalidaBienInsumo, 
	TipoProducto, FormaFarmaceutica, PrecioDistribucion
	order by 
		case @orden
		when 1 then Nombre
		else Codigo end;
END;

GO

CREATE procedure HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN_TODOS_DETALLADO (@orden int) AS
BEGIN
	DECLARE @Tabla as table
	(
		idAlmacen int,
		idProducto int,
		Precio money,
		Codigo varchar(5),
		Nombre varchar(500),
		Cantidad int,
		StockMinimo int,
		Lote varchar(15),
		FechaVencimiento datetime,
		CantidadLote int,
		IdtipoSalidaBienInsumo int,
		IdTipoSalidaBienInsumoSaldo int,
		TipoProducto int,
		FormaFarmaceutica varchar(255),
		PrecioDistribucion money
	);

	declare @IdAlmacen int;
	declare AlmacenCursor CURSOR FOR
	select idAlmacen from SIGH.dbo.farmAlmacen where idTipoLocales in ('A', 'F') and idEstado = 1 and idAlmacen != 3;

	open AlmacenCursor;
	FETCH NEXT FROM AlmacenCursor INTO @IdAlmacen;
	WHILE @@FETCH_STATUS = 0
	BEGIN
		insert into @Tabla
		exec SISJAEN.dbo.HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN @IdAlmacen, 0, '0', '0';
		FETCH NEXT FROM AlmacenCursor INTO @IdAlmacen;
	END;
	CLOSE AlmacenCursor;
	DEALLOCATE AlmacenCursor;

	select 
	idProducto, AVG(Precio) as Precio, Codigo, Nombre, SUM(Cantidad) as Cantidad, StockMinimo, Lote, 
	FechaVencimiento, SUM(CantidadLote) as CantidadLote, IdtipoSalidaBienInsumo, IdTipoSalidaBienInsumoSaldo, 
	TipoProducto, FormaFarmaceutica, PrecioDistribucion 
	from @Tabla
	group by 
	idProducto, PrecioDistribucion, Codigo, Nombre, StockMinimo, Lote, FechaVencimiento, IdtipoSalidaBienInsumo, 
	IdTipoSalidaBienInsumoSaldo, TipoProducto, FormaFarmaceutica, PrecioDistribucion
	order by 
		case @orden
		when 1 then Nombre
		else Codigo end;
END;

GO

CREATE PROCEDURE
    [dbo].[HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN](@IdAlmacen varchar(max),
                                                    @Orden int, --ordenado por    1=nombre, 0=codigo
                                                    @Reporte varchar(50), --1->saldos consolidados sin lotes          0->saldos detallados con lotes
                                                    @Filtro varchar(1) --filtrado  por      1->StockMinimo<=saldo    0->nada
)
AS
SET NOCOUNT ON 
    if @Reporte = '1'
        begin
            --saldos consolidados
            if
                    @Orden = 1
                begin
                    --ordenado por Nombre
                    if
                            @Filtro = '1'
                        begin
                            --StockMinimo<=saldo
                            SELECT farmSaldo.idAlmacen,
                                   farmSaldo.idProducto,
                                   farmSaldo.Precio,
                                   FactCatalogoBienesInsumos.Codigo,
                                   FactCatalogoBienesInsumos.Nombre,
                                   farmSaldo.cantidad,
                                   FactCatalogoBienesInsumos.StockMinimo,
                                   farmSaldo.IdTipoSalidaBienInsumo,
                                   FactCatalogoBienesInsumos.TipoProducto,
                                   FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                     LEFT OUTER JOIN
                                 SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                 ON farmSaldo.idProducto =FactCatalogoBienesInsumos.IdProducto
                            where farmSaldo.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                              and FactCatalogoBienesInsumos.StockMinimo > farmSaldo.cantidad
                            order by FactCatalogoBienesInsumos.Nombre
                        end
                    else
                        -- ABCDEFGHIJKLWXYZ
                        begin
                            if @IdAlmacen = '-1' BEGIN
                                exec SISJAEN.dbo.HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN_TODOS_GENERAL @Orden;
                            END
                            ELSE BEGIN
                                SELECT farmSaldo.idAlmacen,
                                       farmSaldo.idProducto,
                                       farmSaldo.Precio,
                                       FactCatalogoBienesInsumos.Codigo,
                                       FactCatalogoBienesInsumos.Nombre,
                                       farmSaldo.cantidad,
                                       FactCatalogoBienesInsumos.StockMinimo,
                                       farmSaldo.IdTipoSalidaBienInsumo,
                                       FactCatalogoBienesInsumos.TipoProducto,
                                       FactCatalogoBienesInsumos.FormaFarmaceutica,
                                       FactCatalogoBienesInsumos.PrecioDistribucion
                                FROM SIGH.dbo.farmSaldo AS farmSaldo
                                         LEFT OUTER JOIN
                                     SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                     ON farmSaldo.idProducto = FactCatalogoBienesInsumos.IdProducto
                                where farmSaldo.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                                order by FactCatalogoBienesInsumos.Nombre
                            END;
                        end
                end
            else
                begin
                    --ordenado por Codigo
                    if
                            @Filtro = '1'
                        begin
                            --StockMinimo<=saldo
                            SELECT farmSaldo.idAlmacen,
                                   farmSaldo.idProducto,
                                   farmSaldo.Precio,
                                   FactCatalogoBienesInsumos.Codigo,
                                   FactCatalogoBienesInsumos.Nombre,
                                   farmSaldo.cantidad,
                                   FactCatalogoBienesInsumos.StockMinimo,
                                   farmSaldo.IdTipoSalidaBienInsumo,
                                   FactCatalogoBienesInsumos.TipoProducto,
                                   FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                     LEFT OUTER JOIN
                                 SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                 ON farmSaldo.idProducto = FactCatalogoBienesInsumos.IdProducto
                            where farmSaldo.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                              and FactCatalogoBienesInsumos.StockMinimo > farmSaldo.cantidad
                            order by FactCatalogoBienesInsumos.codigo
                        end
                    else

                        begin
                            if @IdAlmacen = '-1' BEGIN
                                exec SISJAEN.dbo.HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN_TODOS_GENERAL @Orden;
                            END
                            ELSE BEGIN
                                SELECT farmSaldo.idAlmacen,
                                       farmSaldo.idProducto,
                                       farmSaldo.Precio,
                                       FactCatalogoBienesInsumos.Codigo,
                                       FactCatalogoBienesInsumos.Nombre,
                                       farmSaldo.cantidad,
                                       FactCatalogoBienesInsumos.StockMinimo,
                                       farmSaldo.IdTipoSalidaBienInsumo,
                                       FactCatalogoBienesInsumos.TipoProducto,
                                       FactCatalogoBienesInsumos.FormaFarmaceutica,
                                       FactCatalogoBienesInsumos.PrecioDistribucion
                                FROM SIGH.dbo.farmSaldo AS farmSaldo
                                         LEFT OUTER JOIN
                                     SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                     ON farmSaldo.idProducto = FactCatalogoBienesInsumos.IdProducto
                                where farmSaldo.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                                order by FactCatalogoBienesInsumos.codigo
                            END;
                        end

                end
        end
    else
        begin
            --SALDOS DETALLADOS CON LOTES
            if
                    @Orden = 1
                begin
                    --ordenado por Nombre
                    if
                            @Filtro = '1'
                        begin
                            --StockMinimo<=saldo
                            SELECT farmSaldoDetallado.idAlmacen,
                                   farmSaldoDetallado.idProducto,
                                   (SELECT farmSaldo.precio
                                    FROM SIGH.dbo.farmSaldo AS farmSaldo
                                    WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                      AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                      AND farmSaldo.idTipoSalidaBienInsumo =
                                          farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                   FactCatalogoBienesInsumos.Codigo,
                                   FactCatalogoBienesInsumos.Nombre,
                                   (SELECT farmSaldo.cantidad
                                    FROM SIGH.dbo.farmSaldo AS farmSaldo
                                    WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                      AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                      AND farmSaldo.idTipoSalidaBienInsumo =
                                          farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                   FactCatalogoBienesInsumos.StockMinimo,
                                   farmSaldoDetallado.Lote,
                                   farmSaldoDetallado.FechaVencimiento,
                                   farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                   farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                   farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                   FactCatalogoBienesInsumos.TipoProducto,
                                   FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                     RIGHT OUTER JOIN
                                 SIGH.dbo.farmSaldoDetallado AS farmSaldoDetallado
                                 ON FactCatalogoBienesInsumos.IdProducto = farmSaldoDetallado.idProducto
                            where farmSaldoDetallado.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                              and FactCatalogoBienesInsumos.StockMinimo > cantidad
                            order by FactCatalogoBienesInsumos.Nombre
                        end
                    else
                        begin

                            -- LISTAR DE TODOS LOS ALMACENES Y FARMACIAS
                            if @IdAlmacen = '-1'
                                begin
                                    exec SISJAEN.dbo.HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN_TODOS_DETALLADO @Orden;
                                end
                            else
                                begin

                                    SELECT farmSaldoDetallado.idAlmacen,
                                           farmSaldoDetallado.idProducto,
                                           (SELECT farmSaldo.precio
                                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                            WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                              AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                              AND farmSaldo.idTipoSalidaBienInsumo =
                                                  farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                           FactCatalogoBienesInsumos.Codigo,
                                           FactCatalogoBienesInsumos.Nombre,
                                           (SELECT farmSaldo.cantidad
                                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                            WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                              AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                              AND farmSaldo.idTipoSalidaBienInsumo =
                                                  farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                           FactCatalogoBienesInsumos.StockMinimo,
                                           farmSaldoDetallado.Lote,
                                           farmSaldoDetallado.FechaVencimiento,
                                           farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                           farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                           farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                           FactCatalogoBienesInsumos.TipoProducto,
                                           FactCatalogoBienesInsumos.FormaFarmaceutica,
                                           FactCatalogoBienesInsumos.PrecioDistribucion
                                    FROM SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                             RIGHT OUTER JOIN
                                         SIGH.dbo.farmSaldoDetallado AS farmSaldoDetallado
                                         ON FactCatalogoBienesInsumos.IdProducto = farmSaldoDetallado.idProducto
                                    where farmSaldoDetallado.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                                    order by FactCatalogoBienesInsumos.Nombre
                                end;
                        end
                end
            else
                begin
                    --ordenado por Codigo
                    if
                            @Filtro = '1'
                        begin
                            --StockMinimo<=saldo
                            SELECT farmSaldoDetallado.idAlmacen,
                                   farmSaldoDetallado.idProducto,
                                   (SELECT farmSaldo.precio
                                    FROM SIGH.dbo.farmSaldo AS farmSaldo
                                    WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                      AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                      AND farmSaldo.idTipoSalidaBienInsumo =
                                          farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                   FactCatalogoBienesInsumos.Codigo,
                                   FactCatalogoBienesInsumos.Nombre,
                                   (SELECT farmSaldo.cantidad
                                    FROM SIGH.dbo.farmSaldo AS farmSaldo
                                    WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                      AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                      AND farmSaldo.idTipoSalidaBienInsumo =
                                          farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                   FactCatalogoBienesInsumos.StockMinimo,
                                   farmSaldoDetallado.Lote,
                                   farmSaldoDetallado.FechaVencimiento,
                                   farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                   farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                   farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                   FactCatalogoBienesInsumos.TipoProducto,
                                   FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                     RIGHT OUTER JOIN
                                 SIGH.dbo.farmSaldoDetallado AS farmSaldoDetallado
                                 ON FactCatalogoBienesInsumos.IdProducto = farmSaldoDetallado.idProducto
                            where farmSaldoDetallado.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                              and FactCatalogoBienesInsumos.StockMinimo > cantidad
                            order by FactCatalogoBienesInsumos.codigo
                        end
                    else
                        begin

                            -- LISTAR DE TODOS LOS ALMACENES Y FARMACIAS
                            if @IdAlmacen = '-1'
                                begin
                                    exec SISJAEN.dbo.HGJ_FARM_DEVUELVE_SALDOS_CON_SIN_LOTES_POR_ALMACEN_TODOS_DETALLADO @Orden;
                                end
                            else
                                begin
                                    SELECT farmSaldoDetallado.idAlmacen,
                                           farmSaldoDetallado.idProducto,
                                           (SELECT farmSaldo.precio
                                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                            WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                              AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                              AND farmSaldo.idTipoSalidaBienInsumo =
                                                  farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                           FactCatalogoBienesInsumos.Codigo,
                                           FactCatalogoBienesInsumos.Nombre,
                                           (SELECT farmSaldo.cantidad
                                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                            WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                              AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                              AND farmSaldo.idTipoSalidaBienInsumo =
                                                  farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                           FactCatalogoBienesInsumos.StockMinimo,
                                           farmSaldoDetallado.Lote,
                                           farmSaldoDetallado.FechaVencimiento,
                                           farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                           farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                           farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                           FactCatalogoBienesInsumos.TipoProducto,
                                           FactCatalogoBienesInsumos.FormaFarmaceutica,
                                           FactCatalogoBienesInsumos.PrecioDistribucion

                                    FROM SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                             RIGHT OUTER JOIN
                                         SIGH.dbo.farmSaldoDetallado AS farmSaldoDetallado
                                         ON FactCatalogoBienesInsumos.IdProducto = farmSaldoDetallado.idProducto
                                    where farmSaldoDetallado.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                                    order by FactCatalogoBienesInsumos.codigo
                                end;
                        end

                end
        end

GO

--END REPORTE: SALDOS POR ALMACEN
CREATE function HGJ_MES_DESCRIPCION (@idMes int) returns varchar(30) as
begin
	declare @descripcion varchar(50);
	set @descripcion = 
	(case @idMes 
	when 1 then 'ENERO'
	when 2 then 'FEBRERO'
	when 3 then 'MARZO'
	when 4 then 'ABRIL'
	when 5 then 'MAYO'
	when 6 then 'JUNIO'
	when 7 then 'JULIO'
	when 8 then 'AGOSTO'
	when 9 then 'SEPTIEMBRE'
	when 10 then 'OCTUBRE'
	when 11 then 'NOVIEMBRE'
	when 12 then 'DICIEMBRE'
	end);
	return @descripcion;
end;

GO

CREATE procedure HGJ_FARM_MESES_POR_PACIENTE(@IdPaciente int, @FechaInicio date, @FechaFin date) as
BEGIN
	select distinct month(FechaHoraPrescribe) mes, year(FechaHoraPrescribe) anio, CAST(min(FechaHoraPrescribe) as date) as fecha_inicio, CAST(max(FechaHoraPrescribe) as date) as fecha_fin,
	dbo.HGJ_MES_DESCRIPCION(month(FechaHoraPrescribe)) as descrip_mes
	from SIGH.dbo.farmMovimientoVentas 
	where idPaciente = @IdPaciente and CAST(FechaHoraPrescribe as date) between @FechaInicio and @FechaFin
	group by month(FechaHoraPrescribe), year(FechaHoraPrescribe)
END

GO

CREATE procedure [dbo].[HGJ_FARM_MESES_POR_CUENTA](@Cuentas varchar(max)) as
BEGIN
	execute(
	'select distinct month(FechaHoraPrescribe) mes, year(FechaHoraPrescribe) anio, CAST(min(FechaHoraPrescribe) as date) as fecha_inicio, CAST(max(FechaHoraPrescribe) as date) as fecha_fin,
	dbo.HGJ_MES_DESCRIPCION(month(FechaHoraPrescribe))+'' ''+CAST(year(FechaHoraPrescribe) as varchar(10)) as descrip_mes
	from SIGH.dbo.farmMovimientoVentas 
	where idCuentaAtencion in ('+@Cuentas+')
	group by month(FechaHoraPrescribe), year(FechaHoraPrescribe)');
END

GO

CREATE function HGJ_FARM_DEVOLUCION_MOVIMIENTO(@MovNumero varchar(15), @MovTipo varchar(1), @IdProducto int) returns int AS
BEGIN
	return (select coalesce(sum(CantidadAdevolver), 0) from SIGH.dbo.FacturacionBienesDevoluciones where IdEstadoDevolucion = 2 and MovNumero = @MovNumero and MovTipo = @MovTipo and idProducto = @IdProducto)
END

GO

CREATE procedure HGJ_FARM_CONSUMO_PACIENTE_PERFIL(@IdPaciente int, @FechaInicio date, @FechaFin date, @IdCuenta int, @idFactPaquete int) AS
BEGIN
	-- // Tabla temporal para guardar resultados
	declare @#insumo table (
	idproducto int,
	codigo varchar(10),
	denominacion varchar(500),
	cant_consumo int
	);

	-- // Traer datos acorde a parametros
	if (@IdCuenta is null or @IdCuenta = 0) begin
		insert into @#insumo
		select d.idProducto, b.Codigo, b.Denominacion, sum((d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto))) as cant_consumo
		from SIGH.dbo.farmMovimientoVentas v 
		inner join SIGH.dbo.farmMovimientoDetalle d on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
		inner join SIGH.dbo.farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
		inner join SIGH.dbo.FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
		where m.idEstadoMovimiento = 1 
		and v.idPaciente = @IdPaciente and v.movTipo = 'S'
		and CAST(v.FechaHoraPrescribe as date) between @FechaInicio and @FechaFin
		group by d.idProducto, b.Codigo, b.Denominacion
		having sum((d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto))) > 0;
	end
	else begin
		insert into @#insumo
		select d.idProducto, b.Codigo, b.Denominacion, sum((d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto))) as cant_consumo
		from SIGH.dbo.farmMovimientoVentas v 
		inner join SIGH.dbo.farmMovimientoDetalle d on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
		inner join SIGH.dbo.farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
		inner join SIGH.dbo.FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
		where m.idEstadoMovimiento = 1 
		and v.movTipo = 'S' and v.idCuentaAtencion = @IdCuenta
		group by d.idProducto, b.Codigo, b.Denominacion
		having sum((d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto))) > 0;
	end;

	-- // Tabla temporal para guardar detalle del paquete
	declare @#resultado table (
		idFactPaquete int,
		descrip_paquete varchar(255),
		idproducto int,
		codigo varchar(10),
		denominacion varchar(500),
		cant_paquete int,
		cant_consumo int,
		cant_diferencia int
	);

	-- // Buscar paquete por @idFactPaquete
	insert into @#resultado
	select p.idFactPaquete, p.Descripcion, d.idProducto, b.Codigo, b.Denominacion, d.Cantidad, 
	(select coalesce(sum(i.cant_consumo), 0) from @#insumo i where i.idproducto = d.idProducto), (select coalesce(sum(i.cant_consumo), 0) from @#insumo i where i.idproducto = d.idProducto) - d.Cantidad
	from SIGH.dbo.FactCatalogoPaquete p 
	inner join SIGH.dbo.FacturacionCatalogoPaquetes d on (p.idFactPaquete = d.idFactPaquete and d.idPuntoCarga = 5)
	inner join SIGH.dbo.FactCatalogoBienesInsumos b on (d.idProducto = b.IdProducto)
	where p.idFactPaquete = @idFactPaquete;

	-- // Agregar ítems que no se encuentren en el paquete
	declare @idproducto int;
	declare @codigo varchar(10);
	declare @denominacion varchar(500);
	declare @cant_consumo int;

	declare filaCursor CURSOR FOR
	select idproducto, codigo, denominacion, cant_consumo from @#insumo where idproducto not in (select idproducto from @#resultado);

	OPEN filaCursor
	FETCH NEXT FROM filaCursor INTO @idproducto, @codigo, @denominacion, @cant_consumo;
	WHILE @@FETCH_STATUS = 0
	BEGIN
		insert into @#resultado (idFactPaquete, descrip_paquete, idproducto, codigo, denominacion, cant_paquete, cant_consumo,	cant_diferencia)
		values (999, null, @idproducto, @codigo, @denominacion, 0, @cant_consumo, @cant_consumo)
		FETCH NEXT FROM filaCursor INTO @idproducto, @codigo, @denominacion, @cant_consumo;
	END;
	CLOSE filaCursor;
	DEALLOCATE filaCursor;

	SELECT * FROM @#resultado order by idFactPaquete asc, denominacion asc, cant_consumo desc;
END;

GO

-- // Ejecutar procedimiento
CREATE TABLE [HGJ_FARM_REPORTE_PACIENTE] (
  [token] varchar(255) COLLATE Modern_Spanish_CI_AS  NULL,
  [fecha] date  NULL,
  [idProducto] int  NULL,
  [codigo] varchar(20) COLLATE Modern_Spanish_CI_AS  NULL,
  [denominacion] varchar(500) COLLATE Modern_Spanish_CI_AS  NULL,
  [cantidad] int  NULL,
  [precio] money  NULL,
  [cod_diagnostico] varchar(10) COLLATE Modern_Spanish_CI_AS  NULL,
  [diagnostico] varchar(500) COLLATE Modern_Spanish_CI_AS  NULL
)

GO

-- exec HGJ_SP_REPORTE_CONSUMO_PACIENTE 40867, '01-01-2022', null, '01-01-2022', null, 57622
CREATE PROCEDURE 
HGJ_FARM_CONSUMO_PACIENTE(@IdPaciente int, @FechaInicio date, @HoraInicio time, @FechaFin date, @HoraFin time, @IdCuenta int, @tipo varchar(10)) as 
BEGIN
	declare @token varchar(255) = newid();
	if (@IdCuenta is null or @IdCuenta = 0) begin
		insert into HGJ_FARM_REPORTE_PACIENTE
		select @token, CAST(v.FechaHoraPrescribe as date) as FechaHoraPrescribe, d.idProducto, 
		b.Codigo, b.Denominacion
		,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad, 
		d.Precio, di.CodigoCIE2004 as CodDiagnostico, di.Descripcion as Diagnostico
		from SIGH.dbo.farmMovimientoVentas v 
		inner join SIGH.dbo.farmMovimientoDetalle d on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
		inner join SIGH.dbo.farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
		left join SIGH.dbo.Diagnosticos di on v.idDiagnostico = di.IdDiagnostico
		inner join SIGH.dbo.FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
		where m.idEstadoMovimiento = 1 
		and v.idPaciente = @IdPaciente and v.movTipo = 'S'
		and CAST(v.FechaHoraPrescribe as date) between @FechaInicio and @FechaFin
		group by CAST(v.FechaHoraPrescribe as date), d.idProducto, b.Codigo, b.Denominacion, d.Precio, di.CodigoCIE2004, di.Descripcion
		having sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0;
	end
	else begin
		if @tipo = 'fechas' begin
			insert into HGJ_FARM_REPORTE_PACIENTE
			select @token, CAST(v.FechaHoraPrescribe as date) as FechaHoraPrescribe, d.idProducto, 
			b.Codigo, b.Denominacion
			,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad, 
			d.Precio, di.CodigoCIE2004 as CodDiagnostico, di.Descripcion as Diagnostico
			from SIGH.dbo.farmMovimientoVentas v 
			inner join SIGH.dbo.farmMovimientoDetalle d on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
			inner join SIGH.dbo.farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
			left join SIGH.dbo.Diagnosticos di on v.idDiagnostico = di.IdDiagnostico
			inner join SIGH.dbo.FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
			where m.idEstadoMovimiento = 1 
			-- and v.idPaciente = @IdPaciente 
			and v.movTipo = 'S' and v.idCuentaAtencion = @IdCuenta
			and CAST(v.FechaHoraPrescribe as date) between @FechaInicio and @FechaFin
			group by CAST(v.FechaHoraPrescribe as date), d.idProducto, b.Codigo, b.Denominacion, d.Precio, di.CodigoCIE2004, di.Descripcion
			having sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0;
		end
		else begin
			insert into HGJ_FARM_REPORTE_PACIENTE
			select @token, CAST(v.FechaHoraPrescribe as date) as FechaHoraPrescribe, d.idProducto, 
			b.Codigo, b.Denominacion
			,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad, 
			d.Precio, di.CodigoCIE2004 as CodDiagnostico, di.Descripcion as Diagnostico
			from SIGH.dbo.farmMovimientoVentas v 
			inner join SIGH.dbo.farmMovimientoDetalle d on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
			inner join SIGH.dbo.farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
			left join SIGH.dbo.Diagnosticos di on v.idDiagnostico = di.IdDiagnostico
			inner join SIGH.dbo.FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
			where m.idEstadoMovimiento = 1 
			-- and v.idPaciente = @IdPaciente 
			and v.movTipo = 'S' and v.idCuentaAtencion = @IdCuenta
			-- and CAST(v.FechaHoraPrescribe as date) between @FechaInicio and @FechaFin
			group by CAST(v.FechaHoraPrescribe as date), d.idProducto, b.Codigo, b.Denominacion, d.Precio, di.CodigoCIE2004, di.Descripcion
			having sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0;
		end;
	end;

	-- Las fechas las concatenamos en una sola cadena de texto, esto se usara para indicar nombres de columnas en la funcion pivot
	-- Si no existen datos, se crea una columna con la fecha actual
	declare @columnas varchar(5000);
	set @columnas = '';
	select @columnas = @columnas + ',[' + T.fecha + ']' from
	(select distinct CAST(fecha as varchar(20)) as fecha from HGJ_FARM_REPORTE_PACIENTE) as T
	if(LEN(@columnas) = 0) begin set @columnas = ',['+CAST(CAST(GETDATE() as date) as varchar(20))+']' end;
	set @columnas = RIGHT(@columnas, len(@columnas) - 1);

	declare @columnas_suma varchar(5000) = '';
	set @columnas_suma = 'isnull(' + replace(@columnas, ',', ',0)+isnull(');
	set @columnas_suma = @columnas_suma + ',0)';
	execute (
	' select * from (
	select codigo, denominacion, precio, cod_diagnostico, diagnostico, '+@columnas+
	',('+@columnas_suma+') as cantidad_total, '+
	'round(('+@columnas_suma+')*precio,4) as precio_total 
	from HGJ_FARM_REPORTE_PACIENTE
	pivot (sum(cantidad) for fecha
	in ('+@columnas+')) as pvt
	where token = '''+@token+''') as temp order by cod_diagnostico desc');

	delete from HGJ_FARM_REPORTE_PACIENTE where token = @token;
END;

