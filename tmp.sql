ALTER PROCEDURE [dbo].[RecetasConCabeceraYdetalleSoloCpt] (@IdReceta Integer) AS
SELECT
    dbo.RecetaCabecera.idReceta,
    dbo.RecetaCabecera.IdPuntoCarga,
    dbo.RecetaCabecera.idCuentaAtencion,
    dbo.RecetaCabecera.idEstado,
    dbo.RecetaDetalle.idItem,
    dbo.RecetaDetalle.CantidadPedida,
    dbo.FactCatalogoServicios.Codigo,
    dbo.FactCatalogoServicios.Nombre,
    dbo.RecetaDetalle.Precio,
    dbo.RecetaDetalle.Total,
    dbo.RecetaCabecera.idComprobantePago,
    (
        SELECT
            TOP 1 dbo.RecetaDetalleItem.DocumentoDespacho
        FROM
            dbo.RecetaDetalleItem
        WHERE
            dbo.RecetaDetalleItem.idReceta = dbo.RecetaCabecera.idReceta
    ) AS DocumentoDespacho,
    dbo.RecetaDetalle.observaciones
FROM
    dbo.FactCatalogoServicios
    RIGHT OUTER JOIN dbo.RecetaDetalle ON dbo.FactCatalogoServicios.IdProducto = dbo.RecetaDetalle.idItem
    LEFT OUTER JOIN dbo.RecetaCabecera ON dbo.RecetaDetalle.idReceta = dbo.RecetaCabecera.idReceta
WHERE
    dbo.RecetaCabecera.idReceta = @IdReceta