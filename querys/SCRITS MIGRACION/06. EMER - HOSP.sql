CREATE VIEW HGJ_V_REPORTE_HOSPITALIZACION_EMERGENCIA_INGRESOS
AS
select 
ate.IdCuentaAtencion as CuentaAtencion,
p.NroHistoriaClinica,
COALESCE(' '+p.ApellidoPaterno, '')+COALESCE(' '+p.ApellidoMaterno, '')+COALESCE(' '+p.PrimerNombre, '')+COALESCE(' '+p.SegundoNombre, '') as Paciente,
s.Nombre as NombreServicio,
e.Nombre as NombreEspecialidad,
ate.FechaIngreso,
ate.FechaEgreso,
ts.Descripcion as TipoServicio,
ff.Descripcion as FuenteFinanciamiento
from Atenciones ate 
inner join Servicios s on ate.IdServicioIngreso = s.IdServicio
inner join Especialidades e on s.IdEspecialidad = e.IdEspecialidad
inner join Pacientes p on ate.IdPaciente = p.IdPaciente
inner join TiposServicio ts on ate.IdTipoServicio = ts.IdTipoServicio
inner join FuentesFinanciamiento ff on ate.idFuenteFinanciamiento = ff.IdFuenteFinanciamiento
where ate.IdTipoServicio in (2,3) and ate.idEstadoAtencion = 1 and ate.EsPacienteExterno = 0 and ate.FechaEgreso is null
-- order by ts.Descripcion, NombreEspecialidad asc, NombreServicio asc;
GO

