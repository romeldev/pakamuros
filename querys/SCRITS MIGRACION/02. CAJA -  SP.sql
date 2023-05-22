USE [SIGH]
GO
/****** Object:  StoredProcedure [dbo].[CajaComprobantesPagoAgregar]    Script Date: 28/10/2022 10:21:35 a. m. ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO

/*UPDATE CajaComprobantesPagoAgregar SP*/
ALTER procedure [dbo].[CajaComprobantesPagoAgregar] ( @TipoCambio money, @NroSerie char(4), @NroDocumento char(8), 
@RazonSocial varchar(50), @RUC char(11), @SubTotal money, @IGV money, @IdComprobantePago int output, 
@FechaCobranza datetime, @IdTipoOrden int, @Observaciones varchar(100), @IdTipoComprobante int, 
@IdCuentaAtencion int, @IdEstadoComprobante int, @IdGestionCaja int, @IdTipoPago int, @Total money, 
@IdUsuarioAuditoria int, @idPaciente int, @idformaPago int, @idFarmacia int, @idCaja int, @idTurno int, 
@idCajero int, @Exoneraciones money, @Dctos money, @Adelantos money, @idTipoFinanciamiento int
) 
AS 
BEGIN
-- Si se trata de una factura (IdTipoComprobante = 2) & Parametro 533 es N (Factura no incrementa IGV):
-- Subtotal = Total, IGV = 0.
IF ( @IdTipoComprobante IN (2) AND (select ValorTexto from Parametros where IdParametro = 533) = 'N') 
   BEGIN
     set @SubTotal = @Total;
     set @IGV = 0;
   END


insert into CajaComprobantesPago ( TipoCambio, NroSerie, NroDocumento, RazonSocial, RUC, SubTotal, IGV, 
FechaCobranza, IdTipoOrden, Observaciones, IdTipoComprobante, IdCuentaAtencion, IdEstadoComprobante, 
IdGestionCaja, IdTipoPago, Total, idpaciente, idformapago, idFarmacia, idCaja, idTurno, idCajero, 
Exoneraciones, Dctos, Adelantos, idTipoFinanciamiento
  )
values ( @TipoCambio, @NroSerie, @NroDocumento, @RazonSocial, @RUC, @SubTotal, @IGV, @FechaCobranza, 
@IdTipoOrden, @Observaciones, @IdTipoComprobante, @IdCuentaAtencion, @IdEstadoComprobante, @IdGestionCaja, 
@IdTipoPago, @Total, @idPaciente, @idformaPago, @idFarmacia, @idCaja, @idTurno, @idCajero, @Exoneraciones, 
@Dctos, @Adelantos, @idTipoFinanciamiento
  )
set @IdComprobantePago = @@Identity -- Insertar registros a tabla de control para FE (HGJ_FACTURACION_ELECTRONICA_CONTROL)
  -- Solo inserta cuando se trata de una boleta (IdTipoComprobante = 3) o de una factura (IdTipoComprobante = 2)
  IF (@IdTipoComprobante IN (2, 3, 4)) 
    IF (@idFarmacia IS NULL) 
        BEGIN
         INSERT INTO SISJAEN.dbo.HGJ_FACTURACION_ELECTRONICA_CONTROL (id_tipo_comprobante, idComprobantePago, tipo_operacion, fecha, enviado, respuesta)
         VALUES (@IdTipoComprobante, @IdComprobantePago,1,CURRENT_TIMESTAMP,0,NULL);
         -- Insertar registros a tabla jobs
         INSERT INTO SISJAEN.dbo.jobs (queue,payload,attempts,available_at,created_at)
         VALUES ('default',
         '{"displayName":"App\\Jobs\\NuevoComprobante","job":"Illuminate\\Queue\\CallQueuedHandler@call","maxTries":null,"delay":null,"timeout":null,"timeoutAt":null,"data":{"commandName":"App\\Jobs\\NuevoComprobante","command":"O:25:\"App\\Jobs\\NuevoComprobante\":9:{s:44:\"\u0000App\\Jobs\\NuevoComprobante\u0000IdComprobantePago\";s:' + CAST(LEN(@IdComprobantePago) AS varchar(10)) + ':\"' + CAST(@IdComprobantePago AS varchar(10)) + '\";s:6:\"\u0000*\u0000job\";N;s:10:\"connection\";N;s:5:\"queue\";N;s:15:\"chainConnection\";N;s:10:\"chainQueue\";N;s:5:\"delay\";N;s:10:\"middleware\";a:0:{}s:7:\"chained\";a:0:{}}"}}',
         0,DATEDIFF(SECOND, { d '1970-01-01' }, GETDATE()), DATEDIFF(SECOND, { d '1970-01-01' }, GETDATE()));
        END
     ELSE 
       BEGIN
       INSERT INTO SISJAEN.dbo.HGJ_FACTURACION_ELECTRONICA_CONTROL (id_tipo_comprobante,idComprobantePago,tipo_operacion,fecha, enviado,respuesta,origen)
       VALUES (@IdTipoComprobante, @IdComprobantePago, 1, CURRENT_TIMESTAMP, 0, NULL, 'FARMACIA');
       INSERT INTO SISJAEN.dbo.jobs (queue, payload, attempts, available_at, created_at)
       VALUES ('default',
       '{"uuid":"78228d61-0caf-4150-b1d8-1a538d12cfe0","displayName":"App\\Jobs\\NuevoComprobanteFarmacia","job":"Illuminate\\Queue\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"delay":null,"timeout":null,"timeoutAt":null,"data":{"commandName":"App\\Jobs\\NuevoComprobanteFarmacia","command":"O:33:\"App\\Jobs\\NuevoComprobanteFarmacia\":9:{s:52:\"\u0000App\\Jobs\\NuevoComprobanteFarmacia\u0000IdComprobantePago\";s:' + CAST(LEN(@IdComprobantePago) AS varchar(10)) + ':\"' + CAST(@IdComprobantePago AS varchar(10)) + '\";s:3:\"job\";N;s:10:\"connection\";N;s:5:\"queue\";N;s:15:\"chainConnection\";N;s:10:\"chainQueue\";N;s:5:\"delay\";N;s:10:\"middleware\";a:0:{}s:7:\"chained\";a:0:{}}"}}',
       0, DATEDIFF(SECOND, { d '1970-01-01' }, GETDATE()), DATEDIFF(SECOND, { d '1970-01-01' }, GETDATE()));
       END
END

GO
ALTER PROCEDURE [dbo].[CajaNroDocumentoSeleccionarPorIdCaja]
(
@lIdCaja int
)
AS
DECLARE @param377 varchar(30); 
set @param377 = (select ValorTexto from Parametros where IdParametro=377)
if @param377='s'
	begin
		Select nd.IdCaja,nd.IdTipoComprobante,tc.Descripcion TipoComprobante 
					 ,nd.NroSerie,nd.nroDocumento,nd.nroDocumentoInicial,nd.nroDocumentoFinal,
					 nd.FacturaSinIGV 
					 from CajaNroDocumento nd,CajaTiposComprobante tc  
					 Where nd.IdTipoComprobante = tc.IdTipoComprobante 
					 and nd.IdCaja = @lIdCaja 
					 and nd.IdTipoComprobante in (2,4) 
					 Union All 
					 Select 0,IdTipoComprobante,Descripcion TipoComprobante 
					 ,'','','','',''
					 From CajaTiposComprobante 
					 where IdTipoComprobante not in (Select IdTipoComprobante from 
					 CajaNroDocumento where IdCaja = @lIdCaja)
					 and IdTipoComprobante in (2,4) 
	end
else
	begin
		Select nd.IdCaja,nd.IdTipoComprobante,tc.Descripcion TipoComprobante 
					 ,nd.NroSerie,nd.nroDocumento,nd.nroDocumentoInicial,nd.nroDocumentoFinal,
					 nd.FacturaSinIGV  
					 from CajaNroDocumento nd,CajaTiposComprobante tc  
					 Where nd.IdTipoComprobante = tc.IdTipoComprobante 
					 and nd.IdCaja = @lIdCaja 
					 Union All 
					 Select 0,IdTipoComprobante,Descripcion TipoComprobante 
					 ,'','','','',''
					 From CajaTiposComprobante 
					 where IdTipoComprobante not in (Select IdTipoComprobante from 
					 CajaNroDocumento where IdCaja = @lIdCaja)
	end
  GO
  ALTER PROCEDURE [dbo].[CajaTiposComprobanteSeleccionarTodos]
as
DECLARE @param377 varchar(30); 
set @param377 = (select ValorTexto from Parametros where IdParametro=377)
if @param377='s'
 BEGIN
    select *  from CajaTiposComprobante WHERE IdTipoComprobante IN (2,4) order  by Descripcion
 END
 ELSE
  BEGIN 
  select *  from CajaTiposComprobante order  by Descripcion
  END

GO

CREATE PROCEDURE HGJ_SP_CAJA_GESTION_LISTA_PORFECHA_USUARIO(@PID_CAJERO INT, @PFECHA DATE)
AS
select cg.IdGestionCaja as id, cc.Descripcion as caja, e.Usuario as usuario,
CONVERT(VARCHAR(10), cg.FechaApertura, 103) + ' ' + CONVERT(VARCHAR(8), cg.FechaApertura, 24) as faper,
CONVERT(VARCHAR(10), cg.FechaCierre, 103) + ' ' +  CONVERT(VARCHAR(8), cg.FechaCierre, 24) as fcierre
from CajaGestion cg
inner join CajaCaja cc on cg.IdCaja = cc.IdCaja
inner join Empleados e on cg.IdCajero = e.IdEmpleado
where cg.IdCajero = @PID_CAJERO and CAST(cg.FechaApertura as date) = @PFECHA
order by cg.FechaApertura desc

GOCREATE PROCEDURE [dbo].[HGJ_SP_CAJA_DIARIO_CAJERO](@PIDGESTIONCAJA INT)
AS
	select
	cg.IdGestionCaja, cg.FechaApertura, cg.FechaCierre, ccp.FechaCobranza,
	cc.Descripcion as DescripcionCaja, ct.Descripcion as DescripcionTurno,
	UPPER(e.ApellidoPaterno) +' '+UPPER(e.ApellidoMaterno) +', '+UPPER(e.Nombres) as NombreCajero,
	ctc.Descripcion as DescripcionTipo,
	ccp.NroSerie, ccp.NroDocumento, ccp.RazonSocial,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.SubTotal end) as SubTotal,
	ccp.Exoneraciones,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.Total end) as Total,
	cec.IdEstadoComprobante, upper(cec.Descripcion) as DescripcionEstado, (case when ccp.idFarmacia is null then 'SERVICIO' else 'FARMACIA' end) as tipo_origen,
	'' as serie_afectado,
	'' as correlativo_afectado
	from
	CajaGestion cg
	inner join CajaCaja cc on cg.IdCaja = cc.IdCaja
	inner join CajaTurno ct on cg.IdTurno = ct.IdTurno
	inner join Empleados e on cg.IdCajero = e.IdEmpleado
	left join CajaComprobantesPago ccp on cg.IdGestionCaja = ccp.IdGestionCaja
	left join CajaTiposComprobante ctc on ccp.IdTipoComprobante = ctc.IdTipoComprobante
	left join CajaEstadosComprobante cec on ccp.IdEstadoComprobante = cec.IdEstadoComprobante
	where cg.IdGestionCaja = @PIDGESTIONCAJA
	UNION
	select
	cg.IdGestionCaja, cg.FechaApertura, cg.FechaCierre, cd.fechaDevolucion as fechaEmision,
	cc.Descripcion collate Modern_Spanish_CI_AS as DescripcionCaja, ct.Descripcion collate Modern_Spanish_CI_AS as DescripcionTurno,
	UPPER(e.ApellidoPaterno collate Modern_Spanish_CI_AS) +' '+UPPER(e.ApellidoMaterno collate Modern_Spanish_CI_AS) +', '+UPPER(e.Nombres collate Modern_Spanish_CI_AS) as NombreCajero,
	'N.CREDITO' as DescripcionTipo,
	LEFT(cd.notaCreditoNumero collate Modern_Spanish_CI_AS, 4) as NroSerie, 
	REPLACE(cd.notaCreditoNumero, LEFT(cd.notaCreditoNumero, 5), '') collate Modern_Spanish_CI_AS as NroDocumento,
	ccp.RazonSocial collate Modern_Spanish_CI_AS,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.SubTotal end)*0 as SubTotal,
	ccp.Exoneraciones*0,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.Total end)*-1 as Total,
	cec.IdEstadoComprobante, upper(cec.Descripcion) collate Modern_Spanish_CI_AS as DescripcionEstado, (case when ccp.idFarmacia is null then 'SERVICIO' else 'FARMACIA' end) as tipo_origen,
	ccp.NroSerie collate Modern_Spanish_CI_AS as serie_afectado,
	ccp.NroDocumento as correlativo_afectado
	from 
	CajaComprobantesPago ccp inner join CajaDevoluciones cd on ccp.IdComprobantePago = cd.idComprobantePago
	inner join CajaGestion cg on cd.IdGestionCaja = cg.IdGestionCaja
	inner join CajaCaja cc on cg.IdCaja = cc.IdCaja
	inner join CajaTurno ct on cg.IdTurno = ct.IdTurno
	inner join Empleados e on cg.IdCajero = e.IdEmpleado
	left join CajaTiposComprobante ctc on ccp.IdTipoComprobante = ctc.IdTipoComprobante
	left join CajaEstadosComprobante cec on ccp.IdEstadoComprobante = cec.IdEstadoComprobante
	where cg.IdGestionCaja = @PIDGESTIONCAJA
	--order by IdTipoComprobante asc

  GO
  create view v_gestioncaja_productos 
as SELECT
                        RTRIM(LTRIM(dbo.FactCatalogoServicios.Codigo)) as Codigo,
                        dbo.FactCatalogoServicios.Nombre AS NombreProducto,
                        dbo.FacturacionServicioPagos.Cantidad,
                        dbo.FacturacionServicioPagos.Precio AS PrecioUnitario,
                        dbo.FacturacionServicioPagos.Total AS totalPorPagar,
                        dbo.CajaComprobantesPago.NroSerie,
                        dbo.CajaComprobantesPago.NroDocumento,
                        dbo.CajaComprobantesPago.RazonSocial,
                        dbo.CajaComprobantesPago.IdEstadoComprobante,
                        dbo.CajaComprobantesPago.Exoneraciones,
                        dbo.CajaComprobantesPago.idTurno,
                        dbo.CajaComprobantesPago.IdCajero,
                        dbo.Pacientes.NroHistoriaClinica,
                        dbo.CajaComprobantesPago.idCaja,
                        dbo.CajaCaja.Descripcion AS nombreCaja,
                        (select ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres  from Empleados where IdEmpleado =FactOrdenServicioPagos.idUsuario ) as UsuarioDespacho,
                        dbo.CajaComprobantesPago.IdGestionCaja,
                        'SERVICIO' as TipoOrigen
                        FROM         dbo.CajaCaja INNER JOIN
                        dbo.CajaComprobantesPago ON dbo.CajaCaja.IdCaja = dbo.CajaComprobantesPago.idCaja INNER JOIN
                        dbo.FacturacionServicioPagos INNER JOIN
                        dbo.FactCatalogoServicios ON dbo.FacturacionServicioPagos.idProducto = dbo.FactCatalogoServicios.IdProducto INNER JOIN
                        dbo.FactOrdenServicioPagos ON dbo.FacturacionServicioPagos.idOrdenPago = dbo.FactOrdenServicioPagos.idOrdenPago ON
                        dbo.CajaComprobantesPago.IdComprobantePago = dbo.FactOrdenServicioPagos.idComprobantePago LEFT OUTER JOIN
                        dbo.Pacientes ON dbo.CajaComprobantesPago.IdPaciente = dbo.Pacientes.IdPaciente
                        UNION
                        -- RELACION FARMACIA
                        SELECT
                        RTRIM(LTRIM(dbo.FactCatalogoBienesInsumos.Codigo)) as Codigo,
                        dbo.FactCatalogoBienesInsumos.Nombre AS NombreProducto,
                        dbo.FacturacionBienesPagos.CantidadPagar AS cantidad,
                        dbo.FacturacionBienesPagos.PrecioVenta AS PrecioUnitario,
                        dbo.FacturacionBienesPagos.TotalPagar AS totalPorPagar,
                        dbo.CajaComprobantesPago.NroSerie,
                        dbo.CajaComprobantesPago.NroDocumento,
                        dbo.CajaComprobantesPago.RazonSocial,
                        dbo.CajaComprobantesPago.IdEstadoComprobante,
                        dbo.CajaComprobantesPago.Exoneraciones,
                        dbo.CajaComprobantesPago.idTurno,
                        dbo.CajaComprobantesPago.IdCajero,
                        dbo.Pacientes.NroHistoriaClinica,
                        dbo.CajaComprobantesPago.idCaja,
                        dbo.CajaCaja.Descripcion AS nombreCaja,
                        (select ApellidoPaterno + ' ' + ApellidoMaterno + ' '+ Nombres  from Empleados where IdEmpleado =FactOrdenesBienes.idUsuario ) as UsuarioDespacho,
                        dbo.CajaComprobantesPago.IdGestionCaja,
                        'FARMACIA' as TipoOrigen
                        FROM         dbo.FacturacionBienesPagos INNER JOIN
                        dbo.CajaCaja INNER JOIN
                        dbo.CajaComprobantesPago ON dbo.CajaCaja.IdCaja = dbo.CajaComprobantesPago.idCaja INNER JOIN
                        dbo.FactOrdenesBienes ON dbo.CajaComprobantesPago.IdComprobantePago = dbo.FactOrdenesBienes.idComprobantePago ON
                        dbo.FacturacionBienesPagos.IdOrden = dbo.FactOrdenesBienes.idOrden INNER JOIN
                        dbo.FactCatalogoBienesInsumos ON dbo.FacturacionBienesPagos.IdProducto = dbo.FactCatalogoBienesInsumos.IdProducto LEFT OUTER JOIN
                        dbo.Pacientes ON dbo.CajaComprobantesPago.IdPaciente = dbo.Pacientes.IdPaciente;

GO
create PROCEDURE [dbo].[HGJ_SP_CAJA_VERIFICAR_APERTURA](@IDCAJA INT,@PFECHA DATE)
AS
select cc.IdCaja, cc.Descripcion as caja,'' AS usuario,'' as faper, '' as fcierre, (case when COUNT(cg.IdGestionCaja) > 0 then 1 else 0 end) as aperturo
from CajaGestion cg
inner join CajaCaja cc on cg.IdCaja = cc.IdCaja
inner join Empleados e on cg.IdCajero = e.IdEmpleado
where  CAST(cg.FechaApertura as date) = @PFECHA AND cc.IdCaja = @IDCAJA
group by cc.IdCaja, cc.Descripcion
GO
create PROCEDURE [dbo].[HGJ_SP_CAJA_DIARIO_CAJA](@IDCAJA INT,@PFECHA DATE)
AS
	select
	cg.IdGestionCaja, cg.FechaApertura, cg.FechaCierre, ccp.FechaCobranza,
	cc.Descripcion as DescripcionCaja, ct.Descripcion as DescripcionTurno,
	UPPER(e.ApellidoPaterno) +' '+UPPER(e.ApellidoMaterno) +', '+UPPER(e.Nombres) as NombreCajero,
	ctc.Descripcion as DescripcionTipo,
	ccp.NroSerie, ccp.NroDocumento, ccp.RazonSocial,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.SubTotal end) as SubTotal,
	ccp.Exoneraciones,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.Total end) as Total,
	cec.IdEstadoComprobante, upper(cec.Descripcion) as DescripcionEstado, (case when ccp.idFarmacia is null then 'SERVICIO' else 'FARMACIA' end) as tipo_origen,
	'' as serie_afectado,
	'' as correlativo_afectado
	from
	CajaGestion cg
	inner join CajaCaja cc on cg.IdCaja = cc.IdCaja
	inner join CajaTurno ct on cg.IdTurno = ct.IdTurno
	inner join Empleados e on cg.IdCajero = e.IdEmpleado
	left join CajaComprobantesPago ccp on cg.IdGestionCaja = ccp.IdGestionCaja
	left join CajaTiposComprobante ctc on ccp.IdTipoComprobante = ctc.IdTipoComprobante
	left join CajaEstadosComprobante cec on ccp.IdEstadoComprobante = cec.IdEstadoComprobante
	where cg.IdCaja = @IDCAJA and cg.IdGestionCaja in (select CajaGestion.IdGestionCaja FROM CajaGestion where  CAST(CajaGestion.FechaApertura as date) = @PFECHA)
	UNION
	select
	cg.IdGestionCaja, cg.FechaApertura, cg.FechaCierre, cd.fechaDevolucion as fechaEmision,
	cc.Descripcion as DescripcionCaja, ct.Descripcion as DescripcionTurno,
	UPPER(e.ApellidoPaterno) +' '+UPPER(e.ApellidoMaterno) +', '+UPPER(e.Nombres) as NombreCajero,
	'N.CREDITO' as DescripcionTipo,
	LEFT(cd.notaCreditoNumero, 4) collate Modern_Spanish_CI_AS as NroSerie,
	REPLACE(cd.notaCreditoNumero, LEFT(cd.notaCreditoNumero, 5), '') collate Modern_Spanish_CI_AS as NroDocumento,
	ccp.RazonSocial,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.SubTotal end)*0 as SubTotal,
	ccp.Exoneraciones*0,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.Total end)*-1 as Total,
	cec.IdEstadoComprobante, upper(cec.Descripcion) as DescripcionEstado, (case when ccp.idFarmacia is null then 'SERVICIO' else 'FARMACIA' end) as tipo_origen,
	ccp.NroSerie as serie_afectado,
	ccp.NroDocumento collate Modern_Spanish_CI_AS as correlativo_afectado
	from
	CajaComprobantesPago ccp inner join CajaDevoluciones cd on ccp.IdComprobantePago = cd.idComprobantePago
	inner join CajaGestion cg on cd.IdGestionCaja = cg.IdGestionCaja
	inner join CajaCaja cc on cg.IdCaja = cc.IdCaja
	inner join CajaTurno ct on cg.IdTurno = ct.IdTurno
	inner join Empleados e on cg.IdCajero = e.IdEmpleado
	left join CajaTiposComprobante ctc on ccp.IdTipoComprobante = ctc.IdTipoComprobante
	left join CajaEstadosComprobante cec on ccp.IdEstadoComprobante = cec.IdEstadoComprobante
	where cg.IdCaja = @IDCAJA and cg.IdGestionCaja in (select CajaGestion.IdGestionCaja FROM CajaGestion where  CAST(CajaGestion.FechaApertura as date) = @PFECHA)
	--order by IdTipoComprobante asc
GO
create PROCEDURE HGJ_SP_CAJA_DIARIO(@PIDGESTIONCAJA INT)
AS
	select 
	cg.IdGestionCaja, cg.FechaApertura, cg.FechaCierre, 
	cc.Descripcion as DescripcionCaja, ct.Descripcion as DescripcionTurno,
	UPPER(e.ApellidoPaterno) +' '+UPPER(e.ApellidoMaterno) +', '+UPPER(e.Nombres) as NombreCajero,
	ctc.Descripcion as DescripcionTipo,
	ccp.NroSerie, ccp.NroDocumento, ccp.RazonSocial, 
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.SubTotal end) as SubTotal,
	ccp.Exoneraciones, 
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.Total end) as Total, 
	cec.IdEstadoComprobante, upper(cec.Descripcion) as DescripcionEstado
	from 
	CajaGestion cg 
	inner join CajaCaja cc on cg.IdCaja = cc.IdCaja
	inner join CajaTurno ct on cg.IdTurno = ct.IdTurno
	inner join Empleados e on cg.IdCajero = e.IdEmpleado
	left join CajaComprobantesPago ccp on cg.IdGestionCaja = ccp.IdGestionCaja
	left join CajaTiposComprobante ctc on ccp.IdTipoComprobante = ctc.IdTipoComprobante
	left join CajaEstadosComprobante cec on ccp.IdEstadoComprobante = cec.IdEstadoComprobante
	where cg.IdGestionCaja = @PIDGESTIONCAJA
	order by ctc.IdTipoComprobante asc
