CREATE PROCEDURE [dbo].[HGJ_FARM_ATENCIONES_POR_IDPACIENTE](@IdPaciente int) as
BEGIN
	select
	a.IdAtencion,
	a.IdCuentaAtencion,
	CAST(a.Edad as varchar(10)) + ' '+ te.Descripcion as Edad,
	CONVERT(varchar, a.FechaIngreso, 103) +' '+CAST(a.HoraIngreso as varchar) as FechaIngreso,
	f.Descripcion as FuenteFinanciamiento,
	COALESCE(CONVERT(varchar, a.FechaEgreso, 103), '') +' '+COALESCE(CAST(a.HoraEgreso as varchar), '') as FechaEgreso,
	s.Nombre+' ('+e.Nombre+')' as Servicio,
	em.ApellidoPaterno+' '+em.ApellidoMaterno+' '+em.Nombres as Medico,
	(select COUNT(*) from SIGH.dbo.farmMovimientoVentas v inner join SIGH.dbo.farmMovimiento mov on (v.movNumero = mov.MovNumero and v.movTipo = mov.MovTipo and mov.idEstadoMovimiento = 1)
	where v.idCuentaAtencion = a.IdCuentaAtencion) as NroRecetas,
	ts.Abreviatura as TipoServicio,
	ts.Color as Color
	from
	SIGH.dbo.Atenciones a
	inner join SIGH.dbo.FuentesFinanciamiento f  on a.idFuenteFinanciamiento = f.IdFuenteFinanciamiento
	inner join SIGH.dbo.Servicios s on a.IdServicioIngreso = s.IdServicio
	inner join SIGH.dbo.Especialidades e on s.IdEspecialidad = e.IdEspecialidad
	inner join SIGH.dbo.TiposEdad te on a.IdTipoEdad = te.IdTipoEdad
	inner join SIGH.dbo.Medicos m on a.IdMedicoIngreso = m.IdMedico
	inner join SIGH.dbo.Empleados em on m.IdEmpleado = em.IdEmpleado
	inner join SIGH.dbo.TiposServicio ts on a.IdTipoServicio = ts.IdTipoServicio
	where a.IdPaciente = @IdPaciente
	order by a.FechaIngreso desc;
END;

GO

CREATE procedure [dbo].[HGJ_FARM_CONSUMO_PACIENTE_CONSOLIDADO] (@mesAnalisis int, @cuentas varchar(max)) as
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
	exec HGJ_FARM_MESES_POR_CUENTA @cuentas;

	-- // Variables
	declare @FechaInicio varchar(10);
	declare @FechaFin varchar(10);
	declare @token varchar(255) = newid();

	-- // Traer registro de fecha anterior al mes de analisis
	set @FechaInicio = (select CAST(fecha_incio as varchar(10)) from @#tabla_fechas where mes = @mesAnalisis);

	execute('
	INSERT INTO HGJ_FARM_REPORTE_CONSUMO_PACIENTE
	select '''+@token+''', 0, d.idProducto,
	b.Codigo, b.Nombre
	,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad,
	d.Precio
	from SIGH.dbo.farmMovimientoVentas v
	inner join
	/*BEGIN FIX FARMMOVDETALLES FOR LOTE*/
	(SELECT MovNumero, MovTipo, idProducto, Precio, SUM(Cantidad) AS Cantidad
	FROM SIGH.dbo.farmMovimientoDetalle
	GROUP BY MovNumero, MovTipo, idProducto, Precio ) d
	/*END FIX FARMMOVDETALLES FOR LOTE*/
	 on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
	inner join SIGH.dbo.farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
	inner join SIGH.dbo.FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
	where m.idEstadoMovimiento = 1
	and v.movTipo = ''S'' and v.idCuentaAtencion  in ('+@cuentas+')
	and CAST(v.FechaHoraPrescribe as date) < '''+@FechaInicio+'''
	group by d.idProducto, b.Codigo, b.Nombre, d.Precio
	having sum(d.Cantidad -dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0');

	-- // Traer registro del mes de analisis
	set @FechaInicio = (select CAST(fecha_incio as varchar(10)) from @#tabla_fechas where mes = @mesAnalisis);
	set @FechaFin = (select CAST(fecha_fin as varchar(10)) from @#tabla_fechas where mes = @mesAnalisis);

	execute('INSERT INTO HGJ_FARM_REPORTE_CONSUMO_PACIENTE
	select '''+@token+''', DAY(v.FechaHoraPrescribe), d.idProducto,
	b.Codigo, b.Nombre
	,sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) as Cantidad,
	d.Precio
	from SIGH.dbo.farmMovimientoVentas v
	inner join
	/*BEGIN FIX FARMMOVDETALLES FOR LOTE*/
	(SELECT MovNumero, MovTipo, idProducto, Precio, SUM(Cantidad) AS Cantidad
	FROM SIGH.dbo.farmMovimientoDetalle
	GROUP BY MovNumero, MovTipo, idProducto, Precio ) d
	/*END FIX FARMMOVDETALLES FOR LOTE*/
	 on (v.movNumero = d.MovNumero and v.movTipo = d.MovTipo)
	inner join SIGH.dbo.farmMovimiento m on (v.movNumero = m.MovNumero and v.movTipo = m.MovTipo)
	inner join SIGH.dbo.FactCatalogoBienesInsumos b on d.idProducto = b.IdProducto
	where m.idEstadoMovimiento = 1
	and v.movTipo = ''S'' and v.idCuentaAtencion in ('+@cuentas+')
	and CAST(v.FechaHoraPrescribe as date) between '''+@FechaInicio+''' and '''+@FechaFin+'''
	group by CAST(v.FechaHoraPrescribe as date), d.idProducto, b.Codigo, b.Nombre, d.Precio, DAY(v.FechaHoraPrescribe)
	having sum(d.Cantidad - dbo.HGJ_FARM_DEVOLUCION_MOVIMIENTO(d.movNumero, d.movTipo, d.idProducto)) > 0');

	-- Insertar 31 días para pivotear en columnas
	declare @totalDias  int = 0;
	WHILE @totalDias <= 31
	BEGIN
		insert into HGJ_FARM_REPORTE_CONSUMO_PACIENTE(token, dia) values (@token, @totalDias);
		set @totalDias = @totalDias + 1;
	END;

	-- // CONSULTA PIVOT
	-- Columnas
	declare @columnas varchar(5000);
	set @columnas = '';
	select @columnas = @columnas + ',[' + T.fecha + ']' from
	(select distinct CAST(dia as varchar(20)) as fecha from HGJ_FARM_REPORTE_CONSUMO_PACIENTE) as T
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
	'from HGJ_FARM_REPORTE_CONSUMO_PACIENTE
	pivot (sum(cantidad) for dia
	in ('+@columnas+')) as pvt
	where token = '''+@token+''') as temp
	where codigo is not null
	group by codigo, denominacion');

	delete from HGJ_FARM_REPORTE_CONSUMO_PACIENTE where token = @token;

END;
GO

CREATE procedure HGJ_SP_DESCRIPCION_PACIENTE(@IdPaciente int) as
 BEGIN
	if exists (select IdPaciente from SIGH.dbo.Pacientes where IdPaciente = @IdPaciente) begin
		select IdPaciente as id_paciente, ''
		+coalesce(ApellidoPaterno, '') +' '
		+coalesce(ApellidoMaterno, '') +' '
		+coalesce(PrimerNombre, '') +' '
		+coalesce(SegundoNombre, '') +' '
		+'| FNAC. '+CONVERT(varchar, FechaNacimiento, 103) +' '
		+'(HC: '+CAST(NroHistoriaClinica as varchar(10))+')'
		as descrip_paciente
		 from SIGH.dbo.Pacientes where IdPaciente = @IdPaciente;
	end
	else begin
		select '' as  id_paciente, '' as descrip_paciente
	end;
 END;

GO

CREATE PROCEDURE HGJ_SP_DESCRIPCION_ATENCION (@IdCuentaAtencion int) AS
 BEGIN
	if exists (select IdAtencion from SIGH.dbo.Atenciones where IdAtencion = @IdCuentaAtencion) begin
		select
		a.IdPaciente as id_paciente,
		+coalesce(ApellidoPaterno, '') +' '
		+coalesce(ApellidoMaterno, '') +' '
		+coalesce(PrimerNombre, '') +' '
		+coalesce(SegundoNombre, '') +' '
		+'| FNAC. '+CONVERT(varchar, FechaNacimiento, 103) +' '
		+'(HC: '+CAST(NroHistoriaClinica as varchar(10))+')' as descrip_paciente,
		+'N° Cuenta: '+CAST(a.IdCuentaAtencion as varchar(20))+' - '
		+' F. Ingreso: '+CONVERT(varchar, FechaIngreso, 103)+' '
		+'('+SIGH.dbo.hgj_tipo_servicio_descripcion(IdTipoServicio)+') '+
		+'(Est: '+ec.Descripcion+')' as descrip_cuenta
		from
		SIGH.dbo.Atenciones a
		inner join SIGH.dbo.FacturacionCuentasAtencion c on a.IdCuentaAtencion = c.IdCuentaAtencion
		inner join SIGH.dbo.EstadosCuenta ec on c.IdEstado = ec.IdEstado
		inner join SIGH.dbo.Pacientes p on a.IdPaciente = p.IdPaciente
		where a.IdCuentaAtencion = @IdCuentaAtencion;
	end
	else begin
		select '' as id_paciente, '' as descrip_paciente, '' as descrip_cuenta;
	end;
 END;
