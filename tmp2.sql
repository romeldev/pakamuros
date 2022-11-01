SELECT
    dbo.FactCatalogoServicios.IdProducto,
    dbo.FactCatalogoServicios.Codigo,
    dbo.FactCatalogoServicios.Nombre,
    dbo.FactCatalogoServiciosHosp.IdTipoFinanciamiento,
    dbo.FactCatalogoServicios.EsCPT,
    dbo.FactCatalogoServiciosHosp.PrecioUnitario,
    dbo.FactCatalogoServiciosHosp.SeUsaSinPrecio,
    dbo.FactCatalogoServicios.idEstado
FROM
    dbo.FactCatalogoServicios
    RIGHT OUTER JOIN dbo.FactCatalogoServiciosHosp ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosHosp.IdProducto
WHERE
    (
        dbo.FactCatalogoServiciosHosp.IdTipoFinanciamiento = 2
    )
    AND (
        (dbo.FactCatalogoServiciosHosp.PrecioUnitario > 0)
        OR (dbo.FactCatalogoServiciosHosp.SeUsaSinPrecio = 1)
    )
    AND (dbo.FactCatalogoServicios.EsCPT = 1)
ORDER BY
    dbo.FactCatalogoServicios.Nombre