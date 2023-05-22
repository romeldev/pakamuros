USE [SIGH]
GO
/****** Object:  StoredProcedure [dbo].[HGJ_SP_CAJA_DIARIO]    Script Date: 10/03/2021 10:17:47 a. m. ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
ALTER PROCEDURE [dbo].[HGJ_CAMBIAR_TIPO_SALIDA](@IDPRODUCTO INT,@IDINVENTARIO INT,@IDALMACEN INT,@TIPOSALIDA INT)
AS
declare @ESTADO bit;
BEGIN TRANSACTION [Tran1]

  BEGIN TRY
  IF (SELECT COUNT(*) FROM farmInventarioDetalle where idProducto=@IDPRODUCTO and idinventario=@IDINVENTARIO) = 0
      RAISERROR('EL PRODUCTO NO EXISTE en farmInventarioDetalle.', 11, 1);
  ELSE
      update farmInventarioDetalle set IdTipoSalidaBienInsumo=@TIPOSALIDA where idProducto=@IDPRODUCTO and idinventario=@IDINVENTARIO;

  IF (SELECT COUNT(*) FROM farmsaldo where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN) = 0
      RAISERROR('EL PRODUCTO NO EXISTE EN farmsaldo.', 11, 1);
  ELSE
      update farmsaldo set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN;

  IF (SELECT COUNT(*) FROM farmSaldoDetallado where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN) = 0
      RAISERROR('EL PRODUCTO NO EXISTE EN farmSaldoDetallado.', 11, 1);
  ELSE
      update farmSaldoDetallado set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN;

  IF (SELECT COUNT(*) FROM farmSaldoMensual where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN) = 0
      RAISERROR('EL PRODUCTO NO EXISTE EN farmSaldoMensual.', 11, 1);
  ELSE
      update farmSaldoMensual set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN;

  IF (SELECT COUNT(*) FROM FarmSaldoMensualDetallado where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN) = 0
      RAISERROR('EL PRODUCTO NO EXISTE EN FarmSaldoMensualDetallado.', 11, 1);
  ELSE
      update FarmSaldoMensualDetallado set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO and  idAlmacen=@IDALMACEN;

  update FactCatalogoBienesInsumos set IdTipoSalidaBienInsumo=@TIPOSALIDA  where idProducto=@IDPRODUCTO;

  COMMIT TRANSACTION [Tran1]
  SET @ESTADO = 1;

  END TRY
  BEGIN CATCH

      ROLLBACK TRANSACTION [Tran1]
	  DECLARE @Message varchar(MAX) = ERROR_MESSAGE();
	  DECLARE @Severity int = ERROR_SEVERITY();
	  DECLARE @State smallint = ERROR_STATE();
	  RAISERROR (
          @Message, -- Mensaje de ejemplo
           @Severity, -- Severity,
           @State   -- State
       );
	  print(@Message);
	  SET @ESTADO = 0;

  END CATCH
 print @ESTADO;

