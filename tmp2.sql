exec ServicioSeUsanModulosPerinatalyMaterno 66091
go
exec ParametrosSeleccionarPorId 302
go
exec CitasSeleccionarPorId 66091
go
exec PacientesSeleccionarPorId 75743
go
exec AtencionesSeleccionarPorId 437209
go
exec SolicitudExamenBaciloscopiaSeleccionarPorId 437209
go
exec ParametrosSeleccionarPorId 273
go
exec ValidadRegistroCE 437209
go
exec sp_reset_connection
go
exec ServiciosSeleccionarPorId 37
go
exec MedicosSeleccionarXidentificador 2490
go
exec AtencionesDatosAdicionalesSeleccionarPorId 437209
go
exec sp_reset_connection
go
exec EstablecimientosNoMinsaSeleccionarPorId 0
go
exec sp_reset_connection
go
exec FuentesFinanciamientoSegunFiltro 'idFuenteFinanciamiento=3'
go
exec AtencionesDiagnosticosSeleccionarPorAtencion 437209,1
go
exec PacientesDatosAdicionalesSeleccionarPorId 75743
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec AtencionesSeleccionarPorId 437209
go
exec atencionesCESeleccionarPorId 437209
go
exec PacientesSeleccionarPorId 75743
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec TriajeListarVariableTodos
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec TriajeValorNormalesSegunParamtros 27547,1,'2023-03-02 00:00:00',0
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL
go
exec sp_reset_connection
go
exec atencionesCESeleccionarPorId 437209
go
exec FacturacionCuentasAtencionSeleccionarPorId 437209
go
exec sp_reset_connection
go
exec ValidarAltaAdministrativa 437209
go
exec sp_reset_connection
go
exec CantidadConcurrenciaPendientes 437209,4792
go
exec sp_reset_connection
go
exec FarmMovimientoVentasDetalleSeleccionarPorCuenta 437209
go
exec sp_reset_connection
go
exec sp_reset_connection
go
exec ServiciosSeleccionarXidentificador 37
go
exec RecetaCabeceraSeleccionarPorIdCuentaAtencion 437209
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL
go
exec sp_reset_connection
go
exec DevuelveEstadoReceta 1
go
exec sp_reset_connection
go
exec RecetasDevuelveDatosDelDetalle 17595,2,5
go
exec sp_reset_connection
go
exec DevuelveCodigoCie10 3183
go
exec sp_reset_connection
go
exec DevuelveCodigoCie10 3183
go
exec sp_reset_connection
go
exec DevuelveCodigoCie10 3183
go
exec sp_reset_connection
go
exec DevuelveCodigoCie10 3183
go
exec sp_reset_connection
go
exec DevuelveEstadoReceta 2
go
exec sp_reset_connection
go
exec RecetasDevuelveDatosDelDetalle 17596,5,5
go
exec sp_reset_connection
go
exec DevuelveCodigoCie10 3183
go
exec sp_reset_connection
go
exec DevuelveCodigoCie10 3183
go
exec sp_reset_connection
go
exec AtencionesEpisodiosDetalleSeleccionarXpaciente 75743
go
exec AtencionesDiagnosticosSeleccionarPorAtencion 437209,1
go
exec AtencionesEpisodiosDetalleSeleccionarXpaciente 75743
go
exec ServiciosAtenSimultaneaSeleccionarXidServicio 37
go
exec sp_reset_connection
go
exec ServiciosSeleccionarPorId 37
go
exec sp_reset_connection
go
exec ServiciosAtenSimultaneaFUAequivXups '300201'
go
exec sp_reset_connection
go
exec ValidarAltaAdministrativa 437209
go
exec sp_reset_connection
go
exec ServiciosAtenSimultaneaFuaXidatencion 0,437209
go
exec sp_reset_connection
go
exec BuscaAtencionesCptCEparaFormatoHIS 437209
go
exec ServiciosSeleccionarXidentificador 37
go
exec ParametrosSeleccionarPorId 362
go
exec ParametrosSeleccionarPorId 273
go
exec ValidadRegistroCE 437209
go
exec ListarOtrosProcedimientos 437209
go
exec ListarEspecialidadesSolicitud 437209
go
exec Listaespecialidades
go
declare @p1 int
set @p1=1
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 int,@P3 int,@P4 int,@P5 nvarchar(4000),@P6 nvarchar(4000)',N'insert into [websockets_statistics_entries] ([app_id], [peak_connection_count], [websocket_message_count], [api_message_count], [updated_at], [created_at]) values (@P1, @P2, @P3, @P4, @P5, @P6)',N'1155464',0,4,0,N'2023-04-17 16:14:49.285',N'2023-04-17 16:14:49.285'
select @p1
go
exec sp_unprepare 1
go
