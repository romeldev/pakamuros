<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcedureProducctionPorAreaDia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE procedure [dbo].[ProduccionLaboratorioPorIdAreaYFecha]
        (@IdArea int ,
        @PFecha DATE)
        AS
        BEGIN
        DECLARE @cols AS NVARCHAR(MAX) ='',
                @query  AS NVARCHAR(MAX),
				 @estado  AS VARCHAR(8) = 'Activo';

        ;WITH Calendar AS(
            SELECT  dateadd(month,datediff(month,0,@PFecha),0) startdate,dateadd(month,datediff(month,0,@PFecha),31) enddate
            UNION ALL
            SELECT startdate + 1 , enddate
            FROM Calendar
            WHERE startdate + 1 < enddate
        ), CalendarPivot as (
         SELECT datename(weekday,startdate) dayname,
                   day(startdate) daynum
         FROM Calendar
        )

               ---select MONTH(startdate) from Calendar


               SELECT  @cols = @cols + '(SELECT COUNT(e.FechaCreacion) FROM Examenes e WHERE clave_e = EP.IdExamenPlantilla AND YEAR(e.FechaCreacion) = '+CAST(YEAR(startdate) as varchar(4))+'  AND  MONTH(e.FechaCreacion) = '+CAST(MONTH(startdate) as varchar(2))+' AND DAY(e.FechaCreacion) = '+CAST(DAY(startdate) as varchar(2))+') as day' +cast(DAY(startdate) as varchar(2)) +','
       FROM Calendar

       set @cols = substring(@cols,0,len(@cols))


       SET @query = 'SELECT Estado, Descripcion,'+ @cols +
                    ', (SELECT COUNT(e.FechaCreacion)
					 FROM Examenes e where clave_e = EP.IdExamenPlantilla
                     AND MONTH(CAST(e.FechaCreacion as date)) = '+CAST(MONTH(@PFecha) as varchar(2))+') AS Total
					 FROM ExamenPlantillas EP
                     LEFT JOIN plantilla_plantilla PP ON PP.child_id = EP.IdExamenPlantilla
                     WHERE EP.IdAreaLaboratorio = '+CAST(@IdArea AS VARCHAR(2))+' AND
					 EP.Estado = ''' + @estado +''' AND
					 PP.child_id IS NULL
                     ORDER BY Descripcion'

       execute(@query)
       END

               ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP PROCEDURE ProduccionLaboratorioPorIdAreaYFecha");
    }
}
