CREATE VIEW HGJ_COMPROBANTEPAGO_DETALLES_VIEW AS
SELECT  /*CAJACOMPROBANTE*/
        Comprobante.IdComprobantePago, Comprobante.NroSerie, Comprobante.NroDocumento, Comprobante.RazonSocial, Comprobante.RUC, Comprobante.IdEstadoComprobante,
        Comprobante.IdCuentaAtencion, Comprobante.IdCaja,Comprobante.IdGestionCaja, Comprobante.IdTurno, Comprobante.IdCajero, Comprobante.IdTipoPago,
        Comprobante.IdTipoComprobante,Comprobante.FechaCobranza, Comprobante.Dctos, Comprobante.Exoneraciones, Comprobante.IdPaciente,
        /*ADICIONALES*/
        case when Pacientes.IdPaciente is not null then
        RTRIM(CONCAT(Pacientes.ApellidoPaterno, ' ', Pacientes.ApellidoMaterno, ' ', Pacientes.PrimerNombre, ' ', Pacientes.SegundoNombre))
        else null end as Paciente,
        Caja.Descripcion as Caja,
        /*BIEN SERVICIO*/
        case when CatalogoSrv.IdProducto is not null then CatalogoSrv.IdProducto else null end as IdProductoSrv,
        case when CatalogoBien.IdProducto is not null then CatalogoBien.IdProducto else null end as IdProducto,
        case when CatalogoSrv.IdProducto is not null then CatalogoSrv.Codigo else CatalogoBien.Codigo end as CodigoUnificado,
        case when CatalogoSrv.IdProducto is not null then CatalogoSrv.Codigo else null end as CodigoCPT,
        case when CatalogoBien.IdProducto is not null then CatalogoBien.Codigo else null end as Codigo,
        case when CatalogoSrv.IdProducto is not null then CatalogoSrv.Nombre else CatalogoBien.Nombre end as Nombre,
        case when FactSrvPago.idOrdenPago is not null then FactSrvPago.Cantidad else FactOrdenBienPago.CantidadPagar end as Cantidad,
        case when FactSrvPago.idOrdenPago is not null then FactSrvPago.Precio else FactOrdenBienPago.PrecioVenta end as PrecioUnitario,
        case when FactSrvPago.idOrdenPago is not null then FactSrvPago.Total else FactOrdenBienPago.TotalPagar end as Importe,
        case when FactSrvPago.idOrdenPago is not null then FactSrvPago.idOrdenPago else null end as IdOrdenPagoSrv,
        case when FactOrdenSrvPago.idOrden is not null then FactOrdenSrvPago.idOrden else null end as IdOrdenSrv,
        case when FactOrdenBien.idOrden is not null then FactOrdenBien.idOrden else null end as IdOrden,
        case when FactOrdenBien.idPreventa is not null then FactOrdenBien.idPreventa else null end as IdPreventa,
        case when FactOrdenBien.MovNumero is not null then FactOrdenBien.MovNumero else null end as MovNumero,
        case when FactOrdenBien.MovTipo is not null then FactOrdenBien.MovTipo else null end as MovTipo

FROM    SIGH.dbo.CajaCaja AS Caja
        INNER JOIN SIGH.dbo.CajaComprobantesPago AS Comprobante ON Caja.IdCaja = Comprobante.idCaja
        /**Servicios**/
        LEFT JOIN  SIGH.dbo.FactOrdenServicioPagos AS FactOrdenSrvPago ON Comprobante.IdComprobantePago = FactOrdenSrvPago.idComprobantePago
        LEFT JOIN SIGH.dbo.FacturacionServicioPagos AS FactSrvPago ON FactOrdenSrvPago.idOrdenPago = FactSrvPago.idOrdenPago
        LEFT JOIN  SIGH.dbo.FactCatalogoServicios AS CatalogoSrv ON FactSrvPago.idProducto = CatalogoSrv.IdProducto
        /**Bienes**/
		LEFT JOIN SIGH.dbo.FactOrdenesBienes AS FactOrdenBien ON Comprobante.IdComprobantePago = FactOrdenBien.idComprobantePago
		LEFT JOIN SIGH.dbo.FacturacionBienesPagos AS FactOrdenBienPago ON FactOrdenBien.idOrden = FactOrdenBienPago.IdOrden
		LEFT JOIN SIGH.dbo.FactCatalogoBienesInsumos AS CatalogoBien ON FactOrdenBienPago.IdProducto = CatalogoBien.IdProducto
		LEFT JOIN SIGH.dbo.Pacientes AS Pacientes ON Comprobante.IdPaciente = Pacientes.IdPaciente

