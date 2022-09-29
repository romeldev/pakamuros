SELECT
    dbo.Servicios.IdServicio,
    LTRIM(dbo.Servicios.Nombre) + "  (" + LTRIM(dbo.Especialidades.Nombre) + ")  (" + LTRIM(dbo.TiposServicio.Descripcion) + ")" AS DservicioHosp
FROM
    dbo.Servicios
    LEFT OUTER JOIN dbo.TiposServicio ON dbo.Servicios.IdTipoServicio = dbo.TiposServicio.IdTipoServicio
    LEFT OUTER JOIN dbo.Especialidades ON dbo.Servicios.IdEspecialidad = dbo.Especialidades.IdEspecialidad
WHERE
    dbo.Servicios.IdTipoServicio in (2, 4)
ORDER BY
    dbo.TiposServicio.Descripcion,
    dbo.Servicios.Nombre