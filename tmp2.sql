SELECT
    case
        dbo.FacturacionCatalogoPaquetes.idPuntoCarga
        when 5 then (
            select
                dbo.FactCatalogoBienesInsumos.Codigo
            from
                dbo.FactCatalogoBienesInsumos
            where
                dbo.FactCatalogoBienesInsumos.idProducto = dbo.FacturacionCatalogoPaquetes.idProducto
        )
        else (
            select
                dbo.FactCatalogoServicios.Codigo
            from
                dbo.FactCatalogoServicios
            where
                dbo.FactCatalogoServicios.idProducto = dbo.FacturacionCatalogoPaquetes.idProducto
        )
    end as Codigo,
    case
        dbo.FacturacionCatalogoPaquetes.idPuntoCarga
        when 5 then (
            select
                dbo.FactCatalogoBienesInsumos.nombre
            from
                dbo.FactCatalogoBienesInsumos
            where
                dbo.FactCatalogoBienesInsumos.idProducto = dbo.FacturacionCatalogoPaquetes.idProducto
        )
        else (
            select
                dbo.FactCatalogoServicios.nombre
            from
                dbo.FactCatalogoServicios
            where
                dbo.FactCatalogoServicios.idProducto = dbo.FacturacionCatalogoPaquetes.idProducto
        )
    end as Descripcion,
    dbo.FacturacionCatalogoPaquetes.Cantidad,
    dbo.FacturacionCatalogoPaquetes.Precio,
    dbo.FacturacionCatalogoPaquetes.Importe,
    dbo.FacturacionCatalogoPaquetes.idPuntoCarga,
    dbo.FacturacionCatalogoPaquetes.idProducto
FROM
    dbo.FacturacionCatalogoPaquetes
Where
    dbo.FacturacionCatalogoPaquetes.IdFactPaquete = @IdFactPaquete