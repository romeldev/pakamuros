USE [SIGH]
ALTER PROCEDURE
    [dbo].[FarmDevuelveSaldosConSinLotesPorAlmacen](@IdAlmacen int,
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
                            SELECT dbo.farmSaldo.idAlmacen,
                                   dbo.farmSaldo.idProducto,
                                   dbo.farmSaldo.Precio,
                                   dbo.FactCatalogoBienesInsumos.Codigo,
                                   dbo.FactCatalogoBienesInsumos.Nombre,
                                   dbo.farmSaldo.cantidad,
                                   dbo.FactCatalogoBienesInsumos.StockMinimo,
                                   dbo.farmSaldo.IdTipoSalidaBienInsumo,
                                   dbo.FactCatalogoBienesInsumos.TipoProducto,
                                   dbo.FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   dbo.FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM dbo.farmSaldo
                                     LEFT OUTER JOIN
                                 dbo.FactCatalogoBienesInsumos
                                 ON dbo.farmSaldo.idProducto = dbo.FactCatalogoBienesInsumos.IdProducto
                            where dbo.farmSaldo.IdAlmacen = @IdAlmacen
                              and dbo.FactCatalogoBienesInsumos.StockMinimo > dbo.farmSaldo.cantidad
                            order by dbo.FactCatalogoBienesInsumos.Nombre
                        end
                    else
                        -- ABCDEFGHIJKLWXYZ
                        begin
                            if @IdAlmacen = -1 BEGIN
                                exec FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_General @Orden;
                            END
                            ELSE BEGIN
                                SELECT dbo.farmSaldo.idAlmacen,
                                       dbo.farmSaldo.idProducto,
                                       dbo.farmSaldo.Precio,
                                       dbo.FactCatalogoBienesInsumos.Codigo,
                                       dbo.FactCatalogoBienesInsumos.Nombre,
                                       dbo.farmSaldo.cantidad,
                                       dbo.FactCatalogoBienesInsumos.StockMinimo,
                                       dbo.farmSaldo.IdTipoSalidaBienInsumo,
                                       dbo.FactCatalogoBienesInsumos.TipoProducto,
                                       dbo.FactCatalogoBienesInsumos.FormaFarmaceutica,
                                       dbo.FactCatalogoBienesInsumos.PrecioDistribucion
                                FROM dbo.farmSaldo
                                         LEFT OUTER JOIN
                                     dbo.FactCatalogoBienesInsumos
                                     ON dbo.farmSaldo.idProducto = dbo.FactCatalogoBienesInsumos.IdProducto
                                where dbo.farmSaldo.IdAlmacen = @IdAlmacen
                                order by dbo.FactCatalogoBienesInsumos.Nombre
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
                            SELECT dbo.farmSaldo.idAlmacen,
                                   dbo.farmSaldo.idProducto,
                                   dbo.farmSaldo.Precio,
                                   dbo.FactCatalogoBienesInsumos.Codigo,
                                   dbo.FactCatalogoBienesInsumos.Nombre,
                                   dbo.farmSaldo.cantidad,
                                   dbo.FactCatalogoBienesInsumos.StockMinimo,
                                   dbo.farmSaldo.IdTipoSalidaBienInsumo,
                                   dbo.FactCatalogoBienesInsumos.TipoProducto,
                                   dbo.FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   dbo.FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM dbo.farmSaldo
                                     LEFT OUTER JOIN
                                 dbo.FactCatalogoBienesInsumos
                                 ON dbo.farmSaldo.idProducto = dbo.FactCatalogoBienesInsumos.IdProducto
                            where dbo.farmSaldo.IdAlmacen = @IdAlmacen
                              and dbo.FactCatalogoBienesInsumos.StockMinimo > dbo.farmSaldo.cantidad
                            order by dbo.FactCatalogoBienesInsumos.codigo
                        end
                    else

                        begin
                            if @IdAlmacen = -1 BEGIN
                                exec FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_General @Orden;
                            END
                            ELSE BEGIN
                                SELECT dbo.farmSaldo.idAlmacen,
                                       dbo.farmSaldo.idProducto,
                                       dbo.farmSaldo.Precio,
                                       dbo.FactCatalogoBienesInsumos.Codigo,
                                       dbo.FactCatalogoBienesInsumos.Nombre,
                                       dbo.farmSaldo.cantidad,
                                       dbo.FactCatalogoBienesInsumos.StockMinimo,
                                       dbo.farmSaldo.IdTipoSalidaBienInsumo,
                                       dbo.FactCatalogoBienesInsumos.TipoProducto,
                                       dbo.FactCatalogoBienesInsumos.FormaFarmaceutica,
                                       dbo.FactCatalogoBienesInsumos.PrecioDistribucion
                                FROM dbo.farmSaldo
                                         LEFT OUTER JOIN
                                     dbo.FactCatalogoBienesInsumos
                                     ON dbo.farmSaldo.idProducto = dbo.FactCatalogoBienesInsumos.IdProducto
                                where dbo.farmSaldo.IdAlmacen = @IdAlmacen
                                order by dbo.FactCatalogoBienesInsumos.codigo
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
                            SELECT dbo.farmSaldoDetallado.idAlmacen,
                                   dbo.farmSaldoDetallado.idProducto,
                                   (SELECT dbo.farmSaldo.precio
                                    FROM dbo.farmSaldo
                                    WHERE dbo.farmSaldo.idProducto = dbo.farmSaldoDetallado.idProducto
                                      AND dbo.farmSaldo.idAlmacen = dbo.farmSaldoDetallado.idAlmacen
                                      AND dbo.farmSaldo.idTipoSalidaBienInsumo =
                                          dbo.farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                   dbo.FactCatalogoBienesInsumos.Codigo,
                                   dbo.FactCatalogoBienesInsumos.Nombre,
                                   (SELECT dbo.farmSaldo.cantidad
                                    FROM dbo.farmSaldo
                                    WHERE dbo.farmSaldo.idProducto = dbo.farmSaldoDetallado.idProducto
                                      AND dbo.farmSaldo.idAlmacen = dbo.farmSaldoDetallado.idAlmacen
                                      AND dbo.farmSaldo.idTipoSalidaBienInsumo =
                                          dbo.farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                   dbo.FactCatalogoBienesInsumos.StockMinimo,
                                   dbo.farmSaldoDetallado.Lote,
                                   dbo.farmSaldoDetallado.FechaVencimiento,
                                   dbo.farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                   dbo.farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                   dbo.farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                   dbo.FactCatalogoBienesInsumos.TipoProducto,
                                   dbo.FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   dbo.FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM dbo.FactCatalogoBienesInsumos
                                     RIGHT OUTER JOIN
                                 dbo.farmSaldoDetallado
                                 ON dbo.FactCatalogoBienesInsumos.IdProducto = dbo.farmSaldoDetallado.idProducto
                            where dbo.farmSaldoDetallado.IdAlmacen = @IdAlmacen
                              and dbo.FactCatalogoBienesInsumos.StockMinimo > cantidad
                            order by dbo.FactCatalogoBienesInsumos.Nombre
                        end
                    else
                        begin

                            -- LISTAR DE TODOS LOS ALMACENES Y FARMACIAS
                            if @IdAlmacen = -1
                                begin
                                    exec FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_Detallado @Orden;
                                end
                            else
                                begin

                                    SELECT dbo.farmSaldoDetallado.idAlmacen,
                                           dbo.farmSaldoDetallado.idProducto,
                                           (SELECT dbo.farmSaldo.precio
                                            FROM dbo.farmSaldo
                                            WHERE dbo.farmSaldo.idProducto = dbo.farmSaldoDetallado.idProducto
                                              AND dbo.farmSaldo.idAlmacen = dbo.farmSaldoDetallado.idAlmacen
                                              AND dbo.farmSaldo.idTipoSalidaBienInsumo =
                                                  dbo.farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                           dbo.FactCatalogoBienesInsumos.Codigo,
                                           dbo.FactCatalogoBienesInsumos.Nombre,
                                           (SELECT dbo.farmSaldo.cantidad
                                            FROM dbo.farmSaldo
                                            WHERE dbo.farmSaldo.idProducto = dbo.farmSaldoDetallado.idProducto
                                              AND dbo.farmSaldo.idAlmacen = dbo.farmSaldoDetallado.idAlmacen
                                              AND dbo.farmSaldo.idTipoSalidaBienInsumo =
                                                  dbo.farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                           dbo.FactCatalogoBienesInsumos.StockMinimo,
                                           dbo.farmSaldoDetallado.Lote,
                                           dbo.farmSaldoDetallado.FechaVencimiento,
                                           dbo.farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                           dbo.farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                           dbo.farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                           dbo.FactCatalogoBienesInsumos.TipoProducto,
                                           dbo.FactCatalogoBienesInsumos.FormaFarmaceutica,
                                           dbo.FactCatalogoBienesInsumos.PrecioDistribucion
                                    FROM dbo.FactCatalogoBienesInsumos
                                             RIGHT OUTER JOIN
                                         dbo.farmSaldoDetallado
                                         ON dbo.FactCatalogoBienesInsumos.IdProducto = dbo.farmSaldoDetallado.idProducto
                                    where dbo.farmSaldoDetallado.IdAlmacen = @IdAlmacen
                                    order by dbo.FactCatalogoBienesInsumos.Nombre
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
                            SELECT dbo.farmSaldoDetallado.idAlmacen,
                                   dbo.farmSaldoDetallado.idProducto,
                                   (SELECT dbo.farmSaldo.precio
                                    FROM dbo.farmSaldo
                                    WHERE dbo.farmSaldo.idProducto = dbo.farmSaldoDetallado.idProducto
                                      AND dbo.farmSaldo.idAlmacen = dbo.farmSaldoDetallado.idAlmacen
                                      AND dbo.farmSaldo.idTipoSalidaBienInsumo =
                                          dbo.farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                   dbo.FactCatalogoBienesInsumos.Codigo,
                                   dbo.FactCatalogoBienesInsumos.Nombre,
                                   (SELECT dbo.farmSaldo.cantidad
                                    FROM dbo.farmSaldo
                                    WHERE dbo.farmSaldo.idProducto = dbo.farmSaldoDetallado.idProducto
                                      AND dbo.farmSaldo.idAlmacen = dbo.farmSaldoDetallado.idAlmacen
                                      AND dbo.farmSaldo.idTipoSalidaBienInsumo =
                                          dbo.farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                   dbo.FactCatalogoBienesInsumos.StockMinimo,
                                   dbo.farmSaldoDetallado.Lote,
                                   dbo.farmSaldoDetallado.FechaVencimiento,
                                   dbo.farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                   dbo.farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                   dbo.farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                   dbo.FactCatalogoBienesInsumos.TipoProducto,
                                   dbo.FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   dbo.FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM dbo.FactCatalogoBienesInsumos
                                     RIGHT OUTER JOIN
                                 dbo.farmSaldoDetallado
                                 ON dbo.FactCatalogoBienesInsumos.IdProducto = dbo.farmSaldoDetallado.idProducto
                            where dbo.farmSaldoDetallado.IdAlmacen = @IdAlmacen
                              and dbo.FactCatalogoBienesInsumos.StockMinimo > cantidad
                            order by dbo.FactCatalogoBienesInsumos.codigo
                        end
                    else
                        begin

                            -- LISTAR DE TODOS LOS ALMACENES Y FARMACIAS
                            if @IdAlmacen = -1
                                begin
                                    exec FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_Detallado @Orden;
                                end
                            else
                                begin
                                    SELECT dbo.farmSaldoDetallado.idAlmacen,
                                           dbo.farmSaldoDetallado.idProducto,
                                           (SELECT dbo.farmSaldo.precio
                                            FROM dbo.farmSaldo
                                            WHERE dbo.farmSaldo.idProducto = dbo.farmSaldoDetallado.idProducto
                                              AND dbo.farmSaldo.idAlmacen = dbo.farmSaldoDetallado.idAlmacen
                                              AND dbo.farmSaldo.idTipoSalidaBienInsumo =
                                                  dbo.farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                           dbo.FactCatalogoBienesInsumos.Codigo,
                                           dbo.FactCatalogoBienesInsumos.Nombre,
                                           (SELECT dbo.farmSaldo.cantidad
                                            FROM dbo.farmSaldo
                                            WHERE dbo.farmSaldo.idProducto = dbo.farmSaldoDetallado.idProducto
                                              AND dbo.farmSaldo.idAlmacen = dbo.farmSaldoDetallado.idAlmacen
                                              AND dbo.farmSaldo.idTipoSalidaBienInsumo =
                                                  dbo.farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                           dbo.FactCatalogoBienesInsumos.StockMinimo,
                                           dbo.farmSaldoDetallado.Lote,
                                           dbo.farmSaldoDetallado.FechaVencimiento,
                                           dbo.farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                           dbo.farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                           dbo.farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                           dbo.FactCatalogoBienesInsumos.TipoProducto,
                                           dbo.FactCatalogoBienesInsumos.FormaFarmaceutica,
                                           dbo.FactCatalogoBienesInsumos.PrecioDistribucion

                                    FROM dbo.FactCatalogoBienesInsumos
                                             RIGHT OUTER JOIN
                                         dbo.farmSaldoDetallado
                                         ON dbo.FactCatalogoBienesInsumos.IdProducto = dbo.farmSaldoDetallado.idProducto
                                    where dbo.farmSaldoDetallado.IdAlmacen = @IdAlmacen
                                    order by dbo.FactCatalogoBienesInsumos.codigo
                                end;
                        end

                end
        end
GO
create procedure FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_Detallado (@orden int) AS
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
	select idAlmacen from farmAlmacen where idTipoLocales in ('A', 'F') and idEstado = 1 and idAlmacen != 3;

	open AlmacenCursor;
	FETCH NEXT FROM AlmacenCursor INTO @IdAlmacen;
	WHILE @@FETCH_STATUS = 0
	BEGIN
		insert into @Tabla
		exec FarmDevuelveSaldosConSinLotesPorAlmacen @IdAlmacen, 0, '0', '0';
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
-- exec FarmDevuelveSaldosConSinLotesPorAlmacen -1, 0, '1', '0';
-- exec FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_General 1
CREATE procedure FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_General (@orden int) AS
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
	select idAlmacen from farmAlmacen where idTipoLocales in ('A', 'F') and idEstado = 1 and idAlmacen != 3;

	open AlmacenCursor;
	FETCH NEXT FROM AlmacenCursor INTO @IdAlmacen;
	WHILE @@FETCH_STATUS = 0
	BEGIN
		insert into @Tabla
		exec FarmDevuelveSaldosConSinLotesPorAlmacen @IdAlmacen, 0, '1', '0';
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

CREATE PROCEDURE HGJ_SP_REPORTE_CONSUMO_TOTAL_FARMACIA
    @mes INT,
    @anio INT
AS
BEGIN
    SELECT i.Codigo,
           i.Nombre,
           COALESCE(SUM(   CASE d.MovTipo
                               WHEN 'E' THEN
                                   d.Cantidad * -1
                               ELSE
                                   d.Cantidad
                           END
                       ),
                    0
                   ) AS Consumo,
           MONTH(m.fechaCreacion) AS Mes,
           YEAR(m.fechaCreacion) AS ANIO
    FROM dbo.farmMovimiento m
        INNER JOIN dbo.farmMovimientoDetalle d
            ON (
                   m.MovNumero = d.MovNumero
                   AND m.MovTipo = d.MovTipo
               )
        INNER JOIN dbo.FactCatalogoBienesInsumos i
            ON (d.idProducto = i.IdProducto)
    WHERE (
              (
                  m.idAlmacenOrigen IN
                  (
                      SELECT idAlmacen
                      FROM dbo.farmAlmacen
                      WHERE idTipoLocales = 'F'
                            AND idTipoSuministro = '01'
                            AND idEstado = 1
                  )
                  AND m.idAlmacenDestino = 0
                  AND m.MovTipo = 'S'
                  AND m.idTipoConcepto NOT IN ( 4, 20 )
              )
              OR
              (
                  m.idAlmacenOrigen IN
                  (
                      SELECT idAlmacen
                      FROM dbo.farmAlmacen
                      WHERE idTipoLocales = 'F'
                            AND idTipoSuministro = '01'
                            AND idEstado = 1
                  )
                  AND m.idAlmacenDestino = 10
                  AND m.MovTipo = 'S'
                  AND m.idTipoConcepto NOT IN ( 20 )
              )
          )
          AND MONTH(m.fechaCreacion) IN ( @mes )
          AND YEAR(m.fechaCreacion) = @anio
          AND m.idEstadoMovimiento = 1
    GROUP BY i.Codigo,
             i.Nombre,
             MONTH(m.fechaCreacion),
             YEAR(m.fechaCreacion)
    ORDER BY MONTH(m.fechaCreacion);
END;
GO
CREATE PROCEDURE HGJ_SP_AGREGAR_ESPECIALIDAD_MEDICOS_SEGUN_OTRA_ESPECIALIDAD(@idEspecialidadActual int, @idEspecialidadNueva int) AS
BEGIN
	-- ******************************************************************************************************
	-- PROCEDIMIENTO: AGREGAR ESPECIALIDAD A MEDICO SEGUN OTRA ESPECIALIDAD
	-- Buscara a los medicos que tengan una especialida, y les agregara otra acorde a lo indicado.
	-- Se utiliza cuando se desea cambiar los servicios de especialidad, sin que afecte las citas
	-- previamente ya creadas.
	-- FH CREACION: 23032021 - 1253 HRS
	-- ******************************************************************************************************
	declare MedicosCursor CURSOR FOR (select distinct IdMedico from MedicosEspecialidad where IdEspecialidad = @idEspecialidadActual);
	declare @IdMedico int;

	OPEN MedicosCursor
	FETCH NEXT FROM MedicosCursor INTO @IdMedico;
	WHILE @@FETCH_STATUS = 0
	BEGIN
		PRINT @IdMedico;
		IF NOT EXISTS (select * from MedicosEspecialidad where IdMedico = @IdMedico and IdEspecialidad = @idEspecialidadNueva)
		BEGIN
			INSERT INTO MedicosEspecialidad(IdEspecialidad, IdMedico) values (@idEspecialidadNueva, @IdMedico);
		END;
		FETCH NEXT FROM MedicosCursor INTO @IdMedico;
	END
	CLOSE MedicosCursor
	DEALLOCATE MedicosCursor
END;
GO
CREATE procedure [dbo].[HGJ_SP_ATENCIONES_FARMACIA_PORIDPACIENTE](@IdPaciente int) as
BEGIN
	select
	a.IdAtencion,
	CAST(a.Edad as varchar(10)) + ' '+ te.Descripcion as Edad,
	CONVERT(varchar, a.FechaIngreso, 103) +' '+CAST(a.HoraIngreso as varchar) as FechaIngreso,
	f.Descripcion as FuenteFinanciamiento,
	COALESCE(CONVERT(varchar, a.FechaEgreso, 103), '') +' '+COALESCE(CAST(a.HoraEgreso as varchar), '') as FechaEgreso,
	s.Nombre+' ('+e.Nombre+')' as Servicio,
	em.ApellidoPaterno+' '+em.ApellidoMaterno+' '+em.Nombres as Medico,
	(select COUNT(*) from farmMovimientoVentas v inner join farmMovimiento mov on (v.movNumero = mov.MovNumero and v.movTipo = mov.MovTipo and mov.idEstadoMovimiento = 1) where v.idCuentaAtencion = a.IdCuentaAtencion) as NroRecetas,
	'' as TipoServicio,
	'' as Color
	from
	Atenciones a
	inner join FuentesFinanciamiento f  on a.idFuenteFinanciamiento = f.IdFuenteFinanciamiento
	inner join Servicios s on a.IdServicioIngreso = s.IdServicio
	inner join Especialidades e on s.IdEspecialidad = e.IdEspecialidad
	inner join TiposEdad te on a.IdTipoEdad = te.IdTipoEdad
	inner join Medicos m on a.IdMedicoIngreso = m.IdMedico
	inner join Empleados em on m.IdEmpleado = em.IdEmpleado
	inner join TiposServicio ts on a.IdTipoServicio = ts.IdTipoServicio
	where a.IdPaciente = @IdPaciente
	order by a.FechaIngreso desc;
END;

GO

CREATE function hgj_mes_descripcion (@idMes int) returns varchar(30) as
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
CREATE procedure [dbo].[HGJ_SP_FARMACIA_MESES_POR_CUENTA](@Cuentas varchar(max)) as
BEGIN
	execute(
	'select distinct month(FechaHoraPrescribe) mes, year(FechaHoraPrescribe) anio, CAST(min(FechaHoraPrescribe) as date) as fecha_inicio, CAST(max(FechaHoraPrescribe) as date) as fecha_fin,
	dbo.hgj_mes_descripcion(month(FechaHoraPrescribe))+'' ''+CAST(year(FechaHoraPrescribe) as varchar(10)) as descrip_mes
	from farmMovimientoVentas
	where idCuentaAtencion in ('+@Cuentas+')
	group by month(FechaHoraPrescribe), year(FechaHoraPrescribe)');
END

GO

CREATE function hgj_tipo_servicio_descripcion (@IdTipoServicio int) returns varchar(30) as
begin
	declare @descripcion varchar(50);
	set @descripcion =
	(case @IdTipoServicio
	when 1 then 'C. EXT'
	when 2 then 'EMER'
	when 3 then 'HOSP'
	when 4 then 'EMER'
	when 5 then 'Ayuda al diagnóstico'
	when 6 then 'Programas Nacionales'
	when 7 then 'Apoyo asistencial'
	when 8 then 'Administrativos'
	else ''
	end);
	return @descripcion;
end;

GO

CREATE PROCEDURE HGJ_SP_DESCRIPCION_ATENCION (@IdAtencion int) AS
 BEGIN
	if exists (select IdAtencion from Atenciones where IdAtencion = @IdAtencion) begin
		select
		a.IdPaciente as id_paciente,
		+coalesce(ApellidoPaterno, '') +' '
		+coalesce(ApellidoMaterno, '') +' '
		+coalesce(PrimerNombre, '') +' '
		+coalesce(SegundoNombre, '') +' '
		+'| FNAC. '+CONVERT(varchar, FechaNacimiento, 103) +' '
		+'(HC: '+CAST(NroHistoriaClinica as varchar(10))+')' as descrip_paciente,
		+'N° Cuenta: '+CAST(a.IdAtencion as varchar(20))+' - '
		+' F. Ingreso: '+CONVERT(varchar, FechaIngreso, 103)+' '
		+'('+dbo.hgj_tipo_servicio_descripcion(IdTipoServicio)+') '+
		+'(Est: '+ec.Descripcion+')' as descrip_cuenta
		from
		Atenciones a
		inner join FacturacionCuentasAtencion c on a.IdCuentaAtencion = c.IdCuentaAtencion
		inner join EstadosCuenta ec on c.IdEstado = ec.IdEstado
		inner join Pacientes p on a.IdPaciente = p.IdPaciente
		where IdAtencion = @IdAtencion;
	end
	else begin
		select '' as id_paciente, '' as descrip_paciente, '' as descrip_cuenta;
	end;
 END;

 GO

 CREATE TABLE  [HGJ_farmReporteConsumoPaciente] (
  [token] varchar(255) COLLATE Modern_Spanish_CI_AS  NULL,
  [dia] int  NULL,
  [idProducto] int  NULL,
  [codigo] varchar(20) COLLATE Modern_Spanish_CI_AS  NULL,
  [denominacion] varchar(500) COLLATE Modern_Spanish_CI_AS  NULL,
  [cantidad] int  NULL,
  [precio] money  NULL
)
GO
ALTER TABLE [HGJ_farmReporteConsumoPaciente] SET (LOCK_ESCALATION = TABLE)
GO

CREATE TABLE [HGJ_farmReportePaciente] (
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
ALTER TABLE [HGJ_farmReportePaciente] SET (LOCK_ESCALATION = TABLE)
GO


 CREATE function HGJ_FARM_DEVOLUCION_MOVIMIENTO(@MovNumero varchar(15), @MovTipo varchar(1), @IdProducto int) returns int AS
BEGIN
	return (select coalesce(sum(CantidadAdevolver), 0) from FacturacionBienesDevoluciones where IdEstadoDevolucion = 2 and MovNumero = @MovNumero and MovTipo = @MovTipo and idProducto = @IdProducto)
END

GO

CREATE procedure [dbo].[HGJ_SP_REPORTE_CONSUMO_PACIENTE_CONSOLIDADO] (@mesAnalisis int, @cuentas varchar(max)) as
BEGIN
	-- // Cargar tablas de fechas segun cuenta
	declare @#tabla_fechas table
	(
		mes int,
		anio int,
		fecha_incio date,
		fecha_fin date,
		descrip_mes varchar(20)
	);

	insert into @#tabla_fechas
	exec HGJ_SP_FARMACIA_MESES_POR_CUENTA @cuentas;

	-- // Variables
	declare @FechaInicio varchar(10);
	declare @FechaFin varchar(10);
	declare @token varchar(255) = newid();

	-- // Traer registro de fecha anterior al mes de analisis
	set @FechaInicio = (select CAST(fecha_incio as varchar(10)) from @#tabla_fechas where mes = @mesAnalisis);

	execute('
	INSERT INTO HGJ_farmReporteConsumoPaciente
	select '''+@token+''', 0, d.idProducto,
	b.Codigo, b.Nombre
	,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad,
	d.Precio
	from farmMovimientoVentas v
	inner join
	/*BEGIN FIX FARMMOVDETALLES FOR LOTE*/
	(SELECT MovNumero, MovTipo, idProducto, Precio, SUM(Cantidad) AS Cantidad
	FROM farmMovimientoDetalle
	GROUP BY MovNumero, MovTipo, idProducto, Precio ) d
	/*END FIX FARMMOVDETALLES FOR LOTE*/
	 on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
	inner join farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
	inner join FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
	where m.idEstadoMovimiento = 1
	and v.movTipo = ''S'' and v.idCuentaAtencion  in ('+@cuentas+')
	and CAST(v.FechaHoraPrescribe as date) < '''+@FechaInicio+'''
	group by d.idProducto, b.Codigo, b.Nombre, d.Precio
	having sum(d.Cantidad -dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0');

	-- // Traer registro del mes de analisis
	set @FechaInicio = (select CAST(fecha_incio as varchar(10)) from @#tabla_fechas where mes = @mesAnalisis);
	set @FechaFin = (select CAST(fecha_fin as varchar(10)) from @#tabla_fechas where mes = @mesAnalisis);

	execute('INSERT INTO HGJ_farmReporteConsumoPaciente
	select '''+@token+''', DAY(v.FechaHoraPrescribe), d.idProducto,
	b.Codigo, b.Nombre
	,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad,
	d.Precio
	from farmMovimientoVentas v
	inner join
	/*BEGIN FIX FARMMOVDETALLES FOR LOTE*/
	(SELECT MovNumero, MovTipo, idProducto, Precio, SUM(Cantidad) AS Cantidad
	FROM farmMovimientoDetalle
	GROUP BY MovNumero, MovTipo, idProducto, Precio ) d
	/*END FIX FARMMOVDETALLES FOR LOTE*/
	 on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
	inner join farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
	inner join FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
	where m.idEstadoMovimiento = 1
	and v.movTipo = ''S'' and v.idCuentaAtencion in ('+@cuentas+')
	and CAST(v.FechaHoraPrescribe as date) between '''+@FechaInicio+''' and '''+@FechaFin+'''
	group by CAST(v.FechaHoraPrescribe as date), d.idProducto, b.Codigo, b.Nombre, d.Precio, DAY(v.FechaHoraPrescribe)
	having sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0');

	-- Insertar 31 días para pivotear en columnas
	declare @totalDias  int = 0;
	WHILE @totalDias <= 31
	BEGIN
		insert into HGJ_farmReporteConsumoPaciente(token, dia) values (@token, @totalDias);
		set @totalDias = @totalDias + 1;
	END;

	-- // CONSULTA PIVOT
	-- Columnas
	declare @columnas varchar(5000);
	set @columnas = '';
	select @columnas = @columnas + ',[' + T.fecha + ']' from
	(select distinct CAST(dia as varchar(20)) as fecha from HGJ_farmReporteConsumoPaciente) as T
	if(LEN(@columnas) = 0) begin set @columnas = ',['+CAST(CAST(GETDATE() as date) as varchar(20))+']' end;
	set @columnas = RIGHT(@columnas, len(@columnas) - 1);

	-- Columnas que suman la cantidad total (+)
	declare @columnas_suma varchar(5000) = '';
	set @columnas_suma = 'isnull(' + replace(@columnas, ',', ',0)+isnull(');
	set @columnas_suma = @columnas_suma + ',0)';

	execute (
	' select
	codigo,
	denominacion,
	sum([0]) as [0],
	sum([1]) as [1],
	sum([2]) as [2],
	sum([3]) as [3],
	sum([4]) as [4],
	sum([5]) as [5],
	sum([6]) as [6],
	sum([7]) as [7],
	sum([8]) as [8],
	sum([9]) as [9],
	sum([10]) as [10],
	sum([11]) as [11],
	sum([12]) as [12],
	sum([13]) as [13],
	sum([14]) as [14],
	sum([15]) as [15],
	sum([16]) as [16],
	sum([17]) as [17],
	sum([18]) as [18],
	sum([19]) as [19],
	sum([20]) as [20],
	sum([21]) as [21],
	sum([22]) as [22],
	sum([23]) as [23],
	sum([24]) as [24],
	sum([25]) as [25],
	sum([26]) as [26],
	sum([27]) as [27],
	sum([28]) as [28],
	sum([29]) as [29],
	sum([30]) as [30],
	sum([31]) as [31],
	sum(cantidad_total) as cantidad_total,
	sum(precio_total) as precio_total
	from (
	select codigo, denominacion, '+@columnas+
	',('+@columnas_suma+') as cantidad_total '+
	',round(('+@columnas_suma+')*precio,4) as precio_total '+
	'from HGJ_farmReporteConsumoPaciente
	pivot (sum(cantidad) for dia
	in ('+@columnas+')) as pvt
	where token = '''+@token+''') as temp
	where codigo is not null
	group by codigo, denominacion');

	delete from HGJ_farmReporteConsumoPaciente where token = @token;

END;

GO

-- exec HGJ_SP_REPORTE_CONSUMO_PACIENTE 40867, '01-01-2022', null, '01-01-2022', null, 57622
CREATE procedure
HGJ_SP_REPORTE_CONSUMO_PACIENTE(@IdPaciente int, @FechaInicio date, @HoraInicio time, @FechaFin date, @HoraFin time, @IdCuenta int, @tipo varchar(10)) as
BEGIN
	declare @token varchar(255) = newid();
	if (@IdCuenta is null or @IdCuenta = 0) begin
		insert into HGJ_farmReportePaciente
		select @token, CAST(v.FechaHoraPrescribe as date) as FechaHoraPrescribe, d.idProducto,
		b.Codigo, b.Denominacion
		,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad,
		d.Precio, di.CodigoCIE2004 as CodDiagnostico, di.Descripcion as Diagnostico
		from farmMovimientoVentas v
		inner join farmMovimientoDetalle d on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
		inner join farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
		left join Diagnosticos di on v.idDiagnostico = di.IdDiagnostico
		inner join FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
		where m.idEstadoMovimiento = 1
		and v.idPaciente = @IdPaciente and v.movTipo = 'S'
		and CAST(v.FechaHoraPrescribe as date) between @FechaInicio and @FechaFin
		group by CAST(v.FechaHoraPrescribe as date), d.idProducto, b.Codigo, b.Denominacion, d.Precio, di.CodigoCIE2004, di.Descripcion
		having sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0;
	end
	else begin
		if @tipo = 'fechas' begin
			insert into HGJ_farmReportePaciente
			select @token, CAST(v.FechaHoraPrescribe as date) as FechaHoraPrescribe, d.idProducto,
			b.Codigo, b.Denominacion
			,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad,
			d.Precio, di.CodigoCIE2004 as CodDiagnostico, di.Descripcion as Diagnostico
			from farmMovimientoVentas v
			inner join farmMovimientoDetalle d on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
			inner join farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
			left join Diagnosticos di on v.idDiagnostico = di.IdDiagnostico
			inner join FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
			where m.idEstadoMovimiento = 1
			-- and v.idPaciente = @IdPaciente
			and v.movTipo = 'S' and v.idCuentaAtencion = @IdCuenta
			and CAST(v.FechaHoraPrescribe as date) between @FechaInicio and @FechaFin
			group by CAST(v.FechaHoraPrescribe as date), d.idProducto, b.Codigo, b.Denominacion, d.Precio, di.CodigoCIE2004, di.Descripcion
			having sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0;
		end
		else begin
			insert into HGJ_farmReportePaciente
			select @token, CAST(v.FechaHoraPrescribe as date) as FechaHoraPrescribe, d.idProducto,
			b.Codigo, b.Denominacion
			,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad,
			d.Precio, di.CodigoCIE2004 as CodDiagnostico, di.Descripcion as Diagnostico
			from farmMovimientoVentas v
			inner join farmMovimientoDetalle d on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
			inner join farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
			left join Diagnosticos di on v.idDiagnostico = di.IdDiagnostico
			inner join FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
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
	(select distinct CAST(fecha as varchar(20)) as fecha from HGJ_farmReportePaciente) as T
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
	from HGJ_farmReportePaciente
	pivot (sum(cantidad) for fecha
	in ('+@columnas+')) as pvt
	where token = '''+@token+''') as temp order by cod_diagnostico desc');

	delete from HGJ_farmReportePaciente where token = @token;
END;

GO

/*
CHANGE CONEXION
*/
USE SIGH;

CREATE PROCEDURE [dbo].[SaldoTotalPorAlmacen]
(
@idAlmacen int
)
AS
SELECT     dbo.FactCatalogoBienesInsumos.Codigo, dbo.FactCatalogoBienesInsumos.Nombre, dbo.farmSaldo.cantidad
                                  AS SaldoTotal,dbo.farmsaldo.idAlmacen, dbo.farmsaldo.idProducto
             FROM           dbo.farmSaldo LEFT OUTER JOIN
                                  dbo.farmAlmacen ON dbo.farmSaldo.idAlmacen = dbo.farmAlmacen.idAlmacen LEFT OUTER JOIN
                                  dbo.FactCatalogoBienesInsumos ON dbo.farmSaldo.idProducto = dbo.FactCatalogoBienesInsumos.IdProducto
             WHERE  dbo.farmSaldo.idAlmacen=@idAlmacen
             ORDER BY dbo.FactCatalogoBienesInsumos.Nombre;

GO
