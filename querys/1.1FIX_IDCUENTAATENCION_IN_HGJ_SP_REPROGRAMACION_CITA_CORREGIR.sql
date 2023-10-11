-- SCRIPT: CORREGIR REPROGRAMACION DE CITAS
-- REQUISITO: Personal de admision haya realizado la reprogramacion en el sistema
-- Sin embargo, esta reprogramacion no se muestra o el sistema se cierra cuando
-- se pretende imprimir el ticket de cita.

-- ============================== DATOS DE ENTRADA =============================
-- Medico
ALTER procedure [dbo].[HGJ_SP_REPROGRAMACION_CITA_CORREGIR] (@IdMedico int, @nroCuenta int, @fechaCita date, @horaInicioCita time, @horaFinCita time, @tipoProducto char(1), @IdEmpleado int) AS
BEGIN
	-- =================================== PROCESO =================================
	-- 2. Identificar programacion medica
	declare @HoraInicioProgramacion time;
	declare @HoraFinProgramacion time;
	declare @IdEspecialidadProgramacion int;
	declare @IdServicioProgramacion int;
	declare @IdProgramacion int = null;
	declare @IdAtencion int = null;

	SELECT
	@IdProgramacion = IdProgramacion,
	@HoraInicioProgramacion = HoraInicio,
	@HoraFinProgramacion = HoraFin,
	@IdEspecialidadProgramacion = IdEspecialidad,
	@IdServicioProgramacion = IdServicio
	FROM ProgramacionMedica
	where CAST(Fecha as date) = @fechaCita and IdMedico = @IdMedico
	and @horaInicioCita between HoraInicio and HoraFin
	and @horaFinCita between HoraInicio and HoraFin;

	if @IdProgramacion is null begin
		select 'No se ha logrado identificar programacion para la fecha y hora indicada' as mensaje;
		return;
	end;

	-- 3. Verificar el producto de la cita
	declare @IdProductoCita int = null;
	declare @IdProducto int = null;
	set @IdAtencion = (select IdAtencion from Atenciones where IdCuentaAtencion = @nroCuenta);
	set @IdProductoCita = (select IdProducto from Citas where IdAtencion = @IdAtencion);

	if @tipoProducto = 'C' begin
		if not exists (select IdEspecialidadCE from EspecialidadCE where IdEspecialidad = @IdEspecialidadProgramacion and (IdProductoConsulta = @IdProductoCita)) begin
			set @IdProducto = (select IdProductoConsulta from EspecialidadCE where IdEspecialidad = @IdEspecialidadProgramacion);
		end
		else begin
			set @IdProducto = @IdProductoCita
		end;
	end
	else begin
		if not exists (select IdEspecialidadCE from EspecialidadCE where IdEspecialidad = @IdEspecialidadProgramacion and (IdProductoInterconsulta = @IdProductoCita)) begin
			set @IdProducto = (select IdProductoInterconsulta from EspecialidadCE where IdEspecialidad = @IdEspecialidadProgramacion);
		end
		else begin
			set @IdProducto = @IdProductoCita
		end;
	end;

	if @IdProducto is null begin
		select 'No se ha logrado identificar el producto asociado a la especialidad, verificar' as mensaje;
		return;
	end;

	-- 4. Proceso de correccion
	update Citas set
	IdMedico = @IdMedico,
	IdEspecialidad = @IdEspecialidadProgramacion,
	IdServicio = @IdServicioProgramacion,
	IdProgramacion = @IdProgramacion,
	IdProducto = @IdProducto,
	Fecha = @fechaCita,
	HoraInicio = @horaInicioCita,
	HoraFin = @horaFinCita
	where IdAtencion = @IdAtencion;

	update Atenciones set
	FechaIngreso = @fechaCita,
	IdServicioIngreso = @IdServicioProgramacion,
	IdEspecialidadMedico = @IdEspecialidadProgramacion,
	HoraIngreso = @horaInicioCita
	where IdAtencion = @IdAtencion;

	insert into Auditoria(FechaHora, Tabla, IdRegistro, Accion, IdEmpleado, idListItem, nombrePc, observaciones)
	values (GETDATE(), 'Atenciones', @IdAtencion, 'M', @IdEmpleado, 1387, 'SGH-WEB', 'SOPORTE: CORRECCION DE REPROGRAMACION DE CITA');

	select 'Registros actualizados satisfactoriamente' as mensaje;

END
