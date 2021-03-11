USE [SIGH]
GO
/****** Object:  StoredProcedure [dbo].[HGJ_SP_CAJA_GESTION_LISTA_PORFECHA_USUARIO]    Script Date: 11/03/2021 10:49:15 a. m. ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
ALTER PROCEDURE [dbo].[HGJ_SP_CAJA_VERIFICAR_APERTURA](@IDCAJA INT,@PFECHA DATE)
AS
select cc.IdCaja, cc.Descripcion as caja,'' AS usuario,'' as faper, '' as fcierre, (case when COUNT(cg.IdGestionCaja) > 0 then 1 else 0 end) as aperturo
from CajaGestion cg
inner join CajaCaja cc on cg.IdCaja = cc.IdCaja
inner join Empleados e on cg.IdCajero = e.IdEmpleado
where  CAST(cg.FechaApertura as date) = @PFECHA AND cc.IdCaja = @IDCAJA
group by cc.IdCaja, cc.Descripcion
