USE [SIGH]
GO
/****** Object:  StoredProcedure [dbo].[HGJ_SP_REPORTE_CONSUMO_PACIENTE_CONSOLIDADO]    Script Date: 14/09/2022 10:41:57 a. m. ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
ALTER procedure [dbo].[HGJ_SP_REPORTE_CONSUMO_PACIENTE_CONSOLIDADO] (@mesAnalisis int, @cuentas varchar(max)) as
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

