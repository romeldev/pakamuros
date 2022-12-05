USE [SISJAEN]

CREATE PROCEDURE HGJ_SP_HISTORIA_CLINICA_REGENERAR (@P_NROHISTORIA int)
AS
BEGIN
	-- DECLARACIONES
	declare cPacientesDuplicados CURSOR FOR (select IdPaciente, NroHistoriaClinica from SIGH.dbo.Pacientes where NroHistoriaClinica = @P_NROHISTORIA);
	declare @i_NroHistoriaClinica as int;
	declare @i_IdPaciente as int;
	declare @i_NroHistoriaAgregar as int;
	declare @i_IdEmpleado as int		= 738;
	declare @i_horaRegistro as datetime;
	declare @i_contador_historias as int;
	-- Inicio de lógica
	OPEN cPacientesDuplicados;
		FETCH NEXT FROM cPacientesDuplicados INTO @i_idPaciente, @i_NroHistoriaClinica WHILE @@FETCH_STATUS = 0
		BEGIN
			-- Contar existencia de historias clinicas
			select @i_contador_historias = count(*) from SIGH.dbo.HistoriasClinicas where NroHistoriaClinica = @i_NroHistoriaClinica;
			if @i_contador_historias = 0 BEGIN
				-- PACIENTE SIN HISTORIA DUPLICADA, CREAR SOBRE SU MISMA HISTORIA
				set @i_NroHistoriaAgregar = @i_NroHistoriaClinica;
				SELECT @i_horaRegistro = GETDATE();
				exec SIGH.dbo.HistoriasClinicasAgregar NULL,NULL,1, @i_NroHistoriaAgregar, @i_horaRegistro,NULL,1,1,@i_IdPaciente, @i_IdEmpleado;
				update SIGH.dbo.Pacientes set NroHistoriaClinica = @i_NroHistoriaAgregar where IdPaciente = @i_idPaciente;
				-- Insertar bitacora
				insert into SISJAEN.dbo.HGJ_HISTORIAS_CLINICAS_BITACORA(NroHistoriaClinicaAnterior, NroHistoriaClinicaNueva, IdPaciente) values (@i_NroHistoriaClinica, @i_NroHistoriaAgregar, @i_idPaciente)
			END
			ELSE IF not exists(select top 1 * from SIGH.dbo.HistoriasClinicas where IdPaciente = @i_IdPaciente) 
			BEGIN
					-- Obtener el numero maximo de historias clinica e incrementarle uno
					select @i_NroHistoriaAgregar = COALESCE(max(NroHistoriaClinica)+1, 1) from SIGH.dbo.HistoriasClinicas;
					-- Generar historia clinica
					exec SIGH.dbo.HistoriasClinicasGenerarNroHistoria 1, @i_NroHistoriaAgregar;
					-- Agregar historia clinica
					SELECT @i_horaRegistro = GETDATE();
					exec SIGH.dbo.HistoriasClinicasAgregar NULL,NULL,1, @i_NroHistoriaAgregar, @i_horaRegistro,NULL,1,1,@i_IdPaciente, @i_IdEmpleado;
					-- Actualizar historia clinica para el paciente
					update SIGH.dbo.Pacientes set NroHistoriaClinica = @i_NroHistoriaAgregar where IdPaciente = @i_idPaciente;
					-- Insertar bitacora
					insert into SISJAEN.dbo.HGJ_HISTORIAS_CLINICAS_BITACORA(NroHistoriaClinicaAnterior, NroHistoriaClinicaNueva, IdPaciente) values (@i_NroHistoriaClinica, @i_NroHistoriaAgregar, @i_idPaciente)
					-- Cuenta historias automáticas, y guarda el NHC más alto.
					exec SIGH.dbo.generadorNroHistoriaClinicaActualizaNroAutomaticoDeHistoriaClinica;
				END

			FETCH NEXT FROM cPacientesDuplicados INTO @i_idPaciente, @i_NroHistoriaClinica
		END;
	CLOSE cPacientesDuplicados;
	DEALLOCATE cPacientesDuplicados;
END;

GO
