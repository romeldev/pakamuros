exec RetornaFechaServidorSQL
go
exec sp_reset_connection
go
declare @p1 int
set @p1=237029
exec FactOrdenServicioAgregar @p1 output,1,44318,543340,160,2,3,'2023-08-17 08:11:00',4792,'2023-08-17 08:11:00',4792,1,'2023-08-17 08:09:00',4792
select @p1
go
exec AuditoriaAgregarV 4792,'A',237029,'FactOrdenServicio                                 ',0,'                              ','40355 OLIVERA CARRANZA KELVIN                                                                       '
go
exec TiposFinanciamientoSeleccionarPorId 2
go
exec DevuelveIdDIagnostico 'K35.9  '
go
exec FacturacionServicioDespachoAgregar 237029,1770,1,460.9200,460.9200,'',0,0,4792,NULL,3942
go
exec TiposFinanciamientoSeleccionarPorId 2
go
exec sp_reset_connection
go
exec FactCatalogoServiciosXidTipoFinanciamiento 1770,2
go
exec TiposFinanciamientoSeleccionarPorId 2
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL
go
exec FacturacionServicioFinanciamientosAgregar 237029,1770,2,3,1,460.9200,460.9200,'2023-08-17 08:11:00',4792,4792
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 245
go
exec sp_reset_connection
go
exec FacturacionCuentasAtencionxIdCuentaAtencion 0,543340
go
exec FacturacionCuentasAtencionPtosEliminarXcuenta 543340
go
exec FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion 543340
go
exec FacturacionCuentasAtencionPtosXIdCuenta 543340
go
exec FacturacionCuentasAtencionPtosActualizar 1,543340,6,10.1000,0.0000,0.0000
go
exec FacturacionCuentasAtencionPtosXIdCuenta 543340
go
exec FacturacionCuentasAtencionPtosActualizar 1,543340,1,460.9200,0.0000,0.0000
go
exec sp_reset_connection
go
exec FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion 543340
go
exec FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion 543340
go
exec FacturacionReembolsosXcuentaAtencion 543340
go
exec FacturacionCuentasAtencionActualizaImportes 543340,0.0000,471.0200,0.0000,471.0200
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionPRO_limpiaCantidadEjecutada 543340
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionPROxIdCuentaAtencion 543340
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarPorCuentaSIS 543340
go
exec sp_reset_connection
go
exec TiposFinanciamientoSeleccionarPorId 2
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL
go
exec BuscaAtencionesCptCEparaFormatoHIS 543340
go
exec ServiciosSeleccionarPorId 160
go
exec ParametrosSeleccionarPorId 362
go
exec ListarOtrosProcedimientos 543340
go
exec ListarEspecialidadesSolicitud 543340
go
exec Listaespecialidades
go
