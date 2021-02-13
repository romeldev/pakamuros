create view v_servicios as
SELECT  distinct   
Servicios.Nombre, Servicios.IdServicio,  
(Servicios.Nombre) + '(' + LTRIM(Especialidades.Nombre) + ')  ( ' + LTRIM(TiposServicio.Descripcion) + ')'  + ' - ' + Servicios.Codigo AS DescripcionLarga,
Especialidades.Nombre AS dEspecialidad, TiposServicio.Descripcion AS dTipoServicio
FROM         TiposServicio RIGHT OUTER JOIN
Servicios ON TiposServicio.IdTipoServicio = Servicios.IdTipoServicio LEFT OUTER JOIN
Especialidades ON Servicios.IdEspecialidad = Especialidades.IdEspecialidad
GO
--select * from v_servicios