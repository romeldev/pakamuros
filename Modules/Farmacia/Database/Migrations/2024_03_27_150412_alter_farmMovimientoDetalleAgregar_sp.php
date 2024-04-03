<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterFarmMovimientoDetalleAgregarSp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("
        ALTER procedure [dbo].[farmMovimientoDetalleAgregar]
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
        AS
        DECLARE @RegistroSanitarioTemp VARCHAR(50);
        IF @RegistroSanitario IS NULL
            BEGIN
            SELECT @RegistroSanitarioTemp = RegistroSanitario FROM farmSaldoDetallado WHERE idProducto = @idProducto AND Lote = @Lote AND CAST(FechaVencimiento AS DATE) = CAST(@FechaVencimiento AS DATE) AND idTipoSalidaBienInsumo = @idTipoSalidaBienInsumo;
            SET @RegistroSanitario = @RegistroSanitarioTemp;
            END


        INSERT INTO farmMovimientoDetalle (MovNumero,MovTipo,idProducto,Lote,FechaVencimiento,Item,Cantidad,Precio,Total,RegistroSanitario,idTipoSalidaBienInsumo,DocumentoNumero)
        VALUES (@MovNumero,@MovTipo,@idProducto,@Lote,@FechaVencimiento,@Item,@Cantidad,@Precio,@Total,@RegistroSanitario,@idTipoSalidaBienInsumo,@DocumentoNumero)
        --exec SeguridadAuditoriaAgregar @IdUsuarioAuditoria ,'A',@MovNumero,'farmMovimientoDetalle'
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
        ALTER procedure [dbo].[farmMovimientoDetalleAgregar]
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
        as insert into farmMovimientoDetalle (
        MovNumero,MovTipo,idProducto,Lote,FechaVencimiento,Item,Cantidad,Precio,Total,RegistroSanitario,idTipoSalidaBienInsumo,DocumentoNumero) values (
        @MovNumero,@MovTipo,@idProducto,@Lote,@FechaVencimiento,@Item,@Cantidad,@Precio,@Total,@RegistroSanitario,@idTipoSalidaBienInsumo,@DocumentoNumero)
        --exec SeguridadAuditoriaAgregar @IdUsuarioAuditoria ,'A',@MovNumero,'farmMovimientoDetalle'
        ");
    }
}
