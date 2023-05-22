USE [SIGH]
GO
/****** Object:  StoredProcedure [dbo].[FactCatalogoServiciosSeleccionarServiciosLike]    Script Date: 19/03/2021 03:43:31 p. m. ******/
SET ANSI_NULLS OFF
GO
SET QUOTED_IDENTIFIER OFF
GO
ALTER PROCEDURE [dbo].[FactCatalogoServiciosSeleccionarServiciosLike]
(
@lcFiltro varchar(1000)

)

AS
DECLARE @SQL AS VARCHAR(2000)
DECLARE @SQL1 AS VARCHAR(2000)
DECLARE @SQL2 AS VARCHAR(2000)
   SET  @SQL =  'select  DISTINCT FactCatalogoServicios.IdProducto,
            FactCatalogoServicios.Codigo, FactCatalogoServicios.Nombre,
            FactCatalogoServiciosHosp.PrecioUnitario , FactCatalogoServiciosHosp.Activo,FactCatalogoServiciosHosp.SeUsaSinPrecio
             From
             (FactCatalogoServicios left join FactCatalogoServiciosHosp
             on FactCatalogoServicios.IdProducto = FactCatalogoServiciosHosp.IdProducto)
             left join FactCatalogoServiciosPtos  FactPuntosCargaServicio
             on FactCatalogoServicios.IdProducto = FactPuntosCargaServicio.idProducto
             where  FactCatalogoServicios.idEstado=1 and  FactCatalogoServiciosHosp.Activo = 1 '+@lcFiltro



EXECUTE (@SQL)
