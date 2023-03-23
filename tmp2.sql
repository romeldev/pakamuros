ALTER PROCEDURE [dbo].[EspecialidadSeleccionarTodos] AS
select
    e.IdEspecialidad,
    e.Nombre
from
    Especialidades e
    inner join EspecialidadCE ce on e.IdEspecialidad = ce.IdEspecialidad
    inner join Servicios s on s.IdEspecialidad = e.IdEspecialidad
    inner join DepartamentosHospital dh on dh.IdDepartamento = e.IdDepartamento
    inner join ProgramacionMedica pm on pm.IdServicio = s.IdServicio
where
    s.IdTipoServicio in(1)
    and dh.IdDepartamento not in (9, 11, 19)
    and e.IdEspecialidad not in (158, 84, 129, 131, 132, 133, 134, 135, 136)
    and convert(varchar(10), pm.Fecha, 103) = CONVERT(varchar(10), getdate(), 103)
group by
    e.IdEspecialidad,
    e.Nombre
union
all
select
    e.IdEspecialidad,
    e.Nombre
from
    Especialidades e
    inner join EspecialidadCE ce on e.IdEspecialidad = ce.IdEspecialidad
    inner join Servicios s on s.IdEspecialidad = e.IdEspecialidad
    inner join DepartamentosHospital dh on dh.IdDepartamento = e.IdDepartamento --inner join ProgramacionMedica pm on pm.IdServicio=s.IdServicio    
where
    s.IdTipoServicio in (2, 3)
    and s.IdEspecialidad in (188, 154, 155)
group by
    e.IdEspecialidad,
    e.Nombre