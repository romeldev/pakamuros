SELECT
    dbo.farmAlmacen.idAlmacen,
    dbo.farmAlmacen.descripcion,
    dbo.farmAlmacen.idTipoLocales,
    dbo.farmAlmacen.idTipoSuministro,
    dbo.farmAlmacen.idEstado,
    dbo.farmSaldo.idProducto,
    dbo.farmSaldo.cantidad,
    dbo.farmSaldo.Precio
FROM
    dbo.farmAlmacen
    RIGHT OUTER JOIN dbo.farmSaldo ON dbo.farmAlmacen.idAlmacen = dbo.farmSaldo.idAlmacen
WHERE
    (dbo.farmAlmacen.idTipoSuministro = '01')
    AND (dbo.farmAlmacen.idEstado = 1)
    AND (dbo.farmAlmacen.idTipoLocales = 'F')
    and dbo.farmSaldo.idProducto = @IdProducto
order by
    dbo.farmAlmacen.idAlmacen