IF @TodasLasCuentas > 0 BEGIN
SELECT
    dbo.Pacientes.NroHistoriaClinica,
    dbo.Pacientes.ApellidoPaterno,
    dbo.Pacientes.ApellidoMaterno,
    dbo.Pacientes.PrimerNombre,
    dbo.Atenciones.*,
    dbo.FuentesFinanciamiento.Descripcion AS dFuenteFinanciamiento,
    dbo.TiposFinanciamiento.Descripcion AS dtipoFinanciamiento,
    dbo.TiposFinanciamiento.GeneraPago
FROM
    dbo.Atenciones
    LEFT OUTER JOIN dbo.TiposFinanciamiento ON dbo.Atenciones.IdFormaPago = dbo.TiposFinanciamiento.IdTipoFinanciamiento
    LEFT OUTER JOIN dbo.FuentesFinanciamiento ON dbo.Atenciones.idFuenteFinanciamiento = dbo.FuentesFinanciamiento.IdFuenteFinanciamiento
    LEFT OUTER JOIN dbo.Pacientes ON dbo.Atenciones.IdPaciente = dbo.Pacientes.IdPaciente
WHERE
    dbo.Atenciones.idEstadoAtencion <> 0
    and dbo.Atenciones.idCuentaAtencion >= @IdCuentaAtencion
ORDER BY
    dbo.Atenciones.idCuentaAtencion asc
END
ELSE BEGIN
SELECT
    dbo.Pacientes.NroHistoriaClinica,
    dbo.Pacientes.ApellidoPaterno,
    dbo.Pacientes.ApellidoMaterno,
    dbo.Pacientes.PrimerNombre,
    dbo.Atenciones.*,
    dbo.FuentesFinanciamiento.Descripcion AS dFuenteFinanciamiento,
    dbo.TiposFinanciamiento.Descripcion AS dtipoFinanciamiento,
    dbo.TiposFinanciamiento.GeneraPago
FROM
    dbo.Atenciones
    LEFT OUTER JOIN dbo.TiposFinanciamiento ON dbo.Atenciones.IdFormaPago = dbo.TiposFinanciamiento.IdTipoFinanciamiento
    LEFT OUTER JOIN dbo.FuentesFinanciamiento ON dbo.Atenciones.idFuenteFinanciamiento = dbo.FuentesFinanciamiento.IdFuenteFinanciamiento
    LEFT OUTER JOIN dbo.Pacientes ON dbo.Atenciones.IdPaciente = dbo.Pacientes.IdPaciente
WHERE
    dbo.Atenciones.idEstadoAtencion <> 0
    and dbo.Atenciones.idCuentaAtencion = @IdCuentaAtencion
END