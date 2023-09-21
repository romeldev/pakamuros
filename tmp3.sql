ALTER PROCEDURE [dbo].[FactOrdenServicioPorFechas] (
    @FechaInicio datetime,
    @FechaFin datetime,
    @idPuntoCarga int,
    @idServicioPaciente int
) AS

if @idServicioPaciente = 0
    SELECT
        dbo.FactOrdenServicio.IdOrden,
        dbo.FactOrdenServicio.FechaCreacion,
        dbo.FactOrdenServicio.IdCuentaAtencion,
        dbo.Pacientes.NroHistoriaClinica,
        dbo.Pacientes.ApellidoPaterno,
        dbo.Pacientes.ApellidoMaterno,
        dbo.Pacientes.PrimerNombre,
        dbo.EstadosFacturacion.Descripcion AS EstadoOrden,
        dbo.FactOrdenServicio.IdPuntoCarga,
        dbo.FactOrdenServicio.IdEstadoFacturacion,
        FechaDespacho,
        dbo.FactOrdenServicio.IdPaciente,
        E.Usuario
    FROM
        dbo.FactOrdenServicio
        LEFT OUTER JOIN dbo.Pacientes ON dbo.FactOrdenServicio.IdPaciente = dbo.Pacientes.IdPaciente
        LEFT OUTER JOIN dbo.EstadosFacturacion ON dbo.FactOrdenServicio.IdEstadoFacturacion = dbo.EstadosFacturacion.IdEstadoFacturacion
        INNER JOIN SIGH..Empleados E ON E.IDEMPLEADO = dbo.FactOrdenServicio.IdUsuario
    WHERE
        (
            dbo.FactOrdenServicio.fechaCreacion BETWEEN @FechaInicio
            and @FechaFin
        )
        and @idPuntoCarga = dbo.FactOrdenServicio.idPuntoCarga
    ORDER BY
        dbo.FactOrdenServicio.fechaCreacion desc,
        dbo.FactOrdenServicio.IdOrden desc
else
    SELECT
        dbo.FactOrdenServicio.IdOrden,
        dbo.FactOrdenServicio.FechaCreacion,
        dbo.FactOrdenServicio.IdCuentaAtencion,
        dbo.Pacientes.NroHistoriaClinica,
        dbo.Pacientes.ApellidoPaterno,
        dbo.Pacientes.ApellidoMaterno,
        dbo.Pacientes.PrimerNombre,
        dbo.EstadosFacturacion.Descripcion AS EstadoOrden,
        dbo.FactOrdenServicio.IdPuntoCarga,
        dbo.FactOrdenServicio.IdEstadoFacturacion,
        FechaDespacho,
        dbo.FactOrdenServicio.IdPaciente,
        E.Usuario
    FROM
        dbo.FactOrdenServicio
        LEFT OUTER JOIN dbo.Pacientes ON dbo.FactOrdenServicio.IdPaciente = dbo.Pacientes.IdPaciente
        LEFT OUTER JOIN dbo.EstadosFacturacion ON dbo.FactOrdenServicio.IdEstadoFacturacion = dbo.EstadosFacturacion.IdEstadoFacturacion
        INNER JOIN SIGH..Empleados E ON E.IDEMPLEADO = dbo.FactOrdenServicio.IdUsuario
    WHERE
        (
            dbo.FactOrdenServicio.fechaCreacion BETWEEN @FechaInicio
            and @FechaFin
        )
        and @idPuntoCarga = dbo.FactOrdenServicio.idPuntoCarga
        and dbo.FactOrdenServicio.idServicioPaciente = @idServicioPaciente
    ORDER BY
        dbo.FactOrdenServicio.fechaCreacion desc,
        dbo.FactOrdenServicio.IdOrden desc