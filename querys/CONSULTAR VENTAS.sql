SELECT
		dbo.farmMovimientoVentas.movNumero,
		dbo.farmMovimientoVentas.idTipoFinanciamiento,
		dbo.farmMovimiento.fechaCreacion,
		dbo.farmMovimiento.idEstadoMovimiento,
		dbo.farmMovimiento.DocumentoNumero AS dalmacen,
		dbo.farmEstadosMovimientos.Estado,
		dbo.TiposFinanciamiento.Descripcion,
		dbo.farmMovimientoVentas.idCuentaAtencion,
		dbo.farmMovimiento.Total,
	    LTRIM(dbo.Pacientes.ApellidoPaterno) + ' ' + LTRIM(dbo.Pacientes.ApellidoMaterno) + ' ' + LTRIM(dbo.Pacientes.PrimerNombre) AS Paciente,
		dbo.Pacientes.NroHistoriaClinica as nroHistoriaClinica,
		dbo.farmMovimientoVentas.idFuenteFinanciamiento,
		dbo.farmMovimientoVentas.idPreventa,
		(dbo.Empleados.ApellidoPaterno +' '+ dbo.Empleados.ApellidoMaterno +' ' + dbo.Empleados.Nombres) as Usuario
FROM    dbo.farmMovimientoVentas
		INNER JOIN dbo.farmMovimiento ON dbo.farmMovimientoVentas.movNumero = dbo.farmMovimiento.MovNumero AND  dbo.farmMovimientoVentas.movTipo = dbo.farmMovimiento.MovTipo
		INNER JOIN dbo.farmAlmacen ON dbo.farmMovimiento.idAlmacenOrigen = dbo.farmAlmacen.idAlmacen
		LEFT OUTER JOIN dbo.Pacientes ON dbo.farmMovimientoVentas.idPaciente = dbo.Pacientes.IdPaciente
		LEFT OUTER JOIN dbo.farmEstadosMovimientos ON dbo.farmMovimiento.idEstadoMovimiento = dbo.farmEstadosMovimientos.idEstadoMovimiento
		LEFT OUTER JOIN dbo.TiposFinanciamiento ON dbo.farmMovimientoVentas.idTipoFinanciamiento = dbo.TiposFinanciamiento.IdTipoFinanciamiento
		LEFT OUTER JOIN dbo.Empleados on dbo.farmMovimiento.idUsuario = dbo.Empleados.IdEmpleado



SELECT  ltrim(str(dbo.farmPreVenta.idPreventa))+'F' AS movNumero1,
		dbo.farmPreVenta.idTipoFinanciamiento,
		dbo.farmPreVenta.FechaCreacion,
		dbo.farmPreVenta.idEstadoPreventa AS idEstadoMovimiento,
		dbo.farmAlmacen.descripcion AS dAlmacen,
		dbo.farmEstadosPreventa.Estado,
		dbo.TiposFinanciamiento.Descripcion,
		dbo.farmPreVenta.idCuentaAtencion,
		dbo.farmPreVenta.Total,
		dbo.farmPreVenta.idPreventa AS movNumero
FROM    dbo.farmPreVenta
		LEFT OUTER JOIN dbo.farmAlmacen ON dbo.farmPreVenta.idAlmacen = dbo.farmAlmacen.idAlmacen
		LEFT OUTER JOIN dbo.farmEstadosPreventa ON dbo.farmPreVenta.idEstadoPreventa = dbo.farmEstadosPreventa.idEstadoPreventa
		LEFT OUTER JOIN dbo.TiposFinanciamiento ON dbo.farmPreVenta.idTipoFinanciamiento = dbo.TiposFinanciamiento.IdTipoFinanciamiento
