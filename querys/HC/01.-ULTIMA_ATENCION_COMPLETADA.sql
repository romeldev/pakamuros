CREATE VIEW HGJ_ULTIMA_ATENCION_COMPLETADA_VIEW AS
WITH ATENCIONES_COMPLETADAS AS (
SELECT  * FROM SIGH..Atenciones
WHERE FechaEgreso IS NOT NULL
)
SELECT [at].*,CONVERT(datetime, CONCAT(CAST([at].FechaIngreso AS DATE),' ', CONVERT(varchar, [at].HoraIngreso,108)), 120) AS FechaIngresoFmt,
[srv].Nombre AS ServicioIngreso
FROM ATENCIONES_COMPLETADAS as [at]
LEFT JOIN ATENCIONES_COMPLETADAS  as [at2]
ON [at].IdPaciente = [at2].IdPaciente
AND  CONVERT(datetime, CONCAT(CAST([at].FechaIngreso AS DATE),' ', CONVERT(varchar, [at].HoraIngreso,108)), 120)
     < CONVERT(datetime,  CONCAT(CAST([at2].FechaIngreso AS DATE),' ', CONVERT(varchar, [at2].HoraIngreso,108)), 120)
LEFT JOIN SIGH..[Servicios] AS [srv] ON [at].IdServicioIngreso = [srv].IdServicio
WHERE [at2].IdAtencion IS NULL
--AND [at].IdPaciente = 86069
