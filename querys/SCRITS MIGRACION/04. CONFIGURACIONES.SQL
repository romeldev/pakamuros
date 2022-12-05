INSERT INTO [ListBarItems] ([IdListGrupo], [Texto], [Clave], [Indice]) 
VALUES (2005, 'Soporte', 'SOP', 29);

INSERT INTO [ListBarItems] ([Texto], [Clave], [IdListGrupo], [Indice], [KeyIcon]) 
VALUES ('Corregir reprogramación', 'SORC', 2005, 1, 'HistoriaClinica');
INSERT INTO [ListBarItems] ( [Texto], [Clave], [IdListGrupo], [Indice], [KeyIcon]) 
VALUES ( 'Corregir SIS', 'SOSIS', 2005, 2, 'HistoriaClinica');

use [SISJAEN]
CREATE VIEW v_medicos AS
select 
m.IdMedico as id,
 m.Colegiatura as colegiatura, 
 e.ApellidoPaterno+' '+e.ApellidoMaterno+' '+e.Nombres as nombres,  
 e.DNI as nro_documento,
 c.cod_col as cod_colegio, 
 c.des_col as des_colegio
from SIGH.dbo.Medicos m 
left join SIGH.dbo.HIS_colegios c on m.idColegioHIS = c.cod_col
left join SIGH.dbo.Empleados e on m.IdEmpleado = e.IdEmpleado


USE [SIGH]
ALTER PROCEDURE [dbo].[MedicosSeleccionarXIdMedicoFUA]        
(@IdMedico integer)        
AS        
  /*declare @idtipoempleado int      
        
  set @idtipoempleado= (select dbo.Empleados.IdTipoEmpleado from dbo.Medicos inner join dbo.Empleados on dbo.Medicos.IdEmpleado=dbo.Empleados.IdEmpleado WHERE dbo.MEDICOS.IdMedico=@IdMedico)      
        
  IF @idtipoempleado=55     
   if @IdMedico<>425    
    BEGIN      
    SELECT     dbo.Medicos.IdMedico, dbo.Medicos.Colegiatura, dbo.Empleados.DNI, dbo.TiposEmpleado.TipoEmpleadoSIS, dbo.Empleados.ApellidoPaterno,         
                     dbo.Empleados.ApellidoMaterno , dbo.Empleados.Nombres,dbo.Medicos.rne,dbo.Medicos.egresado        
     FROM         dbo.TiposEmpleado RIGHT OUTER JOIN        
                     dbo.Empleados ON dbo.TiposEmpleado.IdTipoEmpleado = dbo.Empleados.IdTipoEmpleado RIGHT OUTER JOIN        
                     dbo.Medicos ON dbo.Empleados.IdEmpleado = dbo.Medicos.IdEmpleado        
     WHERE dbo.Medicos.IdMedico=952--937       
     END     
    else    
     begin    
     SELECT     dbo.Medicos.IdMedico, dbo.Medicos.Colegiatura, dbo.Empleados.DNI, dbo.TiposEmpleado.TipoEmpleadoSIS, dbo.Empleados.ApellidoPaterno,         
                     dbo.Empleados.ApellidoMaterno , dbo.Empleados.Nombres,dbo.Medicos.rne,dbo.Medicos.egresado        
     FROM         dbo.TiposEmpleado RIGHT OUTER JOIN        
                     dbo.Empleados ON dbo.TiposEmpleado.IdTipoEmpleado = dbo.Empleados.IdTipoEmpleado RIGHT OUTER JOIN        
                     dbo.Medicos ON dbo.Empleados.IdEmpleado = dbo.Medicos.IdEmpleado        
     WHERE dbo.Medicos.IdMedico=83       
     end    
  ELSE      
     BEGIN      
     SELECT     dbo.Medicos.IdMedico, dbo.Medicos.Colegiatura, dbo.Empleados.DNI, dbo.TiposEmpleado.TipoEmpleadoSIS, dbo.Empleados.ApellidoPaterno,         
                      dbo.Empleados.ApellidoMaterno , dbo.Empleados.Nombres,dbo.Medicos.rne,dbo.Medicos.egresado        
     FROM         dbo.TiposEmpleado RIGHT OUTER JOIN        
                     dbo.Empleados ON dbo.TiposEmpleado.IdTipoEmpleado = dbo.Empleados.IdTipoEmpleado RIGHT OUTER JOIN        
                     dbo.Medicos ON dbo.Empleados.IdEmpleado = dbo.Medicos.IdEmpleado        
     WHERE dbo.Medicos.IdMedico=@IdMedico       
END*/
SELECT     dbo.Medicos.IdMedico, dbo.Medicos.Colegiatura, dbo.Empleados.DNI, dbo.TiposEmpleado.TipoEmpleadoSIS, dbo.Empleados.ApellidoPaterno,         
                      dbo.Empleados.ApellidoMaterno , dbo.Empleados.Nombres,dbo.Medicos.rne,dbo.Medicos.egresado        
     FROM         dbo.TiposEmpleado RIGHT OUTER JOIN        
                     dbo.Empleados ON dbo.TiposEmpleado.IdTipoEmpleado = dbo.Empleados.IdTipoEmpleado RIGHT OUTER JOIN        
                     dbo.Medicos ON dbo.Empleados.IdEmpleado = dbo.Medicos.IdEmpleado        
     WHERE dbo.Medicos.IdMedico=@IdMedico 

GO

ALTER TABLE TiposFinanciamiento
add  [activo] BIT default 'TRUE';
UPDATE TiposFinanciamiento SET ACTIVO = 'TRUE';
UPDATE TiposFinanciamiento SET ACTIVO = 'FALSE' WHERE IdTipoFinanciamiento = 11;

GO

ALTER PROCEDURE [dbo].[TiposFinanciamientosTarifaSeleccionarPorPlan]
(@IdFuenteFinanciamiento int)
 AS

	SELECT     dbo.FuentesFinanciamientoTarifas.idFuenteFinanciamiento, dbo.FuentesFinanciamientoTarifas.idTipoFinanciamiento, 
                                dbo.TiposFinanciamiento.Descripcion
             FROM         dbo.FuentesFinanciamientoTarifas LEFT OUTER JOIN
                                dbo.TiposFinanciamiento ON dbo.FuentesFinanciamientoTarifas.idTipoFinanciamiento = dbo.TiposFinanciamiento.IdTipoFinanciamiento
             where         dbo.FuentesFinanciamientoTarifas.idFuenteFinanciamiento=@IdFuenteFinanciamiento
						               and dbo.TiposFinanciamiento.activo = 'TRUE'
             Order by      dbo.TiposFinanciamiento.Descripcion

GO

ALTER PROCEDURE [dbo].[RolesItemsSeleccionarItemsPorUsuarioYGrupo]
(
@lIdGrupo int,
@lIdUsuario int
)
AS
if @lIdGrupo=0
      select distinct ListBarItems.IdListItem, ListBarItems.Clave, 
                ListbarItems.Texto , ListbarItems.Indice, ListbarItems.KeyIcon,ListBarItems.IdListGrupo
             From
                (((Empleados
                left join UsuariosRoles on Empleados.IdEmpleado = UsuariosRoles.IdEmpleado)
                left join RolesItems on UsuariosRoles.IdRol = RolesItems.IdRol)
                left join ListBarItems on RolesItems.IdListItem = ListBarItems.IdListItem)
                left join ListBarGrupos on ListBarGrupos.IdListGrupo = ListBarItems.IdListGrupo
             where ListBarItems.IdListItem is not NULL and Empleados.IdEmpleado = @lIdUsuario
              order by ListBarItems.indice
else
      select distinct ListBarItems.IdListItem, ListBarItems.Clave, 
                ListbarItems.Texto , ListbarItems.Indice, ListbarItems.KeyIcon,ListBarItems.IdListGrupo
             From
                (((Empleados
                left join UsuariosRoles on Empleados.IdEmpleado = UsuariosRoles.IdEmpleado)
                left join RolesItems on UsuariosRoles.IdRol = RolesItems.IdRol)
                left join ListBarItems on RolesItems.IdListItem = ListBarItems.IdListItem)
                left join ListBarGrupos on ListBarGrupos.IdListGrupo = ListBarItems.IdListGrupo
             where ListBarItems.IdListItem is not NULL and Empleados.IdEmpleado = @lIdUsuario
             and ListBarItems.IdListGrupo = @lIdGrupo
             order by ListBarItems.indice

GO


ALTER TABLE SIGH.dbo.TiposServicio
ADD Abreviatura varchar(10) NULL,
Color varchar(40) NULL;

GO

-- SCRIPT: CORREGIR REPROGRAMACION DE CITAS
-- REQUISITO: Personal de admision haya realizado la reprogramacion en el sistema
-- Sin embargo, esta reprogramacion no se muestra o el sistema se cierra cuando
-- se pretende imprimir el ticket de cita.

-- ============================== DATOS DE ENTRADA =============================
-- Medico
CREATE procedure [dbo].[HGJ_SP_REPROGRAMACION_CITA_CORREGIR] (@IdMedico int, @nroCuenta int, @fechaCita date, @horaInicioCita time, @horaFinCita time, @tipoProducto char(1), @IdEmpleado int) AS
BEGIN
	-- =================================== PROCESO =================================
	-- 2. Identificar programacion medica
	declare @HoraInicioProgramacion time;
	declare @HoraFinProgramacion time;
	declare @IdEspecialidadProgramacion int;
	declare @IdServicioProgramacion int;
	declare @IdProgramacion int = null;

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
	set @IdProductoCita = (select IdProducto from Citas where IdAtencion = @nroCuenta);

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
	where IdAtencion = @nroCuenta;

	update Atenciones set
	FechaIngreso = @fechaCita,
	IdServicioIngreso = @IdServicioProgramacion,
	IdEspecialidadMedico = @IdEspecialidadProgramacion,
	HoraIngreso = @horaInicioCita
	where IdAtencion = @nroCuenta;
	
	insert into Auditoria(FechaHora, Tabla, IdRegistro, Accion, IdEmpleado, idListItem, nombrePc, observaciones)
	values (GETDATE(), 'Atenciones', @nroCuenta, 'M', @IdEmpleado, 1387, 'SGH-WEB', 'SOPORTE: CORRECCION DE REPROGRAMACION DE CITA');
	
	select 'Registros actualizados satisfactoriamente' as mensaje;

END

GO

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

GO