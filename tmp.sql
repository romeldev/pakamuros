exec TiposEmpleadosSeleccionarSiSeProgramaPorId 101
go
exec EmpleadosXidentificadorYcodigoPlanilla 1963,'44477551'
go
exec EmpleadosObtenerConElMismoDNI 1,'44477551'
go
exec EmpleadosXidentificadorYusuario 1963,'44477551'
go
exec EmpleadosModificar '44477551','E2JmfeIKM42Yv75QHI79RA4e//DC4pEhxruKiN7CPZo=',NULL,'2020-10-18 00:00:00','44477551','44477551            ',101,32,'JOSE JAVIER','RAMOS','OLIVA',1963,4792,0,'','1987-07-31 00:00:00',2,NULL,NULL,0,1,NULL,1,0,NULL,'0','0'
go
exec AuditoriaAgregarV 4792,'M',1963,'Empleados                                         ',1301,'PRUEBA01                      ','OLIVA RAMOS JOSE JAVIER                                                                             '
go
exec UsuariosRolesElimnaXidEmpleado 1963
go
declare @p3 int
set @p3=40142
exec UsuariosRolesAgregar 1963,1152,@p3 output,4792
select @p3
go
declare @p3 int
set @p3=40143
exec UsuariosRolesAgregar 1963,125,@p3 output,4792
select @p3
go
declare @p3 int
set @p3=40144
exec UsuariosRolesAgregar 1963,1166,@p3 output,4792
select @p3
go
declare @p3 int
set @p3=40145
exec UsuariosRolesAgregar 1963,1160,@p3 output,4792
select @p3
go
declare @p3 int
set @p3=40146
exec UsuariosRolesAgregar 1963,1174,@p3 output,4792
select @p3
go
declare @p3 int
set @p3=40147
exec UsuariosRolesAgregar 1963,1175,@p3 output,4792
select @p3
go
declare @p3 int
set @p3=40148
exec UsuariosRolesAgregar 1963,1177,@p3 output,4792
select @p3
go
declare @p3 int
set @p3=40149
exec UsuariosRolesAgregar 1963,1179,@p3 output,4792
select @p3
go
exec EmpleadosCargosEliminar 1963
go
exec EmpleadosCargosAgregar 2,1963
go
exec EmpleadosLugarDeTrabajoEliminar 1963
go
exec ParametrosSeleccionarIdServicioArchivoClinico
go
exec ConsultaServiciosXidServicio 48
go
exec EmpleadosLugarDeTrabajoAgregar 1963,1,3
go
exec EmpleadosLugarDeTrabajoAgregar 1963,2,23
go
exec EmpleadosLugarDeTrabajoAgregar 1963,4,18
go
exec EmpleadosLugarDeTrabajoAgregar 1963,5,4
go
exec EmpleadosLugarDeTrabajoAgregar 1963,6,139
go
exec EmpleadosLugarDeTrabajoAgregar 1963,8,140
go
exec EmpleadosLugarDeTrabajoAgregar 1963,9,4
go
exec ArchiveroServicioEliminarXIdEmpleado 1963
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 371
go
