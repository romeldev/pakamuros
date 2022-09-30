SELECT
    dbo.Atenciones.IdTipoServicio,
    dbo.Atenciones.IdPaciente,
    dbo.Atenciones.IdAtencion,
    dbo.Atenciones.IdCuentaAtencion,
    dbo.Pacientes.ApellidoPaterno,
    dbo.Pacientes.ApellidoMaterno,
    dbo.Pacientes.PrimerNombre,
    dbo.Pacientes.SegundoNombre,
    dbo.Pacientes.NroHistoriaClinica,
    dbo.Pacientes.FechaNacimiento AS FecNacim,
    CONVERT(char(10), dbo.Atenciones.FechaIngreso, 103) AS FechaIngreso,
    dbo.Atenciones.HoraIngreso,
    CONVERT(char(10), dbo.Atenciones.FechaEgreso, 103) AS FechaEgreso,
    dbo.Atenciones.HoraEgreso,
    dbo.Servicios.Nombre AS ServicioActual,
    dbo.Atenciones.Edad AS Edad,
    dbo.Pacientes.IdTipoNumeracion,
    dbo.Atenciones.IdServicioIngreso,
    dbo.TiposNumeracionHistoria.Descripcion AS TipoNumeracion,
    CONVERT(
        char(10),
        dbo.Atenciones.FechaEgresoAdministrativo,
        103
    ) AS FechaEgresoAdministrativo,
    dbo.Atenciones.HoraEgresoAdministrativo,
    dbo.FuentesFinanciamiento.Descripcion AS [Plan],
    dbo.Atenciones.idEstadoAtencion,
    dbo.atenciones.idMedicoEgreso
FROM
    dbo.Atenciones
    LEFT OUTER JOIN dbo.FuentesFinanciamiento ON dbo.Atenciones.idFuenteFinanciamiento = dbo.FuentesFinanciamiento.IdFuenteFinanciamiento
    LEFT OUTER JOIN dbo.Servicios ON dbo.Atenciones.IdServicioEgreso = dbo.Servicios.IdServicio
    LEFT OUTER JOIN dbo.Pacientes ON dbo.Atenciones.IdPaciente = dbo.Pacientes.IdPaciente
    LEFT OUTER JOIN dbo.TiposNumeracionHistoria ON dbo.Pacientes.IdTipoNumeracion = dbo.TiposNumeracionHistoria.IdTipoNumeracion

WHERE dbo.Pacientes.idDocIdentidad=1
    and dbo.Pacientes.NroDocumento =''72918104''
    and dbo.Atenciones.IdServicioEgreso =249 
    and dbo.Atenciones.idTipoServicio in (2,4) and dbo.atenciones.EsPacienteExterno<>1
order by 
    Atenciones.FechaIngreso desc,
    Atenciones.HoraIngreso desc,
    Pacientes.ApellidoPaterno,
    Pacientes.ApellidoMaterno,
    Pacientes.PrimerNombre'