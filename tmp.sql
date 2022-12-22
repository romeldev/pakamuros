exec ServiciosSeleccionarPorId 259
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionSeleccionarPorId 363410
go
exec ParametrosSeleccionarPorId 362
go
exec PerinatalAtencionProcedimientoOrdenServicioInmunizaciones 1,363410
go
exec RetornaFechaServidorSQL
go
exec AtencionesModificar '14:30','2022-11-10 00:00:00',1,61476,363410,1,NULL,NULL,NULL,NULL,NULL,NULL,1,12,10,NULL,1,'16:14','2022-11-10 00:00:00',NULL,48,170,2696,259,NULL,363410,2,738,3,1,0,40212,3
go
exec AuditoriaAgregarV 738,'M',363410,'Atenciones                                        ',103,'PRUEBA01                      ','                                                                                                    '
go
exec AtencionesDatosAdicionalesModificar 363410,'Montegrande',NULL,NULL,NULL,0,13279912,'071','7',NULL,1,NULL,2582,NULL,NULL,NULL,NULL,NULL,NULL,'168-00450',NULL,0
go
exec AtencionesDiagnosticosEliminarXIdAtencion 363410
go
declare @p4 int
set @p4=20899
exec AtencionesDiagnosticosAgregar 101,1,10716,@p4 output,363410,NULL,0,0,738,NULL
select @p4
go
exec AtencionesEpisodiosDetalleSeleccionarXpaciente 61476
go
exec AtencionesEpisodiosCabeceraSeleccionarPorId 61476
go
exec AtencionesEpisodiosCabeceraAgregar 61476,1,'2022-11-10 00:00:00','2022-11-10 00:00:00',1
go
exec AtencionesEpisodiosDetalleAgregar 61476,1,363410,1
go
exec AtencionesDiagnosticosSeleccionarPorAtencion 363410,1
go
exec RetornaFechaServidorSQL
go
exec ParametrosSeleccionarPorId 273
go
exec atencionesCESeleccionarPorId 363410
go
exec ParametrosSeleccionarPorId 273
go
exec atencionesCEModificar 363410,57501,NULL,'2022-11-10 14:30:00','PESANTES ARTEAGA MANUEL ALEXANDER','PROC. OTORRINO 1 HGJ',259,'sdfasdf','asdf','(R10.0-P -Abdomen agudo)
¨',NULL,NULL,NULL,'2022-12-20 16:14:00',738,'48','98/62','162.0','36.7','67','2022-11-10 15:26:00',4421,95,20,NULL,NULL,NULL,1,98,738
go
exec AuditoriaAgregarV 738,'M',363410,'AtencionesCE                                      ',103,'PRUEBA01                      ','IdAtencion: 363410(desde Atención)                                                                  '
go
exec PacientesDatosAdicionalesModificar 61476,NULL,'asdf','asdf','asdf',NULL,'asdf',738
go
exec PacientesMovimientosSeleccionarPorId 363410
go
exec PacientesMovimientosModificar 363410,67.0000,162.0000,1,586,1,99,37,6.1786,-2.0650,-0.3318,NULL,NULL,0
go
exec RetornaFechaServidorSQL
go
exec AtencionesModificarIndicadores 363410,'2022-12-20 16:17:48'
go
exec AuditoriaAgregarV 738,'M',363410,'RecetaCabecera                                    ',103,'PRUEBA01                      ','() Paciente :                                                                                       '
go
exec RecetaDetalleEliminar 0,738
go
exec RecetaDetalleEliminar 0,738
go
exec RecetaDetalleEliminar 0,738
go
exec RecetaDetalleEliminar 0,738
go
exec RecetaDetalleEliminar 0,738
go
exec RecetaDetalleEliminar 0,738
go
exec RecetaDetalleEliminar 0,738
go
exec RecetaDetalleEliminar 0,738
go
exec ParametrosSeleccionarPorId 245
go
exec FacturacionCuentasAtencionxIdCuentaAtencion 0,363410
go
exec FacturacionCuentasAtencionPtosEliminarXcuenta 363410
go
exec FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion 363410
go
exec FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion 363410
go
exec FacturacionCuentasAtencionPtosXIdCuenta 363410
go
exec FacturacionCuentasAtencionPtosActualizar 1,363410,5,3.6000,0.0000,0.0000
go
exec FacturacionCuentasAtencionPtosXIdCuenta 363410
go
exec FacturacionCuentasAtencionPtosActualizar 0,363410,5,12.0000,0.0000,0.0000
go
exec FacturacionCuentasAtencionPtosXIdCuenta 363410
go
exec FacturacionCuentasAtencionPtosActualizar 0,363410,5,16.8000,0.0000,0.0000
go
exec FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion 363410
go
exec FacturacionReembolsosXcuentaAtencion 363410
go
exec FacturacionCuentasAtencionActualizaImportes 363410,0.0000,16.8000,0.0000,16.8000
go
exec ParametrosSeleccionarPorId 273
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionSeleccionarPorId 363410
go
exec sp_reset_connection
go
exec AtencionesDiagnosticosSeleccionarXidAtencionFUA 363410
go
exec sp_reset_connection
go
exec RecetaDetalleSoloFarmaciaSeleccionarXidCuentaAtencion 363410,''
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarPorIdCuentaSIS 363410
go
exec sp_reset_connection
go
exec FacturacionServicioDespachosSubComponenteSeleccionarPorIdCuenta 363410
go
exec sp_reset_connection
go
exec ServiciosAtenSimultaneaMovXcuenta 363410
go
exec sp_reset_connection
go
exec RecetaDetalleSoloServiciosSeleccionarXidCuentaAtencionFUA 363410,''
go
exec sp_reset_connection
go
exec RecetaDetalleSoloServiciosSeleccionarSubComponenteXidCuentaAtencion 363410,''
go
exec atencionesCESeleccionarPorId 363410
go
exec SisFuaAtencionSeleccionarPorId 363410
go
exec atencionesSelecionarPorCuenta 363410
go
exec sp_reset_connection
go
exec EstablecimientosSeleccionarPorId 2582
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec m_eessXcodigoRenaes '0000007168'
go
exec sp_reset_connection
go
exec TiposDestinoAtencionDevuelveIdSis 10
go
exec ServiciosSeleccionarPorId 259
go
exec SisFuaAtencionModificar 363410,'160','22','00154165','04210','N',NULL,NULL,NULL,'4','2','160','2','27288409',NULL,'0',NULL,NULL,'0','1',2,'0','57501',1,NULL,0.0000,'03/11/2022','14:30','0000007168','168-00450','071',1,'1','1',NULL,'__/__/____',NULL,NULL,'46395847 ','PESANTES ARTEAGA MANUEL ALEXANDER','1',NULL,'7','13279912',NULL,'41978377  ','31/10/2022','0',NULL,'060801','2022','11',0.0000,'RAMIREZ','GUEVARA','JUANITO',NULL,'19740110',NULL,'1','27288409','05',0.0000,0.0000,0.0000,0.0000,'1',NULL,1071,'035',NULL,'1000','v.3',0,NULL,'31/10/2022',NULL,NULL,NULL,NULL,NULL,NULL,'80',NULL,'160600',NULL,NULL,'B',1,NULL,0
go
exec SisFuaAtencionDIAEliminarIdCuentaAtencion 363410,738
go
declare @p1 int
set @p1=7857
exec SisFuaAtencionDIAAgregar @p1 output,363410,1,'I','R100','P','41978377  ','31/10/2022','0',NULL,1071,'035','160','22','00154165','1000','v.3',0,0
select @p1
go
exec SisFuaAtencionINSEliminarIdCuentaAtencion 363410,738
go
exec SisFuaAtencionMEDEliminarIdCuentaAtencion 363410,738
go
exec SisFuaAtencionSMIEliminarIdCuentaAtencion 363410,738
go
declare @p1 int
set @p1=14866
exec SisFuaAtencionSMIAgregar @p1 output,363410,'003','67','41978377  ','31/10/2022','0',NULL,1071,'035','160','22','00154165','1000','v.3',0,0
select @p1
go
declare @p1 int
set @p1=14867
exec SisFuaAtencionSMIAgregar @p1 output,363410,'004','162.0','41978377  ','31/10/2022','0',NULL,1071,'035','160','22','00154165','1000','v.3',0,0
select @p1
go
declare @p1 int
set @p1=14868
exec SisFuaAtencionSMIAgregar @p1 output,363410,'901','98','41978377  ','31/10/2022','0',NULL,1071,'035','160','22','00154165','1000','v.3',0,0
select @p1
go
declare @p1 int
set @p1=14869
exec SisFuaAtencionSMIAgregar @p1 output,363410,'301','62','41978377  ','31/10/2022','0',NULL,1071,'035','160','22','00154165','1000','v.3',0,0
select @p1
go
exec SisFuaAtencionPROEliminarIdCuentaAtencion 363410,738
go
exec ServiciosAtenSimultaneaFuaXcorrelativo 0
go
exec ServiciosAtenSimultaneaFuaElimXatencion 0,363410
go
exec ServiciosAtenSimultaneaMovXcorrelativo 0,0
go
exec ServiciosAtenSimultaneaFuaAgregar 0,363410,10716,3,1,NULL,''
go
exec sp_reset_connection
go
exec ListarOtrosProcedimientos 363410
go
exec ServiciosSeleccionarPorId 259
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionSeleccionarPorId 363410
go
exec ParametrosSeleccionarPorId 362
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionSeleccionarPorId 363410
go
exec ParametrosSeleccionarPorId 205
go
exec ParametrosSeleccionarPorId 242
go
exec ParametrosSeleccionarPorId 280
go
exec ParametrosSeleccionarPorId 303
go
exec ParametrosSeleccionarPorId 304
go
exec ParametrosSeleccionarPorId 305
go
exec ParametrosSeleccionarPorId 306
go
exec ParametrosSeleccionarPorId 310
go
exec ParametrosSeleccionarPorId 320
go
exec ParametrosSeleccionarPorId 327
go
exec ParametrosSeleccionarPorId 328
go
exec ParametrosSeleccionarPorId 338
go
exec ParametrosSeleccionarPorId 273
go
exec ParametrosSeleccionarPorId 325
go
exec ParametrosSeleccionarPorId 359
go
exec ParametrosSeleccionarPorId 302
go
exec ParametrosSeleccionarPorId 325
go
exec a_categoriaeessSeleccionarPorId '05'
go
exec ParametrosSeleccionarPorId 325
go
exec a_destinoAseguradoSeleccionarTodos
go
exec ParametrosSeleccionarPorId 325
go
exec a_modalidadAtencionSeleccionarTodos
go
exec ParametrosSeleccionarPorId 325
go
exec a_tipoDocumentoSeleccionarTodos
go
exec EtniaHISseleccionarTodos
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaUPServiciosSeleccionarTodos
go
exec ParametrosSeleccionarPorId 325
go
exec m_IIEE_NivelSeleccionarTodo
go
exec ParametrosSeleccionarPorId 325
go
exec m_IIEE_TurnoSeleccionarTodo
go
exec SisFuaAtencionSeleccionarPorId 363410
go
exec atencionesSelecionarPorCuenta 363410
go
exec ServicioUsaGalenHos 259
go
exec sp_reset_connection
go
exec TiposDocIdentidadDevuelveIdSis 1
go
exec ServiciosSeleccionarPorId 259
go
exec sp_reset_connection
go
exec EstablecimientosSeleccionarPorId 2582
go
exec sp_reset_connection
go
exec TiposDestinoAtencionDevuelveIdSis 10
go
exec AtencionesDatosAdicionalesSeleccionarPorId 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec SisServiciosSeleccionarPorFiltro ''
go
exec sp_reset_connection
go
exec MedicosSeleccionarXIdMedicoFUA 2696
go
exec SisFuaAtencionSeleccionarPorId 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec m_eessSeleccionarPorId '0000007168'
go
exec sp_reset_connection
go
exec EstablecimientosXcodigo '07168'
go
exec EstablecimientosSeleccionarPorId 2582
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec m_eessSeleccionarPorId ''
go
exec sp_reset_connection
go
exec AtencionesDiagnosticosSeleccionarXidAtencionFUA 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionDIAxIdCuentaAtencion 363410
go
exec sp_reset_connection
go
exec DiagnosticosSeleccionarXcodigoCIEsinPtoDevuelveDescripcion 'R100'
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionINS_MED_limpiaCantidadEntregada 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionINSxIdCuentaAtencion 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionMEDxIdCuentaAtencion 363410
go
exec sp_reset_connection
go
exec farmMovimientoVentasDetalleSeleccionarXidCuentaSIS 363410
go
exec sp_reset_connection
go
exec FarmMovimientoNotaIngresoSeleccionarPorCuentaSIS 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionPRO_limpiaCantidadEjecutada 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionPROxIdCuentaAtencion 363410
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarPorCuentaSIS 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionMEDxIdCuentaAtencion 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionINSxIdCuentaAtencion 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionPROSubComponentexIdCuentaAtencion 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionPROxIdCuentaAtencion 363410
go
exec sp_reset_connection
go
exec farmMovimientoVentasDetalleSeleccionarXidCuenta 363410
go
exec sp_reset_connection
go
exec RecetaDetalleSeleccionarXidCuentaIdItemDocumento 363410,687,'111-0006841'
go
exec sp_reset_connection
go
exec RecetaDetalleSeleccionarXidCuentaIdItemDocumento 363410,4644,'111-0006841'
go
exec sp_reset_connection
go
exec RecetaDetalleSeleccionarXidCuentaIdItemDocumento 363410,6888,'111-0006841'
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarXidCuentaSIS 363410
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarXidCuentaSubComponente 363410
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionSMIxIdCuentaAtencion 363410
go
exec AtencionesNacimientosXidAtencion 363410
go
exec Rc13SeleccionarPorFiltro ' and rc13_idServicio=''071'''
go
exec Rc04SeleccionarPorFiltro ' and rc04_idServicio=''071'''
go
exec Rc16SeleccionarPorFiltro ' where rc16_idServicio=''071'' and rc16_nivel=''2'''
go
exec Rc03SeleccionarPorFiltro ' AND rc03_IdServicio = ''071'''
go
exec Rc01SeleccionarPorFiltro ' and rc01_idServicio=''071'' and (''00481024''>=rc01_edadMin  and ''00481024''<= rc01_edadMax)'
go
exec Rc05SeleccionarPorFiltro ' and rc05_idServicio=''071'''
go
exec ParametrosObtenerCodigoDePermisoSIS
go
exec ValidaRolSeguro 738,125
go
exec ParametrosSeleccionarPorId 325
go
exec SisServiciosSeleccionarPorFiltro ' ser_Hosp=''N''  and (rc01_idSexo=''2'' or rc01_idSexo=''1'') and (''00481024''>=rc01_edadMin  and ''00481024''<= rc01_edadMax)'
go
exec ParametrosObtenerCodigoDePermisoSIS
go
exec ValidaRolSeguro 738,125
go
exec ParametrosObtenerCodigoDePermisoSIS
go
exec ValidaRolSeguro 738,125
go
exec sp_reset_connection
go
exec sp_reset_connection
go
