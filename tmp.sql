SELECT
    dbo.FactOrdenServicio.IdCuentaAtencion,
    dbo.FactOrdenServicio.IdPuntoCarga,
    dbo.FactOrdenServicioPagos.idOrdenPago,
    dbo.FacturacionServicioPagos.precio,
    dbo.FacturacionServicioPagos.idProducto,
    dbo.FactOrdenServicioPagos.IdEstadoFacturacion,
    dbo.FactOrdenServicioPagos.idComprobantePago,
    dbo.FacturacionServicioPagos.cantidad
FROM
    dbo.FactOrdenServicio
    INNER JOIN dbo.FactOrdenServicioPagos ON dbo.FactOrdenServicio.IdOrden = dbo.FactOrdenServicioPagos.idOrden
    RIGHT OUTER JOIN dbo.FacturacionServicioPagos ON dbo.FactOrdenServicioPagos.idOrdenPago = dbo.FacturacionServicioPagos.idOrdenPago
WHERE
    dbo.FactOrdenServicio.IdCuentaAtencion = @IdCuentaAtencion
    and dbo.FacturacionServicioPagos.idProducto = @idProducto
    and dbo.FactOrdenServicioPagos.IdEstadoFacturacion = 4
    and dbo.FactOrdenServicioPagos.idComprobantePago > 0