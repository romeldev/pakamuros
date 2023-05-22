ALTER procedure [dbo].[CitasAgregar](
	@HoraSolicitud char(5) ,
	@FechaSolicitud datetime,
	@IdProducto int,
	@IdProgramacion int,
	@IdServicio int,
	@HoraFin char(5) ,
	@HoraInicio char(5) ,
	@IdCita int output,
	@Fecha datetime,
	@IdEstadoCita int,
	@IdMedico int,
	@IdEspecialidad int,
	@IdAtencion int,
	@IdPaciente int,
	@EsCitaAdicional bit,
	@IdUsuarioAuditoria int
)
AS
	DECLARE @VarHoraFinProgramacion char(5), @VarHoraFin char(5);
	DECLARE @HoraFinProgramacion time;
	DECLARE @duracion int;
	select * from ProgramacionMedica

	/*FIX*/
	--FIX IdProgramacion
	SELECT 
	@IdProgramacion = IdProgramacion,
	@IdEspecialidad = IdEspecialidad,
	@IdServicio = IdServicio,
	@duracion = TiempoPromedioAtencion,
	@VarHoraFinProgramacion = HoraFinProgramacion,
	@VarHoraFin = HoraFin
	FROM ProgramacionMedica 
	where CAST(Fecha as date) = CAST(@Fecha as date) and IdMedico = @IdMedico 
	and @HoraInicio between HoraInicio and HoraFin
	and @HoraFin between HoraInicio and HoraFin;
	
	SET @HORAFIN = CAST( CAST( DATEADD(MINUTE, @duracion, @HoraInicio) AS  TIME) AS char(5));
	UPDATE Atenciones SET IdServicioIngreso = @IdServicio where IdAtencion =  @IdAtencion
	--SELECT @IdEspecialidad = IdEspecialidad FROM Servicios WHERE IdServicio = @IdServicio;	
  --UPDATE Atenciones SET IdEspecialidadMedico = @IdEspecialidad where IdAtencion = @IdAtencion
	/**/	

	IF @VarHoraFinProgramacion IS NULL
	BEGIN
		SET @VarHoraFinProgramacion = @VarHoraFin;
	END

	IF @VarHoraFinProgramacion <= @HoraInicio
	BEGIN
		SET @EsCitaAdicional = 1;
	END

	INSERT INTO Citas (HoraSolicitud, FechaSolicitud, IdProducto, IdProgramacion, 
			IdServicio, HoraFin, HoraInicio, Fecha, IdEstadoCita, IdMedico, 
			IdEspecialidad, IdAtencion, IdPaciente, EsCitaAdicional) 
	VALUES (@HoraSolicitud, @FechaSolicitud, @IdProducto, @IdProgramacion, 
			@IdServicio,@HoraFin, @HoraInicio, @Fecha, @IdEstadoCita, @IdMedico, 
			@IdEspecialidad, @IdAtencion, @IdPaciente, @EsCitaAdicional)
	
	
	SET @IdCita = @@Identity

	exec AuditoriaAgregar @IdUsuarioAuditoria ,'A',@IdCita,'Citas'

	IF @EsCitaAdicional = 1
	BEGIN		
		IF (SELECT HoraFinProgramacion FROM ProgramacionMedica WHERE IdProgramacion = @IdProgramacion) IS NULL
		BEGIN
			UPDATE ProgramacionMedica SET  HoraFinProgramacion = HoraFin
			WHERE IdProgramacion = @IdProgramacion;
		END
	END;