SELECT
    dbo.CajaComprobantesPago.IdCuentaAtencion,
    dbo.CajaComprobantesPago.IdEstadoComprobante,
    dbo.FacturacionServicioPagos.idProducto
FROM
    dbo.CajaComprobantesPago
    RIGHT OUTER JOIN dbo.FactOrdenServicioPagos ON dbo.CajaComprobantesPago.IdComprobantePago = dbo.FactOrdenServicioPagos.idComprobantePago
    RIGHT OUTER JOIN dbo.FacturacionServicioPagos ON dbo.FactOrdenServicioPagos.idOrdenPago = dbo.FacturacionServicioPagos.idOrdenPago
WHERE
    dbo.CajaComprobantesPago.IdEstadoComprobante = 4
    and dbo.CajaComprobantesPago.IdCuentaAtencion = @IdCuentaAtencion
    and dbo.FacturacionServicioPagos.idProducto = @lnIdServicio