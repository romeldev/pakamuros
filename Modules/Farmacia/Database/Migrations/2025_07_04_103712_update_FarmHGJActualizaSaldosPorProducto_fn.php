<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateFarmHGJActualizaSaldosPorProductoFn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("
        ALTER PROCEDURE [dbo].[FarmHGJActualizaSaldosPorProducto]
        (@lcEntradaSalida varchar(1),
        @IdAlmacen int,
        @IdProducto int,
        @Lote varchar(15),
        @FechaVencimiento datetime,
        @Cantidad int,
        @Precio money,
        @IdTipoSalidaBienInsumo int,
        @RegistroSanitario varchar(50)
        )
        AS

        SET TRANSACTION ISOLATION LEVEL SERIALIZABLE
        BEGIN TRANSACTION

        DECLARE @ActPrecio money
        DECLARE @ActCantidad int
        DECLARE @PrecioPond money
        DECLARE @CantidadFinal int
        SET @Lote = RTRIM(LTRIM(@Lote))

        --INIT OPERACION
        --Tabla farmSaldo
        SELECT @ActPrecio=precio, @ActCantidad=cantidad FROM farmSaldo
        WHERE idAlmacen=@IdAlmacen AND idProducto= @IdProducto AND idTipoSalidaBienInsumo=@IdTipoSalidaBienInsumo
        IF @@ROWCOUNT=0
                BEGIN
                        IF @lcEntradaSalida='E'
                                BEGIN
                                        SET @CantidadFinal=@Cantidad
                                END
                        ELSE
                                BEGIN
                                        SET @CantidadFinal=-@Cantidad
                                END
                        SET @PrecioPond=ROUND(@Precio,2)
                        INSERT INTO farmSaldo (idAlmacen,idProducto,cantidad,precio,idTipoSalidaBienInsumo)
                        values (@IdAlmacen,@IdProducto,@CantidadFinal,@PrecioPond,@IdTipoSalidaBienInsumo)
                END
        ELSE
                BEGIN
                        IF @lcEntradaSalida='E'
                                BEGIN
                                        IF @Cantidad+@ActCantidad>0
                                                SET @PrecioPond=((@Precio*@Cantidad)+(@ActPrecio*@ActCantidad))/(@Cantidad+@ActCantidad)
                                        ELSE
                                                SET @PrecioPond=1
                                                SET @CantidadFinal=@ActCantidad+@Cantidad

                                END
                        ELSE
                                BEGIN
                                        SET @PrecioPond=@ActPrecio
                                        SET @CantidadFinal=@ActCantidad-@Cantidad
                                END
                        SET @PrecioPond=ROUND(@PrecioPond,2)
                        update farmSaldo set cantidad=@CantidadFinal, precio=@PrecioPond
                        where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and idTipoSalidaBienInsumo=@IdTipoSalidaBienInsumo
                END
        --Tabla farmSaldoDetallado
        select @ActCantidad=cantidad from farmSaldoDetallado
        where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and RTRIM(LTRIM(Lote))=@Lote and FechaVencimiento=@FechaVencimiento  and idTipoSalidaBienInsumo=@IdTipoSalidaBienInsumo
        IF @@ROWCOUNT=0
                BEGIN
                        IF @lcEntradaSalida='E'
                                BEGIN
                                        SET @CantidadFinal=@Cantidad
                                END
                        ELSE
                                BEGIN
                                        SET @CantidadFinal=-@Cantidad
                                END
                        insert into farmSaldoDetallado (idAlmacen,idProducto,Cantidad,Precio,Lote,FechaVencimiento,IdTipoSalidaBienInsumo,RegistroSanitario)
                        values (@IdAlmacen,@IdProducto,@CantidadFinal,@Precio,@Lote,@FechaVencimiento,@IdTipoSalidaBienInsumo,@RegistroSanitario)
                END
        ELSE
                BEGIN
                        IF @lcEntradaSalida='E'
                                BEGIN
                                        SET @CantidadFinal=@ActCantidad+@Cantidad
                                END
                        ELSE
                                BEGIN
                                        SET @CantidadFinal=@ActCantidad-@Cantidad
                                END
                        --update farmSaldoDetallado set Cantidad=@CantidadFinal, Precio=@PrecioPond, RegistroSanitario=@RegistroSanitario
												update farmSaldoDetallado set Cantidad=@CantidadFinal, Precio=@Precio, RegistroSanitario=@RegistroSanitario
                        where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and RTRIM(Lote)=@Lote and FechaVencimiento=@FechaVencimiento  and idTipoSalidaBienInsumo=@IdTipoSalidaBienInsumo
                END
        --FIN OPERACION
        COMMIT TRANSACTION
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("
        ALTER PROCEDURE [dbo].[FarmHGJActualizaSaldosPorProducto]
        (@lcEntradaSalida varchar(1),
        @IdAlmacen int,
        @IdProducto int,
        @Lote varchar(15),
        @FechaVencimiento datetime,
        @Cantidad int,
        @Precio money,
        @IdTipoSalidaBienInsumo int,
        @RegistroSanitario varchar(50)
        )
        AS

        SET TRANSACTION ISOLATION LEVEL SERIALIZABLE
        BEGIN TRANSACTION

        DECLARE @ActPrecio money
        DECLARE @ActCantidad int
        DECLARE @PrecioPond money
        DECLARE @CantidadFinal int
        SET @Lote = RTRIM(LTRIM(@Lote))

        --INIT OPERACION
        --Tabla farmSaldo
        SELECT @ActPrecio=precio, @ActCantidad=cantidad FROM farmSaldo
        WHERE idAlmacen=@IdAlmacen AND idProducto= @IdProducto AND idTipoSalidaBienInsumo=@IdTipoSalidaBienInsumo
        IF @@ROWCOUNT=0
                BEGIN
                        IF @lcEntradaSalida='E'
                                BEGIN
                                        SET @CantidadFinal=@Cantidad
                                END
                        ELSE
                                BEGIN
                                        SET @CantidadFinal=-@Cantidad
                                END
                        SET @PrecioPond=ROUND(@Precio,2)
                        INSERT INTO farmSaldo (idAlmacen,idProducto,cantidad,precio,idTipoSalidaBienInsumo)
                        values (@IdAlmacen,@IdProducto,@CantidadFinal,@PrecioPond,@IdTipoSalidaBienInsumo)
                END
        ELSE
                BEGIN
                        IF @lcEntradaSalida='E'
                                BEGIN
                                        IF @Cantidad+@ActCantidad>0
                                                SET @PrecioPond=((@Precio*@Cantidad)+(@ActPrecio*@ActCantidad))/(@Cantidad+@ActCantidad)
                                        ELSE
                                                SET @PrecioPond=1
                                                SET @CantidadFinal=@ActCantidad+@Cantidad

                                END
                        ELSE
                                BEGIN
                                        SET @PrecioPond=@ActPrecio
                                        SET @CantidadFinal=@ActCantidad-@Cantidad
                                END
                        SET @PrecioPond=ROUND(@PrecioPond,2)
                        update farmSaldo set cantidad=@CantidadFinal, precio=@PrecioPond
                        where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and idTipoSalidaBienInsumo=@IdTipoSalidaBienInsumo
                END
        --Tabla farmSaldoDetallado
        select @ActCantidad=cantidad from farmSaldoDetallado
        where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and RTRIM(LTRIM(Lote))=@Lote and FechaVencimiento=@FechaVencimiento  and idTipoSalidaBienInsumo=@IdTipoSalidaBienInsumo
        IF @@ROWCOUNT=0
                BEGIN
                        IF @lcEntradaSalida='E'
                                BEGIN
                                        SET @CantidadFinal=@Cantidad
                                END
                        ELSE
                                BEGIN
                                        SET @CantidadFinal=-@Cantidad
                                END
                        insert into farmSaldoDetallado (idAlmacen,idProducto,Cantidad,Precio,Lote,FechaVencimiento,IdTipoSalidaBienInsumo,RegistroSanitario)
                        values (@IdAlmacen,@IdProducto,@CantidadFinal,@Precio,@Lote,@FechaVencimiento,@IdTipoSalidaBienInsumo,@RegistroSanitario)
                END
        ELSE
                BEGIN
                        IF @lcEntradaSalida='E'
                                BEGIN
                                        SET @CantidadFinal=@ActCantidad+@Cantidad
                                END
                        ELSE
                                BEGIN
                                        SET @CantidadFinal=@ActCantidad-@Cantidad
                                END
                        update farmSaldoDetallado set Cantidad=@CantidadFinal, Precio=@PrecioPond, RegistroSanitario=@RegistroSanitario
                        where idAlmacen=@IdAlmacen  and idProducto= @IdProducto and RTRIM(Lote)=@Lote and FechaVencimiento=@FechaVencimiento  and idTipoSalidaBienInsumo=@IdTipoSalidaBienInsumo
                END
        --FIN OPERACION
        COMMIT TRANSACTION
        ");
    }
}
