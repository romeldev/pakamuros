ALTER PROCEDURE [dbo].[AtencionesEpisodiosDetalleSeleccionarXpaciente] (@idPaciente int) AS
SELECT
    dbo.AtencionesEpisodiosDetalle.idEpisodio,
    dbo.AtencionesEpisodiosCabecera.FechaApertura,
    dbo.AtencionesEpisodiosCabecera.FechaCierre,
    dbo.TiposServicio.Descripcion AS TipoServicio,
    dbo.Servicios.Nombre AS Servicio,
    dbo.Atenciones.FechaIngreso,
    dbo.Atenciones.IdCuentaAtencion,
    dbo.AtencionesEpisodiosCabecera.idPaciente,
    dbo.Atenciones.IdAtencion,
    dbo.Atenciones.IdTipoServicio,
    Servicios_1.Nombre AS ServIng
FROM
    dbo.Servicios Servicios_1
    RIGHT OUTER JOIN dbo.Atenciones ON Servicios_1.IdServicio = dbo.Atenciones.IdServicioIngreso
    LEFT OUTER JOIN dbo.TiposServicio ON dbo.Atenciones.IdTipoServicio = dbo.TiposServicio.IdTipoServicio
    LEFT OUTER JOIN dbo.Servicios ON dbo.Atenciones.IdServicioEgreso = dbo.Servicios.IdServicio
    RIGHT OUTER JOIN dbo.AtencionesEpisodiosDetalle
    INNER JOIN dbo.AtencionesEpisodiosCabecera ON dbo.AtencionesEpisodiosDetalle.idPaciente = dbo.AtencionesEpisodiosCabecera.idPaciente
    AND dbo.AtencionesEpisodiosDetalle.idEpisodio = dbo.AtencionesEpisodiosCabecera.idEpisodio ON dbo.Atenciones.IdAtencion = dbo.AtencionesEpisodiosDetalle.idAtencion
WHERE
    (
        dbo.AtencionesEpisodiosCabecera.idPaciente = @idPaciente
    )
ORDER BY
    dbo.AtencionesEpisodiosDetalle.idEpisodio desc,
    dbo.Atenciones.FechaIngreso