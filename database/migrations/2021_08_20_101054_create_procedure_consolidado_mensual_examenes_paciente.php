<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcedureConsolidadoMensualExamenesPaciente extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE procedure [dbo].[ConsolidadoMensualExamenesPorPaciente]
        (@P_IdPaciente VARCHAR(10), @P_ApellNom NVARCHAR(250), @P_IdAtencion VARCHAR(10),@PFecha DATE)
        AS
        BEGIN
		--declare @PFecha DATE = '01-04-2021', @P_IdPaciente VARCHAR(10) = '105', @P_ApellNom NVARCHAR(250) = 'ABAD GUTIERREZ KARINA ELIZABETH', @P_IdAtencion VARCHAR(10) = '1047';
        DECLARE @cols AS NVARCHAR(MAX) ='',
                @query  AS NVARCHAR(MAX),
				@condition NVARCHAR(MAX) = CASE WHEN @P_IdPaciente = '0' THEN 'AND ol.ApellidosNombres like '''+@P_ApellNom+''' '  ELSE ''END +
				                           CASE WHEN @P_IdPaciente = '0' THEN '' ELSE 'AND ol.IdPaciente = '''+ @P_IdPaciente+ ''' 'END +
										   CASE WHEN @P_IdAtencion = '0' THEN '' ELSE 'AND ol.id_atencion = '''+ @P_IdAtencion+ ''' 'END ,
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


       SELECT  @cols = @cols + '(SELECT COUNT(e.FechaCreacion) FROM Examenes e
	                            INNER JOIN OrdenesLaboratorio ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
	                            WHERE clave_e = EP.IdExamenPlantilla
					            '+@condition+'
								AND YEAR(e.FechaCreacion) = '+CAST(YEAR(startdate) as varchar(4))+'
								AND MONTH(e.FechaCreacion) = '+CAST(MONTH(startdate) as varchar(2))+'
								AND DAY(e.FechaCreacion) = '+CAST(DAY(startdate) as varchar(2))+'
								)
								as day' +cast(DAY(startdate) as varchar(2)) +','
       FROM Calendar

	   print @cols

       set @cols = substring(@cols,0,len(@cols))


       SET @query = 'SELECT Estado, Descripcion,
	                 (SELECT COUNT(e.Descripcion)
					 FROM Examenes e
					 INNER JOIN OrdenesLaboratorio ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
					 where clave_e = EP.IdExamenPlantilla
					 '+@condition+'
                     AND e.FechaCreacion < CAST('''+CAST(@PFecha as varchar(11))+''' AS DATE)) AS monto_previo,
	                 '+ @cols +
                    ', (SELECT COUNT(e.FechaCreacion)
					 FROM Examenes e
					 INNER JOIN OrdenesLaboratorio ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
					 where clave_e = EP.IdExamenPlantilla
					 '+@condition+'
                     AND MONTH(CAST(e.FechaCreacion as date)) = '+CAST(MONTH(@PFecha) as varchar(2))+'
					 AND YEAR(CAST(e.FechaCreacion as date)) = '+CAST(YEAR(@PFecha) as varchar(4))+' ) AS Total
					 FROM ExamenPlantillas EP
                     LEFT JOIN plantilla_plantilla PP ON PP.child_id = EP.IdExamenPlantilla
                     WHERE EP.Estado = ''' + @estado +''' AND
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
        DB::statement("DROP PROCEDURE ConsolidadoMensualExamenesPorPaciente");
    }
}
