Function AdmisionHospAgregar(
    oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, _
    oDoHistoria As DOHistoriaClinica, lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, _
    oOcupaciones As Collection, oDiagnosticos As Collection, oProcedimientos As Collection, _
    oExamenes As Collection, oNacimientos As Collection, lIdHistoriaAnterior As Long, _
    oDOAtencionEmergencia As DOAtencionEmergencia, oDOAtencionPadre As DOAtencion, _
    lbPacienteNN As Boolean, lnIdTablaLISTBARITEMS As Long, lcNombrePc As String, _
    lcObservacionesAuditoria As String, lnIdNacimientoSeleccionado As Long, _
    oDoSunasaPacientesHistoricos As DoSunasaPacientesHistoricos, _
    mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
    lbElServicioEsObservacionDeEmergencia As Boolean, _
    Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing
) As Boolean
    Dim oConexion As New ADODB.Connection
    Dim oPaciente As New Pacientes
    Dim oCuentaAtencion As New CuentasAtencion
    Dim oAtencion As New Atenciones
    Dim bProcesoOK As Boolean
    Dim oDOHistoriaSolicitada As New DOHistoriaSolicitada
    Dim oHistoriaSolicitada As New HistoriasSolicitadas
    Dim bPacienteNuevo As Boolean
    Dim oHistoria As New HistoriasClinicas
    Dim oCama As New Camas
    Dim oAtencionesDx As New AtencionesDiagnosticos
    Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
    Dim oAtencionDiagnostico As New AtencionesDiagnosticos
    Dim oAtencionesNacimientos As New AtencionesNacimientos
    'WCG_20060320
    Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
    Dim oFacturacionServicioPagos As New FacturacionServicioPagos
    Dim oFacturacionServicioFinan As New FacturacionServicioFin
    Dim oFactServicioPagos As New FactOrdenServicioPagos
    Dim oCatalogoServicios As New CatalogoServicios
    Dim oDOFacturacionServicios As New DOFacturacionServicios
    Dim mo_ReglasFacturacion As New ReglasFacturacion
    Dim oFactOrdenesServicio As New FactOrdenServicio
    Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
    Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
    Dim oBuscaCodigoNombre As New SIGHNegocios.ReglasComunes
    Dim oDOAtencionNacimiento As New DOAtencionNacimiento
    Dim oDoAtencionesHijoMadre As New DoAtencionesHijoMadre, oAtencionesHijoMadre As New AtencionesHijoMadre
    Dim lcCodigoNombre As String
    Dim oRsTmp As New Recordset
    Dim ml_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion

    oConexion.Open sighEntidades.CadenaConexion
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoriaSolicitada.Conexion = oConexion
    Set oCama.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oEstanciaHospitalaria.Conexion = oConexion
    Set oAtencionDiagnostico.Conexion = oConexion
    Set oAtencionesNacimientos.Conexion = oConexion
    Set oCatalogoServicios.Conexion = oConexion 'WCG_20060320
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFacturacionServicioFinan.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    Set oAtencionesHijoMadre.Conexion = oConexion

    
    oConexion.BeginTrans
    bProcesoOK = True
    bPacienteNuevo = False
    
    'Paciente nuevo
    If oDOPaciente.idPaciente = 0 Then
        bPacienteNuevo = True
        
        If oDoHistoria.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
            oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDoHistoria.IdTipoNumeracion)
        End If
        
        If oDoHistoria.NroHistoriaClinica = 0 Then
            If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
                Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionHospAgregar"
                bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
            End If
        End If
        
        'Agregar paciente
        oDOPaciente.IdTipoNumeracion = oDoHistoria.IdTipoNumeracion
        oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
        
        If Not PacientesAgregar(oDOPaciente, oDOPacienteDatosAdd) Then
            bProcesoOK = False: GoTo Terminar
        End If
        
        'Agregar historia clinica (Si es historia definitiva)
        oDoHistoria.idPaciente = oDOPaciente.idPaciente
        oDoHistoria.NroHistoriaClinica = oDOPaciente.NroHistoriaClinica
        Select Case oDoHistoria.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            If Not oHistoria.Insertar(oDoHistoria) Then
                bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
            End If
        End Select
    
    Else
        'Paciente antiguo
        'Agregar historia clinica (Si es tenia historia temporal y ahora tiene historia definitiva)
        Select Case lIdTipoNumeracionAnterior
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            
        Case Else
            
            'Si era temporal y ahora es definitiva => Genera y agrega la historia
            Select Case oDoHistoria.IdTipoNumeracion
            Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
                
                If oDoHistoria.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
                    oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
                End If
                
                If oDoHistoria.NroHistoriaClinica = 0 Then
                    If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
                        Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionHospAgregar"
                        bProcesoOK = False: GoTo Terminar
                    End If
                End If
                
                oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
                
                oDoHistoria.NroHistoriaClinicaAnterior = lIdHistoriaAnterior
                oDoHistoria.IdTipoNumeracionAnterior = lIdTipoNumeracionAnterior
                
                If Not oHistoria.Insertar(oDoHistoria) Then
                    bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
                End If
            End Select
        End Select
        
        If Not PacientesModificar(oDOPaciente, IIf(lbPacienteNN = True, False, True), oDOPacienteDatosAdd) Then
            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
        End If
        
        
    End If
   
    'Agregar cuenta atenci�n
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oCuentaAtencion.Insertar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    'Sunasa
    If oDoSunasaPacientesHistoricos.NuevoSeguro = True Then
        oDoSunasaPacientesHistoricos.idPaciente = oDOPaciente.idPaciente
        If Not oSunasaPacientesHistoricos.Insertar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: ms_MensajeError = oSunasaPacientesHistoricos.MensajeError: GoTo Terminar
        End If
    Else
        If Not oSunasaPacientesHistoricos.Modificar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: ms_MensajeError = oSunasaPacientesHistoricos.MensajeError: GoTo Terminar
        End If
    End If
    oDoAtencion.idSunasaPacienteHistorico = oDoSunasaPacientesHistoricos.idSunasaPacienteHistorico
    
    'Agregar atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    oDoAtencion.IdCuentaAtencion = oDOCuentaAtencion.IdCuentaAtencion
    If Not oAtencion.Insertar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "A", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)    'ListBarItems.idListItem
    'PJLLE 11052017 ATENCION DE ENFERMERIA DE ACUERDO A PRIORIDAD
    
    'Agregar solicitud de prestamo
    Select Case oDoHistoria.IdTipoNumeracion
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        If oDoAtencion.idTipoServicio = 3 Then
            InicializarPrestamoAutomaticoHosp oDoAtencion, oDOPaciente, oDOHistoriaSolicitada, bPacienteNuevo
        Else
            InicializarPrestamoAutomaticoEmerg oDoAtencion, oDOPaciente, oDOHistoriaSolicitada, bPacienteNuevo
        End If
        If Not oHistoriaSolicitada.Insertar(oDOHistoriaSolicitada) Then
            bProcesoOK = False: ms_MensajeError = oHistoriaSolicitada.MensajeError: GoTo Terminar
        End If
    End Select
    
    'Modificar la atencion asociada si es que la tuviera
    'Coloca los datos de alta
    If oDOAtencionPadre.idAtencion <> 0 Then
        If Not oAtencion.Modificar(oDOAtencionPadre) Then
            bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
        End If
    End If
    
    'Agregar diagnosticos
    If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDx.MensajeError: GoTo Terminar
    End If
        
    '**************************Solo para el caso de CONSULTORIO DE EMERGENCIA*******************
    If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios Then
         Dim lnIdServicio As Long
         Dim lnPrecioUnitario As Double
         Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
         Dim lnIdtipoFinanciamiento As Long: Dim lnIdFuenteFinanciamiento As Long
         lnIdServicio = mo_ReglasFacturacion.ObtenerCodigoDeConsultaDeEmergencia()
         If lnIdServicio > 0 Then
             lnPrecioUnitario = 0
             oDoCatalogoServicioHosp.PrecioUnitario = 0
             lnIdtipoFinanciamiento = oDoAtencion.IdFormaPago
             lnIdFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
             Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdtipoFinanciamiento)
             If oDoCatalogoServicioHosp.PrecioUnitario = 0 And oDoCatalogoServicioHosp.SeUsaSinPrecio = False Then
                lcCodigoNombre = oBuscaCodigoNombre.DevuelveNombreMedicamentoOServicioSegunId(lnIdServicio, sghServicio)
                ms_MensajeError = "Tiene problemas con el ID SERVICIO: " & lcCodigoNombre & Chr(13) & "para el PRODUCTO/PLAN: " & oDoAtencion.IdFormaPago & Chr(13) & "...consulte al ADMINISTRADOR DEL SISTEMA...."
                bProcesoOK = False: GoTo Terminar
             Else
                lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
             End If
             'If lnPrecioUnitario > 0 Then
                    'Crear orden de servicio
                    Dim oDoFactOrdenServ As New DoFactOrdenServ
                    Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
                    With oDoFactOrdenServ
                        .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                        .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
                        .IdServicioPaciente = oDoAtencion.idServicioIngreso
                        .IdEstadoFacturacion = 1               'Registrado
                        .idPaciente = oDoAtencion.idPaciente
                        .IdPuntoCarga = 10                      'Admisi�n de emergencia
                        .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                        .idFuenteFinanciamiento = lnIdFuenteFinanciamiento
                        .idUsuario = oDoAtencion.IdUsuarioAuditoria
                        .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                        .fechaDespacho = .FechaCreacion
                        .IdUsuarioDespacho = oDoAtencion.IdUsuarioAuditoria
                    End With
                    If Not oFactOrdenesServicio.Insertar(oDoFactOrdenServ) Then
                        bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                    End If
                    If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
                      '***********Contado ***********
                      With oDOFactOrdenServicioPagos
                          .FechaCreacion = oDoFactOrdenServ.FechaCreacion
                          .IdEstadoFacturacion = 1   'Registrado
                          .idorden = oDoFactOrdenServ.idorden
                          .idUsuario = oDoAtencion.IdUsuarioAuditoria
                          .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                      End With
                      If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
                          bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                      End If
                    End If
                    'Despachos
                    Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
                    If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = False Then
                       lnPrecioUnitario = 0
                       oDoCatalogoServicioHosp.PrecioUnitario = 0
                       Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdtipoFinanciamiento)
                       If oDoCatalogoServicioHosp.PrecioUnitario = 0 Then
                          lnPrecioUnitario = 0
                       Else
                          lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
                       End If
                    End If
                    With oDoFacturacionServicioDesp
                        .cantidad = 1
                        .idorden = oDoFactOrdenServ.idorden
                        .idproducto = lnIdServicio
                        .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                        .Precio = lnPrecioUnitario
                        .total = lnPrecioUnitario
                        .idReceta = 0
                    End With
                    If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                           bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                    End If
                    'Crear Detalle de servicio
                    If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
                       '***********Contado ***********
                       Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
                       With oDoFacturacionServicioPagos
                           .cantidad = 1
                           .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                           .idproducto = lnIdServicio
                           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                           .Precio = lnPrecioUnitario
                           .total = lnPrecioUnitario
                       End With
                       If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                           bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                       End If
                    Else
                       '***********Sis,Soat,exoneracion, convenio ***********
                       Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
                       With oDoFacturacionServicioFinanc
                           .CantidadFinanciada = 1
                           .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                           .idorden = oDoFactOrdenServ.idorden
                           .idproducto = lnIdServicio
                           .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                           .IdUsuarioAutoriza = oDoAtencion.IdUsuarioAuditoria
                           .PrecioFinanciado = lnPrecioUnitario
                           .TotalFinanciado = lnPrecioUnitario
                           .idFuenteFinanciamiento = lnIdFuenteFinanciamiento
                       End With
                       If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
                           bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                       End If
                    End If
             'End If
        End If
    End If
    
    'Agregar estancia en el servicio
    If Not oEstanciaHospitalaria.ActualizarEstanciaHospitalaria(oOcupaciones, oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oEstanciaHospitalaria.MensajeError: GoTo Terminar
    End If
        
    'En el caso de consultorios de emrgencia no se registra nro de cama
    If oDoAtencion.idTipoServicio = sghHospitalizacion Or lbElServicioEsObservacionDeEmergencia = True Then
        'Actualizar cama
        If Not oCama.ActualizarIdPaciente(oDOPaciente.idPaciente, ObtenerUltimaCamaOcupada(oDoAtencion.IdCamaIngreso, oOcupaciones, oDOCuentaAtencion.IdEstado)) Then
            bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
        End If
    End If
    
    If oDoAtencion.idTipoServicio = sghHospitalizacion Then
        'Agregar nacimientos
        If Not oAtencionesNacimientos.ActualizarNacimientosAtencion(oNacimientos, oDoAtencion.idAtencion) Then
            bProcesoOK = False: ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
        End If
    End If
    
    'Agregar causa externa de morbilidad para paciente de emergencia
    If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios Or oDoAtencion.idTipoServicio = sghEmergenciaObservacion Then
        Dim oAtencionEmergencia As New AtencionesEmergencia
        Set oAtencionEmergencia.Conexion = oConexion
        oDOAtencionEmergencia.idAtencion = oDoAtencion.idAtencion
        If Not oAtencionEmergencia.Insertar(oDOAtencionEmergencia) Then
            bProcesoOK = False: ms_MensajeError = oAtencionEmergencia.MensajeError: GoTo Terminar
        End If
    End If
    '
    '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento
    '****Asocia la Cuenta de la madre con la cuenta con el hijo..................tabla: AtencionesHijoMadre
    If oAtencionesNacimientos.AsignaNULLidPacienteNacido(oDOPaciente.idPaciente) = False Then
       ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
    End If

    oDoAtencionesHijoMadre.idAtencion = oDoAtencion.idAtencion
    oDoAtencionesHijoMadre.IdUsuarioAuditoria = oDOPaciente.IdUsuarioAuditoria
    If oAtencionesHijoMadre.Eliminar(oDoAtencionesHijoMadre) = False Then
       ms_MensajeError = oAtencionesHijoMadre.MensajeError: GoTo Terminar
    End If

    If lnIdNacimientoSeleccionado > 0 Then
       Dim lnIdAtencionMadre As Long
       oDOAtencionNacimiento.idNacimiento = lnIdNacimientoSeleccionado
       If oAtencionesNacimientos.SeleccionarPorId(oDOAtencionNacimiento) = True Then
          lnIdAtencionMadre = oDOAtencionNacimiento.idAtencion
          oDOAtencionNacimiento.idPacienteNacido = oDOPaciente.idPaciente
          oDOAtencionNacimiento.IdUsuarioAuditoria = oDOPaciente.IdUsuarioAuditoria
          If oAtencionesNacimientos.Modificar(oDOAtencionNacimiento) = True Then
             ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
          End If
          oDoAtencionesHijoMadre.idAtencion = oDoAtencion.idAtencion
          If oAtencionesHijoMadre.SeleccionarPorId(oDoAtencionesHijoMadre) = True Then
               oDoAtencionesHijoMadre.idAtencionMadre = lnIdAtencionMadre
               oDoAtencionesHijoMadre.IdUsuarioAuditoria = oDOPaciente.IdUsuarioAuditoria
               If oAtencionesHijoMadre.Modificar(oDoAtencionesHijoMadre) = True Then
                  ms_MensajeError = oAtencionesHijoMadre.MensajeError: GoTo Terminar
               End If
          Else
               oDoAtencionesHijoMadre.idAtencion = oDoAtencion.idAtencion
               oDoAtencionesHijoMadre.idAtencionMadre = lnIdAtencionMadre
               oDoAtencionesHijoMadre.IdUsuarioAuditoria = oDOPaciente.IdUsuarioAuditoria
               If oAtencionesHijoMadre.Insertar(oDoAtencionesHijoMadre) = True Then
                  ms_MensajeError = oAtencionesHijoMadre.MensajeError: GoTo Terminar
               End If
          End If
       End If
    End If

    'datos adicionales
    'If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios And oDoAtencion.idFuenteFinanciamiento = 3 Then
     
    If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios Then
        Dim oDoFactOrdenServEmer As New DoFactOrdenServ
        Dim Orden As Long
        With oDoFactOrdenServEmer
            .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
            .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
            .IdServicioPaciente = oDoAtencion.idServicioIngreso
            .IdEstadoFacturacion = 1               'Registrado
            .idPaciente = oDoAtencion.idPaciente
            .IdPuntoCarga = 1   'Consumo Servicio
            .IdTipoFinanciamiento = oDoAtencion.IdFormaPago             '(Contado,sis,soat,convenio,exonerado)
            .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
            .idUsuario = oDoAtencion.IdUsuarioAuditoria
            .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            .fechaDespacho = lcBuscaParametro.RetornaFechaHoraServidorSQL()
            .IdUsuarioDespacho = oDoAtencion.IdUsuarioAuditoria
            .FechaHoraRealizaCpt = lcBuscaParametro.RetornaFechaHoraServidorSQL()
            
        End With

   
                'orden = oFactOrdenesServicio.InsertarPrioridad(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad)
        '
        '            If Not oFactOrdenesServicio.ValidarAdmisionEmergencia(oDoFactOrdenServEmer) Then
        '                           bProcesoOK = False: GoTo Terminar
        '                       End If
        '                  End If
        '
        '             End If
           
           If ml_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oDoAtencion.IdFormaPago, oConexion) = True Then

               If Not oFactOrdenesServicio.InsertarPrioridadParticular(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad) Then
                           bProcesoOK = False: GoTo Terminar
               End If
              
                        
        '             End If
        '
        '              mo_idOrdenPago = oFactOrdenesServicio.InsertarPrioridadParticular(oDoFactOrdenServEmer, oDoAtencion.idFuenteFinanciamiento)

           Else

            Orden = oFactOrdenesServicio.InsertarPrioridad(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad)
       End If

    End If
    
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    If Not oAtencionesDatosAdicionales.Insertar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If

    If mo_DoAtencionDatosAdicionales.idSiaSis > 0 Then
       Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "A", oDoAtencion.IdCuentaAtencion, "FUA", oConexion, 1345, lcNombrePc, "Cod.Prestacion FUA: " & mo_DoAtencionDatosAdicionales.FuaCodigoPrestacion & " N� Cuenta: " & oDoAtencion.IdCuentaAtencion)
    End If

    If Not oAtencionesDatosAdicionales.AgregarDatosAdicionalesNroexp(mo_DoAtencionDatosAdicionales) Then
         bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If


    ms_MensajeError = ""
    Terminar:
        If bProcesoOK Then
            AdmisionHospAgregar = True
            oConexion.CommitTrans
        Else
            If Err.Description <> "" Then
            ms_MensajeError = Err.Description
            End If
            AdmisionHospAgregar = False
            oConexion.RollbackTrans
        End If
        oConexion.Close
        Set oConexion = Nothing
        Set oPaciente = Nothing
        Set oCuentaAtencion = Nothing
        Set oAtencion = Nothing
        Set oDOHistoriaSolicitada = Nothing
        Set oHistoriaSolicitada = Nothing
        Set oHistoria = Nothing
        Set oCama = Nothing
        Set oAtencionesDx = Nothing
        Set oEstanciaHospitalaria = Nothing
        Set oAtencionDiagnostico = Nothing
        Set oAtencionesNacimientos = Nothing
        Set oFacturacionServicioDespacho = Nothing
        Set oFacturacionServicioPagos = Nothing
        Set oFacturacionServicioFinan = Nothing
        Set oFactServicioPagos = Nothing
        Set oCatalogoServicios = Nothing
        Set oDOFacturacionServicios = Nothing
        Set mo_ReglasFacturacion = Nothing
        Set oFactOrdenesServicio = Nothing
        Set oBuscaCodigoNombre = Nothing
        Set oRsTmp = Nothing
        Set oSunasaPacientesHistoricos = Nothing
        Set oAtencionesDatosAdicionales = Nothing
        Set oDOAtencionNacimiento = Nothing
        Set oDoAtencionesHijoMadre = Nothing
        Set oAtencionesHijoMadre = Nothing

End Function