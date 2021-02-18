-- NO ES NECESARIO MIGRARLA, YA SE ENCUENTRA COMO UNA MIGRACION
-- SE GUARDA A EFECTOS DE PODER VISUALIZAR EL CONTENIDO DE LA VISTA
USE SISJAEN;
CREATE VIEW v_ox_movimiento
as
select *,
CAST(fecha as datetime) + CAST(hora as datetime) as fecha_hora,
DATEDIFF(s, '1970-01-01 00:00:00', CAST(fecha as datetime) + CAST(hora as datetime)) AS fecha_hora_unix
from ox_movimiento
GO