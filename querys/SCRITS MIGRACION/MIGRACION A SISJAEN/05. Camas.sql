CREATE procedure HGJ_SP_CamasSeleccionarDisponibilidadPorServicioUbicacionActualHospitalizacion
(@tipoConsulta char(1), @idServicio int)
AS
if @tipoConsulta = 'T' begin
	select Servicios.Codigo+' = '+Servicios.Nombre as NombreServicio, Camas.IdCama, Camas.Codigo as CodCama,
	Camas.CodigoFisico,
	Camas.EsVirtual,
	EstadosCama.Descripcion as Estado,
	Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno,
	Pacientes.PrimerNombre,Pacientes.SegundoNombre as SegundoNombre
	, Pacientes.NroHistoriaClinica,
	(select top 1 s.Nombre from SIGH..Atenciones ate inner join SIGH..Servicios s ON (ate.IdServicioIngreso = s.IdServicio) where ate.IdTipoServicio = 3 and ate.idEstadoAtencion = 1 and ate.IdPaciente = Camas.IdPaciente order by ate.FechaIngreso desc) as ServicioIngreso,
	(select top 1 FechaIngreso from SIGH..Atenciones ate where ate.IdTipoServicio = 3 and ate.idEstadoAtencion = 1 and ate.IdPaciente = Camas.IdPaciente order by ate.FechaIngreso desc) as FechaIngreso,
	(select top 1 HoraIngreso from SIGH..Atenciones ate where ate.IdTipoServicio = 3 and ate.idEstadoAtencion = 1 and ate.IdPaciente = Camas.IdPaciente order by ate.FechaIngreso desc) as HoraIngreso
	from (SIGH..Camas AS Camas left join SIGH..EstadosCama as EstadosCama on Camas.IdEstadoCama = EstadosCama.IdEstadoCama)
	left join SIGH..Pacientes as Pacientes on Camas.IdPaciente = Pacientes.IdPaciente
	left join SIGH..Servicios as Servicios on Camas.IdServicioPropietario = Servicios.IdServicio
	where
	IdServicioPropietario in (select IdServicio from SIGH..Servicios where IdTipoServicio = 3 and idEstado = 1)
end
else if @tipoConsulta = 'S' begin
	select Servicios.Codigo+' = '+Servicios.Nombre as NombreServicio, Camas.IdCama, Camas.Codigo as CodCama,
	Camas.CodigoFisico,
	Camas.EsVirtual,
	EstadosCama.Descripcion as Estado,
	Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno,
	Pacientes.PrimerNombre,Pacientes.SegundoNombre as SegundoNombre
	, Pacientes.NroHistoriaClinica,
	(select top 1 s.Nombre from SIGH..Atenciones ate inner join SIGH..Servicios s ON (ate.IdServicioIngreso = s.IdServicio) where ate.IdTipoServicio = 3 and ate.idEstadoAtencion = 1 and ate.IdPaciente = Camas.IdPaciente order by ate.FechaIngreso desc) as ServicioIngreso,
	(select top 1 FechaIngreso from SIGH..Atenciones ate where ate.IdTipoServicio = 3 and ate.idEstadoAtencion = 1 and ate.IdPaciente = Camas.IdPaciente order by ate.FechaIngreso desc) as FechaIngreso,
	(select top 1 HoraIngreso from SIGH..Atenciones ate where ate.IdTipoServicio = 3 and ate.idEstadoAtencion = 1 and ate.IdPaciente = Camas.IdPaciente order by ate.FechaIngreso desc) as HoraIngreso
	from (SIGH..Camas AS Camas left join SIGH..EstadosCama as EstadosCama on Camas.IdEstadoCama = EstadosCama.IdEstadoCama)
	left join SIGH..Pacientes as Pacientes on Camas.IdPaciente = Pacientes.IdPaciente
	left join SIGH..Servicios AS Servicios on Camas.IdServicioPropietario = Servicios.IdServicio
	where
	IdServicioPropietario in (select IdServicio from SIGH..Servicios where IdTipoServicio = 3 and idEstado = 1)
	and IdServicioPropietario  = @IdServicio
end
