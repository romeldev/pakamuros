USE [SIGH]
GO
/****** Object:  StoredProcedure [dbo].[CajaComprobantesPagoAgregar]    Script Date: 08/03/2021 10:29:54 a. m. ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
ALTER procedure [dbo].[CajaComprobantesPagoAgregar]
(@TipoCambio money,
@NroSerie varchar(4) ,
@NroDocumento varchar(8) ,
@RazonSocial varchar(100) ,
@RUC char(11) ,
@SubTotal money,
@IGV money,
@IdComprobantePago int output,
@FechaCobranza datetime,
@IdTipoOrden int,
@Observaciones varchar(250) ,
@IdTipoComprobante int,
@IdCuentaAtencion int,
@IdEstadoComprobante int,
@IdGestionCaja int,
@IdTipoPago int,
@Total money,
@IdUsuarioAuditoria int,
@idPaciente int,
@idformaPago int,
@idFarmacia int,
@idCaja int,
@idTurno int,
@idCajero int,
@Exoneraciones money,
@Dctos money,
@Adelantos money,
@idTipoFinanciamiento int,
@DNI varchar(11) ,
@TieneCredito varchar(1),
@fechaEmision datetime
)
AS
-- Si se trata de una factura (IdTipoComprobante = 2) & Parametro 533 es N (Factura no incrementa IGV):
-- Subtotal = Total, IGV = 0.

IF (@IdTipoComprobante IN (2) AND (select ValorTexto from Parametros where IdParametro = 533) = 'N')
BEGIN
	set @SubTotal	= @Total;
	set @IGV		= 0;
END

insert into CajaComprobantesPago (
TipoCambio,NroSerie,NroDocumento,RazonSocial,RUC,SubTotal,IGV,FechaCobranza,IdTipoOrden,Observaciones,
IdTipoComprobante,IdCuentaAtencion,IdEstadoComprobante,IdGestionCaja,IdTipoPago,Total,idpaciente,idformapago,
idFarmacia,idCaja,idTurno,idCajero,Exoneraciones,Dctos,Adelantos,idTipoFinanciamiento,DNI,TieneCredito,
fechaEmision) 
values (
@TipoCambio,@NroSerie,@NroDocumento,@RazonSocial,@RUC,@SubTotal,@IGV,@FechaCobranza,@IdTipoOrden,@Observaciones,
@IdTipoComprobante,@IdCuentaAtencion,@IdEstadoComprobante,@IdGestionCaja,@IdTipoPago,@Total,@idPaciente,@idformaPago,
@idFarmacia,@idCaja,@idTurno,@idCajero,@Exoneraciones,@Dctos,@Adelantos,@idTipoFinanciamiento,@DNI,@TieneCredito,
@fechaEmision)
set @IdComprobantePago = @@Identity

-- Insertar registros a tabla de control para FE (HGJ_FACTURACION_ELECTRONICA_CONTROL)
-- Solo inserta cuando se trata de una boleta (IdTipoComprobante = 3) o de una factura (IdTipoComprobante = 2)
IF (@IdTipoComprobante IN (2, 3))
  IF (@idFarmacia IS NULL)
    BEGIN
	    INSERT INTO HGJ_FACTURACION_ELECTRONICA_CONTROL (id_tipo_comprobante,idComprobantePago,tipo_operacion,fecha,enviado,respuesta)
	    VALUES (@IdTipoComprobante, @IdComprobantePago, 1, CURRENT_TIMESTAMP, 0, NULL);
        -- Insertar registros a tabla jobs
        INSERT INTO SISJAEN.dbo.jobs (queue,payload,attempts,available_at,created_at)
        VALUES ('default','{"displayName":"App\\Jobs\\NuevoComprobante","job":"Illuminate\\Queue\\CallQueuedHandler@call","maxTries":null,"delay":null,"timeout":null,"timeoutAt":null,"data":{"commandName":"App\\Jobs\\NuevoComprobante","command":"O:25:\"App\\Jobs\\NuevoComprobante\":9:{s:44:\"\u0000App\\Jobs\\NuevoComprobante\u0000IdComprobantePago\";s:'+CAST(LEN(@IdComprobantePago) AS varchar(10))+':\"'+CAST(@IdComprobantePago AS varchar(10))+'\";s:6:\"\u0000*\u0000job\";N;s:10:\"connection\";N;s:5:\"queue\";N;s:15:\"chainConnection\";N;s:10:\"chainQueue\";N;s:5:\"delay\";N;s:10:\"middleware\";a:0:{}s:7:\"chained\";a:0:{}}"}}',
        0,DATEDIFF(SECOND,{d '1970-01-01'}, GETDATE()),DATEDIFF(SECOND,{d '1970-01-01'}, GETDATE()));
    END
 ELSE
    BEGIN
        INSERT INTO HGJ_FACTURACION_ELECTRONICA_CONTROL (id_tipo_comprobante,idComprobantePago,tipo_operacion,fecha,enviado,respuesta,origen)
	    VALUES (@IdTipoComprobante, @IdComprobantePago, 1, CURRENT_TIMESTAMP, 0, NULL,'FARMACIA');
        INSERT INTO SISJAEN.dbo.jobs (queue,payload,attempts,available_at,created_at)
        VALUES ('default','{"uuid":"78228d61-0caf-4150-b1d8-1a538d12cfe0","displayName":"App\\Jobs\\NuevoComprobanteFarmacia","job":"Illuminate\\Queue\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"delay":null,"timeout":null,"timeoutAt":null,"data":{"commandName":"App\\Jobs\\NuevoComprobanteFarmacia","command":"O:33:\"App\\Jobs\\NuevoComprobanteFarmacia\":9:{s:52:\"\u0000App\\Jobs\\NuevoComprobanteFarmacia\u0000IdComprobantePago\";s:'+CAST(LEN(@IdComprobantePago) AS varchar(10))+':\"'+CAST(@IdComprobantePago AS varchar(10))+'\";s:3:\"job\";N;s:10:\"connection\";N;s:5:\"queue\";N;s:15:\"chainConnection\";N;s:10:\"chainQueue\";N;s:5:\"delay\";N;s:10:\"middleware\";a:0:{}s:7:\"chained\";a:0:{}}"}}',
        0,DATEDIFF(SECOND,{d '1970-01-01'}, GETDATE()),DATEDIFF(SECOND,{d '1970-01-01'}, GETDATE()));
	END