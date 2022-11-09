exec TiposServicioSeleccionarDeEmergencia 
go
exec TiposOrigenAtencionSeleccionarViasDeConsultoriosEmergencia 
go
exec EmergenciaCausaExternaMorbilidadSeleccionarTodos 
go
exec RolesPermisosXidEmpleado 738
go
exec TiposFinanciamientoSegunFiltro 'esFuenteFinanciamiento=1'
go
exec AtencionesSeleccionarPorIdAtencionEnAtencionesAtencionesdatosadicionalesPacientes 362272
go
exec MedicosSeleccionarPorId 45
go
exec EmpleadosSeleccionarPorId 1836
go
exec MedicosEspecialidadSeleccionarPorMedico 45
go
exec ServiciosSeleccionarPorId 70
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 302
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL 
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec TipoFormatoSIS 
go
exec CamasSeleccionarPorId 202
go
exec sp_reset_connection
go
exec ServiciosSeleccionarPorId 70
go
exec MedicosSeleccionarXidentificador 45
go
exec sp_reset_connection
go
exec EstablecimientosNoMinsaSeleccionarPorId 0
go
exec MedicosSeleccionarPorId 0
go
exec MedicosEspecialidadSeleccionarPorMedico 0
go
exec sp_reset_connection
go
exec CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado 0
go
exec sp_reset_connection
go
exec CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado 0
go
exec sp_reset_connection
go
exec CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado 0
go
exec sp_reset_connection
go
exec TiposNumeracionHistoriaSeleccionarTodos 
go
exec sp_reset_connection
go
exec HistoriasClinicasSeleccionarPorId 74178
go
exec sp_reset_connection
go
exec EmpleadosSeleccionarPorId 0
go
exec sp_reset_connection
go
exec PacientesDatosAdicionalesSeleccionarPorId 79155
go
exec DevuelveEstadoActualDeEstadoCuenta 'idEstado=1'
go
exec FactOrdenServicioPagosPorIdAtencion 362272
go
exec sp_reset_connection
go
exec SelecionarNroExpediente 362272
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 392
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 393
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 394
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 393
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 394
go
exec AtencionesDiagnosticosSeleccionarPorAtencion 362272,2
go
exec AtencionesDiagnosticosSeleccionarPorAtencion 362272,5
go
exec EstanciaHospitalariaSeleccionarPorAtencion 362272,1
go
exec sp_reset_connection
go
exec CantidadConcurrenciaPendientes 362272,738
go
exec sp_reset_connection
go
exec CamasSeleccionarPorId 0
go
exec ServiciosSeleccionarPorId 70
go
exec AtencionesNacimientosSeleccionarPorAtencion 362272
go
declare @p2 int
set @p2=23
exec AtencionesEmergenciaSeleccionarIdPorIdAtencion 362272,@p2 output
select @p2
go
exec AtencionesEmergenciaSeleccionarPorId 23
go
exec sp_reset_connection
go
exec FarmMovimientoVentasDetalleSeleccionarPorCuenta 362272
go
exec FactOrdenServicioFiltraPorIdCuenta 362272
go
exec SunasaPacientesHistoricosSeleccionarPorIdPaciente 79155
go
exec AtencionesXidPaciente 79155
go
exec FacturacionCuentasAtencionSeleccionarPorIdPaciente 79155
go
exec HistoriasClinicasXIdPaciente 79155
go
exec AtencionesNacimientosSeleccionarPorFiltro 'idPacienteNacido=79155'
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec AtencionesSeleccionarPorId 362272
go
exec atencionesCESeleccionarPorId 362272
go
exec PacientesSeleccionarPorId 79155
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
exec TriajeValorNormalesSegunParamtros 9946,1,'2022-11-07 00:00:00',0
go
exec atencionesCESeleccionarPorId 362272
go
exec sp_reset_connection
go
exec AtencionesEpisodiosDetalleSeleccionarXpaciente 79155
go
exec ParametrosSeleccionarPorId 325
go
exec SisServiciosSeleccionarPorFiltro ' ser_Hosp=''N''  and (rc01_idSexo=''2'' or rc01_idSexo=''1'') and (''00270326''>=rc01_edadMin  and ''00270326''<= rc01_edadMax)'
go
exec ParametrosSeleccionarPorId 325
go
exec BuscaAtencionesCptCEparaFormatoHIS 362272
go
exec RecetasCPTconSinDespachoXcuenta 362272
go
exec ProcedimientosXpaciente 79155
go
exec RecetasFarmaciaConSinDespachoXcuenta 362272
go
exec FarmVentasXpaciente 79155
go
exec farmMovimientoProgramasXpaciente 79155
go
exec his_historicoAtencionesSeleccionarPorId 79155

exec TipoFormatoSIS 
go
