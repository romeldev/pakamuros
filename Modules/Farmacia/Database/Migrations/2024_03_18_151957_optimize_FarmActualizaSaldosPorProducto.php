<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class OptimizeFarmActualizaSaldosPorProducto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("ALTER PROCEDURE [dbo].[FarmActualizaSaldosPorProducto]
        (@lcEntradaSalida varchar(1),
        @IdAlmacen int,
        @IdProducto int,
        @Lote varchar(15),
        @FechaVencimiento datetime,
        @Cantidad int,
        @precio money,
        @idTipoSalidaBienInsumo int
        )
        AS

        SET TRANSACTION ISOLATION LEVEL   READ UNCOMMITTED
        --GO
        BEGIN TRANSACTION

        declare @ActPrecio money
        declare @ActCantidad int
        declare @precioPond money
        declare @CantidadFinal int
        SET @Lote = RTRIM(@Lote)


        --Tabla farmSaldo
        select @ActPrecio=precio,@ActCantidad=cantidad from farmSaldo where idAlmacen=@IdAlmacen  and idProducto= @IdProducto  and idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo
        if @@rowcount = 0
           begin
              if @lcEntradaSalida='E'
                 begin
                    set @CantidadFinal=@Cantidad
                 end
              else
                 begin
                    set @CantidadFinal=-@Cantidad
                 end
              set @precioPond=round(@precio,2)
              insert into farmSaldo (idAlmacen,idProducto,cantidad,precio,idTipoSalidaBienInsumo) values (@IdAlmacen,@IdProducto,@CantidadFinal,@precioPond,@idTipoSalidaBienInsumo)
           end
        else
           begin
              if @lcEntradaSalida='E'
                 begin
                    if @cantidad+@actCantidad>0
                       set @precioPond=((@precio*@cantidad)+(@actPrecio*@actCantidad))/(@cantidad+@actCantidad)
                    else
                       set @precioPond=1
                       set @CantidadFinal=@ActCantidad+@Cantidad
                 end
              else
                 begin
                    set @precioPond=@actPrecio
                    set @CantidadFinal=@ActCantidad-@Cantidad
                 end
              set @precioPond=round(@precioPond,2)
              update farmSaldo set cantidad=@CantidadFinal, precio=@precioPond where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo
           end


        --Tabla farmSaldoDetallado
        select @ActCantidad=cantidad from farmSaldoDetallado where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and RTRIM(Lote)=@Lote and FechaVencimiento=@FechaVencimiento  and idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo
        if @@rowcount = 0
           begin
              if @lcEntradaSalida='E'
                 begin
                    set @CantidadFinal=@Cantidad
                 end
              else
                 begin
                    set @CantidadFinal=-@Cantidad
                 end
              insert into farmSaldoDetallado (idAlmacen,idProducto,cantidad,precio,lote,fechaVencimiento,idTipoSalidaBienInsumo) values (@IdAlmacen,@IdProducto,@CantidadFinal,@precio,@lote,@FechaVencimiento,@idTipoSalidaBienInsumo)
           end
        else
           begin
              if @lcEntradaSalida='E'
                 begin
                    set @CantidadFinal=@ActCantidad+@Cantidad
                 end
              else
                 begin
                    set @CantidadFinal=@ActCantidad-@Cantidad
                 end
             update farmSaldoDetallado set cantidad=@CantidadFinal, precio=@precioPond where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and RTRIM(Lote)=@Lote and FechaVencimiento=@FechaVencimiento  and idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo
           end


        COMMIT TRANSACTION");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("ALTER PROCEDURE [dbo].[FarmActualizaSaldosPorProducto]
        (@lcEntradaSalida varchar(1),
        @IdAlmacen int,
        @IdProducto int,
        @Lote varchar(15),
        @FechaVencimiento datetime,
        @Cantidad int,
        @precio money,
        @idTipoSalidaBienInsumo int
        )
        AS

        SET TRANSACTION ISOLATION LEVEL   READ UNCOMMITTED
        --GO
        BEGIN TRANSACTION

        declare @ActPrecio money
        declare @ActCantidad int
        declare @precioPond money
        declare @CantidadFinal int


        --Tabla farmSaldo
        select @ActPrecio=precio,@ActCantidad=cantidad from farmSaldo where idAlmacen=@IdAlmacen  and idProducto= @IdProducto  and idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo
        if @@rowcount = 0
          begin
             if @lcEntradaSalida='E'
             begin
                set @CantidadFinal=@Cantidad
             end
             else
             begin
                set @CantidadFinal=-@Cantidad
             end
             set @precioPond=round(@precio,2)
             insert into farmSaldo (idAlmacen,idProducto,cantidad,precio,idTipoSalidaBienInsumo) values (@IdAlmacen,@IdProducto,@CantidadFinal,@precioPond,@idTipoSalidaBienInsumo)
          end
        else
          begin
             if @lcEntradaSalida='E'
             begin
                 if @cantidad+@actCantidad>0
                          set @precioPond=((@precio*@cantidad)+(@actPrecio*@actCantidad))/(@cantidad+@actCantidad)
                else
                          set @precioPond=1
                set @CantidadFinal=@ActCantidad+@Cantidad
             end
             else
             begin
                set @precioPond=@actPrecio
                set @CantidadFinal=@ActCantidad-@Cantidad
             end
              set @precioPond=round(@precioPond,2)
              update farmSaldo
              set
              cantidad=@CantidadFinal,
              precio=@precioPond
              where
              idAlmacen=@IdAlmacen  and idProducto= @IdProducto and idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo
          end


        --Tabla farmSaldoDetallado
        select @ActCantidad=cantidad from farmSaldoDetallado where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and Lote=@Lote and FechaVencimiento=@FechaVencimiento  and idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo
        if @@rowcount = 0
          begin
             if @lcEntradaSalida='E'
             begin
                set @CantidadFinal=@Cantidad
             end
             else
             begin
                set @CantidadFinal=-@Cantidad
             end
             insert into farmSaldoDetallado (idAlmacen,idProducto,cantidad,precio,lote,fechaVencimiento,idTipoSalidaBienInsumo) values (@IdAlmacen,@IdProducto,@CantidadFinal,@precio,@lote,@FechaVencimiento,@idTipoSalidaBienInsumo)
          end
        else
          begin
             if @lcEntradaSalida='E'
             begin
                set @CantidadFinal=@ActCantidad+@Cantidad
             end
             else
             begin
                set @CantidadFinal=@ActCantidad-@Cantidad
             end
             update farmSaldoDetallado
             set
             cantidad=@CantidadFinal,
             precio=@precioPond
             where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and Lote=@Lote and FechaVencimiento=@FechaVencimiento  and idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo
          end


        COMMIT TRANSACTION");
    }
}
