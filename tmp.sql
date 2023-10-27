exec sp_reset_connection
go
exec RetornaFechaServidorSQL 
go
exec sp_reset_connection
go
exec ServiciosSeleccionarPorId 321
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionSeleccionarPorId 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 362
go
exec sp_reset_connection
go
exec PerinatalAtencionProcedimientoOrdenServicioInmunizaciones 1,583034
go
exec sp_reset_connection
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL 
go
exec AtencionesModificar '08:00','2023-10-02 00:00:00',1,102984,583034,3,NULL,NULL,NULL,NULL,NULL,NULL,1,10,60,NULL,3,'15:50','2023-10-02 00:00:00',NULL,24,207,3,321,NULL,583034,2,738,3,1,0,NULL,2
go
exec AuditoriaAgregarV 738,'M',583034,'Atenciones                                        ',103,'HGJ0500                       ','                                                                                                    '
go
exec AtencionesDatosAdicionalesModificar 583034,'VILLANUEVA PINILLOS-CENT. JAEN',NULL,NULL,NULL,0,4008213,'056','7',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0
go
exec AtencionesDiagnosticosEliminarXIdAtencion 583034
go
declare @p4 int
set @p4=340686
exec AtencionesDiagnosticosAgregar 102,1,16061,@p4 output,583034,NULL,0,0,738,NULL
select @p4
go
exec AtencionesEpisodiosDetalleSeleccionarXpaciente 102984
go
exec AtencionesEpisodiosCabeceraSeleccionarPorId 102984
go
exec AtencionesEpisodiosCabeceraModificar 102984,6,'2023-10-02 00:00:00','2023-10-02 00:00:00',1
go
exec sp_reset_connection
go
exec AtencionesDiagnosticosSeleccionarPorAtencion 583034,1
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
exec atencionesCESeleccionarPorId 583034
go
exec sp_reset_connection
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec atencionesCEModificar 583034,98939,NULL,'2023-10-02 08:00:00','DELGADO ALARCON ROGER DAVID','CE ATENCION INTEGRAL GEST',321,'|avcude con resultados de analisis gestante de 18 sem perciv movim fetales niega perdidas vaginales hiso tratam para vaginitis refiere escaso flujo.','areg ren reh exam abdomen blando deprecib  au 16 cm lacf 136 lpm fet9o0 indiferente','(Z32.1-D -Embarazo confirmado) 
¨',NULL,NULL,NULL,'2023-10-24 15:50:00',738,'24','88/47','144.0','36.3','50','2023-10-02 08:10:00',4309,88,18,NULL,NULL,NULL,1,97,738
go
exec AuditoriaAgregarV 738,'M',583034,'AtencionesCE                                      ',103,'HGJ0500                       ','IdAtencion: 583034(desde Atención)                                                                  '
go
exec sp_reset_connection
go
exec PacientesDatosAdicionalesModificar 102984,NULL,'NIEGA','G1PO   URN: DUDAS  EG: 15 SEM 0 DIAS PORE CO I T','NIEGA',NULL,'NIEGA',738
go
exec sp_reset_connection
go
exec PacientesMovimientosSeleccionarPorId 583034
go
exec PacientesMovimientosModificar 583034,50.0000,144.0000,2,289,NULL,99,15,4.0088,-2.9672,-1.0270,NULL,NULL,0
go
exec sp_reset_connection
go
declare @p2 int
set @p2=1180
exec ProCabeceraAgregar 1,@p2 output,102984,738
select @p2
go
exec ProCabeceraDatoAgregar 1,1180,9,'1',738
go
exec ProCabeceraDatoAgregar 1,1180,10,'02/10/2023',738
go
exec ProCabeceraDatoAgregar 1,1180,11,'33',738
go
exec ProCabeceraDatoAgregar 1,1180,12,'3',738
go
exec ProCabeceraDatoAgregar 1,1180,1,'10/02/2023',738
go
exec ProCabeceraDatoAgregar 1,1180,2,'17/11/2023',738
go
exec ProCabeceraDatoAgregar 1,1180,7,'0',738
go
exec ProCabeceraDatoAgregar 1,1180,8,'0',738
go
exec ProCabeceraDatoAgregar 1,1180,13,'___.__',738
go
exec ProCabeceraDatoAgregar 1,1180,3,'1',738
go
exec ProCabeceraDatoAgregar 1,1180,4,'1',738
go
exec ProCabeceraDatoAgregar 1,1180,5,NULL,738
go
exec ProCabeceraDatoAgregar 1,1180,6,NULL,738
go
exec ProControlesAgregar 1,1180,1,583034,'02/10/2023',0,NULL,738
go
exec ProControlesSeleccionarPorId 1,1180,2
go
exec ProControlesSeleccionarPorId 1,1180,3
go
exec ProControlesSeleccionarPorId 1,1180,4
go
exec ProControlesSeleccionarPorId 1,1180,5
go
exec ProControlesSeleccionarPorId 1,1180,6
go
exec ProControlesSeleccionarPorId 1,1180,7
go
exec ProControlesSeleccionarPorId 1,1180,8
go
exec ProControlesSeleccionarPorId 1,1180,9
go
exec ProControlesSeleccionarPorId 1,1180,10
go
exec ProControlesSeleccionarPorId 1,1180,11
go
exec ProControlesSeleccionarPorId 1,1180,12
go
exec ProControlDatoAgregar 1,1180,1,1,'50',738
go
exec ProControlDatoAgregar 1,1180,1,2,'88/47',738
go
exec ProControlDatoAgregar 1,1180,1,3,'144',738
go
exec ProControlDatoAgregar 1,1180,1,4,'35',738
go
exec ProControlDatoAgregar 1,1180,1,5,'35',738
go
exec ProControlDatoAgregar 1,1180,1,6,'6',738
go
exec ProDiagnosticosAgregar 1,1180,1,16061,1,'   ',102,738
go
exec AtencionesDiagnosticosSeleccionarPorIdAtencionIdDx 583034,16061
go
exec sp_reset_connection
go
exec AuditoriaAgregarV 738,'M',583034,'RecetaCabecera                                    ',103,'HGJ0500                       ','() Paciente :                                                                                       '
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
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 245
go
exec sp_reset_connection
go
exec FacturacionCuentasAtencionxIdCuentaAtencion 0,583034
go
exec FacturacionCuentasAtencionPtosEliminarXcuenta 583034
go
exec sp_reset_connection
go
exec FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion 583034
go
exec FacturacionCuentasAtencionPtosXIdCuenta 583034
go
exec FacturacionCuentasAtencionPtosActualizar 1,583034,6,10.1000,0.0000,0.0000
go
exec FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion 583034
go
exec FacturacionCuentasAtencionPtosXIdCuenta 583034
go
exec FacturacionCuentasAtencionPtosActualizar 1,583034,5,2.4000,0.0000,0.0000
go
exec FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion 583034
go
exec FacturacionReembolsosXcuentaAtencion 583034
go
exec FacturacionCuentasAtencionActualizaImportes 583034,0.0000,12.5000,0.0000,12.5000
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionSeleccionarPorId 583034
go
exec sp_reset_connection
go
exec AtencionesDiagnosticosSeleccionarXidAtencionFUA 583034
go
exec sp_reset_connection
go
exec RecetaDetalleSoloFarmaciaSeleccionarXidCuentaAtencion 583034,''
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarPorIdCuentaSIS 583034
go
exec sp_reset_connection
go
exec FacturacionServicioDespachosSubComponenteSeleccionarPorIdCuenta 583034
go
exec sp_reset_connection
go
exec ServiciosAtenSimultaneaMovXcuenta 583034
go
exec sp_reset_connection
go
exec RecetaDetalleSoloServiciosSeleccionarXidCuentaAtencionFUA 583034,''
go
exec sp_reset_connection
go
exec RecetaDetalleSoloServiciosSeleccionarSubComponenteXidCuentaAtencion 583034,''
go
exec atencionesCESeleccionarPorId 583034
go
exec SisFuaAtencionSeleccionarPorId 583034
go
exec sp_reset_connection
go
exec atencionesSelecionarPorCuenta 583034
go
exec sp_reset_connection
go
exec TiposDestinoAtencionDevuelveIdSis 60
go
exec ServiciosSeleccionarPorId 321
go
exec SisFuaAtencionModificar 583034,'160','23','00145508','04210','N',NULL,NULL,NULL,'4','2','160','2','74899193',NULL,'0',NULL,NULL,'0','0',1,'1','98939',1,NULL,0.0000,'02/10/2023','08:00',NULL,NULL,'056',1,'1','2',NULL,'__/__/____',NULL,NULL,'16426636 ','DELGADO ALARCON ROGER DAVID ','1',NULL,'7','4008213',NULL,'16426636  ','02/10/2023','0','01/03/2024','060801','2023','10',0.0000,'CRUZ','CHUPILLON','ABIGAIL','JACKELINE','19990920',NULL,'1','74899193','05',0.0000,0.0000,0.0000,0.0000,'1',NULL,434,'018',NULL,'1000','v.3',0,NULL,'02/10/2023',NULL,NULL,NULL,NULL,NULL,NULL,'80',NULL,'221601',NULL,NULL,'B',1,NULL,0
go
exec SisFuaAtencionDIAEliminarIdCuentaAtencion 583034,738
go
declare @p1 int
set @p1=219683
exec SisFuaAtencionDIAAgregar @p1 output,583034,1,'I','Z321','D','16426636  ','02/10/2023','0',NULL,434,'018','160','23','00145508','1000','v.3',0,0
select @p1
go
exec SisFuaAtencionINSEliminarIdCuentaAtencion 583034,738
go
exec SisFuaAtencionMEDEliminarIdCuentaAtencion 583034,738
go
exec sp_reset_connection
go
exec ServiciosAtenSimultaneaFuaXcorrelativo 0
go
exec sp_reset_connection
go
exec ServiciosAtenSimultaneaFuaElimXatencion 0,583034
go
exec sp_reset_connection
go
exec ServiciosAtenSimultaneaMovXcorrelativo 0,0
go
exec ServiciosAtenSimultaneaFuaAgregar 0,583034,16061,3,1,NULL,''
go
exec ServiciosAtenSimultaneaFuaAgregar 0,583034,815,2,1,NULL,''
go
exec sp_reset_connection
go
exec RetornaFechaServidorSQL 
go
exec sp_reset_connection
go
exec ListarOtrosProcedimientos 583034
go
exec sp_reset_connection
go
exec ServiciosSeleccionarPorId 321
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionSeleccionarPorId 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 362
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionSeleccionarPorId 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 205
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 242
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 280
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 303
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 304
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 305
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 306
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 310
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 320
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 327
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 328
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 338
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 359
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 302
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec a_categoriaeessSeleccionarPorId '05'
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec a_destinoAseguradoSeleccionarTodos 
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec a_modalidadAtencionSeleccionarTodos 
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec a_tipoDocumentoSeleccionarTodos 
go
exec sp_reset_connection
go
exec EtniaHISseleccionarTodos 
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaUPServiciosSeleccionarTodos 
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec m_IIEE_NivelSeleccionarTodo 
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec m_IIEE_TurnoSeleccionarTodo 
go
exec sp_reset_connection
go
exec SisFuaAtencionSeleccionarPorId 583034
go
exec sp_reset_connection
go
exec atencionesSelecionarPorCuenta 583034
go
exec sp_reset_connection
go
exec ServicioUsaGalenHos 321
go
exec sp_reset_connection
go
exec TiposDocIdentidadDevuelveIdSis 1
go
exec ServiciosSeleccionarPorId 321
go
exec sp_reset_connection
go
exec TiposDestinoAtencionDevuelveIdSis 60
go
exec AtencionesDatosAdicionalesSeleccionarPorId 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec SisServiciosSeleccionarPorFiltro ''
go
exec sp_reset_connection
go
exec MedicosSeleccionarXIdMedicoFUA 3
go
exec SisFuaAtencionSeleccionarPorId 583034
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
exec ParametrosSeleccionarPorId 325
go
exec sp_reset_connection
go
exec m_eessSeleccionarPorId ''
go
exec sp_reset_connection
go
exec AtencionesDiagnosticosSeleccionarXidAtencionFUA 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionDIAxIdCuentaAtencion 583034
go
exec sp_reset_connection
go
exec DiagnosticosSeleccionarXcodigoCIEsinPtoDevuelveDescripcion 'Z321'
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionINS_MED_limpiaCantidadEntregada 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec SisFuaAtencionINSxIdCuentaAtencion 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionMEDxIdCuentaAtencion 583034
go
exec sp_reset_connection
go
exec farmMovimientoVentasDetalleSeleccionarXidCuentaSIS 583034
go
exec sp_reset_connection
go
exec FarmMovimientoNotaIngresoSeleccionarPorCuentaSIS 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionPRO_limpiaCantidadEjecutada 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionPROxIdCuentaAtencion 583034
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarPorCuentaSIS 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionMEDxIdCuentaAtencion 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionINSxIdCuentaAtencion 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionPROSubComponentexIdCuentaAtencion 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionPROxIdCuentaAtencion 583034
go
exec sp_reset_connection
go
exec farmMovimientoVentasDetalleSeleccionarXidCuenta 583034
go
exec sp_reset_connection
go
exec RecetaDetalleSeleccionarXidCuentaIdItemDocumento 583034,815,'111-0211605'
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarXidCuentaSIS 583034
go
exec sp_reset_connection
go
exec FacturacionServicioDespachoSeleccionarXidCuentaSubComponente 583034
go
exec sp_reset_connection
go
exec ParametrosSeleccionarPorId 273
go
exec sp_reset_connection
go
exec SisFuaAtencionSMIxIdCuentaAtencion 583034
go
exec AtencionesNacimientosXidAtencion 583034
go
exec sp_reset_connection
go
exec Rc13SeleccionarPorFiltro ' and rc13_idServicio=''056'''
go
exec Rc04SeleccionarPorFiltro ' and rc04_idServicio=''056'''
go
exec Rc16SeleccionarPorFiltro ' where rc16_idServicio=''056'' and rc16_nivel=''2'''
go
exec Rc03SeleccionarPorFiltro ' AND rc03_IdServicio = ''056'''
go
exec Rc01SeleccionarPorFiltro ' and rc01_idServicio=''056'' and (''00240113''>=rc01_edadMin  and ''00240113''<= rc01_edadMax)'
go
exec sp_reset_connection
go
exec Rc05SeleccionarPorFiltro ' and rc05_idServicio=''056'''
go
