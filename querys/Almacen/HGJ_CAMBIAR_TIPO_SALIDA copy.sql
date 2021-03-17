

-- Buscar el IdProducto del producto
select * from FactCatalogoBienesInsumos where codigo='00004'


USE [SIGH]
GO
/****** Object:  StoredProcedure [dbo].[HGJ_SP_CAJA_DIARIO]    Script Date: 10/03/2021 10:17:47 a. m. ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
CREATE PROCEDURE [dbo].[HGJ_CAMBIAR_TIPO_SALIDA](@IDPRODUCTO INT,@IDINVENTARIO INT,@IDALMACEN INT,@TIPOSALIDA INT)
AS
declare @ESTADO bit;
BEGIN TRANSACTION [Tran1]

  BEGIN TRY
  update farmInventarioDetalle set IdTipoSalidaBienInsumo=@TIPOSALIDA where idProducto=@IDPRODUCTO and idinventario=@IDINVENTARIO;

update farmsaldo set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN;

update farmSaldoDetallado set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN


update farmSaldoMensual set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN;


update FarmSaldoMensualDetallado set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN;

      COMMIT TRANSACTION [Tran1]
	  SET @ESTADO = 1;

  END TRY
  BEGIN CATCH

      ROLLBACK TRANSACTION [Tran1]
	  print(ERROR_MESSAGE());
	  SET @ESTADO = 0;

  END CATCH
 print @ESTADO;
