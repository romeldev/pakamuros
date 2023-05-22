USE [SIGH]
GO
/****** Object:  StoredProcedure [dbo].[HGJ_SP_CAJA_DIARIO]    Script Date: 11/03/2021 10:37:10 a. m. ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
ALTER PROCEDURE [dbo].[HGJ_SP_CAJA_DIARIO_CAJA](@IDCAJA INT,@PFECHA DATE)
AS
	select
	cg.IdGestionCaja, cg.FechaApertura, cg.FechaCierre, ccp.fechaEmision,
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
	LEFT(cd.notaCreditoNumero, 4) as NroSerie,
	REPLACE(cd.notaCreditoNumero, LEFT(cd.notaCreditoNumero, 5), '') as NroDocumento,
	ccp.RazonSocial,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.SubTotal end)*0 as SubTotal,
	ccp.Exoneraciones*0,
	(case cec.IdEstadoComprobante when 9 then 0 else ccp.Total end)*-1 as Total,
	cec.IdEstadoComprobante, upper(cec.Descripcion) as DescripcionEstado, (case when ccp.idFarmacia is null then 'SERVICIO' else 'FARMACIA' end) as tipo_origen,
	ccp.NroSerie as serie_afectado,
	ccp.NroDocumento as correlativo_afectado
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
