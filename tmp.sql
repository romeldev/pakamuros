exec ServiciosSeleccionarPorId 252
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionSeleccionarPorId 458497
go
exec ParametrosSeleccionarPorId 362
go
exec PerinatalAtencionProcedimientoOrdenServicioInmunizaciones 1,458497
go
exec RetornaFechaServidorSQL 
go
exec AtencionesModificar '18:00','2023-04-14 00:00:00',1,24157,458497,3,NULL,NULL,NULL,NULL,NULL,NULL,1,12,10,NULL,3,'16:29','2023-04-14 00:00:00',NULL,34,164,159,252,NULL,458497,2,4792,3,1,0,39517,3
go
exec AuditoriaAgregarV 4792,'M',458497,'Atenciones                                        ',103,'PRUEBA01                      ','                                                                                                    '
go
exec AtencionesDatosAdicionalesModificar 458497,'CASERIO LA LAGUNA',NULL,NULL,NULL,0,16783900,'071','7',NULL,1,NULL,8449,NULL,NULL,NULL,NULL,NULL,NULL,'000000980',NULL,0
go
exec AtencionesDiagnosticosEliminarXIdAtencion 458497
go
declare @p4 int
set @p4=126032
exec AtencionesDiagnosticosAgregar 101,1,3920,@p4 output,458497,NULL,0,0,4792,NULL
select @p4
go
exec AtencionesEpisodiosDetalleSeleccionarXpaciente 24157
go
exec AtencionesEpisodiosCabeceraSeleccionarPorId 24157
go
exec AtencionesEpisodiosCabeceraModificar 24157,7,'2023-04-14 00:00:00','2023-04-14 00:00:00',1
go
exec AtencionesDiagnosticosSeleccionarPorAtencion 458497,1
go
exec RetornaFechaServidorSQL 
go
exec ParametrosSeleccionarPorId 273
go
exec atencionesCESeleccionarPorId 458497
go
exec ParametrosSeleccionarPorId 273
go
exec atencionesCEModificar 458497,23183,NULL,'2023-04-14 18:00:00','Lopez CORREA MARIO STIVEN','TERAPIA FISICA 3',252,'motivo..','clinico...','(K29.0-P -Gastritis aguda hemorragica) 
¨',NULL,NULL,NULL,'2023-04-14 16:29:00',4792,'34',NULL,NULL,NULL,NULL,'2023-03-14 07:46:00',4203,NULL,NULL,NULL,NULL,NULL,NULL,98,4792
go
exec AuditoriaAgregarV 4792,'M',458497,'AtencionesCE                                      ',103,'PRUEBA01                      ','IdAtencion: 458497(desde Atención)                                                                  '
go
exec PacientesDatosAdicionalesModificar 24157,'romel otros....','romel aler....','romel obst....','romel quir...','romel familiares...','romel pato...',4792
go
exec RetornaFechaServidorSQL 
go
exec AuditoriaAgregarV 4792,'M',458497,'RecetaCabecera                                    ',103,'PRUEBA01                      ','() Paciente : CUBAS ALEJANDRIA JOSE                                                                 '
go
exec RecetaDetalleEliminar 0,4792
go
exec RecetaDetalleEliminar 0,4792
go
exec RecetaDetalleEliminar 0,4792
go
exec RecetaDetalleEliminar 0,4792
go
exec RecetaDetalleEliminar 0,4792
go
exec RecetaDetalleEliminar 0,4792
go
exec RecetaDetalleEliminar 0,4792
go
exec RecetaDetalleEliminar 0,4792
go
exec ParametrosSeleccionarPorId 245
go
exec FacturacionCuentasAtencionxIdCuentaAtencion 0,458497
go
exec FacturacionCuentasAtencionPtosEliminarXcuenta 458497
go
exec FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion 458497
go
exec FacturacionCuentasAtencionPtosXIdCuenta 458497
go
exec FacturacionCuentasAtencionPtosActualizar 1,458497,6,8.3900,0.0000,0.0000
go
exec FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion 458497
go
exec FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion 458497
go
exec FacturacionReembolsosXcuentaAtencion 458497
go
exec FacturacionCuentasAtencionActualizaImportes 458497,0.0000,8.3900,0.0000,8.3900
go
exec ParametrosSeleccionarPorId 273
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionSeleccionarPorId 458497
go
exec ServiciosAtenSimultaneaFuaXcorrelativo 0
go
exec ServiciosAtenSimultaneaFuaElimXatencion 0,458497
go
exec ServiciosAtenSimultaneaMovXcorrelativo 0,0
go
exec ServiciosAtenSimultaneaFuaAgregar 0,458497,3920,3,1,NULL,''
go
exec ListarOtrosProcedimientos 458497
go
exec AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicio ' WHERE dbo.Atenciones.IdCuentaAtencion=458497      and dbo.Atenciones.IdServicioIngreso=252      and dbo.Atenciones.idTipoServicio=1  and dbo.Atenciones.esPacienteExterno<>1 order by Atenciones.FechaIngreso asc, Atenciones.HoraIngreso asc, Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre'
go
exec ServiciosSeleccionarXidentificador 252
go
exec atencionesCExServicio 252,'2023-04-14 00:00:00'
go
exec AtencionesParaAtencionPagantesDelMedico '2023-04-14 00:00:00',252
go
