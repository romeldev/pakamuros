SELECT
    DISTINCT dbo.FactCatalogoBienesInsumos.IdProducto,
    dbo.FactCatalogoBienesInsumos.Codigo,
    dbo.FactCatalogoBienesInsumos.Nombre
FROM
    dbo.farmSaldo
    LEFT OUTER JOIN dbo.farmAlmacen ON dbo.farmSaldo.idAlmacen = dbo.farmAlmacen.idAlmacen
    LEFT OUTER JOIN dbo.FactCatalogoBienesInsumos ON dbo.farmSaldo.idProducto = dbo.FactCatalogoBienesInsumos.IdProducto
WHERE
    (dbo.farmSaldo.cantidad > 0)
    AND (dbo.farmAlmacen.idTipoLocales = "F")