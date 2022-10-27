SELECT
    dbo.FactCatalogoBienesInsumos.Codigo,
    dbo.FactCatalogoBienesInsumos.Nombre,
    dbo.Pacientes.NroHistoriaClinica,
    dbo.Atenciones.IdCuentaAtencion,
    dbo.Pacientes.ApellidoPaterno,
    dbo.Pacientes.ApellidoMaterno,
    dbo.Pacientes.PrimerNombre,
    dbo.FacturacionCuentasAtencion.IdEstado,
    dbo.Atenciones.IdTipoServicio,
    dbo.Atenciones.FechaIngreso,
    dbo.EstadosCuenta.Descripcion AS DestadoCta,
    dbo.FacturacionBienesFinanciamientos.*,
    dbo.farmMovimiento.idEstadoMovimiento
FROM
    dbo.Pacientes
    RIGHT OUTER JOIN dbo.FacturacionBienesFinanciamientos
    LEFT OUTER JOIN dbo.EstadosCuenta
    RIGHT OUTER JOIN dbo.FacturacionCuentasAtencion
    RIGHT OUTER JOIN dbo.farmMovimientoVentas
    INNER JOIN dbo.farmMovimiento ON dbo.farmMovimientoVentas.movNumero = dbo.farmMovimiento.MovNumero
    AND dbo.farmMovimientoVentas.movTipo = dbo.farmMovimiento.MovTipo
    LEFT OUTER JOIN dbo.Atenciones ON dbo.farmMovimientoVentas.idCuentaAtencion = dbo.Atenciones.IdCuentaAtencion ON dbo.FacturacionCuentasAtencion.IdCuentaAtencion = dbo.Atenciones.IdCuentaAtencion ON dbo.EstadosCuenta.IdEstado = dbo.FacturacionCuentasAtencion.IdEstado ON dbo.FacturacionBienesFinanciamientos.MovNumero = dbo.farmMovimientoVentas.movNumero
    AND dbo.FacturacionBienesFinanciamientos.MovTipo = dbo.farmMovimientoVentas.movTipo ON dbo.Pacientes.IdPaciente = dbo.farmMovimientoVentas.idPaciente
    LEFT OUTER JOIN dbo.FactCatalogoBienesInsumos ON dbo.FacturacionBienesFinanciamientos.IdProducto = dbo.FactCatalogoBienesInsumos.IdProducto
Where dbo.Atenciones.idEstadoAtencion <> 0
and dbo.Atenciones.idCuentaAtencion = @idCuentaAtencion
order by
    dbo.Pacientes.ApellidoPaterno,
    dbo.Pacientes.ApellidoMaterno,
    dbo.Pacientes.PrimerNombre,
    dbo.Pacientes.NroHistoriaClinica