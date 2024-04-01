<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterFarmMovimientoDetalleModificarSp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("
        ALTER procedure [dbo].[farmMovimientoDetalleModificar]
        (@MovNumero VarChar(9),
        @MovTipo VarChar(1),
        @idProducto int,
        @Lote VarChar(15),
        @FechaVencimiento DateTime,
        @Item int,
        @Cantidad int,
        @Precio Money,
        @Total Money,
        @RegistroSanitario VarChar(50),
        @idTipoSalidaBienInsumo int,
        @DocumentoNumero VarChar(20),
        @IdUsuarioAuditoria int)
        as
        DECLARE @RegistroSanitarioTemp VARCHAR(50);
        IF @RegistroSanitario IS NULL
            BEGIN
            SELECT @RegistroSanitarioTemp = RegistroSanitario FROM farmSaldoDetallado WHERE idProducto = @idProducto AND Lote = @Lote AND CAST(FechaVencimiento AS DATE) = CAST(@FechaVencimiento AS DATE) AND idTipoSalidaBienInsumo = @idTipoSalidaBienInsumo;
            SET @RegistroSanitario = @RegistroSanitarioTemp;
            END
        update farmMovimientoDetalle set
        MovTipo = @MovTipo,
        idProducto = @idProducto,
        Lote = @Lote,
        FechaVencimiento = @FechaVencimiento,
        Item = @Item,
        Cantidad = @Cantidad,
        Precio = @Precio,
        Total = @Total,
        RegistroSanitario = @RegistroSanitario,
        idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo,
        DocumentoNumero=@DocumentoNumero
        where MovNumero = @MovNumero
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
        ALTER procedure [dbo].[farmMovimientoDetalleModificar]
        (@MovNumero VarChar(9),
        @MovTipo VarChar(1),
        @idProducto int,
        @Lote VarChar(15),
        @FechaVencimiento DateTime,
        @Item int,
        @Cantidad int,
        @Precio Money,
        @Total Money,
        @RegistroSanitario VarChar(50),
        @idTipoSalidaBienInsumo int,
        @DocumentoNumero VarChar(20),
        @IdUsuarioAuditoria int)
        as update farmMovimientoDetalle
        set
        MovTipo = @MovTipo,
        idProducto = @idProducto,
        Lote = @Lote,
        FechaVencimiento = @FechaVencimiento,
        Item = @Item,
        Cantidad = @Cantidad,
        Precio = @Precio,
        Total = @Total,
        RegistroSanitario = @RegistroSanitario,
        idTipoSalidaBienInsumo=@idTipoSalidaBienInsumo,
        DocumentoNumero=@DocumentoNumero
        where MovNumero = @MovNumero
        ");
    }
}
