<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ProcedureHgjConsolidadoMensualExamenesPorPacientes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sqlsrv')->statement("
        CREATE procedure [dbo].[hgj_consolidado_mensual_examenes_por_paciente]
        (@P_IdPaciente VARCHAR(10), @P_ApellNom NVARCHAR(250), @P_IdAtencion NVARCHAR(MAX),@PFecha DATE)
        AS
        BEGIN
		--declare @PFecha DATE = '01-04-2021', @P_IdPaciente VARCHAR(10) = '105', @P_ApellNom NVARCHAR(250) = 'ABAD GUTIERREZ KARINA ELIZABETH', @P_IdAtencion VARCHAR(10) = '1047';
        DECLARE @cols AS NVARCHAR(MAX) ='',
		        @select_query AS NVARCHAR(MAX) ='',
                @query  AS NVARCHAR(MAX),
				@condition NVARCHAR(MAX) = CASE WHEN @P_IdPaciente = '0' THEN 'AND ol.ApellidosNombres like '''+@P_ApellNom+''' '  ELSE ''END +
				                           CASE WHEN @P_IdPaciente = '0' THEN '' ELSE 'AND ol.IdPaciente = '''+ @P_IdPaciente+ ''' 'END +
										   CASE WHEN @P_IdAtencion = '0' THEN '' ELSE 'AND ol.id_atencion = '''+ @P_IdAtencion+ ''' 'END ,
                @condition_glob NVARCHAR(MAX) = CASE WHEN @P_IdPaciente = '0' THEN 'AND ol.ApellidosNombres like '''+@P_ApellNom+''' '  ELSE ''END +
				                           CASE WHEN @P_IdPaciente = '0' THEN '' ELSE 'AND ol.IdPaciente = '''+ @P_IdPaciente+ ''' 'END,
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


       SELECT  @cols = @cols + '['+cast(DAY(startdate) as varchar(2)) +'],'
       FROM Calendar

	   set @cols = substring(@cols,0,len(@cols))

       set @select_query =     'SELECT globales.*, totales.total, previos.saldo_previo,base.* FROM
							    (SELECT  e.clave_e, e.Descripcion FROM Examenes e
								 INNER JOIN OrdenesLaboratorio ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
								INNER JOIN ExamenPlantillas EP ON e.clave_e = EP.IdExamenPlantilla
	                            WHERE
								EP.Estado = ''' + @estado +'''
								AND e.examen_id IS NULL
					            '+@condition_glob+'
                                AND YEAR(e.FechaCreacion) <= '+CAST(YEAR(@PFecha) as varchar(4))+'
								AND MONTH(e.FechaCreacion) <= '+CAST(MONTH(@PFecha) as varchar(2))+'
                                GROUP BY e.clave_e, e.Descripcion) AS globales
								/*CONSULTADO*/
								LEFT JOIN
							    (
								 SELECT * FROM (
                                          SELECT
	                                      e.clave_e,e.clave_e as id,
								          DAY(e.FechaCreacion) as dia
	                                      FROM Examenes e
	                                      INNER JOIN OrdenesLaboratorio ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
								          INNER JOIN ExamenPlantillas EP ON e.clave_e = EP.IdExamenPlantilla
	                                      WHERE
								          EP.Estado = ''' + @estado +'''
								          AND e.examen_id IS NULL
					                      '+@condition+'
								          AND YEAR(e.FechaCreacion) = '+CAST(YEAR(@PFecha) as varchar(4))+'
								          AND MONTH(e.FechaCreacion) = '+CAST(MONTH(@PFecha) as varchar(2))+'
			                              ) ExamsResults
			                         PIVOT (COUNT([clave_e]) FOR [dia] IN ('+@cols+')) as pivotTable) AS base
								ON globales.clave_e = base.id
								/*TOTALES*/
								LEFT JOIN (
								SELECT    e.clave_e, COUNT(e.clave_e) AS total
	                            FROM Examenes e
	                            INNER JOIN OrdenesLaboratorio ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
								INNER JOIN ExamenPlantillas EP ON e.clave_e = EP.IdExamenPlantilla
	                            WHERE
								EP.Estado = ''' + @estado +'''
								AND e.examen_id IS NULL
					            '+@condition+'
								AND YEAR(e.FechaCreacion) = '+CAST(YEAR(@PFecha) as varchar(4))+'
								AND MONTH(e.FechaCreacion) = '+CAST(MONTH(@PFecha) as varchar(2))+'
								GROUP BY e.clave_e
								) AS totales
								ON globales.clave_e = totales.clave_e
								LEFT JOIN
								/*PREVIOS*/
								(SELECT   e.clave_e, COUNT(e.clave_e) AS saldo_previo
	                            FROM Examenes e
	                            INNER JOIN OrdenesLaboratorio ol ON e.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
								INNER JOIN ExamenPlantillas EP ON e.clave_e = EP.IdExamenPlantilla
	                            WHERE
								EP.Estado = ''' + @estado +'''
								AND e.examen_id IS NULL
					            '+@condition_glob+'
								AND e.FechaCreacion < CAST('''+CAST(@PFecha as varchar(10))+''' AS DATE)
								GROUP BY e.clave_e ) AS previos
								ON globales.clave_e = previos.clave_e
								ORDER BY globales.Descripcion ASC';

    execute(@select_query)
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
        DB::statement("DROP PROCEDURE hgj_consolidado_mensual_examenes_por_paciente");
    }
}
