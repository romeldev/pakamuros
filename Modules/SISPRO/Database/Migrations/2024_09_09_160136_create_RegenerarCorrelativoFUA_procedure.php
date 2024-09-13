<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateRegenerarCorrelativoFUAProcedure extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // eliminar el procedimiento si ya existe
        DB::connection('sispro')->statement("
            IF OBJECT_ID('dbo.RegenerarCorrelativoFUA', 'P') IS NOT NULL
            BEGIN
                DROP PROCEDURE dbo.RegenerarCorrelativoFUA;
            END
        ");

        DB::connection('sispro')->statement("
            CREATE PROCEDURE dbo.RegenerarCorrelativoFUA (
                @IdCuenta INT -- Parámetro para la cuenta de atención
            )
            AS
            BEGIN
                DECLARE @IdFua INT;
                DECLARE @UltimoGenerado INT;
                DECLARE @NuevoCorrelativo VARCHAR(8);
                DECLARE @IdAtencion INT;

                -- Paso 1: Obtener el IdAtencion usando el IdCuentaAtencion
                SELECT TOP 1 @IdAtencion = IdAtencion 
                FROM SIGH..Atenciones 
                WHERE IdCuentaAtencion = @IdCuenta;

                -- Validar si se encontró el IdAtencion
                IF @IdAtencion IS NULL
                BEGIN 
                    SELECT CONCAT('ERROR: No se encontró la atención para la cuenta (',@IdCuenta,') proporcionada.') AS Message;
                    RETURN;
                END
                
                -- Paso 2: Buscar el IdFua en la tabla fuas_atenciones
                SELECT TOP 1 @IdFua = IdFua 
                FROM fuas_atenciones 
                WHERE IdAtencion = @IdAtencion;

                -- Validar si se encontró el IdFua
                IF @IdFua IS NULL
                BEGIN 
                    SELECT CONCAT('ERROR: No se encontró el FUA de la atención (',@IdAtencion,')') AS Message;
                    RETURN;
                END

                -- Paso 3: Obtener el último correlativo generado y sumar 1
                SELECT TOP 1 @UltimoGenerado = UltimoGenerado 
                FROM generador;

                -- Paso 4: Generar el nuevo correlativo formateado a 8 dígitos
                SET @NuevoCorrelativo = FORMAT(@UltimoGenerado + 1, '00000000');

                -- Paso 5: Actualizar el correlativo del FUA en la tabla fua
                UPDATE fuas 
                SET Correlativo = @NuevoCorrelativo 
                WHERE IdFua = @IdFua;

                -- Paso 6: Actualizar el último generado en la tabla generador
                UPDATE generador 
                SET UltimoGenerado = @NuevoCorrelativo;

                -- Mensaje de éxito
                SELECT CONCAT('Correlativo actualizado a: ', @NuevoCorrelativo) AS Message;
            END;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sispro')->statement("
            IF OBJECT_ID('dbo.RegenerarCorrelativoFUA', 'P') IS NOT NULL
            BEGIN
                DROP PROCEDURE dbo.RegenerarCorrelativoFUA;
            END
        ");
    }
}
