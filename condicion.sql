select *
from Atenciones
where FechaEgreso is not null
and year(FechaEgreso) = 2024
order by FechaIngreso, HoraIngreso



-- atenciones unicas del 2024
select IdPaciente, count(*)
from Atenciones
where FechaEgreso is not null
and year(FechaIngreso) = 2024
group by IdPaciente
having count(*) = 1

select
Atenciones.IdPaciente,
Atenciones.IdAtencion,
Atenciones.IdServicioIngreso,
Servicios.IdEspecialidad,
Atenciones.FechaIngreso,
Atenciones.HoraIngreso,
(CONVERT(varchar, Atenciones.FechaIngreso, 23)+' '+Atenciones.HoraIngreso) as FechaHora
from Atenciones
left join Servicios on Servicios.IdServicio = Atenciones.IdServicioIngreso
where Atenciones.IdPaciente = 21899
and Atenciones.FechaEgreso is not null -- para calcular la condicion en el establecimiento
order by Atenciones.FechaIngreso, Atenciones.HoraIngreso
