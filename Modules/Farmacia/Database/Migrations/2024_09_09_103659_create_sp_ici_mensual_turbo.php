<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateSpIciMensualTurbo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        DB::statement("
        CREATE procedure [dbo].[sp_ici_mensual_turbo](@fecha varchar(10), @formatoFechaServidor char(2), @regenerar varchar(2)) as
        BEGIN
            declare @idAlmacen int = null;
            declare @FechaInicioDate date = DATEADD(DAY, 1, EOMONTH(@fecha, -1));
            declare @FechaFinDate date = EOMONTH(@fecha);
            declare @FechaInicio varchar(10) = '';
            declare @FechaFin varchar(10) = '';
            if @formatoFechaServidor = 'ES' begin
                set @FechaInicio = CONVERT(varchar, @FechaInicioDate, 105);
                set @FechaFin = CONVERT(varchar, @FechaFinDate, 105);
            end
            else begin
                set @FechaInicio = CONVERT(varchar, @FechaInicioDate, 23);
                set @FechaFin = CONVERT(varchar, @FechaFinDate, 23);
            end;

            declare FarmaciasCursor CURSOR FOR (select valorInt from h_farmacia_config where clave in ('FARMACIA_ICI', 'ALMACEN_IDI', 'FARMACIA_ICI_DONACION', 'FARMACIA_IDI_DONACION') and tipo = 'int');
            open FarmaciasCursor;
            FETCH NEXT FROM FarmaciasCursor INTO @idAlmacen;
            WHILE @@FETCH_STATUS = 0
            BEGIN
                exec sp_ici_mensual_farm_turbo @idAlmacen, @FechaInicio, @FechaFin, @regenerar;
                exec sp_ici_mensual_cabecera_farm @idAlmacen, @FechaInicio, @FechaFin, @regenerar;
                FETCH NEXT FROM FarmaciasCursor INTO @idAlmacen;
            END;
            CLOSE FarmaciasCursor;
            DEALLOCATE FarmaciasCursor;
        END;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        DB::statement("DROP PROCEDURE sp_ici_mensual_turbo");
    }
}
