<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateHgjIciDiarioLoteRegenerarMesSp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE PROCEDURE hgj_ici_diario_lote_regenerar_mes_sp(@FechaBase varchar(10), @regenerar varchar(2))
        AS
        BEGIN
            SET NOCOUNT ON;

            DECLARE @DiaInicio DATE;
            DECLARE @DiaFin DATE;
            DECLARE @DiaActual DATE;
            DECLARE @FechaBaseDate DATE;
            DECLARE @FechaHoy DATE;

            -- Obtener la fecha actual del sistema (sin hora)
            SET @FechaHoy = CAST(GETDATE() AS DATE);

            -- Convertir el parámetro a DATE
            SET @FechaBaseDate = CONVERT(DATE, @FechaBase, 120);

            -- Primer día del mes de la fecha base
            SET @DiaInicio = DATEFROMPARTS(YEAR(@FechaBaseDate), MONTH(@FechaBaseDate), 1);

            -- Último día del mes de la fecha base
            SET @DiaFin = EOMONTH(@FechaBaseDate);

            -- Limitar @DiaFin a la fecha de hoy si el mes es el mes actual
            IF @DiaFin > @FechaHoy
                SET @DiaFin = @FechaHoy;

            SET @DiaActual = @DiaInicio;

            WHILE @DiaActual <= @DiaFin
            BEGIN
                PRINT 'Ejecutando para fecha: ' + CONVERT(VARCHAR(10), @DiaActual, 120);

                -- Ejecutar el SP para el día actual
                EXEC hgj_ici_diario_lote_sp @DiaActual, @regenerar;

                -- Avanzar al siguiente día
                SET @DiaActual = DATEADD(DAY, 1, @DiaActual);
            END
        END;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP PROCEDURE hgj_ici_diario_lote_regenerar_mes_sp");
    }
}
