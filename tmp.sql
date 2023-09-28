ALTER PROCEDURE [dbo].[AtencionesCEFiltrarPorPaciente] (
    @NroHistoriaClinica int,
    @apellidoPaterno varchar(40),
    @apellidoMaterno varchar(40),
    @primerNombre varchar(40),
    @dni varchar(12),
    @idCuentaAtencion int,
    @lcFechaTriaje varchar(10),
    @ldFechaTriaje1 datetime,
    @ldFechaTriaje2 datetime
) AS declare @filtroAP varchar(50) declare @filtroAM varchar(50) declare @filtroPN varchar(50) declare @Fec1 varchar(50) declare @Fec2 varchar(50)
select
    @filtroAP = @apellidoPaterno + '%'
select
    @filtroAM = @apellidoMaterno + '%'
select
    @filtroPN = @PrimerNombre + '%'
select
    @fec1 = @lcFechaTriaje + ' 00:00:01'
select
    @fec2 = @lcFechaTriaje + ' 23:59:59' if @lcFechaTriaje <> ''
SELECT
    dbo.atencionesCE.idAtencion,
    sigh.dbo.Atenciones.IdCuentaAtencion,
    sigh.dbo.Pacientes.NroHistoriaClinica,
    sigh.dbo.Pacientes.ApellidoPaterno,
    sigh.dbo.Pacientes.ApellidoMaterno,
    sigh.dbo.Pacientes.PrimerNombre,
    dbo.atencionesCE.TriajeFecha,
    sigh.dbo.Servicios.Nombre AS Consultorio,
    sigh.dbo.Atenciones.FechaIngreso AS FechaCita,
    e.Usuario
FROM
    sigh.dbo.Atenciones
    LEFT OUTER JOIN sigh.dbo.Servicios ON sigh.dbo.Atenciones.IdServicioIngreso = sigh.dbo.Servicios.IdServicio
    LEFT OUTER JOIN sigh.dbo.Pacientes ON sigh.dbo.Atenciones.IdPaciente = sigh.dbo.Pacientes.IdPaciente
    RIGHT OUTER JOIN dbo.atencionesCE ON dbo.atencionesCE.idAtencion = sigh.dbo.Atenciones.IdAtencion
    INNER JOIN SIGH.dbo.empleados e on e.idempleado = dbo.atencionesCE.TriajeIdUsuario
WHERE
    dbo.atencionesCE.idAtencion > 0
    and dbo.atencionesCE.TriajeFecha between @ldFechaTriaje1
    AND @ldFechaTriaje2
order by
    dbo.atencionesCE.TriajeFecha DESC
else if @idCuentaAtencion > 0
    SELECT
        dbo.atencionesCE.idAtencion,
        sigh.dbo.Atenciones.IdCuentaAtencion,
        sigh.dbo.Pacientes.NroHistoriaClinica,
        sigh.dbo.Pacientes.ApellidoPaterno,
        sigh.dbo.Pacientes.ApellidoMaterno,
        sigh.dbo.Pacientes.PrimerNombre,
        dbo.atencionesCE.TriajeFecha,
        sigh.dbo.Servicios.Nombre AS Consultorio,
        sigh.dbo.Atenciones.FechaIngreso AS FechaCita,
        e.Usuario
    FROM
        sigh.dbo.Atenciones
        LEFT OUTER JOIN sigh.dbo.Servicios ON sigh.dbo.Atenciones.IdServicioIngreso = sigh.dbo.Servicios.IdServicio
        LEFT OUTER JOIN sigh.dbo.Pacientes ON sigh.dbo.Atenciones.IdPaciente = sigh.dbo.Pacientes.IdPaciente
        RIGHT OUTER JOIN dbo.atencionesCE ON dbo.atencionesCE.idAtencion = sigh.dbo.Atenciones.IdAtencion
        INNER JOIN SIGH.dbo.empleados e on e.idempleado = dbo.atencionesCE.TriajeIdUsuario
    WHERE
        dbo.atencionesCE.idAtencion > 0
        and sigh.dbo.Atenciones.IdCuentaAtencion = @idCuentaAtencion
    order by
        dbo.atencionesCE.TriajeFecha DESC
else if @NroHistoriaClinica > 0
    SELECT
        dbo.atencionesCE.idAtencion,
        sigh.dbo.Atenciones.IdCuentaAtencion,
        sigh.dbo.Pacientes.NroHistoriaClinica,
        sigh.dbo.Pacientes.ApellidoPaterno,
        sigh.dbo.Pacientes.ApellidoMaterno,
        sigh.dbo.Pacientes.PrimerNombre,
        dbo.atencionesCE.TriajeFecha,
        sigh.dbo.Servicios.Nombre AS Consultorio,
        sigh.dbo.Atenciones.FechaIngreso AS FechaCita,
        e.Usuario
    FROM
        sigh.dbo.Atenciones
        LEFT OUTER JOIN sigh.dbo.Servicios ON sigh.dbo.Atenciones.IdServicioIngreso = sigh.dbo.Servicios.IdServicio
        LEFT OUTER JOIN sigh.dbo.Pacientes ON sigh.dbo.Atenciones.IdPaciente = sigh.dbo.Pacientes.IdPaciente
        RIGHT OUTER JOIN dbo.atencionesCE ON dbo.atencionesCE.idAtencion = sigh.dbo.Atenciones.IdAtencion
        INNER JOIN SIGH.dbo.empleados e on e.idempleado = dbo.atencionesCE.TriajeIdUsuario
    WHERE
        dbo.atencionesCE.idAtencion > 0
        and sigh.dbo.Pacientes.NroHistoriaClinica = @NroHistoriaClinica
    order by
        dbo.atencionesCE.TriajeFecha DESC
else if @dni <> ''
    SELECT
        dbo.atencionesCE.idAtencion,
        sigh.dbo.Atenciones.IdCuentaAtencion,
        sigh.dbo.Pacientes.NroHistoriaClinica,
        sigh.dbo.Pacientes.ApellidoPaterno,
        sigh.dbo.Pacientes.ApellidoMaterno,
        sigh.dbo.Pacientes.PrimerNombre,
        dbo.atencionesCE.TriajeFecha,
        sigh.dbo.Servicios.Nombre AS Consultorio,
        sigh.dbo.Atenciones.FechaIngreso AS FechaCita,
        e.Usuario
    FROM
        sigh.dbo.Atenciones
        LEFT OUTER JOIN sigh.dbo.Servicios ON sigh.dbo.Atenciones.IdServicioIngreso = sigh.dbo.Servicios.IdServicio
        LEFT OUTER JOIN sigh.dbo.Pacientes ON sigh.dbo.Atenciones.IdPaciente = sigh.dbo.Pacientes.IdPaciente
        RIGHT OUTER JOIN dbo.atencionesCE ON dbo.atencionesCE.idAtencion = sigh.dbo.Atenciones.IdAtencion
        INNER JOIN SIGH.dbo.empleados e on e.idempleado = dbo.atencionesCE.TriajeIdUsuario
    WHERE
        dbo.atencionesCE.idAtencion > 0
        and sigh.dbo.Pacientes.NroDocumento = @dni
        and sigh.dbo.Pacientes.idDocIdentidad = 1
    order by
        dbo.atencionesCE.TriajeFecha DESC
else if @apellidoPaterno <> '' and @apellidoMaterno <> ''
    SELECT
        dbo.atencionesCE.idAtencion,
        sigh.dbo.Atenciones.IdCuentaAtencion,
        sigh.dbo.Pacientes.NroHistoriaClinica,
        sigh.dbo.Pacientes.ApellidoPaterno,
        sigh.dbo.Pacientes.ApellidoMaterno,
        sigh.dbo.Pacientes.PrimerNombre,
        dbo.atencionesCE.TriajeFecha,
        sigh.dbo.Servicios.Nombre AS Consultorio,
        sigh.dbo.Atenciones.FechaIngreso AS FechaCita,
        e.Usuario
    FROM
        sigh.dbo.Atenciones
        LEFT OUTER JOIN sigh.dbo.Servicios ON sigh.dbo.Atenciones.IdServicioIngreso = sigh.dbo.Servicios.IdServicio
        LEFT OUTER JOIN sigh.dbo.Pacientes ON sigh.dbo.Atenciones.IdPaciente = sigh.dbo.Pacientes.IdPaciente
        RIGHT OUTER JOIN dbo.atencionesCE ON dbo.atencionesCE.idAtencion = sigh.dbo.Atenciones.IdAtencion
        INNER JOIN SIGH.dbo.empleados e on e.idempleado = dbo.atencionesCE.TriajeIdUsuario
    WHERE
        dbo.atencionesCE.idAtencion > 0
        and sigh.dbo.Pacientes.ApellidoPaterno like @filtroAP
        and sigh.dbo.Pacientes.ApellidoMaterno like @filtroAM
    order by
        dbo.atencionesCE.TriajeFecha DESC
        else
if @apellidoPaterno <> '' and @apellidoMaterno = ''
    SELECT
        dbo.atencionesCE.idAtencion,
        sigh.dbo.Atenciones.IdCuentaAtencion,
        sigh.dbo.Pacientes.NroHistoriaClinica,
        sigh.dbo.Pacientes.ApellidoPaterno,
        sigh.dbo.Pacientes.ApellidoMaterno,
        sigh.dbo.Pacientes.PrimerNombre,
        dbo.atencionesCE.TriajeFecha,
        sigh.dbo.Servicios.Nombre AS Consultorio,
        sigh.dbo.Atenciones.FechaIngreso AS FechaCita,
        e.Usuario
    FROM
        sigh.dbo.Atenciones
        LEFT OUTER JOIN sigh.dbo.Servicios ON sigh.dbo.Atenciones.IdServicioIngreso = sigh.dbo.Servicios.IdServicio
        LEFT OUTER JOIN sigh.dbo.Pacientes ON sigh.dbo.Atenciones.IdPaciente = sigh.dbo.Pacientes.IdPaciente
        RIGHT OUTER JOIN dbo.atencionesCE ON dbo.atencionesCE.idAtencion = sigh.dbo.Atenciones.IdAtencion
        INNER JOIN SIGH.dbo.empleados e on e.idempleado = dbo.atencionesCE.TriajeIdUsuario
    WHERE
        dbo.atencionesCE.idAtencion > 0
        and sigh.dbo.Pacientes.ApellidoPaterno like @filtroAP
    order by
        dbo.atencionesCE.TriajeFecha DESC
else if @apellidoPaterno = '' and @apellidoMaterno <> ''
    SELECT
        dbo.atencionesCE.idAtencion,
        sigh.dbo.Atenciones.IdCuentaAtencion,
        sigh.dbo.Pacientes.NroHistoriaClinica,
        sigh.dbo.Pacientes.ApellidoPaterno,
        sigh.dbo.Pacientes.ApellidoMaterno,
        sigh.dbo.Pacientes.PrimerNombre,
        dbo.atencionesCE.TriajeFecha,
        sigh.dbo.Servicios.Nombre AS Consultorio,
        sigh.dbo.Atenciones.FechaIngreso AS FechaCita,
        e.Usuario
    FROM
        sigh.dbo.Atenciones
        LEFT OUTER JOIN sigh.dbo.Servicios ON sigh.dbo.Atenciones.IdServicioIngreso = sigh.dbo.Servicios.IdServicio
        LEFT OUTER JOIN sigh.dbo.Pacientes ON sigh.dbo.Atenciones.IdPaciente = sigh.dbo.Pacientes.IdPaciente
        RIGHT OUTER JOIN dbo.atencionesCE ON dbo.atencionesCE.idAtencion = sigh.dbo.Atenciones.IdAtencion
        INNER JOIN SIGH.dbo.empleados e on e.idempleado = dbo.atencionesCE.TriajeIdUsuario
    WHERE
        dbo.atencionesCE.idAtencion > 0
        and sigh.dbo.Pacientes.ApellidoMaterno like @filtroAM
    order by
        dbo.atencionesCE.TriajeFecha DESC