SELECT
    (
        SELECT
            ValorTexto
        FROM
            SIGH..Parametros
        WHERE
            IdParametro = 239
    ) AS CDISA,
    SUBSTRING(
        CONVERT(varchar, DATEADD(MONTH, -1, GETDATE()), 112),
        1,
        6
    ) AS CPERIODO,
    (
        SELECT
            SUBSTRING(ValorTexto, 1, 6)
        FROM
            SIGH..Parametros
        WHERE
            IdParametro = 208
    ) AS CCODUE,
    FactCatalogoBienesInsumos.Codigo AS MEDCOD,
    FactCatalogoBienesInsumos.Nombre AS DESCR,
    CASE
        FactCatalogoBienesInsumos.TipoProducto
        WHEN 1 THEN 'I'
        ELSE 'M'
    END AS MEDTIP,
    CONVERT(
        decimal(12, 6),
        FactCatalogoBienesInsumos.PrecioCompra
    ) AS PREADJ,
    CONVERT(
        decimal(12, 6),
        FactCatalogoBienesInsumos.PrecioDistribucion
    ) AS PREDIST,
    CONVERT(decimal(12, 6), fcbih.PrecioUnitario) as PREOPE,
    convert(
        varchar(10),
(
            select
                min (FechaVencimiento)
            from
                dbo.FarmSaldoDetallado A
            WHERE
                Cantidad > 0
                and idProducto = farmSaldo.idProducto
        ),
        103
    ) AS FECHAMOD,
    (
        SELECT
            MAX(FMD.RegistroSanitario)
        FROM
            dbo.farmSaldoDetallado fsd
            inner join dbo.farmMovimientoDetalle fmd on fmd.idProducto = fsd.idProducto
            and fmd.Lote = fsd.Lote
            INNER JOIN dbo.farmMovimiento fm on fm.MovNumero = fmd.MovNumero
        where
            fsd.Cantidad > 0
            and fmd.MovTipo = 'E'
            and fmd.idProducto = farmSaldo.idProducto
            and fm.idAlmacenDestino = 2
    ) AS REG_SANIT
FROM
    farmSaldo
    LEFT OUTER JOIN farmAlmacen ON farmSaldo.idAlmacen = farmAlmacen.idAlmacen
    LEFT OUTER JOIN FactCatalogoBienesInsumos ON farmSaldo.idProducto = FactCatalogoBienesInsumos.IdProducto
    INNER JOIN dbo.FactCatalogoBienesInsumosHosp fcbih on fcbih.idproducto = FactCatalogoBienesInsumos.IdProducto
Where
    dbo.farmAlmacen.idTipoLocales IN ('A', 'F')
    and farmSaldo.cantidad > 0
    and fcbih.IdTipoFinanciamiento = 1
GROUP BY
    farmSaldo.idProducto,
    FactCatalogoBienesInsumos.Codigo,
    FactCatalogoBienesInsumos.Nombre,
    FactCatalogoBienesInsumos.TipoProducto,
    FactCatalogoBienesInsumos.PrecioCompra,
    FactCatalogoBienesInsumos.PrecioDistribucion,
    fcbih.PrecioUnitario
ORDER BY
    dbo.FactCatalogoBienesInsumos.Codigo