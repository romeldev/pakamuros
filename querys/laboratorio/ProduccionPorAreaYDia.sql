--USE [SISJAEN]
--GO
/****** Object:  StoredProcedure [dbo].[ProduccionLaboratorioPorIdAreaYFecha]    Script Date: 11/05/2021 04:42:01 p. m. ******/
/**SET ANSI_NULLS OFF
GO
SET QUOTED_IDENTIFIER OFF
GO
CREATE procedure [dbo].[ProduccionLaboratorioPorIdAreaYFecha]
(@IdArea int ,
@PFecha DATE)
as
select Descripcion, Estado,
DAY(@PFecha) AS Dia,
(select count(e.FechaCreacion) from Examenes e where Descripcion = EP.Descripcion
and CAST(e.FechaCreacion as date) =  @PFecha) as Diario,
(select count(e.FechaCreacion) from Examenes e where Descripcion = EP.Descripcion
and MONTH(CAST(e.FechaCreacion as date)) =  MONTH(@PFecha)) as Mensual
FROM ExamenPlantillas EP
LEFT JOIN plantilla_plantilla PP ON PP.child_id = EP.IdExamenPlantilla
WHERE EP.IdAreaLaboratorio = @IdArea AND PP.child_id IS NULL  ***/
ALTER procedure [dbo].[ProduccionLaboratorioPorIdAreaYFecha]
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

