Se modifica una consumo de servicio (SIS)

exec AtencionesEstanciaHospitalariaPorIdCuenta 543254
go
exec atencionesSelecionarPorCuenta 543254
go
exec FactOrdenServicioModificar 237031,1,3818,543254,160,2,3,'2023-08-17 08:41:00',4792,'2023-08-17 08:41:00',4792,1,'2023-08-17 08:41:00',4792
go
exec AuditoriaAgregarV 4792,'M',237031,'FactOrdenServicio                                 ',601,'PRUEBA01                      ','3762 VILCHEZ PEREZ MARIA                                                                            '
go
exec FactOrdenServicioPagosSeleccionarPorIdOrden 237031
go
exec FacturacionServicioFinanciamientosEliminar 237031,0
go
exec FacturacionServicioDespachoEliminar 237031,0
go
exec FacturacionServicioDespachoAgregar 237031,1259,1,43.3600,43.3600,'',0,0,4792,NULL,NULL
go
exec sp_reset_connection
go
exec FactCatalogoServiciosXidTipoFinanciamiento 1259,2
go
exec TiposFinanciamientoSeleccionarPorId 2
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL
go
exec FacturacionServicioFinanciamientosAgregar 237031,1259,2,3,1,43.3600,43.3600,'2023-08-18 09:15:00',4792,4792
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 245
go
exec sp_reset_connection
go
exec FacturacionCuentasAtencionxIdCuentaAtencion 0,543254
go
exec FacturacionCuentasAtencionPtosEliminarXcuenta 543254
go
exec FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion 543254
go
exec FacturacionCuentasAtencionPtosXIdCuenta 543254
go
exec FacturacionCuentasAtencionPtosActualizar 1,543254,6,10.1000,0.0000,0.0000
go
exec FacturacionCuentasAtencionPtosXIdCuenta 543254
go
exec FacturacionCuentasAtencionPtosActualizar 1,543254,1,387.5100,0.0000,0.0000
go
exec FacturacionCuentasAtencionPtosXIdCuenta 543254
go
exec FacturacionCuentasAtencionPtosActualizar 0,543254,1,430.8700,0.0000,0.0000
go
exec sp_reset_connection
go
exec FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion 543254
go
exec FacturacionCuentasAtencionPtosXIdCuenta 543254
go
exec FacturacionCuentasAtencionPtosActualizar 1,543254,5,0.5400,0.0000,0.0000
go
exec FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion 543254
go
exec FacturacionReembolsosXcuentaAtencion 543254
go
exec FacturacionCuentasAtencionActualizaImportes 543254,0.0000,441.5100,0.0000,441.5100
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionPRO_limpiaCantidadEjecutada 543254
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionPROxIdCuentaAtencion 543254
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarPorCuentaSIS 543254
go
exec sp_reset_connection
go
exec TiposFinanciamientoSeleccionarPorId 2
go
exec sp_reset_connection
go
exec FactOrdenServicioPorFechas '2022-08-18 00:00:01','2023-08-18 23:59:59',1,0
go
