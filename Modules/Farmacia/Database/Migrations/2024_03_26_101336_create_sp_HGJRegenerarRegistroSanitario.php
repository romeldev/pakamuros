<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateSpHGJRegenerarRegistroSanitario extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE PROCEDURE HGJRegenerarRegistroSanitario
        AS
        BEGIN
            DECLARE @idProducto INT;
            DECLARE @lote VARCHAR(50);
            DECLARE @fechaVencimiento DATE;
            DECLARE @idTipoSalida INT;

            DECLARE cur CURSOR FOR
                SELECT idProducto, Lote, CAST(FechaVencimiento AS DATE), IdTipoSalidaBienInsumo
                FROM farmSaldoDetallado
                WHERE RegistroSanitario IS NULL;

            OPEN cur;
            FETCH NEXT FROM cur INTO @idProducto, @lote, @fechaVencimiento, @idTipoSalida;

            WHILE @@FETCH_STATUS = 0
            BEGIN
                DECLARE @RegistroSanitario VARCHAR(50);
                SELECT TOP 1 @RegistroSanitario = RegistroSanitario FROM RegistrosSanitariosView
                        WHERE IdProducto = @idProducto
                        AND Lote = @lote
                        AND CAST(FechaVencimiento AS DATE) = @fechaVencimiento
                        AND IdTipoSalidaBienInsumo = @idTipoSalida
                                        AND RegistroSanitario != '.';
                IF @RegistroSanitario IS NULL
                BEGIN
                    SET @RegistroSanitario = 'S/R';
                END

                UPDATE farmSaldoDetallado
                SET RegistroSanitario = @RegistroSanitario
                WHERE idProducto = @idProducto
                AND Lote = @lote
                AND FechaVencimiento = @fechaVencimiento
                AND IdTipoSalidaBienInsumo = @idTipoSalida;

                FETCH NEXT FROM cur INTO @idProducto, @lote, @fechaVencimiento, @idTipoSalida;
            END

            CLOSE cur;
            DEALLOCATE cur;
        END;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP PROCEDURE HGJRegenerarRegistroSanitario");
    }
}
