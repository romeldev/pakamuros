VERSION 1.0 CLASS
BEGIN
  MultiUse = -1  'True
  Persistable = 0  'NotPersistable
  DataBindingBehavior = 0  'vbNone
  DataSourceBehavior  = 0  'vbNone
  MTSTransactionMode  = 0  'NotAnMTSObject
END
Attribute VB_Name = "ReglasAdmision"
Attribute VB_GlobalNameSpace = False
Attribute VB_Creatable = True
Attribute VB_PredeclaredId = False
Attribute VB_Exposed = True
'------------------------------------------------------------------------------------
'        Organizaci�n: Usaid - Politicas en Salud
'        Aplicativo: SisGalenPlus v.3
'        Programa: Clase para Reglas de Admisi�n
'        Programado por: Barrantes D
'        Fecha: Julio 2009
'
'------------------------------------------------------------------------------------
Option Explicit
Dim ms_MensajeError As String
Dim mo_ReglasComunes As New ReglasComunes
Dim mo_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
Dim mo_ReglasSeguridad As New SIGHNegocios.ReglasDeSeguridad
Dim lcBuscaParametro As New SIGHDatos.Parametros
Dim mo_idOrdenPago As Long
Dim ml_idPaciente As Long
Dim mo_rsAtenInteInmunizaciones As ADODB.Recordset
Dim mo_rsAtenInteDesarrollo As ADODB.Recordset
Dim mo_rsAtenInteCrecimiento As ADODB.Recordset
Dim mo_rsAtenInteSuplemento As ADODB.Recordset
Dim mo_rsAtenInteTamizaje As ADODB.Recordset
Dim mo_rsAtenInteDesarrolloCabecera As ADODB.Recordset
Dim mo_rsAtenInteCrecimientoCabecera As ADODB.Recordset

Dim mo_rsPlanInmunizaciones As ADODB.Recordset
Dim mo_rsPlanDesarrollo As ADODB.Recordset
Dim mo_rsPlanCrecimiento As ADODB.Recordset
Dim mo_rsPlanSuplemento As ADODB.Recordset
Dim mo_rsPlanTamizaje As ADODB.Recordset

Property Get idOrdenPago() As Long
   idOrdenPago = mo_idOrdenPago
End Property

Property Let MensajeError(sValue As String)
   ms_MensajeError = sValue
End Property
Property Get MensajeError() As String
   MensajeError = ms_MensajeError
End Property

Property Set setRsAtenInteInmunizaciones(oRs As ADODB.Recordset)
   Set mo_rsAtenInteInmunizaciones = oRs
End Property
Property Set setRsAtenInteDesarrollo(oRs As ADODB.Recordset)
   Set mo_rsAtenInteDesarrollo = oRs
End Property
Property Set setRsAtenInteCrecimiento(oRs As ADODB.Recordset)
   Set mo_rsAtenInteCrecimiento = oRs
End Property
Property Set setRsAtenInteSuplemento(oRs As ADODB.Recordset)
   Set mo_rsAtenInteSuplemento = oRs
End Property
Property Set setRsAtenInteTamizaje(oRs As ADODB.Recordset)
   Set mo_rsAtenInteTamizaje = oRs
End Property

Property Set setRsPlanInmunizaciones(oRs As ADODB.Recordset)
   Set mo_rsPlanInmunizaciones = oRs
End Property
Property Set setRsPlanDesarrollo(oRs As ADODB.Recordset)
   Set mo_rsPlanDesarrollo = oRs
End Property
Property Set setRsPlanCrecimiento(oRs As ADODB.Recordset)
   Set mo_rsPlanCrecimiento = oRs
End Property
Property Set setRsPlanSuplemento(oRs As ADODB.Recordset)
   Set mo_rsPlanSuplemento = oRs
End Property
Property Set setRsPlanTamizaje(oRs As ADODB.Recordset)
   Set mo_rsPlanTamizaje = oRs
End Property

Property Set setRsAtenInteDesarrolloCabecera(oRs As ADODB.Recordset)
   Set mo_rsAtenInteDesarrolloCabecera = oRs
End Property

Property Set setRsAtenInteCrecimientoCabecera(oRs As ADODB.Recordset)
   Set mo_rsAtenInteCrecimientoCabecera = oRs
End Property

'------------------------------------------------------------------------------------------------
'                            REGLAS DE NEGOCIOS DEL MODULO DE PACIENTES
'------------------------------------------------------------------------------------------------

Function PacientesAgregarPacienteEHistoriaClinica(oDOPaciente As doPaciente, oDoHistoria As DOHistoriaClinica, mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcNpaciente As String, oDoSunasaPacientesHistoricos As DoSunasaPacientesHistoricos, _
                             Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oHistoria As New HistoriasClinicas
Dim oDoHistoriaClinica As New DOHistoriaClinica
Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
Dim bProcesoOK As Boolean
    
    PacientesAgregarPacienteEHistoriaClinica = False
    bProcesoOK = True
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    oConexion.BeginTrans
    
    If oDoHistoria.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
        If lcBuscaParametro.SeleccionaFilaParametro(351) = "S" Then 'Requerimiento INSNSB, Actualizado por FCV 30032015
            oDoHistoria.NroHistoriaClinica = oDOPaciente.NroDocumento
        Else
            oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
        End If
    End If
    
    If oDoHistoria.NroHistoriaClinica = 0 Then
        If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
            Trace "La opci�n de Historias Recicladas aun no esta implementada", "PacientesAgregarPacienteEHistoriaClinica"
            bProcesoOK = False: GoTo Terminar
        End If
    End If
    
    'Agregar paciente
    oDOPaciente.IdTipoNumeracion = oDoHistoria.IdTipoNumeracion
    oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
    
    If Not oPaciente.Insertar(oDOPaciente) Then
        bProcesoOK = False: GoTo Terminar
    Else
        If Not (oDOPacienteDatosAdd Is Nothing) Then
            oDOPacienteDatosAdd.idPaciente = oDOPaciente.idPaciente
        End If
        Call PacientesDatosAdicionalesPersonalesAgregar(oDOPacienteDatosAdd, oConexion)
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDOPaciente.IdUsuarioAuditoria, "A", oDOPaciente.idPaciente, "Pacientes", oConexion, mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, lcNpaciente)      'ListBarItems.idListItem
    '
    oDoHistoria.idPaciente = oDOPaciente.idPaciente
    oDoHistoria.NroHistoriaClinica = oDOPaciente.NroHistoriaClinica
    Select Case oDoHistoria.IdTipoNumeracion
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        If Not oHistoria.Insertar(oDoHistoria) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End Select
    '
    If oDoSunasaPacientesHistoricos.YaNoTieneSeguro = False Then
        oDoSunasaPacientesHistoricos.idPaciente = oDOPaciente.idPaciente
        If Not oSunasaPacientesHistoricos.Insertar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End If
   
Terminar:
    If bProcesoOK Then
        PacientesAgregarPacienteEHistoriaClinica = True
        oConexion.CommitTrans
    Else

        PacientesAgregarPacienteEHistoriaClinica = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oHistoria = Nothing
    Set oDoHistoriaClinica = Nothing
    Set oSunasaPacientesHistoricos = Nothing

    
End Function

Function PacientesModificarYActualizarHistoriaClinicaDefinitiva(oDOPaciente As doPaciente, oDoHistoria As DOHistoriaClinica, lIdTipoGenHistoriaClinicaAnterior As Long, mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcNpaciente As String, oDoSunasaPacientesHistoricos As DoSunasaPacientesHistoricos, _
                             Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oHistoria As New HistoriasClinicas
Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
Dim bProcesoOK As Boolean

    PacientesModificarYActualizarHistoriaClinicaDefinitiva = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    'Agregar historia clinica (Si es tenia historia temporal y ahora tiene historia definitiva)
    Select Case lIdTipoGenHistoriaClinicaAnterior
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        If lIdTipoGenHistoriaClinicaAnterior = sghHistoriaDefinitivaManual Then
            If Not oHistoria.Modificar(oDoHistoria) Then
            End If
        End If
    Case Else
        
        'Si era temporal y ahora es definitiva => Genera y agrega la historia
        Select Case oDoHistoria.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            
            If oDoHistoria.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
                oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
            End If
            
            If oDoHistoria.NroHistoriaClinica = 0 Then
                If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
                    Trace "No se pudo generar el nro de de historia cl�nica reciclada", "PacientesModificarYActualizarHistoriaClinicaDefinitiva"
                    bProcesoOK = False: GoTo Terminar
                End If
                If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaAutomatica Then
                    Trace "No se pudo generar el nro de de historia cl�nica automatica, verifique el generador de n�meros ", "PacientesModificarYActualizarHistoriaClinicaDefinitiva"
                    bProcesoOK = False: GoTo Terminar
                End If
            End If
            
            If Not oHistoria.Insertar(oDoHistoria) Then
                ms_MensajeError = oHistoria.MensajeError
                bProcesoOK = False: GoTo Terminar
            End If
            
            oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
            oDOPaciente.IdTipoNumeracion = oDoHistoria.IdTipoNumeracion
        
        End Select
    End Select
    
    'Modificar paciente
    If Not oPaciente.Modificar(oDOPaciente, True) Then
        ms_MensajeError = oPaciente.MensajeError
        bProcesoOK = False: GoTo Terminar
    Else
        If Not (oDOPacienteDatosAdd Is Nothing) Then
            oDOPacienteDatosAdd.idPaciente = oDOPaciente.idPaciente
        End If
        Call PacientesDatosAdicionalesPersonalesAgregar(oDOPacienteDatosAdd, oConexion)
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDOPaciente.IdUsuarioAuditoria, "M", oDOPaciente.idPaciente, "Pacientes", oConexion, mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, lcNpaciente)      'ListBarItems.idListItem
    '
    If oDoSunasaPacientesHistoricos.NuevoSeguro = True Then
        If Not oSunasaPacientesHistoricos.Insertar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: GoTo Terminar
        End If
    Else
        If Not oSunasaPacientesHistoricos.Modificar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End If
    
Terminar:
    If bProcesoOK Then
        PacientesModificarYActualizarHistoriaClinicaDefinitiva = True
        oConexion.CommitTrans
        
    Else
        PacientesModificarYActualizarHistoriaClinicaDefinitiva = False
        oConexion.RollbackTrans
    End If
    
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oHistoria = Nothing
    Set oSunasaPacientesHistoricos = Nothing
    
End Function
Function PacientesAgregar(oDOPaciente As doPaciente, _
        Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
    
    PacientesAgregar = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oPaciente.Conexion = oConexion
    If oPaciente.Insertar(oDOPaciente) Then
        If Not (oDOPacienteDatosAdd Is Nothing) Then
            oDOPacienteDatosAdd.idPaciente = oDOPaciente.idPaciente
        End If
        Call PacientesDatosAdicionalesPersonalesAgregar(oDOPacienteDatosAdd, oConexion)
        PacientesAgregar = True
        'mgaray201411f
'        Dim o_ReglasIntegracion As New ReglasIntegracion
'        Call o_ReglasIntegracion.EnviarDatosPacienteRisPacs(oDoPaciente)
    Else
        ms_MensajeError = oPaciente.MensajeError
    End If
    oConexion.Close
    Set oPaciente = Nothing
    Set oConexion = Nothing
End Function

Function PacientesModificar(oDOPaciente As doPaciente, lbVerificaPacientesRepetidosAntesDeGrabarDatos As Boolean, _
        Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
    
    PacientesModificar = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oPaciente.Conexion = oConexion
    If oPaciente.Modificar(oDOPaciente, lbVerificaPacientesRepetidosAntesDeGrabarDatos) Then
        If Not (oDOPacienteDatosAdd Is Nothing) Then
            oDOPacienteDatosAdd.idPaciente = oDOPaciente.idPaciente
        End If
        Call PacientesDatosAdicionalesPersonalesAgregar(oDOPacienteDatosAdd, oConexion)
        PacientesModificar = True
        'mgaray201411f
'        Dim o_ReglasIntegracion As New ReglasIntegracion
'        Call o_ReglasIntegracion.EnviarDatosPacienteRisPacs(oDoPaciente)
    Else
        ms_MensajeError = oPaciente.MensajeError
    End If
    oConexion.Close
    Set oPaciente = Nothing
    Set oConexion = Nothing
End Function

Function PacientesEliminar(oDOPaciente As doPaciente, mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcNpaciente As String, oDoSunasaPacientesHistoricos As DoSunasaPacientesHistoricos) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oHistoria As New HistoriasClinicas
Dim oDoHistoria As New DOHistoriaClinica
Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
Dim bProcesoOK As Boolean

    PacientesEliminar = False
    bProcesoOK = True
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    
    oDoHistoria.NroHistoriaClinica = oDOPaciente.NroHistoriaClinica
    oDoHistoria.IdUsuarioAuditoria = oDOPaciente.IdUsuarioAuditoria
    
    oConexion.BeginTrans
    
    
    
    'Eliminar historia
    Select Case oDOPaciente.IdTipoNumeracion
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        If Not oHistoria.Eliminar(oDoHistoria) Then
            ms_MensajeError = oHistoria.MensajeError
            bProcesoOK = False: GoTo Terminar
        End If
    End Select
    '
    If Not oSunasaPacientesHistoricos.Eliminar(oDoSunasaPacientesHistoricos) Then
        bProcesoOK = False: GoTo Terminar
    End If
    'Eliminar paciente
    If Not oPaciente.Eliminar(oDOPaciente) Then
        ms_MensajeError = oPaciente.MensajeError
        bProcesoOK = False: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDOPaciente.IdUsuarioAuditoria, "E", oDOPaciente.idPaciente, "Pacientes", oConexion, mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, lcNpaciente)      'ListBarItems.idListItem
Terminar:
    If bProcesoOK Then
        PacientesEliminar = True
        oConexion.CommitTrans
    Else
        PacientesEliminar = False
        oConexion.RollbackTrans
    End If
    
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oHistoria = Nothing
    Set oSunasaPacientesHistoricos = Nothing
    
End Function

Function PacientesSeleccionarPorId(idPaciente As Long, oConexion As Connection) As doPaciente
    Dim oPaciente As New Pacientes
    Dim oDOPaciente As New doPaciente
    Set PacientesSeleccionarPorId = Nothing
    Set oPaciente.Conexion = oConexion
    oDOPaciente.idPaciente = idPaciente
    If oPaciente.SeleccionarPorId(oDOPaciente) Then
        Set PacientesSeleccionarPorId = oDOPaciente
    End If
    ms_MensajeError = oPaciente.MensajeError
    Set oPaciente = Nothing
    Set oDOPaciente = Nothing
End Function

Function RetornaPacientesSeleccionarPorId(idPaciente As Long) As doPaciente
On Error GoTo miError
    Dim oConexion As New ADODB.Connection
    
    oConexion.ConnectionTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    
    Set RetornaPacientesSeleccionarPorId = PacientesSeleccionarPorId(idPaciente, oConexion)
    
    oConexion.Close
miError:
    If Err Then
        ms_MensajeError = Err.Description
    End If
    Set oConexion = Nothing
End Function


Function PacientesSeleccionarPorHistoriaClinicaDefinitiva(NroHistoriaClinica As Long) As doPaciente
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oDOPaciente As New doPaciente
    
    Set PacientesSeleccionarPorHistoriaClinicaDefinitiva = Nothing
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oPaciente.Conexion = oConexion
    oDOPaciente.NroHistoriaClinica = NroHistoriaClinica
    
    If oPaciente.SeleccionarPorHistoriaClinicaDefinitiva(oDOPaciente) Then
        Set PacientesSeleccionarPorHistoriaClinicaDefinitiva = oDOPaciente
    End If
    oConexion.Close
    ms_MensajeError = oPaciente.MensajeError
    Set oConexion = Nothing
    Set oPaciente = Nothing

End Function
Function PacientesObtenerPacientePorHistoriaClinica(lIdNroHistoriaClinica As Long, lIdTipoNumeracion As Long) As doPaciente
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oDOPaciente As New doPaciente
    
    Set PacientesObtenerPacientePorHistoriaClinica = Nothing
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oPaciente.Conexion = oConexion
    oDOPaciente.idPaciente = oPaciente.ObtenerIdPacientePorHistoriaClinica(lIdNroHistoriaClinica, lIdTipoNumeracion)
    If oPaciente.SeleccionarPorId(oDOPaciente) Then
        Set PacientesObtenerPacientePorHistoriaClinica = oDOPaciente
    End If
    
    oConexion.Close
    ms_MensajeError = oPaciente.MensajeError
    Set oConexion = Nothing
    Set oPaciente = Nothing

End Function

Function PacientesFiltrar(ByVal oPaciente As doPaciente, lbUsaApellidoMaternoVacio As Boolean, _
                 lbUsaApellidoPaternoVacio As Boolean, lcApellidoVacio As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    oConexion.CommandTimeout = 150
    Set PacientesFiltrar = oTabla.Filtrar(oPaciente, lbUsaApellidoMaternoVacio, _
                                          lbUsaApellidoPaternoVacio, lcApellidoVacio)
    ms_MensajeError = oTabla.MensajeError
    Set oTabla = Nothing
End Function
Function PacientesFiltrarHistoriasParaAdmision(ByVal lNroHistoriaClinica As Long) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set PacientesFiltrarHistoriasParaAdmision = oTabla.FiltrarHistoriasParaAdmision(lNroHistoriaClinica)
    oConexion.Close
    
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function


Function PacientesFiltrarConHistoriasTemporales(ByVal oPaciente As doPaciente) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set PacientesFiltrarConHistoriasTemporales = oTabla.FiltrarConHistoriasTemporales(oPaciente)
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function
Function PacientesFiltrarConHistoriasDefinitivas(ByVal oPaciente As doPaciente, lcSinApellido As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set PacientesFiltrarConHistoriasDefinitivas = oTabla.FiltrarConHistoriasDefinitivas(oPaciente, lcSinApellido)
    ms_MensajeError = oTabla.MensajeError
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function

Function PacientesObtenerConElMismoNombre(ByVal oPaciente As doPaciente) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set PacientesObtenerConElMismoNombre = oTabla.ObtenerConElMismoNombre(oPaciente)
    oConexion.Close
    
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function PacientesObtenerConElAutogenerado(ByVal oPaciente As doPaciente) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set PacientesObtenerConElAutogenerado = oTabla.ObtenerConElMismoAutogenerado(oPaciente)
    oConexion.Close
    
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function PacientesObtenerConElMismoNroHistoriaDefinitiva(ByVal oPaciente As doPaciente) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set PacientesObtenerConElMismoNroHistoriaDefinitiva = oTabla.ObtenerConLaMismaHistoriaDefinitiva(oPaciente)
    oConexion.Close
    
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function PacienteTieneCita(FechaIngreso As Date, lIdServicio As Long, lidPaciente As Long) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set PacienteTieneCita = oTabla.TieneCita(FechaIngreso, lIdServicio, lidPaciente)
    oConexion.Close
    
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing


End Function

Function PacienteCrearNroAutogenerado(oPaciente As doPaciente)
Dim P1 As String    'Primer digito del apellido paterno
Dim P4 As String    'Cuarto Digito del apellido paterno
Dim M1 As String    'Primer digito del apellido materno
Dim M4 As String    'Cuarto digito del apellido materno
Dim N11 As String   'Primer digito del primer nombre
Dim N41 As String   'Cuarto digito del primer materno
Dim N12 As String   'Primer digito del Ultimo materno
Dim N42 As String   'Cuarto digito del Ultimo materno
Dim D As String     'Digito de verificacion
Dim DD As String
Dim MM As String
Dim AAA As String
Dim sTemp  As String

        DD = Left(oPaciente.FechaNacimiento, 2)
        MM = Mid(oPaciente.FechaNacimiento, 4, 2)
        AAA = Mid(oPaciente.FechaNacimiento, 8, 3)
        DevuelvePrimeryCuartoCaracter oPaciente.ApellidoPaterno, P1, P4
        DevuelvePrimeryCuartoCaracter oPaciente.ApellidoMaterno, M1, M4
        DevuelvePrimeryCuartoCaracter oPaciente.PrimerNombre, N11, N41
        DevuelvePrimeryCuartoCaracter oPaciente.segundoNombre, N12, N42
        sTemp = AAA + MM + DD & oPaciente.IdTipoSexo & P1 + P4 + M1 + M4 + N11 + N41 + N12 + N42
        PacienteCrearNroAutogenerado = sTemp & Modulo10(sTemp) & Format(oPaciente.FechaNacimiento, sighEntidades.DevuelveHoraSoloFormato_HM)
        
End Function
Function Modulo10(sValor As String) As Integer
Dim sTemp As String
Dim I As Integer
Dim k As Integer
Dim iTotal As Integer

    sTemp = ""
    
    For I = 1 To Len(sValor)
        If IsNumeric(Mid(sValor, I, 1)) Then
            sTemp = sTemp + Mid(sValor, I, 1)
        Else
            sTemp = sTemp + DevuelveValorEnNumeros(Mid(sValor, I, 1))
        End If
    Next I

    'Acumula total de digitos
    iTotal = 0
    For I = 1 To Len(sTemp)
        If I Mod 2 <> 0 Then
            k = CInt(Mid(sTemp, I, 1)) * 2
            iTotal = iTotal + (k - (k Mod 10)) / 10 + (k Mod 10)
        Else
            iTotal = iTotal + CInt(Mid(sTemp, I, 1))
        End If
    Next I

    If (iTotal Mod 10) = 0 Then
        Modulo10 = 0
    Else
        Modulo10 = 10 - (iTotal Mod 10)
    End If



End Function
Function DevuelveValorEnNumeros(sCaracter As String) As String

    Select Case sCaracter
    Case "A" To "N"
        DevuelveValorEnNumeros = Asc(sCaracter) - 55
    Case "�"
        DevuelveValorEnNumeros = 24
    Case "O" To "Z"
        DevuelveValorEnNumeros = Asc(sCaracter) - 54
    End Select

End Function


Sub DevuelvePrimeryCuartoCaracter(sPalabra As String, C1 As String, C2 As String)
Dim sTemp As String
        If sPalabra <> "" Then
            sTemp = ObtenerUltimaPalabra(EliminarConjunciones(sPalabra))
            C1 = UCase(Left(sTemp, 1))
            C2 = UCase(DevuelveCuartoCaracter(sTemp))
        Else
            C1 = "X"
            C2 = "X"
        End If
End Sub
Function DevuelveCuartoCaracter(sPalabra) As String
    If Len(sPalabra) <= 4 Then
        DevuelveCuartoCaracter = Right(sPalabra, 1)
    Else
        DevuelveCuartoCaracter = Mid(sPalabra, 4, 1)
    End If
End Function
Function ObtenerPrimeraPalabra(sTexto As String) As String
Dim p As String
Dim sTemp As String

    sTemp = Trim(sTexto)
    
    p = InStr(sTemp, " ")
    If p > 0 Then
        ObtenerPrimeraPalabra = Left(sTemp, p - 1)
    Else
        ObtenerPrimeraPalabra = sTemp
    End If
End Function
Function ObtenerUltimaPalabra(sTexto As String) As String
Dim p As String
Dim iUltBlanco As Integer
Dim sTemp As String


    sTemp = Trim(sTexto)

    p = InStr(sTemp, " ")
    iUltBlanco = 0
    Do While p > 0
        iUltBlanco = p
        p = InStr(p + 1, sTemp, " ")
    Loop
    If iUltBlanco > 0 Then
        ObtenerUltimaPalabra = Mid(sTemp, iUltBlanco + 1)
    Else
        ObtenerUltimaPalabra = sTemp
    End If
End Function
Function ObtenerUltimoNombre(sTexto As String) As String
Dim p As String
Dim iUltBlanco As Integer
Dim sTemp As String


    sTemp = Trim(sTexto)

    p = InStr(sTemp, " ")
    iUltBlanco = 0
    Do While p > 0
        iUltBlanco = p
        p = InStr(p + 1, sTemp, " ")
    Loop
    If iUltBlanco > 0 Then
        ObtenerUltimoNombre = Mid(sTemp, iUltBlanco + 1)
    Else
        ObtenerUltimoNombre = ""
    End If
End Function

Function EliminarConjunciones(sPalabra As String)
Dim sTemp As String

        sTemp = sighEntidades.ReemplazarCadena(sPalabra, " DE ", " ")
        sTemp = sighEntidades.ReemplazarCadena(sTemp, " DEL ", " ")
        sTemp = sighEntidades.ReemplazarCadena(sTemp, " EL ", " ")
        sTemp = sighEntidades.ReemplazarCadena(sTemp, " LA ", " ")
        sTemp = sighEntidades.ReemplazarCadena(sTemp, " LOS ", " ")
        sTemp = sighEntidades.ReemplazarCadena(sTemp, " LAS ", " ")

        EliminarConjunciones = sTemp

End Function

'------------------------------------------------------------------------------------------------
'                            REGLAS DE NEGOCIOS DEL MODULO DE CITAS
'------------------------------------------------------------------------------------------------
Sub InicializarPrestamoAutomaticoCE(oDOCita As doCita, oDOPaciente As doPaciente, oDOHistoriaSolicitada As DOHistoriaSolicitada, bPacienteNuevo As Boolean, lnIdAtencion As Long)
        
        oDOHistoriaSolicitada.idPaciente = oDOPaciente.idPaciente
        oDOHistoriaSolicitada.fechaSolicitud = Format(Now, sighEntidades.DevuelveFechaSoloFormato_DMY)
        oDOHistoriaSolicitada.horaSolicitud = Format(Now, "hh:mm")
        
        oDOHistoriaSolicitada.fechaRequerida = oDOCita.fecha
        oDOHistoriaSolicitada.horaRequerida = oDOCita.HoraInicio
        
        Select Case oDOPaciente.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            If bPacienteNuevo Then
                oDOHistoriaSolicitada.Observacion = "CITA CE: " + "Paciente nuevo - preparar folder - Fecha: " & oDOCita.fecha & " (" & oDOCita.HoraInicio & " - " & oDOCita.horaFin + ")"
            Else
                oDOHistoriaSolicitada.Observacion = "CITA CE: " + "Ubicar historia clinica - Fecha: " & oDOCita.fecha & " (" & oDOCita.HoraInicio & " - " & oDOCita.horaFin + ")"
            End If
        Case Else
            If bPacienteNuevo Then
                oDOHistoriaSolicitada.Observacion = "CITA CE: " + "Paciente nuevo - Crear Nro de Historia y preparar folder - Fecha: " & oDOCita.fecha & " (" & oDOCita.HoraInicio & " - " & oDOCita.horaFin + ")"
            Else
                oDOHistoriaSolicitada.Observacion = "CITA CE: " + "Crear Nro de Historia y preparar folder - Fecha: " & oDOCita.fecha & " (" & oDOCita.HoraInicio & " - " & oDOCita.horaFin + ")"
            End If
        End Select
        
        oDOHistoriaSolicitada.IdMotivo = 1
        oDOHistoriaSolicitada.IdServicio = oDOCita.IdServicio
        oDOHistoriaSolicitada.IdUsuarioAuditoria = oDOCita.IdUsuarioAuditoria
        oDOHistoriaSolicitada.IdMovimiento = 0
        oDOHistoriaSolicitada.idAtencion = lnIdAtencion
        
End Sub
Sub InicializarPrestamoAutomaticoEmerg(oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oDOHistoriaSolicitada As DOHistoriaSolicitada, bPacienteNuevo As Boolean)
        
        oDOHistoriaSolicitada.idPaciente = oDOPaciente.idPaciente
        oDOHistoriaSolicitada.fechaSolicitud = Format(Now, sighEntidades.DevuelveFechaSoloFormato_DMY)
        oDOHistoriaSolicitada.horaSolicitud = Format(Now, "hh:mm")
        
        oDOHistoriaSolicitada.fechaRequerida = oDoAtencion.FechaIngreso
        oDOHistoriaSolicitada.horaRequerida = oDoAtencion.HoraIngreso
        
        oDOHistoriaSolicitada.IdMotivo = 1
        oDOHistoriaSolicitada.IdServicio = oDoAtencion.idServicioIngreso
        oDOHistoriaSolicitada.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           
           oDOHistoriaSolicitada.Observacion = "ADMISION EMERGENCIA: " + IIf(bPacienteNuevo, "PACIENTE NUEVO", "") + " Fecha Ingreso: " & oDoAtencion.FechaIngreso
        
        oDOHistoriaSolicitada.idAtencion = oDoAtencion.idAtencion
        
End Sub
Sub InicializarPrestamoAutomaticoHosp(oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oDOHistoriaSolicitada As DOHistoriaSolicitada, bPacienteNuevo As Boolean)
        
        oDOHistoriaSolicitada.idPaciente = oDOPaciente.idPaciente
        oDOHistoriaSolicitada.fechaSolicitud = Format(Now, sighEntidades.DevuelveFechaSoloFormato_DMY)
        oDOHistoriaSolicitada.horaSolicitud = Format(Now, "hh:mm")
        
        oDOHistoriaSolicitada.fechaRequerida = oDoAtencion.FechaIngreso
        oDOHistoriaSolicitada.horaRequerida = oDoAtencion.HoraIngreso
        
        oDOHistoriaSolicitada.IdMotivo = 1
        oDOHistoriaSolicitada.IdServicio = oDoAtencion.idServicioIngreso
        oDOHistoriaSolicitada.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
        
        oDOHistoriaSolicitada.Observacion = "ADMISION HOSP: " + IIf(bPacienteNuevo, "PACIENTE NUEVO", "") + " Fecha Ingreso: " & oDoAtencion.FechaIngreso
        oDOHistoriaSolicitada.idAtencion = oDoAtencion.idAtencion
        
        Dim oBuscaHistoriaSolicitada As New SIGHNegocios.ReglasArchivoClinico
        Dim oRsTmp As New ADODB.Recordset
        Set oRsTmp = oBuscaHistoriaSolicitada.HistoriasSolicitadasSeleccionarPorIdAtencion(oDoAtencion.idAtencion)
        If oRsTmp.RecordCount > 0 Then
            oDOHistoriaSolicitada.IdHistoriaSolicitada = oRsTmp.Fields!IdHistoriaSolicitada
        End If
        Set oRsTmp = Nothing
        Set oBuscaHistoriaSolicitada = Nothing
End Sub

Function CitasModificar(oDOCita As doCita) As Boolean
Dim oConexion As New ADODB.Connection
Dim oCita As New Citas

    CitasModificar = False

    oConexion.Open sighEntidades.CadenaConexion
    Set oCita.Conexion = oConexion
    If oCita.Modificar(oDOCita) Then
        CitasModificar = True
    Else
        ms_MensajeError = oCita.MensajeError
    End If
    oConexion.Close

End Function


Function CitasSeleccionarPorId(IdCita As Long, oDOCita As doCita, oDOPaciente As doPaciente, oConexion As Connection) As Boolean
Dim oCita As New Citas
Dim oPaciente As New Pacientes
    CitasSeleccionarPorId = False
    Set oCita.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    oDOCita.IdCita = IdCita
    If oCita.SeleccionarPorId(oDOCita) Then
        oDOPaciente.idPaciente = oDOCita.idPaciente
        If oPaciente.SeleccionarPorId(oDOPaciente) Then
            CitasSeleccionarPorId = True
        End If
    End If
    ms_MensajeError = oCita.MensajeError
    Set oCita = Nothing
    Set oPaciente = Nothing
End Function
Function CitasSeleccionarPorPaciente(lidPaciente As Long, daFechaInicial As Date) As Recordset
Dim oConexion As New ADODB.Connection
Dim oCita As New Citas
Dim oPaciente As New Pacientes

    Set CitasSeleccionarPorPaciente = Nothing

    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient

    Set oCita.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set CitasSeleccionarPorPaciente = oCita.SeleccionarPorPacienteYFecha(lidPaciente, daFechaInicial)

    oConexion.Close

    ms_MensajeError = oCita.MensajeError
    Set oConexion = Nothing
    Set oCita = Nothing
    Set oPaciente = Nothing

End Function

'------------------------------------------------------------------------------------------------
'                            AdmisionCEAgregar
'------------------------------------------------------------------------------------------------
Function AdmisionCEAgregar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, _
                           oDOCita As doCita, oDoHistoria As DOHistoriaClinica, lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, _
                           oDiagnosticos As Collection, oProcedimientos As Collection, oExamenes As Collection, _
                           lIdHistoriaAnterior As Long, mo_FacturacionServicios As Collection, DOFacturacionPaquetesUltimo As DOFacturacionPaquetes, _
                           lbYaSeTransfirioHCdeUnServicioAotro As Boolean, lnIdTablaLISTBARITEMS As Long, _
                           lcNombrePc As String, lcObservacionesAuditoria As String, oDoSunasaPacientesHistoricos As DoSunasaPacientesHistoricos, _
                           mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
                             Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oDOHistoriaSolicitada As New DOHistoriaSolicitada
Dim oHistoriaSolicitada As New HistoriasSolicitadas
Dim oCita As New Citas
Dim oHistoria As New HistoriasClinicas
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oCatalogoServicios As New CatalogoServicios
Dim oFacturacionServicios As New FacturacionServicios
Dim oFactOrdenesServicio As New FactOrdenServicio
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oFacturacionServicioFinan As New FacturacionServicioFin
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oDOFacturacionServicio As New DOFacturacionServicios
Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oDOMovimientoHistoriaClinica As New DOMovimientoHistoriaClinica
Dim oMovimientosHistoriaClinica As New MovimientosHistoriaClinica
Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOProgramacionMedica As New DOProgramacionMedica, oProgramacionMedica As New ProgramacionMedica
Dim ml_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
Dim oBuscaCodigoNombre As New SIGHNegocios.ReglasComunes
Dim mo_ReglasArchivoClinico As New SIGHNegocios.ReglasArchivoClinico
Dim lcMinutosCita As String

Dim lnPrecioUnitario As Double
Dim lcCodigoNombre As String
Dim oRsTmp1 As New Recordset
Dim lcSql As String
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim lIdcuentaAtencion As Long
Dim rs As New Recordset
    Set rs = mo_ReglasFacturacion.CuentaAtencionSeleccionarUltimaPorIdPaciente(oDOPaciente.idPaciente)
    If rs.RecordCount = 0 Then
        lIdcuentaAtencion = 0
    Else
        lIdcuentaAtencion = rs!IdCuentaAtencion
    End If
    rs.Close
    
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.BeginTrans
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoriaSolicitada.Conexion = oConexion
    Set oCita.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oCatalogoServicios.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFacturacionServicioFinan.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oMovimientosHistoriaClinica.Conexion = oConexion
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    Set oProgramacionMedica.Conexion = oConexion
    
    bProcesoOK = True
    
    bPacienteNuevo = False
    mo_idOrdenPago = 0
    
    'Paciente nuevo
    If oDOPaciente.idPaciente = 0 Then
        bPacienteNuevo = True
        
        'crea la historia clinica, si es difrenete a manual
        If oDoHistoria.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
'            oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDoPaciente.IdTipoNumeracion)
            If lcBuscaParametro.SeleccionaFilaParametro(351) = "S" Then 'Requerimiento INSNSB, Actualizado por FCV 30032015
                oDoHistoria.NroHistoriaClinica = oDOPaciente.NroDocumento
            Else
                oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
            End If
        End If
        
        If oDoHistoria.NroHistoriaClinica = 0 Then
            If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
                Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionCEAgregar"
                bProcesoOK = False: GoTo Terminar
            End If
        End If
                
        'Agregar paciente
        oDOPaciente.IdTipoNumeracion = oDoHistoria.IdTipoNumeracion
        oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
        
        If Not oPaciente.Insertar(oDOPaciente) Then
            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
        Else
            If Not (oDOPacienteDatosAdd Is Nothing) Then
                oDOPacienteDatosAdd.idPaciente = oDOPaciente.idPaciente
            End If
            Call PacientesDatosAdicionalesPersonalesAgregar(oDOPacienteDatosAdd, oConexion)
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
                If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaManual Then
                    oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
                End If
                If oDoHistoria.NroHistoriaClinica = 0 Then
                    If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
                        Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionCEAgregar"
                        bProcesoOK = False: GoTo Terminar
                    End If
                End If
                oDoHistoria.NroHistoriaClinicaAnterior = lIdHistoriaAnterior
                oDoHistoria.IdTipoNumeracionAnterior = lIdTipoNumeracionAnterior
                
                If Not oHistoria.Insertar(oDoHistoria) Then
                    bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
                End If
                
                oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica

            End Select
        End Select
        
        If Not oPaciente.Modificar(oDOPaciente, True) Then
            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
        Else
            If Not (oDOPacienteDatosAdd Is Nothing) Then
                oDOPacienteDatosAdd.idPaciente = oDOPaciente.idPaciente
            End If
            Call PacientesDatosAdicionalesPersonalesAgregar(oDOPacienteDatosAdd, oConexion)
        End If
           
    End If
    '
    oDOCuentaAtencion.idPaciente = oDOPaciente.idPaciente
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    If Not oCuentaAtencion.Insertar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
        rs.Close
    End If
    'Sunasa
    If oDoSunasaPacientesHistoricos.NuevoSeguro = True Then
        oDoSunasaPacientesHistoricos.idPaciente = oDOPaciente.idPaciente
        If Not oSunasaPacientesHistoricos.Insertar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: ms_MensajeError = oSunasaPacientesHistoricos.MensajeError: GoTo Terminar
        End If
    Else
        oDoSunasaPacientesHistoricos.idPaciente = oDOPaciente.idPaciente
        If Not oSunasaPacientesHistoricos.Modificar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: ms_MensajeError = oSunasaPacientesHistoricos.MensajeError: GoTo Terminar
        End If
    End If
    oDoAtencion.idSunasaPacienteHistorico = oDoSunasaPacientesHistoricos.idSunasaPacienteHistorico
    '
    'IMPORTANTE!!!!!:    Aqui se crea ATENCION
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    oDoAtencion.IdCuentaAtencion = oDOCuentaAtencion.IdCuentaAtencion   'Se asocia a su atenci�n
    If Not oAtencion.Insertar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "A", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)    'ListBarItems.idListItem
    
    'Agregar solicitud de prestamo
    'If mo_ReglasComunes.ParametrosSeleccionarValorIntPorTipoYCodigo("INDICADOR", "IMPRIMIR_RECIBO") = 0 Then
        Select Case oDoHistoria.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            'InicializarPrestamoAutomaticoHosp oDOAtencion, oDOPAciente, oDOHistoriaSolicitada, bPacienteNuevo
            InicializarPrestamoAutomaticoCE oDOCita, oDOPaciente, oDOHistoriaSolicitada, bPacienteNuevo, oDoAtencion.idAtencion
            If Not oHistoriaSolicitada.Insertar(oDOHistoriaSolicitada) Then
                bProcesoOK = False: ms_MensajeError = oHistoriaSolicitada.MensajeError: GoTo Terminar
            End If
        End Select
    'End If
    
    
    
    'Agregar diagnosticos
    If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
            
    'IMPORTANTE AQUI SE AGREGA LA CITA
    oDOCita.idAtencion = oDoAtencion.idAtencion
    oDOCita.idPaciente = oDOPaciente.idPaciente
    If Not oCita.Insertar(oDOCita) Then
        bProcesoOK = False: ms_MensajeError = oCita.MensajeError: GoTo Terminar
    End If


    'Aqui se agrega automaticamente el costo de la CONSULTA, el costo de CARN� y FOLDER
    'que fueron almacenados en mo_FacturacionServicios
    'Crear orden de servicio
    'If oDoAtencion.idFuenteFinanciamiento = 3 Then
    Dim oDoFactOrdenServ As New DoFactOrdenServ
    With oDoFactOrdenServ
        .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
        .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
        .IdServicioPaciente = oDoAtencion.idServicioIngreso
        .IdEstadoFacturacion = 1               'Registrado
        .idPaciente = oDoAtencion.idPaciente
        .IdPuntoCarga = 6   'Admision de CE
        .IdTipoFinanciamiento = oDoAtencion.IdFormaPago             '(Contado,sis,soat,convenio,exonerado)
        .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
        .idUsuario = oDoAtencion.IdUsuarioAuditoria
        .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
        .fechaDespacho = .FechaCreacion
        .IdUsuarioDespacho = oDoAtencion.IdUsuarioAuditoria
    End With
    
    
    If Not oFactOrdenesServicio.Insertar(oDoFactOrdenServ) Then
        bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
    End If
    If ml_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oDoAtencion.IdFormaPago, oConexion) = True Then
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
    ms_MensajeError = ""
    For Each oDOFacturacionServicio In mo_FacturacionServicios
        lnPrecioUnitario = 0
        oDoCatalogoServicioHosp.PrecioUnitario = 0
        'Despachos    (precio=contado)
        lnPrecioUnitario = 0
        oDoCatalogoServicioHosp.PrecioUnitario = 0
        If oDOFacturacionServicio.idproducto > 0 Then
            Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(oDOFacturacionServicio.idproducto, oDoAtencion.IdFormaPago)
            If oDoCatalogoServicioHosp.PrecioUnitario = 0 And oDoCatalogoServicioHosp.SeUsaSinPrecio = False Then
               lcCodigoNombre = oBuscaCodigoNombre.DevuelveNombreMedicamentoOServicioSegunId(oDOFacturacionServicio.idproducto, sghServicio)
               ms_MensajeError = "Tiene problemas con el ID SERVICIO: " & oDOFacturacionServicio.idproducto & " " & lcCodigoNombre & " (parametros)" & Chr(13) & "para el Producto/Plan: " & oDoAtencion.IdFormaPago & Chr(13) & "...consulte al ADMINISTRADOR DEL SISTEMA...."
               bProcesoOK = False: GoTo Terminar
            Else
               lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
            End If
           ' If oDoCatalogoServicioHos p.PrecioUnitario > 0 Then
                lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
                With oDoFacturacionServicioDesp
                    .cantidad = oDOFacturacionServicio.cantidad
                    .idorden = oDoFactOrdenServ.idorden
                    .idproducto = oDOFacturacionServicio.idproducto
                    .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                    .Precio = lnPrecioUnitario
                    .total = oDOFacturacionServicio.cantidad * lnPrecioUnitario
                    .idReceta = 0 '16092017 PJLLE
                    
                End With
                If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                       bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                End If
                Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(oDOFacturacionServicio.idproducto, oDoAtencion.IdFormaPago)
                If ml_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oDoAtencion.IdFormaPago, oConexion) = True Then
                   '***********Contado ***********
                   With oDoFacturacionServicioPagos
                       .cantidad = oDOFacturacionServicio.cantidad
                       .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                       .idproducto = oDOFacturacionServicio.idproducto
                       .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                       .Precio = lnPrecioUnitario
                       .total = oDOFacturacionServicio.cantidad * lnPrecioUnitario
                   End With
                   If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                       bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                   End If
                   mo_idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                Else
                   '***********Sis,Soat,exoneracion, convenio ***********
                   With oDoFacturacionServicioFinanc
                       .CantidadFinanciada = oDOFacturacionServicio.cantidad
                       .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                       .idorden = oDoFactOrdenServ.idorden
                       .idproducto = oDOFacturacionServicio.idproducto
                       .IdTipoFinanciamiento = oDoAtencion.IdFormaPago
                       .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                       .IdUsuarioAutoriza = oDoAtencion.IdUsuarioAuditoria
                       .PrecioFinanciado = lnPrecioUnitario
                       .TotalFinanciado = oDOFacturacionServicio.cantidad * lnPrecioUnitario
                       .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
                   End With
                   If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
                       bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                   End If
                End If
            'End If
        End If
    Next
   ' End If
    
'    Dim oDoFactOrdenServCE As New DoFactOrdenServ
'    Dim orden As Long
'    With oDoFactOrdenServCE
'        .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
'        .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
'        .IdServicioPaciente = oDoAtencion.idServicioIngreso
'        .IdEstadoFacturacion = 1               'Registrado
'        .idPaciente = oDoAtencion.idPaciente
'        .IdPuntoCarga = 6   'Admision de CE
'        .IdTipoFinanciamiento = oDoAtencion.IdFormaPago             '(Contado,sis,soat,convenio,exonerado)
'        .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
'        .idUsuario = oDoAtencion.IdUsuarioAuditoria
'        .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
'        .fechaDespacho = .FechaCreacion
'        .IdUsuarioDespacho = oDoAtencion.IdUsuarioAuditoria
'    End With
'
'    If ml_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oDoAtencion.IdFormaPago, oConexion) = True Then
'
'       mo_idOrdenPago = oFactOrdenesServicio.InsertarCE(oDoFactOrdenServCE, oDoAtencion.idFuenteFinanciamiento)
'
'    Else
'
'          orden = oFactOrdenesServicio.InsertarSeguro(oDoFactOrdenServCE)
'
'
'    End If
    '********************Actualiza Paquete (si fuese el Caso)***************
    
    
    
    
    lbYaSeTransfirioHCdeUnServicioAotro = False
    If DOFacturacionPaquetesUltimo.IdComprobantePago > 0 Then
        If FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto(DOFacturacionPaquetesUltimo.idproducto, _
                                 oDoAtencion.IdCuentaAtencion, DOFacturacionPaquetesUltimo.IdComprobantePago, _
                                 DOFacturacionPaquetesUltimo.idOrdenPago, True, oConexion) = False Then
           bProcesoOK = False:  GoTo Terminar
        End If
        'actualiza IdPaciente en Boleta
        If CajaComprobantesPagoActualizaXpacienteYComprobante(oDoAtencion.idPaciente, _
                              DOFacturacionPaquetesUltimo.IdComprobantePago, False, oConexion) = False Then
           bProcesoOK = False:  GoTo Terminar
        End If
        'Agrega MOVIMIENTO DE ARCHIVO si no esta la Historia ubicada en Archivo Clinico}
        Set oRsTmp1 = mo_ReglasArchivoClinico.MovimientosHistoriaClinicaSeleccionaUltimoMovimientoPorPaciente(oDoAtencion.idPaciente)
        If oRsTmp1.RecordCount > 0 Then
            If oRsTmp1.Fields!idServicioDestino <> oBuscaCodigoNombre.ParametrosIdServicioArchivoClinico Then
                oDOMovimientoHistoriaClinica.idPaciente = oDoAtencion.idPaciente
                oDOMovimientoHistoriaClinica.FechaMovimiento = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                oDOMovimientoHistoriaClinica.IdMotivo = 7     'Transferencia
                oDOMovimientoHistoriaClinica.IdServicioOrigen = oRsTmp1.Fields!idServicioDestino
                oDOMovimientoHistoriaClinica.idServicioDestino = oDoAtencion.idServicioIngreso
                oDOMovimientoHistoriaClinica.IdEmpleadoArchivo = oDoAtencion.IdUsuarioAuditoria
                oDOMovimientoHistoriaClinica.IdEmpleadoTransporte = oDoAtencion.IdUsuarioAuditoria
                oDOMovimientoHistoriaClinica.IdEmpleadoRecepcion = oDoAtencion.IdUsuarioAuditoria
                oDOMovimientoHistoriaClinica.IdGrupoMovimiento = 1
                oDOMovimientoHistoriaClinica.idAtencion = oDoAtencion.idAtencion
                If Not oMovimientosHistoriaClinica.Insertar(oDOMovimientoHistoriaClinica) Then
                    bProcesoOK = False: ms_MensajeError = oMovimientosHistoriaClinica.MensajeError: GoTo Terminar
                End If
                lbYaSeTransfirioHCdeUnServicioAotro = True
            End If
        End If
        oRsTmp1.Close
    End If
    'datos adicionales
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    If Not oAtencionesDatosAdicionales.Insertar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    If mo_DoAtencionDatosAdicionales.idSiaSis > 0 Then
       Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "A", oDoAtencion.IdCuentaAtencion, "FUA", oConexion, 1345, lcNombrePc, "Cod.Prestacion FUA: " & mo_DoAtencionDatosAdicionales.FuaCodigoPrestacion & " N� Cuenta: " & oDoAtencion.IdCuentaAtencion)
    End If
    'Cupo Adicional
    If oDOCita.EsCitaAdicional = True Then
       oDOProgramacionMedica.idProgramacion = oDOCita.idProgramacion
       If Not oProgramacionMedica.SeleccionarPorId(oDOProgramacionMedica) Then
            bProcesoOK = False: ms_MensajeError = oProgramacionMedica.MensajeError: GoTo Terminar
       End If
       oDOProgramacionMedica.IdUsuarioAuditoria = oDOCita.IdUsuarioAuditoria
       oDOProgramacionMedica.horaFin = oDOCita.horaFin
'       If Not oProgramacionMedica.modificar(oDOProgramacionMedica) Then
       If Not oProgramacionMedica.ModificarHoraFinPorCitaAdicional(oDOProgramacionMedica) Then
            bProcesoOK = False: ms_MensajeError = oProgramacionMedica.MensajeError: GoTo Terminar
        End If
    End If
    
      'GR 04012018
    If Not oAtencionesDatosAdicionales.AgregarDatosAdicionalesNroexp(mo_DoAtencionDatosAdicionales) Then
         bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    
     'GR 16012018
    If Not oCita.AgregarFechaReferenciaCita(oDOCita) Then
         bProcesoOK = False: ms_MensajeError = oCita.MensajeError: GoTo Terminar
    End If
    
    
    
Terminar:
    If bProcesoOK Then
        AdmisionCEAgregar = True
        oConexion.CommitTrans
    Else
        AdmisionCEAgregar = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oDOHistoriaSolicitada = Nothing
    Set oHistoriaSolicitada = Nothing
    Set oCita = Nothing
    Set oHistoria = Nothing
    Set oAtencionesDx = Nothing
    Set oCatalogoServicios = Nothing
    Set oFacturacionServicios = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oFacturacionServicioFinan = Nothing
    Set oFactServicioPagos = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oDoFacturacionServicioFinanc = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oDOFacturacionServicio = Nothing
    Set oDoCatalogoServicioHosp = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set ml_ReglasFacturacion = Nothing
    Set oBuscaCodigoNombre = Nothing
    Set oDOMovimientoHistoriaClinica = Nothing
    Set oMovimientosHistoriaClinica = Nothing
    Set oRsTmp1 = Nothing
    Set mo_ReglasArchivoClinico = Nothing
    Set oSunasaPacientesHistoricos = Nothing
    Set oAtencionesDatosAdicionales = Nothing
    Set oDOProgramacionMedica = Nothing
    Set oProgramacionMedica = Nothing
   ' Set oDoFactOrdenServCE = Nothing
End Function

Function AdmisionCEModificar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, _
                             oDOCita As doCita, oDoHistoria As DOHistoriaClinica, _
                             lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, oDiagnosticos As Collection, _
                             oProcedimientos As Collection, oExamenes As Collection, lIdHistoriaAnterior As Long, _
                             mo_FacturacionServicios As Collection, mo_FacturacionServiciosAEliminar As Collection, _
                             DOFacturacionPaquetesUltimo As DOFacturacionPaquetes, _
                             DOFacturacionPaquetesAnterior As DOFacturacionPaquetes, _
                             lbYaSeTransfirioHCdeUnServicioAotro As Boolean, lnIdTablaLISTBARITEMS As Long, _
                             lcNombrePc As String, lcObservacionesAuditoria As String, _
                             oDoSunasaPacientesHistoricos As DoSunasaPacientesHistoricos, _
                             mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
                             lbNecesitaCrearDatosEnTablasFacturacion As Boolean, _
                             Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oDOHistoriaSolicitada As New DOHistoriaSolicitada
Dim oHistoriaSolicitada As New HistoriasSolicitadas
Dim oCita As New Citas
Dim bProcesoOK As Boolean
Dim oHistoria As New HistoriasClinicas
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oFacturacionServicios As New FacturacionServicios
Dim oCatalogoServicios As New CatalogoServicios
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oFacturacionServicioFinan As New FacturacionServicioFin
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oDOFacturacionServicio As DOFacturacionServicios
Dim oDoFactOrdenServ As New DoFactOrdenServ
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oDOMovimientoHistoriaClinica As New DOMovimientoHistoriaClinica
Dim oMovimientosHistoriaClinica As New MovimientosHistoriaClinica
Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oRsTmp As New Recordset
Dim oRsTmp1 As New Recordset
Dim lcCodigoNombre As String
Dim lnPrecioUnitario As Double
Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
Dim ml_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
Dim mo_ReglasArchivoClinico As New SIGHNegocios.ReglasArchivoClinico
Dim oBuscaCodigoNombre As New SIGHNegocios.ReglasComunes
Dim lcSql As String

    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoriaSolicitada.Conexion = oConexion
    Set oCita.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    Set oCatalogoServicios.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFacturacionServicioFinan.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oMovimientosHistoriaClinica.Conexion = oConexion
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    
    'Agregar historia clinica (Si es tenia historia temporal y ahora tiene historia definitiva)
    Select Case lIdTipoNumeracionAnterior
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        If lIdTipoNumeracionAnterior = sghHistoriaDefinitivaManual Then
            If Not oHistoria.Modificar(oDoHistoria) Then
            End If
        End If
        
    Case Else
        
        'Si era temporal y ahora es definitiva => Genera y agrega la historia
        Select Case oDoHistoria.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            
            If oDoHistoria.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
                oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
            End If
            
            If oDoHistoria.NroHistoriaClinica = 0 Then
                If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
                    Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionCEAgregar"
                    bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
                End If
            End If
            
            oDoHistoria.NroHistoriaClinicaAnterior = lIdHistoriaAnterior
            oDoHistoria.IdTipoNumeracionAnterior = lIdTipoNumeracionAnterior
            
            oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
            If Not oHistoria.Insertar(oDoHistoria) Then
                bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
            End If
        End Select
    End Select
    
    If Not oPaciente.Modificar(oDOPaciente, True) Then
        bProcesoOK = False: GoTo Terminar
    Else
        If Not (oDOPacienteDatosAdd Is Nothing) Then
            oDOPacienteDatosAdd.idPaciente = oDOPaciente.idPaciente
        End If
        Call PacientesDatosAdicionalesPersonalesAgregar(oDOPacienteDatosAdd, oConexion)
    End If
    'Sunasa
    oDoSunasaPacientesHistoricos.idPaciente = oDOPaciente.idPaciente
    If oDoSunasaPacientesHistoricos.NuevoSeguro = True Then
        If Not oSunasaPacientesHistoricos.Insertar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: ms_MensajeError = oSunasaPacientesHistoricos.MensajeError: GoTo Terminar
        End If
    Else
        If Not oSunasaPacientesHistoricos.Modificar(oDoSunasaPacientesHistoricos) Then
            bProcesoOK = False: ms_MensajeError = oSunasaPacientesHistoricos.MensajeError: GoTo Terminar
        End If
    End If
    oDoAtencion.idSunasaPacienteHistorico = oDoSunasaPacientesHistoricos.idSunasaPacienteHistorico
    '
    'Modificar atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    If lnIdTablaLISTBARITEMS = 103 Then
        oDoAtencion.HoraEgreso = lcBuscaParametro.RetornaHoraServidorSQL
        oDoAtencion.fechaEgreso = oDOCita.fecha
    'Else
    '    oDoAtencion.HoraEgreso = "__/__"
    '    oDoAtencion.FechaEgreso = 0
    End If
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)   'ListBarItems.idListItem
    '
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    
    If oDoAtencion.IdEstadoAtencion = sghEstadoTabla.sghAnulado Then
        If Not oHistoriaSolicitada.EliminarPorCita(oDOCita) Then
            bProcesoOK = False: ms_MensajeError = oHistoriaSolicitada.MensajeError: GoTo Terminar
        End If
    End If
    
    'Agregar diagnosticos
    If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDx.MensajeError: GoTo Terminar
    End If
            
    'Modificar Cita
    oDOCita.idAtencion = oDoAtencion.idAtencion
    oDOCita.idPaciente = oDOPaciente.idPaciente
    oDOCita.horaSolicitud = oDOCita.horaSolicitud ' GR 16012018
    oDOCita.fechaSolicitud = Format(Now, sighEntidades.DevuelveFechaSoloFormato_DMY)
    If oDoAtencion.IdEstadoAtencion = sghEstadoTabla.sghAnulado Then
        If Not oCita.Eliminar(oDOCita) Then
            bProcesoOK = False: ms_MensajeError = oCita.MensajeError: GoTo Terminar
        End If
    Else
        If Not oCita.Modificar(oDOCita) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End If
    
    '*************************Servicios***********************
    'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion}
    If lbNecesitaCrearDatosEnTablasFacturacion = True Then
        Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioPagosPorIdCuentaAtencion(oDoAtencion.IdCuentaAtencion)
        If oRsTmp.RecordCount > 0 Then
           oRsTmp.MoveFirst
           Do While Not oRsTmp.EOF
                 If oRsTmp.Fields!IdPuntoCarga = 6 Then    'admision consulta externa
                    oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                    oDoFacturacionServicioFinanc.idorden = oRsTmp.Fields!idorden
                    oDoFacturacionServicioDesp.idorden = oRsTmp.Fields!idorden
                    If oRsTmp.Fields!IdEstadoFacturacion = 1 Then
                         oDOFactOrdenServicioPagos.idorden = oRsTmp.Fields!idorden
                         oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp.Fields!idOrdenPago
                         oDoFacturacionServicioPagos.idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                         If Not oFacturacionServicioPagos.Eliminar(oDoFacturacionServicioPagos) Then
                            bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                         End If
                         If Not oFactServicioPagos.Eliminar(oDOFactOrdenServicioPagos) Then
                            bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                         End If
                    End If
                    If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                       bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                    End If
                    If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                       bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                    End If
                 End If
                 oRsTmp.MoveNext
           Loop
        Else
           Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioFiltraPorIdCuenta(oDoAtencion.IdCuentaAtencion)
           If oRsTmp.RecordCount > 0 Then
                oRsTmp.MoveFirst
                Do While Not oRsTmp.EOF
                      If oRsTmp.Fields!IdPuntoCarga = 6 Then    'admision consulta externa
                            oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                            oDoFacturacionServicioFinanc.idorden = oRsTmp.Fields!idorden
                            oDoFacturacionServicioDesp.idorden = oRsTmp.Fields!idorden
                            If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                               bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                            End If
                            If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                               bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                            End If
                      
                      End If
                      oRsTmp.MoveNext
                Loop
           Else
                Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioSeleccionarPorIdCuenta(oDoAtencion.IdCuentaAtencion)
                If oRsTmp.RecordCount > 0 Then
                   oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                End If
           End If
        End If
        oRsTmp.Close
        Set oRsTmp = Nothing
        If lnIdTablaLISTBARITEMS <> 103 Then    '103=atencion pacientes ce
            If ml_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oDoAtencion.IdFormaPago, oConexion) = True Then
               '***********Contado ***********
                With oDOFactOrdenServicioPagos
                    .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                    .IdEstadoFacturacion = 1   'Registrado
                    .idorden = oDoFactOrdenServ.idorden
                    .idUsuario = oDoAtencion.IdUsuarioAuditoria
                    .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                End With
                If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
                    bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                End If
            End If
            For Each oDOFacturacionServicio In mo_FacturacionServicios
                lnPrecioUnitario = 0
                oDoCatalogoServicioHosp.PrecioUnitario = 0
                If oDOFacturacionServicio.idproducto > 0 Then
                    'Despachos
                    lnPrecioUnitario = 0
                    oDoCatalogoServicioHosp.PrecioUnitario = 0
                    Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(oDOFacturacionServicio.idproducto, oDoAtencion.IdFormaPago)
                    If oDoCatalogoServicioHosp.PrecioUnitario = 0 And oDoCatalogoServicioHosp.SeUsaSinPrecio = False Then
                        lcCodigoNombre = oBuscaCodigoNombre.DevuelveNombreMedicamentoOServicioSegunId(oDOFacturacionServicio.idproducto, sghServicio)
                        ms_MensajeError = "Tiene problemas con el ID SERVICIO: " & lcCodigoNombre & Chr(13) & "para el PRODUCTO/PLAN: " & oDoAtencion.IdFormaPago & Chr(13) & "...consulte al ADMINISTRADOR DEL SISTEMA...."
                        bProcesoOK = False: GoTo Terminar
                    Else
                        lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
                        With oDoFacturacionServicioDesp
                            .cantidad = oDOFacturacionServicio.cantidad
                            .idorden = oDoFactOrdenServ.idorden
                            .idproducto = oDOFacturacionServicio.idproducto
                            .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            .Precio = lnPrecioUnitario
                            .total = oDOFacturacionServicio.cantidad * lnPrecioUnitario
                            .idReceta = 0
                            
                        End With
                        If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                               bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                        End If
                        Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(oDOFacturacionServicio.idproducto, oDoAtencion.IdFormaPago)
                        If ml_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oDoAtencion.IdFormaPago, oConexion) = True Then
                           '***********Contado ***********
                           With oDoFacturacionServicioPagos
                               .cantidad = oDOFacturacionServicio.cantidad
                               .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                               .idproducto = oDOFacturacionServicio.idproducto
                               .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                               .Precio = lnPrecioUnitario
                               .total = oDOFacturacionServicio.cantidad * lnPrecioUnitario
                           End With
                           If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                               bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                           End If
                        Else
                           '***********Sis,Soat,exoneracion, convenio ***********
                           With oDoFacturacionServicioFinanc
                               .CantidadFinanciada = oDOFacturacionServicio.cantidad
                               .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                               .idorden = oDoFactOrdenServ.idorden
                               .idproducto = oDOFacturacionServicio.idproducto
                               .IdTipoFinanciamiento = oDoAtencion.IdFormaPago
                               .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                               .IdUsuarioAutoriza = oDoAtencion.IdUsuarioAuditoria
                               .PrecioFinanciado = lnPrecioUnitario
                               .TotalFinanciado = oDOFacturacionServicio.cantidad * lnPrecioUnitario
                               .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
                           End With
                           If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
                               bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                           End If
                        End If
                    End If
                End If
            Next
        End If
    End If
    'Actualiza Paquete (si fuese el Caso)
    lbYaSeTransfirioHCdeUnServicioAotro = False
    If DOFacturacionPaquetesUltimo.IdComprobantePago > 0 And DOFacturacionPaquetesUltimo.IdComprobantePago <> DOFacturacionPaquetesAnterior.IdComprobantePago Then
        If FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto(DOFacturacionPaquetesUltimo.idproducto, _
                              oDoAtencion.IdCuentaAtencion, DOFacturacionPaquetesUltimo.IdComprobantePago, _
                              DOFacturacionPaquetesUltimo.idOrdenPago, True, oConexion) = False Then
           bProcesoOK = False:  GoTo Terminar
        End If
        'actualiza IdPaciente en Boleta
        If CajaComprobantesPagoActualizaXpacienteYComprobante(oDoAtencion.idPaciente, _
                                        DOFacturacionPaquetesUltimo.IdComprobantePago, False, oConexion) = False Then
           bProcesoOK = False:  GoTo Terminar
        End If
        'Agrega MOVIMIENTO DE ARCHIVO si no esta la Historia ubicada en Archivo Clinico}
        Set oRsTmp1 = mo_ReglasArchivoClinico.MovimientosHistoriaClinicaSeleccionaUltimoMovimientoPorPaciente(oDoAtencion.idPaciente)
        If oRsTmp1.RecordCount > 0 Then
            If oRsTmp1.Fields!idServicioDestino <> oBuscaCodigoNombre.ParametrosIdServicioArchivoClinico Then
                oDOMovimientoHistoriaClinica.idPaciente = oDoAtencion.idPaciente
                oDOMovimientoHistoriaClinica.FechaMovimiento = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                oDOMovimientoHistoriaClinica.IdMotivo = 7    'Transferencia
                oDOMovimientoHistoriaClinica.IdServicioOrigen = oRsTmp1.Fields!idServicioDestino
                oDOMovimientoHistoriaClinica.idServicioDestino = oDoAtencion.idServicioIngreso
                oDOMovimientoHistoriaClinica.IdEmpleadoArchivo = oDoAtencion.IdUsuarioAuditoria
                oDOMovimientoHistoriaClinica.IdEmpleadoTransporte = oDoAtencion.IdUsuarioAuditoria
                oDOMovimientoHistoriaClinica.IdEmpleadoRecepcion = oDoAtencion.IdUsuarioAuditoria
                oDOMovimientoHistoriaClinica.IdGrupoMovimiento = 1
                oDOMovimientoHistoriaClinica.idAtencion = oDoAtencion.idAtencion
                If Not oMovimientosHistoriaClinica.Insertar(oDOMovimientoHistoriaClinica) Then
                    bProcesoOK = False: ms_MensajeError = oMovimientosHistoriaClinica.MensajeError: GoTo Terminar
                End If
                lbYaSeTransfirioHCdeUnServicioAotro = True
            End If
        End If
        oRsTmp1.Close
    End If
    'Blanquea Dato de "AtencionId" del anterior Boleta grabada por error
    If DOFacturacionPaquetesAnterior.IdComprobantePago > 0 And DOFacturacionPaquetesUltimo.IdComprobantePago <> DOFacturacionPaquetesAnterior.IdComprobantePago Then
        If FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto(DOFacturacionPaquetesAnterior.idproducto, _
                                 0, DOFacturacionPaquetesAnterior.IdComprobantePago, _
                                 DOFacturacionPaquetesAnterior.idOrdenPago, True, oConexion) = False Then
           bProcesoOK = False:  GoTo Terminar
        End If
        'actualiza IdPaciente en Boleta
        If CajaComprobantesPagoActualizaXpacienteYComprobante(0, _
                              DOFacturacionPaquetesAnterior.IdComprobantePago, True, oConexion) = False Then
           bProcesoOK = False:  GoTo Terminar
        End If
    End If
    'datos adicionales
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    If Not oAtencionesDatosAdicionales.Modificar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    If mo_DoAtencionDatosAdicionales.idSiaSis > 0 Then
       Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.IdCuentaAtencion, "FUA", oConexion, 1345, lcNombrePc, "Cod.Prestacion FUA " & mo_DoAtencionDatosAdicionales.FuaCodigoPrestacion & " Cta: " & oDoAtencion.IdCuentaAtencion)
    End If
    
    
    'GR 04012018
    If Not oAtencionesDatosAdicionales.AgregarDatosAdicionalesNroexp(mo_DoAtencionDatosAdicionales) Then
         bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    
     If Not oCita.AgregarFechaReferenciaCita(oDOCita) Then
         bProcesoOK = False: ms_MensajeError = oCita.MensajeError: GoTo Terminar
    End If
    '
Terminar:
    If bProcesoOK Then
        AdmisionCEModificar = True
        oConexion.CommitTrans
    Else
        AdmisionCEModificar = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oDOHistoriaSolicitada = Nothing
    Set oHistoriaSolicitada = Nothing
    Set oCita = Nothing
    Set oHistoria = Nothing
    Set oAtencionesDx = Nothing
    Set oFacturacionServicios = Nothing
    Set oCatalogoServicios = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oFacturacionServicioFinan = Nothing
    Set oFactServicioPagos = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oDoFacturacionServicioFinanc = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oDOFacturacionServicio = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oBuscaCodigoNombre = Nothing
    Set oDoCatalogoServicioHosp = Nothing
    Set ml_ReglasFacturacion = Nothing
    Set oRsTmp1 = Nothing
    Set oRsTmp = Nothing
    Set oDOMovimientoHistoriaClinica = Nothing
    Set oMovimientosHistoriaClinica = Nothing
    Set mo_ReglasArchivoClinico = Nothing
    Set oSunasaPacientesHistoricos = Nothing
    Set oAtencionesDatosAdicionales = Nothing
End Function

Function AdmisionCEAnular(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, _
                          oDOCita As doCita, oDoHistoria As DOHistoriaClinica, _
                          lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, oDiagnosticos As Collection, _
                          oProcedimientos As Collection, oExamenes As Collection, lIdHistoriaAnterior As Long, _
                          mo_FacturacionServicios As Collection, mo_FacturacionServiciosAEliminar As Collection, _
                          DOFacturacionPaquetesAnterior As DOFacturacionPaquetes, lnIdTablaLISTBARITEMS As Long, _
                          lcNombrePc As String, lcObservacionesAuditoria As String, oEpisodioClinico As EpisodioClinico) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oDOHistoriaSolicitada As New DOHistoriaSolicitada
Dim oHistoriaSolicitada As New HistoriasSolicitadas
Dim oCita As New Citas
Dim bProcesoOK As Boolean
Dim oHistoria As New HistoriasClinicas
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oFacturacionServicios As New FacturacionServicios
Dim oCatalogoServicios As New CatalogoServicios
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oFacturacionServicioFinan As New FacturacionServicioFin
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oDOFacturacionServicio As DOFacturacionServicios
Dim oDoFactOrdenServ As New DoFactOrdenServ
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oHistoriasSolicitadas As New HistoriasSolicitadas
Dim oDOMovimientoHistoriaClinica As New DOMovimientoHistoriaClinica
Dim oMovimientosHistoriaClinica As New MovimientosHistoriaClinica
Dim mo_ReglasArchivoClinico As New SIGHNegocios.ReglasArchivoClinico
Dim oDOProgramacionMedica As New DOProgramacionMedica, oProgramacionMedica As New ProgramacionMedica
Dim oDoAtencionesEpisodiosCab As New DoAtencionesEpisodiosCab, oAtencionesEpisodiosCab As New AtencionesEpisodiosCab
Dim oDoAtencionesEpisodiosDet As New DoAtencionesEpisodiosDet, oAtencionesEpisodiosDet As New AtencionesEpisodiosDet
Dim oRsTmp As New Recordset
Dim oRsTmp1 As New Recordset
Dim lcSql As String

    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoriaSolicitada.Conexion = oConexion
    Set oCita.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    Set oCatalogoServicios.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFacturacionServicioFinan.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oMovimientosHistoriaClinica.Conexion = oConexion
    Set oProgramacionMedica.Conexion = oConexion
    Set oAtencionesEpisodiosCab.Conexion = oConexion
    Set oAtencionesEpisodiosDet.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    
    
    'Modificar atencion
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "E", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)   'ListBarItems.idListItem
    '
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    'Eliminar solicitud historias
    If Not oHistoriaSolicitada.EliminarPorCita(oDOCita) Then
        bProcesoOK = False: ms_MensajeError = oHistoriasSolicitadas.MensajeError: GoTo Terminar
    End If
    '
    If Not oCita.Eliminar(oDOCita) Then
        bProcesoOK = False: ms_MensajeError = oCita.MensajeError: GoTo Terminar
    End If
    '
    '*************************Servicios***********************
    'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion}
    Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioPagosPorIdCuentaAtencion(oDoAtencion.IdCuentaAtencion)
    If oRsTmp.RecordCount > 0 Then
       oRsTmp.MoveFirst
       Do While Not oRsTmp.EOF
             If oRsTmp.Fields!IdPuntoCarga = 6 Then    'admision consulta externa
                oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                oDoFacturacionServicioFinanc.idorden = oRsTmp.Fields!idorden
                oDoFacturacionServicioDesp.idorden = oRsTmp.Fields!idorden
                If oRsTmp.Fields!IdEstadoFacturacion = 1 Then
                     oDOFactOrdenServicioPagos.idorden = oRsTmp.Fields!idorden
                     oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp.Fields!idOrdenPago
                     oDoFacturacionServicioPagos.idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                     If Not oFacturacionServicioPagos.Eliminar(oDoFacturacionServicioPagos) Then
                        bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                     End If
                     If Not oFactServicioPagos.Eliminar(oDOFactOrdenServicioPagos) Then
                        bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                     End If
                End If
                If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                   bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                End If
                If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                   bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                End If
             End If
             oRsTmp.MoveNext
       Loop
    End If
    oRsTmp.Close
    'Blanquea Dato de "AtencionId" de la Boleta
    If DOFacturacionPaquetesAnterior.IdComprobantePago > 0 Then
        If FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto(DOFacturacionPaquetesAnterior.idproducto, _
                                 0, DOFacturacionPaquetesAnterior.IdComprobantePago, _
                                 DOFacturacionPaquetesAnterior.idOrdenPago, False, oConexion) = False Then
           bProcesoOK = False:  GoTo Terminar
        End If
        'actualiza IdPaciente en Boleta

        If CajaComprobantesPagoActualizaXpacienteYComprobante(0, _
                              DOFacturacionPaquetesAnterior.IdComprobantePago, True, oConexion) = False Then
           bProcesoOK = False:  GoTo Terminar
        End If
        'Elimina MOVIMIENTO DE ARCHIVO (si corresponde al Servicio de Ingreso}
        Set oRsTmp1 = mo_ReglasArchivoClinico.MovimientosHistoriaClinicaSeleccionaUltimoMovimientoPorPaciente(oDoAtencion.idPaciente)
        If oRsTmp1.RecordCount > 0 Then
            If oRsTmp1.Fields!idServicioDestino = oDoAtencion.idServicioIngreso Then
                oDOMovimientoHistoriaClinica.IdMovimiento = oRsTmp1.Fields!IdMovimiento
                oDOMovimientoHistoriaClinica.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                If Not oMovimientosHistoriaClinica.Eliminar(oDOMovimientoHistoriaClinica) Then
                    bProcesoOK = False: ms_MensajeError = oMovimientosHistoriaClinica.MensajeError: GoTo Terminar
                End If
            End If
        End If
        oRsTmp1.Close
    End If
    'Cupo Adicional
    If oDOCita.EsCitaAdicional = True Then
       oDOProgramacionMedica.idProgramacion = oDOCita.idProgramacion
       If Not oProgramacionMedica.SeleccionarPorId(oDOProgramacionMedica) Then
            bProcesoOK = False: ms_MensajeError = oProgramacionMedica.MensajeError: GoTo Terminar
       End If
'       If oDOProgramacionMedica.horaFin = oDOCita.horaFin Then
'            oDOProgramacionMedica.IdUsuarioAuditoria = oDOCita.IdUsuarioAuditoria
'            oDOProgramacionMedica.horaFin = oDOCita.horaInicio
'            If Not oProgramacionMedica.modificar(oDOProgramacionMedica) Then
'                 bProcesoOK = False: ms_MensajeError = oProgramacionMedica.MensajeError: GoTo Terminar
'            End If
'       Else
'            bProcesoOK = False: ms_MensajeError = "S�lo se puede eliminar la �ltima CITA ADICIONAL": GoTo Terminar
'       End If
        'mgaray20141021
       oDOProgramacionMedica.IdUsuarioAuditoria = oDOCita.IdUsuarioAuditoria
       If oDOProgramacionMedica.horaFin = oDOCita.horaFin Then
            oDOProgramacionMedica.horaFin = oDOCita.HoraInicio
'       Else
'            bProcesoOK = False: ms_MensajeError = "S�lo se puede eliminar la �ltima CITA ADICIONAL": GoTo Terminar
       End If
       If Not oProgramacionMedica.ModificarHoraFinPorCitaAdicional(oDOProgramacionMedica) Then
             bProcesoOK = False: ms_MensajeError = oProgramacionMedica.MensajeError: GoTo Terminar
        End If
    End If
    '
    'Episodio Clinico
    ms_MensajeError = EpisodioClinicoActualizar(oEpisodioClinico, oDoAtencionesEpisodiosCab, oAtencionesEpisodiosCab, _
                                                oDoAtencionesEpisodiosDet, oAtencionesEpisodiosDet, oDoAtencion, _
                                                oConexion, sghEliminar)
    If ms_MensajeError <> "" Then
       bProcesoOK = False: GoTo Terminar
    End If
    '
Terminar:
    If bProcesoOK Then
        AdmisionCEAnular = True
        oConexion.CommitTrans
    Else
        AdmisionCEAnular = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oRsTmp = Nothing
    Set oRsTmp1 = Nothing
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oDOHistoriaSolicitada = Nothing
    Set oHistoriaSolicitada = Nothing
    Set oCita = Nothing
    Set oHistoria = Nothing
    Set oAtencionesDx = Nothing
    Set oFacturacionServicios = Nothing
    Set oCatalogoServicios = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oFacturacionServicioFinan = Nothing
    Set oFactServicioPagos = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oDoFacturacionServicioFinanc = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oDOFacturacionServicio = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oDOMovimientoHistoriaClinica = Nothing
    Set oMovimientosHistoriaClinica = Nothing
    Set mo_ReglasArchivoClinico = Nothing
    Set oDOProgramacionMedica = Nothing
    Set oProgramacionMedica = Nothing
    Set oDoAtencionesEpisodiosCab = Nothing
    Set oAtencionesEpisodiosCab = Nothing
    Set oDoAtencionesEpisodiosDet = Nothing
    Set oAtencionesEpisodiosDet = Nothing
    
End Function

Function AdmisionCEEliminar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOCita As doCita, lnIdTablaLISTBARITEMS As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oCita As New Citas
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oFactOrdenesServicio As New FactOrdenesServicio
Dim oFacturacionServicios As New FacturacionServicios
Dim oHistoriasSolicitadas As New HistoriasSolicitadas
Dim rsTmp As New ADODB.Recordset
Dim bProcesoOK As Boolean

    oConexion.Open sighEntidades.CadenaConexion
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oCita.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    Set oHistoriasSolicitadas.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    
    'Eliminar Cita
    If Not oCita.Eliminar(oDOCita) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar Facturacion de Servicios
    If Not oFacturacionServicios.EliminarServiciosDeLaCuenta(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar orden de servicio
    If Not oFactOrdenesServicio.EliminarPorIdAtencion(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar diagnosticos
    If Not oAtencionesDx.EliminarDiagnosticosPorAtencion(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    
    'Eliminar atencion
    If Not oAtencion.Eliminar(oDoAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar solicitud historias
    If Not oHistoriasSolicitadas.EliminarPorCita(oDOCita) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar cuenta atenci�n   242658   idcuentaatencion=188581...24 atenc
    Set rsTmp = oAtencion.SeleccionarXidCuentaAtencion(oDOCuentaAtencion.IdCuentaAtencion)
    If rsTmp.RecordCount = 0 Then
        If Not oCuentaAtencion.Eliminar(oDOCuentaAtencion) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End If
    rsTmp.Close
    
Terminar:
    If bProcesoOK Then
        AdmisionCEEliminar = True
        oConexion.CommitTrans
    Else
        AdmisionCEEliminar = False
        ms_MensajeError = oCuentaAtencion.MensajeError + Chr(13) + oAtencion.MensajeError + Chr(13) + oPaciente.MensajeError + Chr(13) + oCita.MensajeError
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oCita = Nothing
    Set oAtencionesDx = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oFacturacionServicios = Nothing
    Set oHistoriasSolicitadas = Nothing
    Set rsTmp = Nothing
End Function

Function AdmisionEmergAgregar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oDoHistoria As DOHistoriaClinica, lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, oDiagnosticos As Collection, oProcedimientos As Collection, oExamenes As Collection, lIdHistoriaAnterior As Long) As Boolean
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
Dim oFacturacionServicios As New FacturacionServicios


    oConexion.Open sighEntidades.CadenaConexion
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoriaSolicitada.Conexion = oConexion
    Set oCama.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    bPacienteNuevo = False
    
    'Paciente nuevo
    If oDOPaciente.idPaciente = 0 Then
        bPacienteNuevo = True
        
        If oDoHistoria.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
            oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
        End If
        
        If oDoHistoria.NroHistoriaClinica = 0 Then
            If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
                Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionEmergAgregar"
                bProcesoOK = False: GoTo Terminar
            End If
        End If
        
        'Agregar paciente
        oDOPaciente.IdTipoNumeracion = oDoHistoria.IdTipoNumeracion
        oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
        
        If Not oPaciente.Insertar(oDOPaciente) Then
            bProcesoOK = False: GoTo Terminar
        End If

        
        'Agregar historia clinica (Si es historia definitiva)
        'En caso de emergencia nuca va a entrar a esta condicion, alva que se modifiquen la reglas
        Select Case oDoHistoria.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            If Not oHistoria.Insertar(oDoHistoria) Then
                bProcesoOK = False: GoTo Terminar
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
                        Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionEmergAgregar"
                        bProcesoOK = False: GoTo Terminar
                    End If
                End If
                
                oDoHistoria.NroHistoriaClinicaAnterior = lIdHistoriaAnterior
                oDoHistoria.IdTipoNumeracionAnterior = lIdTipoNumeracionAnterior
                
                oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
                
                If Not oHistoria.Insertar(oDoHistoria) Then
                    bProcesoOK = False: GoTo Terminar
                End If
            End Select
        End Select
        
        If Not oPaciente.Modificar(oDOPaciente, True) Then
            bProcesoOK = False: GoTo Terminar
        End If
        
    End If
    
    'Agregar solicitud de preestamo
    Select Case oDoHistoria.IdTipoNumeracion
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        InicializarPrestamoAutomaticoEmerg oDoAtencion, oDOPaciente, oDOHistoriaSolicitada, bPacienteNuevo
        If Not oHistoriaSolicitada.Insertar(oDOHistoriaSolicitada) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End Select
    
    'Agregar atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oAtencion.Insertar(oDoAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Agregar diagnosticos
    If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Agregar cuenta atenci�n
    oDOCuentaAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oCuentaAtencion.Insertar(oDOCuentaAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If

Terminar:
    If bProcesoOK Then
        AdmisionEmergAgregar = True
        oConexion.CommitTrans
    Else
        AdmisionEmergAgregar = False
        ms_MensajeError = oHistoriaSolicitada.MensajeError + Chr(13) + oCuentaAtencion.MensajeError + Chr(13) + oAtencion.MensajeError + Chr(13) + oPaciente.MensajeError + Chr(13) + oHistoria.MensajeError
        oConexion.RollbackTrans
    End If
            
    oConexion.Close

End Function
Function AdmisionEmergModificar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oDoHistoria As DOHistoriaClinica, lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, oDiagnosticos As Collection, oProcedimientos As Collection, oExamenes As Collection, lIdHistoriaAnterior As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oDOHistoriaSolicitada As New DOHistoriaSolicitada
Dim oHistoriaSolicitada As New HistoriasSolicitadas
Dim oCita As New Citas
Dim bProcesoOK As Boolean
Dim oHistoria As New HistoriasClinicas
Dim oCama As New Camas
Dim oAtencionesDx As New AtencionesDiagnosticos

    oConexion.Open sighEntidades.CadenaConexion
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoriaSolicitada.Conexion = oConexion
    Set oCama.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    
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
                    Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionEmergModificar"
                    bProcesoOK = False: GoTo Terminar
                End If
            End If
            
            oDoHistoria.NroHistoriaClinicaAnterior = lIdHistoriaAnterior
            oDoHistoria.IdTipoNumeracionAnterior = lIdTipoNumeracionAnterior
            
            oDOPaciente.NroHistoriaClinica = oDoHistoria.NroHistoriaClinica
            
            If Not oHistoria.Insertar(oDoHistoria) Then
                bProcesoOK = False: GoTo Terminar
            End If
        End Select
    End Select
    
    'Modificar paciente
    If Not oPaciente.Modificar(oDOPaciente, True) Then
        bProcesoOK = False: GoTo Terminar
    End If

    'Modificar solicitud de prestamo
    Select Case oDoHistoria.IdTipoNumeracion
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        InicializarPrestamoAutomaticoEmerg oDoAtencion, oDOPaciente, oDOHistoriaSolicitada, False
        If Not oHistoriaSolicitada.Modificar(oDOHistoriaSolicitada) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End Select
    
    'Modificar atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Agregar diagnosticos
    If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Modificar cuenta atenci�n
    oDOCuentaAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Agregar procedimientos
    'If Not oAtencionesProc.ActualizarProcedimientosAtencion(oProcedimientos, oDOCuentaAtencion.IdCuentaAtencion) Then
    '    bProcesoOK = False: GoTo Terminar
    'End If
        
    'Agregar examenes
    'If Not oAtencionesExamenes.ActualizarExamenesAtencion(oExamenes, oDOCuentaAtencion.IdCuentaAtencion) Then
    '    bProcesoOK = False: GoTo Terminar
    'End If
    
    
Terminar:
    
    If bProcesoOK Then
        AdmisionEmergModificar = True
        oConexion.CommitTrans
    Else
        AdmisionEmergModificar = False
        ms_MensajeError = oHistoriaSolicitada.MensajeError + Chr(13) + oCuentaAtencion.MensajeError + Chr(13) + oAtencion.MensajeError + Chr(13) + oPaciente.MensajeError + Chr(13) + oHistoria.MensajeError
        oConexion.RollbackTrans
    End If
            
    oConexion.Close

End Function
Function AdmisionEmergEliminar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oCama As New Camas
Dim bProcesoOK As Boolean
Dim oAtencionesDx As New AtencionesDiagnosticos


    oConexion.Open sighEntidades.CadenaConexion
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oCama.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    
    
    
    'Eliminar cuenta atenci�n
    If Not oCuentaAtencion.Eliminar(oDOCuentaAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar diagnosticos
    If Not oAtencionesDx.EliminarDiagnosticosPorAtencion(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar atencion
    If Not oAtencion.Eliminar(oDoAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
Terminar:
    If bProcesoOK Then
        AdmisionEmergEliminar = True
        oConexion.CommitTrans
    Else
        AdmisionEmergEliminar = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oCama = Nothing
    Set oAtencionesDx = Nothing

End Function


Function AdmisionHospAgregar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, _
                             oDoHistoria As DOHistoriaClinica, lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, _
                             oOcupaciones As Collection, oDiagnosticos As Collection, oProcedimientos As Collection, _
                             oExamenes As Collection, oNacimientos As Collection, lIdHistoriaAnterior As Long, _
                             oDOAtencionEmergencia As DOAtencionEmergencia, oDOAtencionPadre As DOAtencion, _
                             lbPacienteNN As Boolean, lnIdTablaLISTBARITEMS As Long, lcNombrePc As String, _
                             lcObservacionesAuditoria As String, lnIdNacimientoSeleccionado As Long, _
                             oDoSunasaPacientesHistoricos As DoSunasaPacientesHistoricos, _
                             mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
                             lbElServicioEsObservacionDeEmergencia As Boolean, _
                             Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing) As Boolean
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
    '
    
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

Function ObtenerUltimaCamaOcupada(lIdCamaIngreso As Long, oOcupaciones As Collection, lEstadoCuenta As Long)
Dim lIdUltimaCama As Long
Dim oDOOcupacion As New DOEstanciaHospitalaria

    If lEstadoCuenta <> 1 Then
        'No hay camas ocupadas por el paciente
        lIdUltimaCama = 0
    Else
        'por defecto se considera la cama de ingreso
        lIdUltimaCama = lIdCamaIngreso
        
        'Y en el caso haya transferencias
        For Each oDOOcupacion In oOcupaciones
            lIdUltimaCama = oDOOcupacion.IdCama
        Next
    End If
    ObtenerUltimaCamaOcupada = lIdUltimaCama
    Set oDOOcupacion = Nothing
End Function


Function AdmisionHospModificar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, _
                               oDoHistoria As DOHistoriaClinica, lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, _
                               oOcupaciones As Collection, oDiagnosticos As Collection, oProcedimientos As Collection, _
                               oExamenes As Collection, oNacimientos As Collection, lIdHistoriaAnterior As Long, _
                               oDOAtencionEmergencia As DOAtencionEmergencia, lTipoAccionAdmision As sghTipoAccionEmergenciaYHospitalizacion, _
                               ldFechaEgresoMedicoAnterior As Date, lbPacienteNN As Boolean, lnIdTablaLISTBARITEMS As Long, _
                               lcNombrePc As String, lcObservacionesAuditoria As String, lnIdPlanAnterior As Long, _
                               lnIdTipoFinanciamientoAnterior As Long, oRsEstancia As Recordset, lnIdNacimientoSeleccionado As Long, _
                               oDoSunasaPacientesHistoricos As DoSunasaPacientesHistoricos, mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
                               lcUltimoCodigoDeServicioTransferido As String, lbElServicioEsObservacionDeEmergencia As Boolean, _
                               oEpisodioClinico As EpisodioClinico, validaPrioridad As Boolean, _
                             Optional oDOPacienteDatosAdd As DoPacienteDatosAdd = Nothing) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oDOHistoriaSolicitada As New DOHistoriaSolicitada
Dim oHistoriaSolicitada As New HistoriasSolicitadas
Dim oCama As New Camas
Dim bProcesoOK As Boolean
Dim oHistoria As New HistoriasClinicas
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
Dim oAtencionDiagnostico As New AtencionesDiagnosticos
Dim oAtencionesNacimientos As New AtencionesNacimientos
Dim oFactOrdenesServicio As New FactOrdenServicio
Dim oDOfactOrdenesServicio As New DOFactOrdenServicio
Dim oFacturacionServicios As New FacturacionServicios
Dim oDOFacturacionServicios As New DOFacturacionServicios
Dim lcBuscaParametro As New SIGHDatos.Parametros
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oFacturacionServicioFinan As New FacturacionServicioFin
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDOCama As New DOCama
Dim oCamas As New Camas
Dim oDOCamasMovimientos As New DOCamasMovimientos
Dim oCamasMovimientos As New CamasMovimientos
Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
Dim oBuscaDiasPaciente As New SIGHDatos.Parametros
Dim oDoFactOrdenServ As New DoFactOrdenServ
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOAtencionNacimiento As New DOAtencionNacimiento
Dim oDoAtencionesHijoMadre As New DoAtencionesHijoMadre, oAtencionesHijoMadre As New AtencionesHijoMadre
Dim oDoAtencionesEpisodiosCab As New DoAtencionesEpisodiosCab, oAtencionesEpisodiosCab As New AtencionesEpisodiosCab
Dim oDoAtencionesEpisodiosDet As New DoAtencionesEpisodiosDet, oAtencionesEpisodiosDet As New AtencionesEpisodiosDet
Dim lnIdServicio As Long: Dim lnPrecioUnitario As Double
Dim oRsTmp As New ADODB.Recordset
Dim oRsTmp1 As New Recordset
Dim oRsTmp2 As New Recordset
Dim oRsBoletaPagada As New Recordset
Dim lnIdtipoFinanciamiento As Long
Dim oReglasCaja As New SIGHNegocios.ReglasCaja
Dim lcCodigoNombre As String, lcHoraEstanciaMax As String
Dim ml_idAtencion As Long
Dim orsAltaMedica As New Atenciones
Dim oRsTmp3 As New Recordset
Dim ml_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion



    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    'Chequea si hay Boleta  Activa, sino crear PAGO DE CONSULTA EMERGENCIA  (DEBB 27/04/2012)
    lnIdServicio = mo_ReglasFacturacion.ObtenerCodigoDeConsultaDeEmergencia()
    Set oRsBoletaPagada = oReglasCaja.CajaComprobantesPagoChequeaSiYaPago(oDoAtencion.IdCuentaAtencion, lnIdServicio, oConexion)
    If oRsBoletaPagada.RecordCount > 0 Then
       lnIdServicio = 0
    End If
    oRsBoletaPagada.Close
    '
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
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFacturacionServicioFinan.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oCamas.Conexion = oConexion
    Set oCamasMovimientos.Conexion = oConexion
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    Set oAtencionesHijoMadre.Conexion = oConexion
    Set oAtencionesEpisodiosCab.Conexion = oConexion
    Set oAtencionesEpisodiosDet.Conexion = oConexion
    Set orsAltaMedica.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    lcHoraEstanciaMax = lcBuscaParametro.SeleccionaFilaParametro(201)
    
    'Agregar historia clinica (Si es tenia historia temporal y ahora tiene historia definitiva)
    Select Case lIdTipoNumeracionAnterior
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        If lIdTipoNumeracionAnterior = sghHistoriaDefinitivaManual Then
            If Not oHistoria.Modificar(oDoHistoria) Then
            End If
        End If
        
    Case Else
        
        'Si era temporal y ahora es definitiva => Genera y agrega la historia
        Select Case oDoHistoria.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            
            If oDoHistoria.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
                oDoHistoria.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
            End If
            
            If oDoHistoria.NroHistoriaClinica = 0 Then
                If oDoHistoria.IdTipoNumeracion = sghHistoriaDefinitivaReciclada Then
                    Trace "No se pudo generar el nro de de historia cl�nica reciclada", "AdmisionHospModificar"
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
    
    'Modificar paciente
    If Not PacientesModificar(oDOPaciente, IIf(lbPacienteNN = True, False, True), oDOPacienteDatosAdd) Then
        bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
    End If

    'Modificar solicitud de prestamo
    Select Case oDoHistoria.IdTipoNumeracion
    Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
        InicializarPrestamoAutomaticoHosp oDoAtencion, oDOPaciente, oDOHistoriaSolicitada, False
        If oDoAtencion.IdEstadoAtencion = sghEstadoTabla.sghAnulado Then
            If Not oHistoriaSolicitada.Eliminar(oDOHistoriaSolicitada) Then
                bProcesoOK = False: ms_MensajeError = oHistoriaSolicitada.MensajeError: GoTo Terminar
            End If
        Else
            If Not oHistoriaSolicitada.Modificar(oDOHistoriaSolicitada) Then
                bProcesoOK = False: ms_MensajeError = oHistoriaSolicitada.MensajeError: GoTo Terminar
            End If
        End If
    End Select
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
    'Modificar atencion
    

    
    
    ml_idAtencion = oDoAtencion.idAtencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente

    Set oRsTmp3 = oAtencion.ObtenerDatosAltaMedica(ml_idAtencion)
    'oDoAtencion.fechaEgreso = IIf(IsNull(oRsTmp3!fechaEgreso), NULO, oRsTmp3!fechaEgreso)
    If Not (IsNull(oRsTmp3!iddestinoatencion)) Then
        oDoAtencion.fechaEgreso = oRsTmp3!fechaEgreso
    End If
    
    oDoAtencion.iddestinoatencion = IIf(IsNull(oRsTmp3!iddestinoatencion), 0, oRsTmp3!iddestinoatencion)
    oDoAtencion.IdMedicoEgreso = IIf(IsNull(oRsTmp3!IdMedicoEgreso), 0, oRsTmp3!IdMedicoEgreso)
    oDoAtencion.HoraEgreso = IIf(IsNull(oRsTmp3.Fields!HoraEgreso), "", oRsTmp3.Fields!HoraEgreso)
    oDoAtencion.idcondicionalta = IIf(IsNull(oRsTmp3!idcondicionalta), 0, oRsTmp3!idcondicionalta)
    oDoAtencion.idtipoalta = IIf(IsNull(oRsTmp3!idtipoalta), 0, oRsTmp3!idtipoalta)
   'oDoAtencion.IdServicioEgreso = IIf(IsNull(oRsTmp3!IdServicioEgreso), 0, oRsTmp3!IdServicioEgreso)
   ' IIf(IsNull(oRecordset.Fields!segundoNombre), ""
    oDoAtencion.IdCamaEgreso = IIf(IsNull(oRsTmp3!IdCamaEgreso), 0, oRsTmp3!IdCamaEgreso)
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    
        
       
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)  'ListBarItems.idListItem
    '
    If sighEntidades.EsFecha(oDoAtencion.fechaEgreso, "DD/MM/AAAA") Then
       oDOCuentaAtencion.IdEstado = sghEstadoCuenta.sghConAltaMedica
    End If
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '
    If oDoAtencion.IdEstadoAtencion = sghEstadoTabla.sghAnulado Then
        'Eliminar Id paciente de las camas ocupadas
        If oDoAtencion.idTipoServicio = sghHospitalizacion Or oDoAtencion.idTipoServicio = sghEmergenciaObservacion Then
            If Not oCama.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
                bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
            End If
        End If
    Else
        If Not oCama.ActualizarIdPaciente(oDOPaciente.idPaciente, oDoAtencion.IdCamaIngreso) Then
            bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
        End If
    End If
    
    
    
    'Agregar diagnosticos
    If oDoAtencion.idtipoalta = 0 Then
          
      If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDx.MensajeError: GoTo Terminar
      End If
    
    End If
    
    
    
    'Modificar estancias hospitalaria solo si la cuenta aun esta abierta
    If oDOCuentaAtencion.IdEstado = sghEstadoCuenta.sghAbierto Or lcUltimoCodigoDeServicioTransferido <> "" Then
        If Not oEstanciaHospitalaria.ActualizarEstanciaHospitalaria(oOcupaciones, oDoAtencion) Then
            bProcesoOK = False: ms_MensajeError = oEstanciaHospitalaria.MensajeError: GoTo Terminar
        End If
    End If
    
    'Actualizar ocupacion o desocupacion de cama
    If oDoAtencion.idTipoServicio = sghHospitalizacion Or lbElServicioEsObservacionDeEmergencia = True Then
        If Not oCama.ActualizarIdPaciente(oDOPaciente.idPaciente, ObtenerUltimaCamaOcupada(oDoAtencion.IdCamaIngreso, oOcupaciones, oDOCuentaAtencion.IdEstado)) Then
            bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
        End If
    End If
    
   ' If oDoAtencion.idTipoServicio = sghHospitalizacion Then
        'Agregar nacimientos
        If Not oAtencionesNacimientos.ActualizarNacimientosAtencion(oNacimientos, oDoAtencion.idAtencion) Then
            bProcesoOK = False: ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
        End If
   ' End If
    
    'Modifica la causa externa de morbilidad para los pacientes de emergencia
    If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios Or oDoAtencion.idTipoServicio = sghEmergenciaObservacion Then
        Dim oAtencionEmergencia As New AtencionesEmergencia
        Set oAtencionEmergencia.Conexion = oConexion
        oDOAtencionEmergencia.idAtencion = oDoAtencion.idAtencion
        If Not oAtencionEmergencia.Modificar(oDOAtencionEmergencia) Then
            bProcesoOK = False: ms_MensajeError = oAtencionEmergencia.MensajeError: GoTo Terminar
        End If
    End If
    
    
 
    
    
    '***************daniel barrantes**************
    '***************Si el Paciente tiene ALTA MEDICA se genera
    '***************un SERVICIO a su CUENTA por los 'DIAS DE ESTANCIA'
    If sighEntidades.EsFecha(oDoAtencion.fechaEgreso, "DD/MM/AAAA") Then
        'Desocupa cama
        If oDoAtencion.idTipoServicio = sghHospitalizacion Then
           If lcBuscaParametro.SeleccionaFilaParametro(213) = "1" Then
                If Not oCama.ActualizarIdPaciente(oDOPaciente.idPaciente, 0) Then
                    bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
                End If
           End If
        ElseIf lcBuscaParametro.SeleccionaFilaParametro(214) = "1" Then
                If Not oCama.ActualizarIdPaciente(oDOPaciente.idPaciente, 0) Then
                    bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
                End If
        End If
        'Genera Facturacion por ESTADIA
        If ldFechaEgresoMedicoAnterior <> oDoAtencion.fechaEgreso Then
            Dim lnDiasEstancia As Integer: Dim lnHorasEstancia As Integer
            Dim lcCodServicio As String
            Dim lbEliminaConsultaEmerg As Boolean
            lbEliminaConsultaEmerg = False
            
            'Dias de Estancia
            lnDiasEstancia = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oDoAtencion.FechaIngreso, oDoAtencion.HoraIngreso, oDoAtencion.fechaEgreso, oDoAtencion.HoraEgreso, lcHoraEstanciaMax)
    
            'Horas de Estancia
            lnHorasEstancia = sighEntidades.HorasDelPacienteEnHospitalizacionEmergencia(oDoAtencion.FechaIngreso, oDoAtencion.HoraIngreso, oDoAtencion.fechaEgreso, oDoAtencion.HoraEgreso)
            
            'Codigo Servicio
            If oDoAtencion.idTipoServicio = sghHospitalizacion Then
               'lcCodServicio = "99221"
               lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(202))
            ElseIf lnHorasEstancia < 12 Then   'Emergencia Menor a 12 horas
               'lcCodServicio = "99234"
               lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(203))
               If oDoAtencion.idFuenteFinanciamiento = 2 Then  'solo SOAT
                  lbEliminaConsultaEmerg = True
               End If
            ElseIf lnHorasEstancia <= 24 Then  'Emergencia Entre 12 y 24 horas
               'lcCodServicio = "99235"
               lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(204))
               If oDoAtencion.idFuenteFinanciamiento = 2 Then  'solo SOAT
                  lbEliminaConsultaEmerg = True
               End If
            Else                               'Emergencia >24 horas
               'lcCodServicio = "99235"
               lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(204))
               If oDoAtencion.idFuenteFinanciamiento = 2 Then  'solo SOAT
                  lbEliminaConsultaEmerg = True
               End If
            End If
            
            
            
            If lnIdServicio > 0 Then
                'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion
                Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioFiltraPorIdCuenta(oDoAtencion.IdCuentaAtencion)
                If oRsTmp.RecordCount > 0 Then
                   oRsTmp.MoveFirst
                   Do While Not oRsTmp.EOF
                      If oRsTmp.Fields!IdPuntoCarga = 9 Then
                         '**********solo Hospitalizacion
                         oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                         oDoFacturacionServicioFinanc.idorden = oRsTmp.Fields!idorden
                         oDoFacturacionServicioDesp.idorden = oRsTmp.Fields!idorden
                         Set oRsTmp1 = mo_ReglasFacturacion.FactOrdenServicioPagosSeleccionarPorIdOrden(oRsTmp.Fields!idorden, oConexion)
                         If oRsTmp1.RecordCount > 0 Then
                           If oRsTmp1.Fields!IdEstadoFacturacion = 1 Then
                                oDOFactOrdenServicioPagos.idorden = oRsTmp1.Fields!idorden
                                oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp1.Fields!idOrdenPago
                                oDoFacturacionServicioPagos.idOrdenPago = oRsTmp1.Fields!idOrdenPago
                                If Not oFacturacionServicioPagos.Eliminar(oDoFacturacionServicioPagos) Then
                                   bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                                End If
                                If Not oFactServicioPagos.Eliminar(oDOFactOrdenServicioPagos) Then
                                   bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                                End If
                           End If
                         End If
                         oDoFacturacionServicioFinanc.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                         If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                            bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                         End If
                         oDoFacturacionServicioDesp.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                         If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                            bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                         End If
                         oDoFactOrdenServ.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                         If Not oFactOrdenesServicio.Eliminar(oDoFactOrdenServ) Then
                            bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                         End If
                      ElseIf oRsTmp.Fields!IdPuntoCarga = 10 Then
                         '*********solo Emergencia
                         If lbEliminaConsultaEmerg = True And oRsTmp.Fields!idproducto = Val(lcBuscaParametro.SeleccionaFilaParametro(202)) Then
                            'Consulta Emergencia/Solo SOAT
                            oDoFacturacionServicioFinanc.idorden = oRsTmp.Fields!idorden
                            oDoFacturacionServicioFinanc.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            If Not oFacturacionServicioFinan.SeleccionarPorId(oDoFacturacionServicioFinanc) Then
                               bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                            End If
                            oDoFacturacionServicioFinanc.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                               bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                            End If
                            oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                            If Not oFactOrdenesServicio.SeleccionarPorId(oDoFactOrdenServ) Then
                               bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                            End If
                            oDoFactOrdenServ.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            oDoFactOrdenServ.IdEstadoFacturacion = 9   'Anulado
                            If Not oFactOrdenesServicio.Modificar(oDoFactOrdenServ) Then
                               bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                            End If
                         End If
                      End If
                      oRsTmp.MoveNext
                   Loop
                End If
                oRsTmp.Close
                lnIdtipoFinanciamiento = oDoAtencion.IdFormaPago
                 'Crear orden de servicio
                 With oDoFactOrdenServ
                     .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                     .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
                     .IdServicioPaciente = oDoAtencion.IdServicioEgreso
                     .IdEstadoFacturacion = 1               'Registrado
                     .idPaciente = oDoAtencion.idPaciente
                     .IdPuntoCarga = IIf(oDoAtencion.idTipoServicio = sghHospitalizacion, 9, 10)
                     .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                     .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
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
                       .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                       .IdEstadoFacturacion = 1   'Registrado
                       .idorden = oDoFactOrdenServ.idorden
                       .idUsuario = oDoAtencion.IdUsuarioAuditoria
                       .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                   End With
                   If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
                       bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                   End If
                 End If
                oRsEstancia.MoveFirst
                Do While Not oRsEstancia.EOF
                    'Crear Detalle de servicio
                    With oDoFacturacionServicioDesp
                        .cantidad = oRsEstancia.Fields!CantidadEstancia
                        .idorden = oDoFactOrdenServ.idorden
                        .idproducto = oRsEstancia.Fields!idproducto
                        .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                        .Precio = oRsEstancia.Fields!PrecioEstancia
                        .total = Round(oRsEstancia.Fields!CantidadEstancia * oRsEstancia.Fields!PrecioEstancia, 2)
                        .idReceta = 0
                    End With
                    If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                           bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                    End If
                    If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
                       '***********Contado ***********
                       With oDoFacturacionServicioPagos
                           .cantidad = oRsEstancia.Fields!CantidadEstancia
                           .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                           .idproducto = oRsEstancia.Fields!idproducto
                           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                           .Precio = oRsEstancia.Fields!PrecioEstancia
                           .total = Round(oRsEstancia.Fields!CantidadEstancia * oRsEstancia.Fields!PrecioEstancia, 2)
                       End With
                       If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                           bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                       End If
                    Else
                       '***********Sis,Soat,exoneracion, convenio ***********
                       With oDoFacturacionServicioFinanc
                           .CantidadFinanciada = oRsEstancia.Fields!CantidadEstancia
                           .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                           .idorden = oDoFactOrdenServ.idorden
                           .idproducto = oRsEstancia.Fields!idproducto
                           .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                           .IdUsuarioAutoriza = oDoAtencion.IdUsuarioAuditoria
                           .PrecioFinanciado = oRsEstancia.Fields!PrecioEstancia
                           .TotalFinanciado = Round(oRsEstancia.Fields!CantidadEstancia * oRsEstancia.Fields!PrecioEstancia, 2)
                           .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
                       End With
                       If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
                           bProcesoOK = False: GoTo Terminar
                       End If
                    End If
                    oRsEstancia.MoveNext
                Loop
            End If
        End If
    End If
    '
    '-----Chequea Si la "Cama de Ingreso" no pertenece al "Servicio de Ingreso"
    '-----de ser asi la "cama" pasar�  al "servicio" como PRESTAMO en forma automatica
    If oDoAtencion.IdCamaIngreso > 0 Then
        oDOCama.IdCama = oDoAtencion.IdCamaIngreso
        If Not oCamas.SeleccionarPorId(oDOCama) Then
            bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
        End If
        If oDOCama.IdServicioUbicacionActual <> oDoAtencion.idServicioIngreso Then
           oDOCama.IdServicioUbicacionActual = oDoAtencion.idServicioIngreso
           oDOCama.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamas.Modificar(oDOCama) Then
                bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
           End If
           oDOCamasMovimientos.IdCama = oDOCama.IdCama
           oDOCamasMovimientos.IdFechaIngreso = lcBuscaParametro.RetornaFechaHoraServidorSQL
           oDOCamasMovimientos.IdServicio = oDOCama.IdServicioUbicacionActual
           oDOCamasMovimientos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamasMovimientos.Insertar(oDOCamasMovimientos) Then
                bProcesoOK = False: ms_MensajeError = oCamasMovimientos.MensajeError: GoTo Terminar
           End If
        End If
    End If
    '-----Chequea Si la "Cama de Egreso" no pertenece al "Servicio de Egreso"
    '-----de ser asi la "cama" pasar�  al "servicio" como PRESTAMO en forma automatica
    If oDoAtencion.IdCamaEgreso > 0 Then
        oDOCama.IdCama = oDoAtencion.IdCamaEgreso
        If Not oCamas.SeleccionarPorId(oDOCama) Then
            bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
        End If
        If oDOCama.IdServicioUbicacionActual <> oDoAtencion.IdServicioEgreso Then
           oDOCama.IdServicioUbicacionActual = oDoAtencion.IdServicioEgreso
           oDOCama.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamas.Modificar(oDOCama) Then
                bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
           End If
           oDOCamasMovimientos.IdCama = oDOCama.IdCama
           oDOCamasMovimientos.IdFechaIngreso = lcBuscaParametro.RetornaFechaHoraServidorSQL
           oDOCamasMovimientos.IdServicio = oDOCama.IdServicioUbicacionActual
           oDOCamasMovimientos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamasMovimientos.Insertar(oDOCamasMovimientos) Then
                bProcesoOK = False: ms_MensajeError = oCamasMovimientos.MensajeError: GoTo Terminar
           End If
        End If
    End If
    '----Si cambio de Plan, debe cambiar: EMERG-> PAGO DE CONSULTA
    If (lnIdPlanAnterior <> oDoAtencion.idFuenteFinanciamiento Or lnIdTipoFinanciamientoAnterior <> oDoAtencion.IdFormaPago) And oDoAtencion.idTipoServicio = sghEmergenciaConsultorios Then
         Dim lnIdFuenteFinanciamiento As Long
        'Elimina Servicios
        Set oRsTmp2 = mo_ReglasFacturacion.FactOrdenServicioPagosPorIdCuentaAtencion(oDoAtencion.IdCuentaAtencion)
        Set oRsTmp1 = mo_ReglasFacturacion.FactOrdenServicioFiltraPorIdCuenta(oDoAtencion.IdCuentaAtencion)
        If oRsTmp1.RecordCount > 0 Then
           oRsTmp1.MoveFirst
           Do While Not oRsTmp1.EOF
              If oRsTmp1.Fields!IdPuntoCarga = 9 Or oRsTmp1.Fields!IdPuntoCarga = 10 Then   'Hosp/Emerg
                 oDoFactOrdenServ.idorden = oRsTmp1.Fields!idorden
                 If Not oFactOrdenesServicio.SeleccionarPorId(oDoFactOrdenServ) Then
                    bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                 End If
                 If oDoFactOrdenServ.IdEstadoFacturacion = sghEstadoFacturacion.sghAtendido Then
                    oDoFactOrdenServ.IdEstadoFacturacion = sghEstadoFacturacion.sghAnulado
                    oDoFactOrdenServ.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                    If Not oFactOrdenesServicio.Modificar(oDoFactOrdenServ) Then
                       bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                    End If
                    If Not oFacturacionServicioFinan.ActualizaIdEstadoFacturacion(oDoFactOrdenServ.idorden, 9) Then
                       bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                    End If
                 End If
              End If
              oRsTmp1.MoveNext
           Loop
         End If
         
         If oRsTmp2.RecordCount > 0 Then
           oRsTmp2.MoveFirst
           Do While Not oRsTmp2.EOF
              If oRsTmp2.Fields!IdPuntoCarga = 9 Or oRsTmp2.Fields!IdPuntoCarga = 10 Then   'Hosp/Emerg
                    oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp2.Fields!idOrdenPago
                    If Not oFactServicioPagos.SeleccionarPorId(oDOFactOrdenServicioPagos) Then
                       bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                    End If
                    If oDOFactOrdenServicioPagos.IdEstadoFacturacion = sghEstadoFacturacion.sghAtendido Then
                        oDOFactOrdenServicioPagos.IdEstadoFacturacion = sghEstadoFacturacion.sghAnulado
                        oDOFactOrdenServicioPagos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                        If Not oFactServicioPagos.Modificar(oDOFactOrdenServicioPagos) Then
                           bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                        End If
                    End If
              End If
              oRsTmp2.MoveNext
           Loop
         End If
         'Crea Servicio
         ms_MensajeError = ""
         If lnIdServicio > 0 Then
             lnPrecioUnitario = 0
             oDoCatalogoServicioHosp.PrecioUnitario = 0
             lnIdtipoFinanciamiento = oDoAtencion.IdFormaPago
             lnIdFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
             Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdtipoFinanciamiento)
             If oDoCatalogoServicioHosp.PrecioUnitario > 0 Then
                 lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
             End If
             'If lnPrecioUnitario > 0 Then
                    'Crear orden de servicio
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
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    If Not oAtencionesDatosAdicionales.Modificar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    If mo_DoAtencionDatosAdicionales.idSiaSis > 0 Then
       Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.IdCuentaAtencion, "FUA", oConexion, 1345, lcNombrePc, "Cod.Prestacion FUA: " & mo_DoAtencionDatosAdicionales.FuaCodigoPrestacion & " N� Cuenta: " & oDoAtencion.IdCuentaAtencion)
    End If
    'Episodio Clinico
    If sighEntidades.EsFecha(oDoAtencion.fechaEgreso, "DD/MM/AAAA") Then
       ms_MensajeError = EpisodioClinicoActualizar(oEpisodioClinico, oDoAtencionesEpisodiosCab, oAtencionesEpisodiosCab, _
                                                   oDoAtencionesEpisodiosDet, oAtencionesEpisodiosDet, oDoAtencion, _
                                                   oConexion, sghModificar)
       If ms_MensajeError <> "" Then
          bProcesoOK = False: GoTo Terminar
       End If
    End If
    
    If validaPrioridad = True Then
     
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


           If ml_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oDoAtencion.IdFormaPago, oConexion) = True Then
             
               If Not oFactOrdenesServicio.EliminaPrioridadParticular(oDoAtencion.idAtencion) Then
                           bProcesoOK = False: GoTo Terminar
               End If
               
               If Not oFactOrdenesServicio.InsertarPrioridadParticular(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad) Then
                           bProcesoOK = False: GoTo Terminar
               End If
              
                
      
           Else
             If Not oFactOrdenesServicio.EliminaPrioridadSeguros(oDoAtencion.idAtencion) Then
                           bProcesoOK = False: GoTo Terminar
             End If

            Orden = oFactOrdenesServicio.InsertarPrioridad(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad)
       End If

    End If
    End If
    
    'GR 04012018
    If Not oAtencionesDatosAdicionales.AgregarDatosAdicionalesNroexp(mo_DoAtencionDatosAdicionales) Then
         bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    
    '
    ms_MensajeError = ""
    '
Terminar:
    If bProcesoOK Then
        AdmisionHospModificar = True
        oConexion.CommitTrans
    Else
        If Err.Description <> "" Then
           ms_MensajeError = Err.Description
        End If
        AdmisionHospModificar = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oRsBoletaPagada = Nothing
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oDOHistoriaSolicitada = Nothing
    Set oHistoriaSolicitada = Nothing
    Set oCama = Nothing
    Set oHistoria = Nothing
    Set oAtencionesDx = Nothing
    Set oEstanciaHospitalaria = Nothing
    Set oAtencionDiagnostico = Nothing
    Set oAtencionesNacimientos = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oDOfactOrdenesServicio = Nothing
    Set oFacturacionServicios = Nothing
    Set oDOFacturacionServicios = Nothing
    Set lcBuscaParametro = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oFacturacionServicioFinan = Nothing
    Set oFactServicioPagos = Nothing
    Set oDOCama = Nothing
    Set oCamas = Nothing
    Set oDOCamasMovimientos = Nothing
    Set oCamasMovimientos = Nothing
    Set oDoCatalogoServicioHosp = Nothing
    Set oBuscaDiasPaciente = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oDoFacturacionServicioFinanc = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oRsTmp = Nothing
    Set oRsTmp1 = Nothing
    Set oRsTmp2 = Nothing
    Set oSunasaPacientesHistoricos = Nothing
    Set oAtencionesDatosAdicionales = Nothing
    Set oDOAtencionNacimiento = Nothing
    Set oDoAtencionesHijoMadre = Nothing
    Set oAtencionesHijoMadre = Nothing
    Set oDoAtencionesEpisodiosCab = Nothing
    Set oAtencionesEpisodiosCab = Nothing
    Set oDoAtencionesEpisodiosDet = Nothing
    Set oAtencionesEpisodiosDet = Nothing
End Function
Function AdmisionHospAnular(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, _
                            oDoHistoria As DOHistoriaClinica, lIdTipoNumeracionAnterior As sghTipoNumeracionDeNroHistoria, _
                            oOcupaciones As Collection, oDiagnosticos As Collection, oProcedimientos As Collection, _
                            oExamenes As Collection, oNacimientos As Collection, lIdHistoriaAnterior As Long, _
                            oDOAtencionEmergencia As DOAtencionEmergencia, lTipoAccionAdmision As sghTipoAccionEmergenciaYHospitalizacion, _
                            ldFechaEgresoMedicoAnterior As Date, lbPacienteNN As Boolean, lnIdTablaLISTBARITEMS As Long, _
                            lcNombrePc As String, lcObservacionesAuditoria As String, lnIdNacimientoSeleccionado As Long, _
                            oEpisodioClinico As EpisodioClinico) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oDOHistoriaSolicitada As New DOHistoriaSolicitada
Dim oHistoriaSolicitada As New HistoriasSolicitadas
Dim oCama As New Camas
Dim bProcesoOK As Boolean
Dim oHistoria As New HistoriasClinicas
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
Dim oAtencionDiagnostico As New AtencionesDiagnosticos
Dim oAtencionesNacimientos As New AtencionesNacimientos
Dim oFactOrdenesServicio As New FactOrdenServicio
Dim oDOfactOrdenesServicio As New DOFactOrdenServicio
Dim oFacturacionServicios As New FacturacionServicios
Dim oDOFacturacionServicios As New DOFacturacionServicios
Dim lcBuscaParametro As New SIGHDatos.Parametros
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oFacturacionServicioFinan As New FacturacionServicioFin
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDOCama As New DOCama
Dim oCamas As New Camas
Dim oDOCamasMovimientos As New DOCamasMovimientos
Dim oCamasMovimientos As New CamasMovimientos
Dim oRsTmp1 As New Recordset
Dim oRsTmp As New Recordset
Dim oRsTmp2 As New Recordset
Dim oDoFactOrdenServ As New DoFactOrdenServ
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oFacturacionServicioFin As New FacturacionServicioFin
Dim oDOAtencionNacimiento As New DOAtencionNacimiento
Dim oDoAtencionesHijoMadre As New DoAtencionesHijoMadre, oAtencionesHijoMadre As New AtencionesHijoMadre
Dim oDoAtencionesEpisodiosCab As New DoAtencionesEpisodiosCab, oAtencionesEpisodiosCab As New AtencionesEpisodiosCab
Dim oDoAtencionesEpisodiosDet As New DoAtencionesEpisodiosDet, oAtencionesEpisodiosDet As New AtencionesEpisodiosDet

    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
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
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFacturacionServicioFinan.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oCamas.Conexion = oConexion
    Set oCamasMovimientos.Conexion = oConexion
    Set oFacturacionServicioFin.Conexion = oConexion
    Set oFacturacionServicioFin.Conexion = oConexion
    Set oAtencionesHijoMadre.Conexion = oConexion
    Set oAtencionesEpisodiosCab.Conexion = oConexion
    Set oAtencionesEpisodiosDet.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    
    'Modificar atencion
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "E", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)  'ListBarItems.idListItem
    '
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '
    'Desocupa cama
    If Not oCamas.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
        bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
    End If
    '
    'anula Codigo Servicio (cabecera) por Estancia/Consulta de la Cuenta de Atencion
    Set oRsTmp2 = mo_ReglasFacturacion.FactOrdenServicioPagosPorIdCuentaAtencion(oDoAtencion.IdCuentaAtencion)
    Set oRsTmp1 = mo_ReglasFacturacion.FactOrdenServicioFiltraPorIdCuenta(oDoAtencion.IdCuentaAtencion)
    If oRsTmp1.RecordCount > 0 Then
       oRsTmp1.MoveFirst
       Do While Not oRsTmp1.EOF
          If oRsTmp1.Fields!IdPuntoCarga = 9 Or oRsTmp1.Fields!IdPuntoCarga = 10 Then   'Hosp/Emerg
             oDoFactOrdenServ.idorden = oRsTmp1.Fields!idorden
             If Not oFactOrdenesServicio.SeleccionarPorId(oDoFactOrdenServ) Then
                bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
             End If
             oDoFactOrdenServ.IdEstadoFacturacion = 9    'anulado
             oDoFactOrdenServ.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
             If Not oFactOrdenesServicio.Modificar(oDoFactOrdenServ) Then
                bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
             End If
             If Not oFacturacionServicioFin.ActualizaIdEstadoFacturacion(oDoFactOrdenServ.idorden, 9) Then
                bProcesoOK = False: ms_MensajeError = oFacturacionServicioFin.MensajeError: GoTo Terminar
             End If
          End If
          oRsTmp1.MoveNext
       Loop
       If oRsTmp2.RecordCount > 0 Then
          oRsTmp2.MoveFirst
          Do While Not oRsTmp2.EOF
             If oRsTmp2.Fields!IdPuntoCarga = 9 Or oRsTmp2.Fields!IdPuntoCarga = 10 Then   'Hosp/Emerg
                oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp2.Fields!idOrdenPago
                If Not oFactServicioPagos.SeleccionarPorId(oDOFactOrdenServicioPagos) Then
                   bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                End If
                oDOFactOrdenServicioPagos.IdEstadoFacturacion = 9    'anulado
                oDOFactOrdenServicioPagos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                If Not oFactServicioPagos.Modificar(oDOFactOrdenServicioPagos) Then
                   bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                End If
             End If
             oRsTmp2.MoveNext
          Loop
       End If
    End If
    '
    '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento
    '****Elimina la Cuenta de la madre con la cuenta con el hijo..................tabla: AtencionesHijoMadre
    If oAtencionesNacimientos.AsignaNULLidPacienteNacido(oDOPaciente.idPaciente) = False Then
       ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
    End If
    oDoAtencionesHijoMadre.idAtencion = oDoAtencion.idAtencion
    oDoAtencionesHijoMadre.IdUsuarioAuditoria = oDOPaciente.IdUsuarioAuditoria
    If oAtencionesHijoMadre.Eliminar(oDoAtencionesHijoMadre) = False Then
       ms_MensajeError = oAtencionesHijoMadre.MensajeError: GoTo Terminar
    End If
    '
    'Episodio Clinico
    If sighEntidades.EsFecha(oDoAtencion.fechaEgreso, "DD/MM/AAAA") Then
       ms_MensajeError = EpisodioClinicoActualizar(oEpisodioClinico, oDoAtencionesEpisodiosCab, oAtencionesEpisodiosCab, _
                                                   oDoAtencionesEpisodiosDet, oAtencionesEpisodiosDet, oDoAtencion, _
                                                   oConexion, sghEliminar)
       If ms_MensajeError <> "" Then
          bProcesoOK = False: GoTo Terminar
       End If
    End If
    '
    '
    

    ms_MensajeError = ""
    '
Terminar:
    
    If bProcesoOK Then
        AdmisionHospAnular = True
        oConexion.CommitTrans
    Else
        If Err.Description <> "" Then
           ms_MensajeError = Err.Description
        End If
        AdmisionHospAnular = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oDOHistoriaSolicitada = Nothing
    Set oHistoriaSolicitada = Nothing
    Set oCama = Nothing
    Set oHistoria = Nothing
    Set oAtencionesDx = Nothing
    Set oEstanciaHospitalaria = Nothing
    Set oAtencionDiagnostico = Nothing
    Set oAtencionesNacimientos = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oDOfactOrdenesServicio = Nothing
    Set oFacturacionServicios = Nothing
    Set oDOFacturacionServicios = Nothing
    Set lcBuscaParametro = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oFacturacionServicioFinan = Nothing
    Set oFactServicioPagos = Nothing
    Set oDOCama = Nothing
    Set oCamas = Nothing
    Set oDOCamasMovimientos = Nothing
    Set oCamasMovimientos = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oRsTmp1 = Nothing
    Set oRsTmp2 = Nothing
    Set oFacturacionServicioFin = Nothing
    Set oDOAtencionNacimiento = Nothing
    Set oDoAtencionesHijoMadre = Nothing
    Set oAtencionesHijoMadre = Nothing
    Set oDoAtencionesEpisodiosCab = Nothing
    Set oAtencionesEpisodiosCab = Nothing
    Set oDoAtencionesEpisodiosDet = Nothing
    Set oAtencionesEpisodiosDet = Nothing
End Function


Function AdmisionHospEliminar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, lnIdTablaLISTBARITEMS As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oCama As New Camas
Dim bProcesoOK As Boolean
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
Dim oAtencionDiagnostico As New AtencionesDiagnosticos
Dim oAtencionesNacimientos As New AtencionesNacimientos
Dim oFacturacionServicios As New FacturacionServicios
Dim oFactOrdenesServicio As New FactOrdenesServicio
Dim oFacturacionBienesInsumos As New FacturacionBienesInsumos
Dim oFactOrdenesBienesInsumo As New FactOrdenesBienesInsumo

    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oCama.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oEstanciaHospitalaria.Conexion = oConexion
    Set oAtencionDiagnostico.Conexion = oConexion
    Set oAtencionesNacimientos.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFacturacionBienesInsumos.Conexion = oConexion
    Set oFactOrdenesBienesInsumo.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    
    'Eliminar complicaciones
    If Not oAtencionDiagnostico.EliminarComplicaciones(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar ocupacion camas
    If Not oEstanciaHospitalaria.EliminarEstanciaHospitalaria(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    
    'Eliminar diagnosticos
    If Not oAtencionesDx.EliminarDiagnosticosPorAtencion(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Agregar nacimientos
    If oDoAtencion.idTipoServicio = sghHospitalizacion Then
        If Not oAtencionesNacimientos.EliminarNacimientosPorAtencion(oDoAtencion.idAtencion) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End If
    
    'Eliminar Id paciente de las camas ocupadas
    If oDoAtencion.idTipoServicio = sghHospitalizacion Or oDoAtencion.idTipoServicio = sghEmergenciaObservacion Then
        If Not oCama.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End If
    
    'Eliminar causa externa de morbilidad para los pacientes de emergencia
    If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios Or oDoAtencion.idTipoServicio = sghEmergenciaObservacion Then
        Dim oAtencionEmergencia As New AtencionesEmergencia
        Set oAtencionEmergencia.Conexion = oConexion
        If Not oAtencionEmergencia.EliminarAtencionEmergenciaPorIdAtencion(oDoAtencion.idAtencion) Then
            bProcesoOK = False: GoTo Terminar
        End If
    End If
    
    If Not oFacturacionServicios.EliminarPorIdAtencion(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    If Not oFactOrdenesServicio.EliminarPorIdAtencion(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    If Not oFacturacionBienesInsumos.EliminarPorIdAtencion(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    If Not oFactOrdenesBienesInsumo.EliminarPorIdAtencion(oDoAtencion.idAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar atencion
    If Not oAtencion.Eliminar(oDoAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    'Eliminar cuenta atenci�n
    If Not oCuentaAtencion.Eliminar(oDOCuentaAtencion) Then
        bProcesoOK = False: GoTo Terminar
    End If
    
    
Terminar:
    If bProcesoOK Then
        AdmisionHospEliminar = True
        oConexion.CommitTrans
    Else
        AdmisionHospEliminar = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close

End Function

'-------------------------------------------------------------------------------------
'                                       Atenciones
'-------------------------------------------------------------------------------------

Function AtencionesAgregar(oDOCuentaAtencion As DOCuentaAtencion) As Boolean
Dim oConexion As New ADODB.Connection
Dim oAtenciones As New Atenciones
    
    AtencionesAgregar = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oAtenciones.Conexion = oConexion
    If oAtenciones.Insertar(oDOCuentaAtencion) Then
        AtencionesAgregar = True
    Else
        ms_MensajeError = oAtenciones.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oAtenciones = Nothing
End Function

Function AtencionesModificar(oDOCuentaAtencion As DOCuentaAtencion) As Boolean
Dim oConexion As New ADODB.Connection
Dim oAtenciones As New Atenciones
    
    AtencionesModificar = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oAtenciones.Conexion = oConexion
    If oAtenciones.Modificar(oDOCuentaAtencion) Then
        AtencionesModificar = True
    Else
        ms_MensajeError = oAtenciones.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oAtenciones = Nothing
    
End Function

Function AtencionesEliminar(oDOCuentaAtencion As DOCuentaAtencion) As Boolean
Dim oConexion As New ADODB.Connection
Dim oAtenciones As New Atenciones
    
    AtencionesEliminar = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oAtenciones.Conexion = oConexion
    If oAtenciones.Eliminar(oDOCuentaAtencion) Then
        AtencionesEliminar = True
    Else
        ms_MensajeError = oAtenciones.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oAtenciones = Nothing
    
End Function

Function AtencionesSeleccionarPorId(IdAtenciones As Long, oConexion As Connection) As DOAtencion
Dim oAtenciones As New Atenciones
Dim oDoAtencion As New DOAtencion
    
    Set AtencionesSeleccionarPorId = Nothing
    Set oAtenciones.Conexion = oConexion
    oDoAtencion.idAtencion = IdAtenciones
    If oAtenciones.SeleccionarPorId(oDoAtencion) Then
        Set AtencionesSeleccionarPorId = oDoAtencion
    End If
    ms_MensajeError = oAtenciones.MensajeError
   
End Function
Function AtencionesFiltrarConsultaExterna(oDOPaciente As doPaciente, oDoAtencion As DOAtencion, lcFechaIngreso As String, idMedicoIngreso As Long) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set AtencionesFiltrarConsultaExterna = oTabla.FiltrarConsultaExterna(oDOPaciente, oDoAtencion, lcFechaIngreso, idMedicoIngreso)
    ms_MensajeError = oTabla.MensajeError
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function AtencionesFiltrarEmergencia(oDOPaciente As doPaciente, oDoAtencion As DOAtencion, lcFechaIngreso As String)
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set AtencionesFiltrarEmergencia = oTabla.FiltrarEmergencia(oDOPaciente, oDoAtencion, lcFechaIngreso)
    ms_MensajeError = oTabla.MensajeError
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function AtencionesFiltrarConsultorioEmergencia(oDOPaciente As doPaciente, oDoAtencion As DOAtencion)
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set AtencionesFiltrarConsultorioEmergencia = oTabla.FiltrarConsultorioEmergencia(oDOPaciente, oDoAtencion)
    ms_MensajeError = oTabla.MensajeError
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function AtencionesFiltrarObservacionEmergencia(oDOPaciente As doPaciente, oDoAtencion As DOAtencion) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set AtencionesFiltrarObservacionEmergencia = oTabla.FiltrarObservacionEmergencia(oDOPaciente, oDoAtencion)
    ms_MensajeError = oTabla.MensajeError
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function AtencionesFiltrarHospitalizacion(oDOPaciente As doPaciente, oDoAtencion As DOAtencion, lcFechaIngreso As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set AtencionesFiltrarHospitalizacion = oTabla.FiltrarHospitalizacion(oDOPaciente, oDoAtencion, lcFechaIngreso)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicio(lnHistoriaClinica As Long, lnIdCuentaAtencion As Long, lcApellidoPaterno As String, ldFechaIngreso As String, lnIdServicio As Long, lcDni As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicio = oTabla.AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicio(lnHistoriaClinica, lnIdCuentaAtencion, lcApellidoPaterno, ldFechaIngreso, lnIdServicio, lcDni)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function
Function AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicio(lnHistoriaClinica As Long, lnIdCuentaAtencion As Long, lcApellidoPaterno As String, ldFechaIngreso As String, lnIdServicio As Long, lcDni As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicio = oTabla.AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicio(lnHistoriaClinica, lnIdCuentaAtencion, lcApellidoPaterno, ldFechaIngreso, lnIdServicio, lcDni)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function
Function AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicio(lnHistoriaClinica As Long, lnIdCuentaAtencion As Long, lcApellidoPaterno As String, ldFechaIngreso As String, lnIdServicio As Long, lcDni As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicio = oTabla.AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicio(lnHistoriaClinica, lnIdCuentaAtencion, lcApellidoPaterno, ldFechaIngreso, lnIdServicio, lcDni)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function




Function AtencionesBusquedaDeAtenciones(oDOPaciente As doPaciente) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oRrsTmp1 As New Recordset
Dim oCommand As New ADODB.Command
Dim oDODiagnostico As New doDiagnostico
Dim mo_AdminFacturacion As New ReglasFacturacion
Dim oConexion As New ADODB.Connection
Dim oParameter As ADODB.Parameter
Dim sSql As String, sWhere As String
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 150
        oConexion.Open sighEntidades.CadenaConexion
        sWhere = ""
        With oRrsTmp1
              .Fields.Append "IdCuentaAtencion", adInteger, 4, adFldIsNullable
              .Fields.Append "EstadoCuenta", adVarChar, 100, adFldIsNullable
              .Fields.Append "IdPaciente", adInteger, 4, adFldIsNullable
              .Fields.Append "IdAtencion", adInteger, 4, adFldIsNullable
              .Fields.Append "FechaIngreso", adDate, 8, adFldIsNullable
              .Fields.Append "HoraIngreso", adVarChar, 5, adFldIsNullable
              .Fields.Append "NroHistoriaClinica", adInteger, 4, adFldIsNullable
              .Fields.Append "ApellidoPaterno", adVarChar, 40, adFldIsNullable
              .Fields.Append "ApellidoMaterno", adVarChar, 40, adFldIsNullable
              .Fields.Append "PrimerNombre", adVarChar, 40, adFldIsNullable
              .Fields.Append "SegundoNombre", adVarChar, 40, adFldIsNullable
              .Fields.Append "FechaEgreso", adDate, 8, adFldIsNullable
              .Fields.Append "HoraEgreso", adVarChar, 5, adFldIsNullable
              .Fields.Append "IdEstado", adInteger, 4, adFldIsNullable
              .Fields.Append "ServicioIngreso", adVarChar, 100, adFldIsNullable
              .Fields.Append "dTipoServicio", adVarChar, 100, adFldIsNullable
              .Fields.Append "Edad", adInteger, 4, adFldIsNullable
              .Fields.Append "Diagnostico", adVarChar, 100, adFldIsNullable
              .Fields.Append "IdTipoNumeracion", adInteger, 4, adFldIsNullable
              .Fields.Append "IdTipoServicio", adInteger, 4, adFldIsNullable
              .Fields.Append "IdServicioIngreso", adInteger, 4, adFldIsNullable
              .LockType = adLockOptimistic
              .Open
        End With

       sSql = ""
       sWhere = " Atenciones.idEstadoAtencion<>0  and "
       If oDOPaciente.ApellidoPaterno <> "" Then
            sWhere = sWhere + " Pacientes.ApellidoPaterno like '" + oDOPaciente.ApellidoPaterno + "%' and "
       End If
       If oDOPaciente.ApellidoMaterno <> "" Then
            sWhere = sWhere + " Pacientes.ApellidoMaterno like '" + oDOPaciente.ApellidoMaterno + "%' and "
       End If
       If oDOPaciente.PrimerNombre <> "" Then
            sWhere = sWhere + " PAcientes.PrimerNombre like '%" + oDOPaciente.PrimerNombre + "%' and "
       End If
       If oDOPaciente.NroHistoriaClinica <> 0 Then
            sWhere = sWhere + " Pacientes.NroHistoriaClinica = " & oDOPaciente.NroHistoriaClinica & " and "
       End If
       If oDOPaciente.IdTipoNumeracion <> 0 Then
            sWhere = sWhere + " Pacientes.IdTipoNumeracion = " & oDOPaciente.IdTipoNumeracion & " and "
       End If
       If oDOPaciente.idPaciente <> 0 Then
            sWhere = sWhere + " Pacientes.IdPaciente = " & oDOPaciente.idPaciente & " and "
       End If
       If (sWhere <> "") Then
            sSql = sSql + " where " + Left(sWhere, Len(sWhere) - 4)
       End If
       With oCommand
             .CommandType = adCmdStoredProc
             Set .ActiveConnection = oConexion
             .CommandTimeout = 150
             .CommandText = "AtencionesFiltra"
             Set oParameter = .CreateParameter("@lcFiltro", adVarChar, adParamInput, 2000, sSql): .Parameters.Append oParameter
             Set oRecordset = .Execute
             Set oRecordset.ActiveConnection = Nothing
     End With
     If oRecordset.RecordCount > 0 Then
        oRecordset.MoveFirst
        Do While Not oRecordset.EOF
              Set oDODiagnostico = mo_AdminFacturacion.DevuelveDxAltaMedica(oRecordset.Fields!idAtencion, oRecordset.Fields!idTipoServicio, oConexion)
              oRrsTmp1.AddNew
              oRrsTmp1.Fields!IdCuentaAtencion = oRecordset.Fields!IdCuentaAtencion
              oRrsTmp1.Fields!EstadoCuenta = oRecordset.Fields!EstadoCuenta
              oRrsTmp1.Fields!idPaciente = oRecordset.Fields!idPaciente
              oRrsTmp1.Fields!idAtencion = oRecordset.Fields!idAtencion
              oRrsTmp1.Fields!FechaIngreso = oRecordset.Fields!FechaIngreso
              oRrsTmp1.Fields!HoraIngreso = oRecordset.Fields!HoraIngreso
              oRrsTmp1.Fields!NroHistoriaClinica = oRecordset.Fields!NroHistoriaClinica
              oRrsTmp1.Fields!ApellidoPaterno = oRecordset.Fields!ApellidoPaterno
              oRrsTmp1.Fields!ApellidoMaterno = oRecordset.Fields!ApellidoMaterno
              oRrsTmp1.Fields!PrimerNombre = oRecordset.Fields!PrimerNombre
              oRrsTmp1.Fields!segundoNombre = IIf(IsNull(oRecordset.Fields!segundoNombre), "", oRecordset.Fields!segundoNombre)
              If Not IsNull(oRecordset.Fields!fechaEgreso) Then
                    oRrsTmp1.Fields!fechaEgreso = oRecordset.Fields!fechaEgreso
                    oRrsTmp1.Fields!HoraEgreso = oRecordset.Fields!HoraEgreso
              End If
              oRrsTmp1.Fields!IdEstado = oRecordset.Fields!IdEstado
              oRrsTmp1.Fields!ServicioIngreso = oRecordset.Fields!ServicioIngreso
              oRrsTmp1.Fields!dTipoServicio = oRecordset.Fields!dTipoServicio
              oRrsTmp1.Fields!Edad = oRecordset.Fields!Edad
              oRrsTmp1.Fields!IdTipoNumeracion = oRecordset.Fields!IdTipoNumeracion
              oRrsTmp1.Fields!idTipoServicio = oRecordset.Fields!idTipoServicio
              oRrsTmp1.Fields!idServicioIngreso = oRecordset.Fields!idServicioIngreso
              If oDODiagnostico.Descripcion <> "" Then
                 oRrsTmp1.Fields!diagnostico = Left(Trim(oDODiagnostico.CodigoCIE2004) & " " & oDODiagnostico.Descripcion, 100)
              Else
                 oRrsTmp1.Fields!diagnostico = Left(mo_AdminFacturacion.DevuelveDxAltaMedicaTodosDx(oRecordset.Fields!idAtencion, oRecordset.Fields!idTipoServicio), 100)
              End If
              oRrsTmp1.Update
              oRecordset.MoveNext
        Loop
    End If
    oRrsTmp1.Sort = "FechaIngreso desc,HoraIngreso desc"
    Set AtencionesBusquedaDeAtenciones = oRrsTmp1
    oConexion.Close
    ms_MensajeError = ""
    Set oRecordset = Nothing
    Set oCommand = Nothing
    Set oDODiagnostico = Nothing
    Set mo_AdminFacturacion = Nothing
    Set oConexion = Nothing
Exit Function
ManejadorDeError:
   Trace Err.Number & " " + Err.Description, "BusquedaDeAtenciones"
End Function

Function TiposOrigenAtencionSeleccionarViasDeConsultoriosExt() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposOrigenAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposOrigenAtencionSeleccionarViasDeConsultoriosExt = oTabla.SeleccionarViasDeConsultoriosExternos
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function TiposOrigenAtencionSeleccionarViasDeHospitalizacion(lnTipoServicioHospitalizacion As sghTipoServicioHospitalizacion) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposOrigenAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposOrigenAtencionSeleccionarViasDeHospitalizacion = oTabla.SeleccionarViasDeHospitalizacion(lnTipoServicioHospitalizacion)
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function TiposOrigenAtencionSeleccionarViasDeConsEmergencia() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposOrigenAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposOrigenAtencionSeleccionarViasDeConsEmergencia = oTabla.SeleccionarViasDeConsultorioEmergencia
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function TiposOrigenAtencionSeleccionarViasDeObsEmergencia() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposOrigenAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposOrigenAtencionSeleccionarViasDeObsEmergencia = oTabla.SeleccionarViasDeObservacionEmergencia
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function TiposOrigenAtencionSeleccionarPorCodigo(sCodigo As String, lIdTipoServicio As Long) As DOTipoOrigenAtencion
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposOrigenAtencion
Dim oDOOrigenAtencion As New DOTipoOrigenAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    oDOOrigenAtencion.Codigo = sCodigo
    oDOOrigenAtencion.idTipoServicio = lIdTipoServicio
    If oTabla.SeleccionarPorCodigo(oDOOrigenAtencion) Then
        Set TiposOrigenAtencionSeleccionarPorCodigo = oDOOrigenAtencion
    Else
        Set TiposOrigenAtencionSeleccionarPorCodigo = Nothing
    End If
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function TiposDestinoAtencionSeleccionarDestinosDeObsEmergencia() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposDestinosAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposDestinoAtencionSeleccionarDestinosDeObsEmergencia = oTabla.SeleccionarDestinosDeObsEmergencia
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function TiposDestinoAtencionSeleccionarDestinosDeConsultorioEmergencia() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposDestinosAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposDestinoAtencionSeleccionarDestinosDeConsultorioEmergencia = oTabla.SeleccionarDestinosDeConsultorioEmergencia
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function TiposDestinoAtencionSeleccionarDestinosDeObservacionEmergencia() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposDestinosAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposDestinoAtencionSeleccionarDestinosDeObservacionEmergencia = oTabla.SeleccionarDestinosDeObsEmergencia
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function TiposDestinoAtencionSeleccionarDestinosDeHospitalizacion(lnTipoServicioHospitalizacion As sghTipoServicioHospitalizacion) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposDestinosAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposDestinoAtencionSeleccionarDestinosDeHospitalizacion = oTabla.SeleccionarDestinosDeHospitalizacion(lnTipoServicioHospitalizacion)
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function TiposDestinoAtencionSeleccionarDestinosDeConsultoriosExternos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposDestinosAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set TiposDestinoAtencionSeleccionarDestinosDeConsultoriosExternos = oTabla.SeleccionarDestinosDeConsultoriosExternos
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
'PJLLE 03042017
Function TiposDestinoAtencionSeleccionarPorCodigo(sCodigo As String, lTipoServicio As Long, sDescripcion As String) As DOTipoDestinoAtencion
Dim oConexion As New ADODB.Connection
Dim oTabla As New TiposDestinosAtencion
Dim oDODestinoAtencion As New DOTipoDestinoAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    oDODestinoAtencion.Codigo = sCodigo
    oDODestinoAtencion.idTipoServicio = lTipoServicio
    oDODestinoAtencion.Descripcion = sDescripcion
    
    If oTabla.SeleccionarPorCodigo(oDODestinoAtencion) Then
        Set TiposDestinoAtencionSeleccionarPorCodigo = oDODestinoAtencion
    Else
        Set TiposDestinoAtencionSeleccionarPorCodigo = Nothing
    End If
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function AtencionesDiagnosticosSeleccionarComplicaciones(lIdAtencion As Long) As Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesDiagnosticos
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set AtencionesDiagnosticosSeleccionarComplicaciones = oTabla.SeleccionarComplicaciones(lIdAtencion)
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function
Function AtencionesDiagnosticosSeleccionarPorAtencion(lIdAtencion As Long, IdTipoDiagnostico As Long, oConexion As Connection) As Recordset
    Dim oTabla As New AtencionesDiagnosticos
    Set oTabla.Conexion = oConexion
    Set AtencionesDiagnosticosSeleccionarPorAtencion = oTabla.SeleccionarPorAtencion(lIdAtencion, IdTipoDiagnostico)
    ms_MensajeError = oTabla.MensajeError
    Set oTabla = Nothing

End Function

Function AtencionesDiagnosticosSeleccionarPorNroCuenta(lnIdCuentaAtencion As Long) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDiagnosticosXidCuentaAtencion"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesDiagnosticosSeleccionarPorNroCuenta = oRecordset
   oConexion.Close
   Set oCommand = Nothing
   Set oConexion = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function EstanciaHospitalariaSeleccionarPorAtencion(lIdAtencion As Long, lnSecuenciaMayorA As Long, oConexion As Connection) As Recordset
Dim oTabla As New AtencionesEstanciaHosp
    Set oTabla.Conexion = oConexion
    Set EstanciaHospitalariaSeleccionarPorAtencion = oTabla.SeleccionarPorAtencion(lIdAtencion, lnSecuenciaMayorA)
    ms_MensajeError = oTabla.MensajeError

End Function
Function EstanciaHospitalariaSeleccionarTodosPorCuentaAtencion(lIdcuentaAtencion As Long) As Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEstanciaHosp
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EstanciaHospitalariaSeleccionarTodosPorCuentaAtencion = oTabla.SeleccionarTodosPorCuentaAtencion(lIdcuentaAtencion)
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function


Function AtencionesNacimientosSeleccionarPorAtencion(lIdAtencion As Long, oConexion As Connection) As Recordset
Dim oTabla As New AtencionesNacimientos
    Set oTabla.Conexion = oConexion
    Set AtencionesNacimientosSeleccionarPorAtencion = oTabla.SeleccionarPorAtencion(lIdAtencion)
    ms_MensajeError = oTabla.MensajeError
    Set oTabla = Nothing

End Function

'*********************************************************
'            CITAS BLOQUEADAS
'*********************************************************
Function CitasBloqueadasAgregar(oDoCitaBloqueada As DOCitaBloqueada) As Boolean
Dim oConexion As New ADODB.Connection
Dim oCitasBloqueadas As New CitasBloqueadas
    
    CitasBloqueadasAgregar = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oCitasBloqueadas.Conexion = oConexion
    If oCitasBloqueadas.Insertar(oDoCitaBloqueada) Then
        CitasBloqueadasAgregar = True
    Else
        ms_MensajeError = oCitasBloqueadas.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oCitasBloqueadas = Nothing
    
End Function

Function CitasBloqueadasModificar(oDoCitaBloqueada As DOCitaBloqueada) As Boolean
Dim oConexion As New ADODB.Connection
Dim oCitasBloqueadasClinica As New CitasBloqueadas
    
    CitasBloqueadasModificar = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oCitasBloqueadasClinica.Conexion = oConexion
    If oCitasBloqueadasClinica.Modificar(oDoCitaBloqueada) Then
        CitasBloqueadasModificar = True
    Else
        ms_MensajeError = oCitasBloqueadasClinica.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oCitasBloqueadasClinica = Nothing
    
End Function

Function CitasBloqueadasEliminar(oDoCitaBloqueada As DOCitaBloqueada) As Boolean
Dim oConexion As New ADODB.Connection
Dim oCitasBloqueadasClinica As New CitasBloqueadas
    
    CitasBloqueadasEliminar = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oCitasBloqueadasClinica.Conexion = oConexion
    If oCitasBloqueadasClinica.Eliminar(oDoCitaBloqueada) Then
        CitasBloqueadasEliminar = True
    Else
        ms_MensajeError = oCitasBloqueadasClinica.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oCitasBloqueadasClinica = Nothing
    
End Function

Function CitasBloqueadasEliminarPorUsuario(lIdUsuario As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oCitasBloqueadasClinica As New CitasBloqueadas
    
    CitasBloqueadasEliminarPorUsuario = False
    
    oConexion.Open sighEntidades.CadenaConexion
    Set oCitasBloqueadasClinica.Conexion = oConexion
    If oCitasBloqueadasClinica.EliminarPorUsuario(lIdUsuario) Then
        CitasBloqueadasEliminarPorUsuario = True
    Else
        ms_MensajeError = oCitasBloqueadasClinica.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oCitasBloqueadasClinica = Nothing
    
End Function

Function CitasBloqueadasSeleccionarPorId(IdCitasBloqueadas As Long) As DOCitaBloqueada
Dim oConexion As New ADODB.Connection
Dim oCitasBloqueadas As New CitasBloqueadas
Dim oDOCitasBloqueadas As New DOCitaBloqueada
    
    Set CitasBloqueadasSeleccionarPorId = Nothing
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oCitasBloqueadas.Conexion = oConexion
    oDOCitasBloqueadas.idCitaBloqueada = IdCitasBloqueadas
    If oCitasBloqueadas.SeleccionarPorId(oDOCitasBloqueadas) Then
        Set CitasBloqueadasSeleccionarPorId = oDOCitasBloqueadas
    End If
    oConexion.Close

    ms_MensajeError = oCitasBloqueadas.MensajeError
    Set oConexion = Nothing
    Set oCitasBloqueadas = Nothing

End Function



Function EmergenciaCausaExternaMorbilidadSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaCausaExternaMorbilidadSeleccionarTodos = oTabla.CausaExternaMorbilidadSeleccionarTodos()
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaClaseAccidenteSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaClaseAccidenteSeleccionarTodos = oTabla.ClaseAccidenteSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaGrupoOcupacionalALABSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaGrupoOcupacionalALABSeleccionarTodos = oTabla.GrupoOcupacionalALABSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaLugarEventoSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaLugarEventoSeleccionarTodos = oTabla.LugarEventoSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaPosicionLesionadoSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaPosicionLesionadoSeleccionarTodos = oTabla.PosicionLesionadoALABSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaRelacionAgresorVictimaSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaRelacionAgresorVictimaSeleccionarTodos = oTabla.RelacionAgresorVictimaSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaSeguridadSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaSeguridadSeleccionarTodos = oTabla.SeguridadSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaTipoAgenteAGANSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaTipoAgenteAGANSeleccionarTodos = oTabla.TipoAgenteAGANSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaTipoEventoSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaTipoEventoSeleccionarTodos = oTabla.TipoEventoSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function EmergenciaTipoTransporteSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaTipoTransporteSeleccionarTodos = oTabla.TipoTransporteSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function


Function EmergenciaTipoVehiculoSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaTipoVehiculoSeleccionarTodos = oTabla.TipoVehiculoSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function


Function EmergenciaUbicacionLesionadoSeleccionarTodos() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesEmergencia
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set EmergenciaUbicacionLesionadoSeleccionarTodos = oTabla.UbicacionLesionadoSeleccionarTodos()
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function AtencionesEmergenciaSeleccionarPorId(IdAtencionEmergencia As Long, oConexion As Connection) As DOAtencionEmergencia
Dim oAtencionesEmergencia As New AtencionesEmergencia
Dim oDOAtencionEmergencia As New DOAtencionEmergencia
    
    Set AtencionesEmergenciaSeleccionarPorId = Nothing
    Set oAtencionesEmergencia.Conexion = oConexion
    oDOAtencionEmergencia.IdAtencionEmergencia = IdAtencionEmergencia
    If oAtencionesEmergencia.SeleccionarPorId(oDOAtencionEmergencia) Then
        Set AtencionesEmergenciaSeleccionarPorId = oDOAtencionEmergencia
    End If

    ms_MensajeError = oAtencionesEmergencia.MensajeError
    Set oAtencionesEmergencia = Nothing

End Function
Function AtencionHospObtenerUltimoPorIdPaciente(lidPaciente As Long, lTipoServicio As Long) As DOAtencion
Dim oConexion As New ADODB.Connection
Dim oAtenciones As New Atenciones
Dim oDoAtencion As New DOAtencion
    
    
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oAtenciones.Conexion = oConexion
    Set AtencionHospObtenerUltimoPorIdPaciente = oAtenciones.SeleccionarUltimaAtencionHospitalizacion(lidPaciente, lTipoServicio)
    
    oConexion.Close

    ms_MensajeError = oAtenciones.MensajeError
    Set oConexion = Nothing
    Set oAtenciones = Nothing
End Function
Function AtencionesEmergenciaSeleccionarIdPorIdAtencion(idAtencion As Long, oConexion As Connection) As Long
    Dim oAtencionesEmergencia As New AtencionesEmergencia
    AtencionesEmergenciaSeleccionarIdPorIdAtencion = 0
    Set oAtencionesEmergencia.Conexion = oConexion
    
    AtencionesEmergenciaSeleccionarIdPorIdAtencion = oAtencionesEmergencia.SeleccionarIdPorIdAtencion(idAtencion)
        
    ms_MensajeError = oAtencionesEmergencia.MensajeError
    Set oAtencionesEmergencia = Nothing
End Function

Function AtencionesFiltrarPacientesParaIngresarProcedimientos(oDOPaciente As doPaciente, oDOCuentaAtencion As DOCuentaAtencion) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set AtencionesFiltrarPacientesParaIngresarProcedimientos = oTabla.FiltrarPacientesParaIngresarProcedimientos(oDOPaciente, oDOCuentaAtencion)
    ms_MensajeError = oTabla.MensajeError
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function

Function CuentasAtencionDatosPacientePorIdCuentaAtencion1(lIdcuentaAtencion As Long) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New CuentasAtencion
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set CuentasAtencionDatosPacientePorIdCuentaAtencion1 = oTabla.DatosPacientePorIdCuentaAtencion(lIdcuentaAtencion)
    ms_MensajeError = oTabla.MensajeError
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing

End Function


Sub Trace(sMensaje As String, NombreDeMetodo As String)
    MsgBox "Mensaje: " & sMensaje + Chr(13) + "Metodo:" & NombreDeMetodo + Chr(13) + "Clase de Negocio: ReglasAdmision", vbInformation, "Capa de negocios, reglas de admisi�n"
End Sub

Function FuenteFinanciamientoSeleccionarPorIdAtencion(lnIdAtencion As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    Set FuenteFinanciamientoSeleccionarPorIdAtencion = Nothing
    ms_MensajeError = ""
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "FuenteFinanciamientoSeleccionarPorIdAtencion"
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set FuenteFinanciamientoSeleccionarPorIdAtencion = oRecordset
    Set oCommand = Nothing
    Set oParameter = Nothing
   
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function


Function CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado(lnIdCentroPoblado As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    Set CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado = Nothing
    ms_MensajeError = ""
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado"
        Set oParameter = .CreateParameter("@IdCentroPoblado", adInteger, adParamInput, 0, lnIdCentroPoblado): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado = oRecordset
    Set oCommand = Nothing
    Set oParameter = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function

Function DevuelveServiciosDelHospital(lcFiltro As String, lcEspecialidades As String, lnTipoEstado As sghTipoEstados, lnOrden As sghOrdenDeServiciosHospital) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim lcSql As String, sWhere As String
Dim oConexion As New Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    lcSql = ""
    sWhere = ""
    If lnTipoEstado <> sghFiltraAnuladosYactivos Then
        lcSql = lcSql & " and dbo.Servicios.idEstado= " & lnTipoEstado
    End If
    If lcEspecialidades <> "" Then
       lcSql = lcSql & lcEspecialidades
    End If
    If lnOrden = sghPorDescServicio Then
       lcSql = lcSql & " ORDER BY dbo.Servicios.Nombre"
    Else
       lcSql = lcSql & " ORDER BY dbo.TiposServicio.Descripcion,dbo.Servicios.Nombre"
    End If
    lcSql = lcFiltro & lcSql
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "DevuelveServiciosDelHospitalFiltro"
        Set oParameter = .CreateParameter("@lcFiltro", adVarChar, adParamInput, 1000, lcSql): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set DevuelveServiciosDelHospital = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
    
End Function

Function DevuelveEspecialidadesDelHospital(lcFiltro As String) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New Connection
oConexion.CommandTimeout = 300
oConexion.CursorLocation = adUseClient
oConexion.Open sighEntidades.CadenaConexion
   With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "DevuelveEspecialidadesDelHospitalfiltro"
        Set oParameter = .CreateParameter("@lcFiltro", adVarChar, adParamInput, 1000, lcFiltro): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set DevuelveEspecialidadesDelHospital = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function AtencionesSeleccionarPorIdAtencion(lnIdAtencion As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    Set AtencionesSeleccionarPorIdAtencion = Nothing
    ms_MensajeError = ""
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarPorIdAtencion"
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarPorIdAtencion = oRecordset
   Set oConexion = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function

Function ValidaEdadMaximaYSexoSegunServicioHosp(lnEdad As Long, lnTipoEdad As Long, lnTipoSexo As Long, lnIdServicioHospital As Long) As Boolean
    Dim oRsTmp As New Recordset
    Dim lnEdadEnDias As Long
    Dim lcMensaje1 As String
    Dim oReglasComunes As New ReglasComunes
    lnEdadEnDias = 0
    ValidaEdadMaximaYSexoSegunServicioHosp = False
    With oRsTmp
         Set oRsTmp = oReglasComunes.ServiciosSeleccionarXidentificador(lnIdServicioHospital)
         If oRsTmp.RecordCount > 0 Then
            'edad
            Select Case lnTipoEdad
            Case 1   'a�os
                lnEdadEnDias = 365 * lnEdad
            Case 2   'mes
                lnEdadEnDias = 30 * lnEdad
            Case 3   'dias
                lnEdadEnDias = lnEdad
            Case Else 'horas
                lnEdadEnDias = 1
            End Select
            lcMensaje1 = "Para el Servicio: " & oRsTmp.Fields("nombre").Value & Chr(13) & DevuelveRangoEdadesDiaMesAnio(Str(oRsTmp.Fields!minimaEdad), Str(oRsTmp.Fields!maximaEdad))
            If Not (lnEdadEnDias >= oRsTmp.Fields!minimaEdad And lnEdadEnDias <= oRsTmp.Fields!maximaEdad) Then
               MsgBox lcMensaje1, vbInformation, "Mensaje"
               Exit Function
            End If
            'sexo
            If oRsTmp.Fields!soloTipoSexo <> 3 Then
                If IsNull(oRsTmp.Fields!soloTipoSexo) Or oRsTmp.Fields!soloTipoSexo = 0 Then
                ElseIf oRsTmp.Fields!soloTipoSexo <> lnTipoSexo Then
                     MsgBox "Para el Servicio: " & oRsTmp.Fields!nombre & Chr(13) & "s�lo acepta Pacientes con Sexo: " & IIf(oRsTmp.Fields!soloTipoSexo = 1, "Masculino", "Femenino"), vbInformation, "Mensaje"
                     Exit Function
                End If
            End If
         Else
            MsgBox "No existe el SERVICIO DEL HOSPITAL", vbInformation, "Mensaje"
            Exit Function
         End If
         oRsTmp.Close
    End With
    Set oRsTmp = Nothing
    ValidaEdadMaximaYSexoSegunServicioHosp = True
End Function

Function PacientesFiltraPorNroDocumentoYtipo(lcNroDocumento As String, lnIdDocIdentidad As Long, _
                                             Optional oConexion1 As Connection) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Pacientes
    If oConexion1 Is Nothing Then
        oConexion.CommandTimeout = 300
        oConexion.CursorLocation = adUseClient
        oConexion.Open sighEntidades.CadenaConexion
        Set oTabla.Conexion = oConexion
    Else
        Set oTabla.Conexion = oConexion1
    End If
    
    Set PacientesFiltraPorNroDocumentoYtipo = oTabla.PacientesFiltraPorNroDocumentoYtipo(lcNroDocumento, lnIdDocIdentidad)
    If oConexion1 Is Nothing Then
       oConexion.Close
    End If
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function





Function AtencionesSeleccionarPorIdAtencionTipoServicio(lnIdAtencion As Long, lnIdTipoServicio As Long, Optional oConexion1 As Connection) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    Set AtencionesSeleccionarPorIdAtencionTipoServicio = Nothing
    ms_MensajeError = ""
    If oConexion1 Is Nothing Then
     oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
   
    End If
    With oCommand
        .CommandType = adCmdStoredProc
        If oConexion1 Is Nothing Then
           Set .ActiveConnection = oConexion
        Else
           Set .ActiveConnection = oConexion1
        End If
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarPorIdAtencionTipoServicio"
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdTipoServicio", adInteger, adParamInput, 0, lnIdTipoServicio): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarPorIdAtencionTipoServicio = oRecordset
   
      Set oConexion = Nothing
   
    Set oCommand = Nothing
    Set oParameter = Nothing
   Set oConexion = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function

Function FactOrdenServicioSeleccionarPorIdOrden(lnIdOrden As Long, Optional oConexion1 As Connection) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    If oConexion1 Is Nothing Then
        oConexion.CursorLocation = adUseClient
        oConexion.Open sighEntidades.CadenaConexion
    End If
    With oCommand
        .CommandType = adCmdStoredProc
        If oConexion1 Is Nothing Then
           Set .ActiveConnection = oConexion
        Else
           Set .ActiveConnection = oConexion1
        End If
        .CommandTimeout = 150
        .CommandText = "FactOrdenServicioSeleccionarPorIdOrden"
        Set oParameter = .CreateParameter("@IdOrden", adInteger, adParamInput, 0, lnIdOrden): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set FactOrdenServicioSeleccionarPorIdOrden = oRecordset
   Set oConexion = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
   Set oConexion = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function

Function AtencionesSeleccionarPorIdPaciente(lnIdPaciente As Long, lnIdTipoServicio As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    Set AtencionesSeleccionarPorIdPaciente = Nothing
    ms_MensajeError = ""
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarPorIdPaciente"
        Set oParameter = .CreateParameter("@IdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdTipoServicio", adInteger, adParamInput, 0, lnIdTipoServicio): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarPorIdPaciente = oRecordset
    Set oCommand = Nothing
    Set oParameter = Nothing
   Set oConexion = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function


Function HistoriasClinicasSeleccionarPorFechaEgresoMedico(ldFechaEgresoIni As Date, ldFechaEgresoFin As Date, lcOrdenFiltro As String, ml_TipoServicio As Integer) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String, lcSql As String
    lcSql = ""
    If ml_TipoServicio = 0 Then
           If lcOrdenFiltro = "HC" Then
              lcSql = lcSql & " order by dbo.Pacientes.NroHistoriaClinica"
           ElseIf lcOrdenFiltro = "FECHAEGRESO" Then
              lcSql = lcSql & " order by dbo.Atenciones.fechaEgreso,dbo.Atenciones.horaEgreso"
           Else
              lcSql = lcSql & " order by dbo.Pacientes.ApellidoPaterno,dbo.Pacientes.ApellidoMaterno,dbo.Pacientes.PrimerNombre"
           End If
    Else
           If lcOrdenFiltro = "HC" Then
              lcSql = lcSql & " order by dbo.Pacientes.NroHistoriaClinica"
           Else
              lcSql = lcSql & " order by dbo.Pacientes.ApellidoPaterno,dbo.Pacientes.ApellidoMaterno,dbo.Pacientes.PrimerNombre"
           End If
    End If
    ms_MensajeError = ""
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        If ml_TipoServicio = 0 Then
           .CommandText = "AtencionesSeleccionarHospitalizadosPorFechasDeEgresoMedico"
        Else
           .CommandText = "AtencionesSeleccionarEmergenciaPorFechasDeEgresoMedico"
        End If
        Set oParameter = .CreateParameter("@FechaEgrIni", adVarChar, adParamInput, 10, ldFechaEgresoIni): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@FechaEgrFin", adVarChar, adParamInput, 10, ldFechaEgresoFin): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFiltro", adVarChar, adParamInput, 1000, lcSql): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set HistoriasClinicasSeleccionarPorFechaEgresoMedico = oRecordset
   Set oCommand = Nothing
   Set oConexion = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function



Function AtencionesSeleccionarPorFechasDeIngresoYtipoServicio(ldFechaEgresoIni As Date, ldFechaEgresoFin As Date, lnIdTipoServicio As Integer) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    Set AtencionesSeleccionarPorFechasDeIngresoYtipoServicio = Nothing
    ms_MensajeError = ""
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarPorFechasDeIngresoYtipoServicio"
        Set oParameter = .CreateParameter("@FechaEgrIni", adDate, adParamInput, 0, ldFechaEgresoIni): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@FechaEgrFin", adDate, adParamInput, 0, ldFechaEgresoFin): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdTipoServicio", adInteger, adParamInput, 0, lnIdTipoServicio): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarPorFechasDeIngresoYtipoServicio = oRecordset
    Set oCommand = Nothing
    Set oParameter = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function


Function AdmisionAlojadosAgregar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oDOEstanciaHospitalaria As DOEstanciaHospitalaria, lbPacienteNN As Boolean, lnIdTablaLISTBARITEMS As Long, lcNombrePc As String, lcObservacionesAuditoria As String, lnIdNacimientoSeleccionado As Long, mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim oCamas As New Camas
Dim oDoCamas As New DOCama
Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
Dim oCamasMovimientos As New CamasMovimientos
Dim oDOCamasMovimientos As New DOCamasMovimientos
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOAtencionNacimiento As New DOAtencionNacimiento, oAtencionesNacimientos As New AtencionesNacimientos
Dim oDoAtencionesHijoMadre As New DoAtencionesHijoMadre, oAtencionesHijoMadre As New AtencionesHijoMadre
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim oRsTmp As New Recordset

    oConexion.Open sighEntidades.CadenaConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oCamas.Conexion = oConexion
    Set oEstanciaHospitalaria.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oCamasMovimientos.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    Set oAtencionesHijoMadre.Conexion = oConexion
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    bPacienteNuevo = False
    If oDOPaciente.idPaciente = 0 Then
        'Paciente nuevo
        bPacienteNuevo = True
        'crea la historia clinica, si es difrenete a manual
         oDOPaciente.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
        'Agregar paciente
        If Not PacientesAgregar(oDOPaciente) Then
            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
        End If
    Else
        '********Paciente antiguo
        If Not PacientesModificar(oDOPaciente, IIf(lbPacienteNN = True, False, True)) Then
            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
        End If
    End If
    '
    'Agregar cuenta atenci�n
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oCuentaAtencion.Insertar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '
    'Agregar atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    oDoAtencion.IdCuentaAtencion = oDOCuentaAtencion.IdCuentaAtencion
    If Not oAtencion.Insertar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "A", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)    'ListBarItems.idListItem
    '
    'Agregar estancia en el servicio
    oDOEstanciaHospitalaria.idAtencion = oDoAtencion.idAtencion
    If Not oEstanciaHospitalaria.Insertar(oDOEstanciaHospitalaria) Then
        bProcesoOK = False: ms_MensajeError = oEstanciaHospitalaria.MensajeError: GoTo Terminar
    End If
    '
    'Actualizar cama
    If Not oCamas.ActualizarIdPaciente(oDOPaciente.idPaciente, oDOEstanciaHospitalaria.IdCama) Then
        bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
    End If

    '-----Chequea Si la "Cama de Ingreso" no pertenece al "Servicio de Ingreso"
    '-----de ser asi la "cama" pasar�  al "servicio" como PRESTAMO en forma automatica
    If oDoAtencion.IdCamaIngreso > 0 Then
        oDoCamas.IdCama = oDoAtencion.IdCamaIngreso
        If Not oCamas.SeleccionarPorId(oDoCamas) Then
            bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
        End If
        If oDoCamas.IdServicioUbicacionActual <> oDoAtencion.idServicioIngreso Then
           oDoCamas.IdServicioUbicacionActual = oDoAtencion.idServicioIngreso
           oDoCamas.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamas.Modificar(oDoCamas) Then
                bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
           End If
           oDOCamasMovimientos.IdCama = oDoCamas.IdCama
           oDOCamasMovimientos.IdFechaIngreso = lcBuscaParametro.RetornaFechaHoraServidorSQL
           oDOCamasMovimientos.IdServicio = oDoCamas.IdServicioUbicacionActual
           oDOCamasMovimientos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamasMovimientos.Insertar(oDOCamasMovimientos) Then
                bProcesoOK = False: ms_MensajeError = oCamasMovimientos.MensajeError: GoTo Terminar
           End If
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
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    If Not oAtencionesDatosAdicionales.Insertar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    '
    ms_MensajeError = ""
Terminar:
    If bProcesoOK Then
        AdmisionAlojadosAgregar = True
        oConexion.CommitTrans
    Else
        AdmisionAlojadosAgregar = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
    Set oCamas = Nothing
    Set oEstanciaHospitalaria = Nothing
    Set oCamasMovimientos = Nothing
    Set oAtencionesDatosAdicionales = Nothing
    Set oRsTmp = Nothing
    Set oDOAtencionNacimiento = Nothing
    Set oDoAtencionesHijoMadre = Nothing
    Set oAtencionesHijoMadre = Nothing
End Function


Function AdmisionAlojadosModificar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oDOEstanciaHospitalaria As DOEstanciaHospitalaria, lbPacienteNN As Boolean, lnIdTablaLISTBARITEMS As Long, lcNombrePc As String, lcObservacionesAuditoria As String, lnIdNacimientoSeleccionado As Long, mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim oCamas As New Camas
Dim oDOCama As New DOCama
Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
Dim oDOCamasMovimientos As New DOCamasMovimientos
Dim oCamasMovimientos As New CamasMovimientos
Dim oDoFactOrdenServ As New DoFactOrdenServ
Dim oBuscaDiasPaciente As New SIGHDatos.Parametros
Dim oFactOrdenesServicio As New FactOrdenServicio
Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oFacturacionServicioFinan As New FacturacionServicioFin
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOAtencionNacimiento As New DOAtencionNacimiento, oAtencionesNacimientos As New AtencionesNacimientos
Dim oDoAtencionesHijoMadre As New DoAtencionesHijoMadre, oAtencionesHijoMadre As New AtencionesHijoMadre
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim lnIdServicio As Long
Dim lnIdtipoFinanciamiento As Long
Dim lnPrecioUnitario As Double
Dim oRsTmp As New Recordset
Dim oRsTmp1 As New Recordset
Dim lcHoraEstanciaMax As String

    oConexion.Open sighEntidades.CadenaConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oCamas.Conexion = oConexion
    Set oEstanciaHospitalaria.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oCamasMovimientos.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFacturacionServicioFinan.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    Set oAtencionesHijoMadre.Conexion = oConexion
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    lcHoraEstanciaMax = lcBuscaParametro.SeleccionaFilaParametro(201)
    bPacienteNuevo = False
    '********Paciente antiguo
    If Not PacientesModificar(oDOPaciente, IIf(lbPacienteNN = True, False, True)) Then
        bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
    End If
    '
    'atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)     'ListBarItems.idListItem
    '
    'cuenta atenci�n
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '
    'Actualizar cama
    If oDoAtencion.IdEstadoAtencion = sghEstadoTabla.sghAnulado Then
        'Eliminar Id paciente de las camas ocupadas
        If Not oCamas.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
            bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
        End If
    Else
        If Not oCamas.ActualizarIdPaciente(oDOPaciente.idPaciente, oDOEstanciaHospitalaria.IdCama) Then
            bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
        End If
    End If
    '
    'estancia en el servicio
    If oDoAtencion.fechaEgreso <> 0 Then
        oDOEstanciaHospitalaria.idAtencion = oDoAtencion.idAtencion
        If Not oEstanciaHospitalaria.Modificar(oDOEstanciaHospitalaria) Then
            bProcesoOK = False: ms_MensajeError = oEstanciaHospitalaria.MensajeError: GoTo Terminar
        End If
        '
    End If
    '
    '***************daniel barrantes**************
    '***************Si el Paciente tiene ALTA MEDICA se genera
    '***************un SERVICIO a su CUENTA por los 'DIAS DE ESTANCIA'
    If sighEntidades.EsFecha(oDoAtencion.FechaEgresoAdministrativo, "DD/MM/AAAA") Then
        'Genera Facturacion por ESTADIA
        'If ldFechaEgresoMedicoAnterior <> oDoAtencion.FechaEgreso Then
            Dim lnDiasEstancia As Integer: Dim lnHorasEstancia As Integer
            Dim lcCodServicio As String
            
            'Eliminar Id paciente de las camas ocupadas
            If Not oCamas.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
                bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
            End If

            lnIdtipoFinanciamiento = oDoAtencion.IdFormaPago
            'Dias de Estancia
            lnDiasEstancia = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oDoAtencion.FechaIngreso, oDoAtencion.HoraIngreso, oDoAtencion.FechaEgresoAdministrativo, oDoAtencion.HoraEgresoAdministrativo, lcHoraEstanciaMax)
            'Horas de Estancia
            lnHorasEstancia = sighEntidades.HorasDelPacienteEnHospitalizacionEmergencia(oDoAtencion.FechaIngreso, oDoAtencion.HoraIngreso, oDoAtencion.FechaEgresoAdministrativo, oDoAtencion.HoraEgresoAdministrativo)
            'lcCodServicio = "99221"
            lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(202))   '4590
            If lnIdServicio > 0 Then
                'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion
                Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioFiltraPorIdCuenta(oDoAtencion.IdCuentaAtencion)
                If oRsTmp.RecordCount > 0 Then
                   oRsTmp.MoveFirst
                   Do While Not oRsTmp.EOF
                      If oRsTmp.Fields!IdPuntoCarga = 9 Then   'solo Hospitalizacion
                         oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                         oDoFacturacionServicioFinanc.idorden = oRsTmp.Fields!idorden
                         oDoFacturacionServicioDesp.idorden = oRsTmp.Fields!idorden
                         oDoFacturacionServicioDesp.idReceta = 0
                         Set oRsTmp1 = mo_ReglasFacturacion.FactOrdenServicioPagosSeleccionarPorIdOrden(oRsTmp.Fields!idorden, oConexion)
                         If oRsTmp1.RecordCount > 0 Then
                           If oRsTmp1.Fields!IdEstadoFacturacion = 1 Then
                                oDOFactOrdenServicioPagos.idorden = oRsTmp1.Fields!idorden
                                oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp1.Fields!idOrdenPago
                                oDoFacturacionServicioPagos.idOrdenPago = oRsTmp1.Fields!idOrdenPago
                                If Not oFacturacionServicioPagos.Eliminar(oDoFacturacionServicioPagos) Then
                                   bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                                End If
                                If Not oFactServicioPagos.Eliminar(oDOFactOrdenServicioPagos) Then
                                   bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                                End If
                           End If
                         End If
                         If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                            bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                         End If
                         If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                            bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                         End If
                         If Not oFactOrdenesServicio.Eliminar(oDoFactOrdenServ) Then
                            bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                         End If
                      End If
                      oRsTmp.MoveNext
                   Loop
                End If
                oRsTmp.Close
                Set oRsTmp = Nothing
                '********cabecera/detalle
                 lnPrecioUnitario = 0
                 lnIdtipoFinanciamiento = oDoAtencion.IdFormaPago
                 oDoCatalogoServicioHosp.PrecioUnitario = 0
                 Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdtipoFinanciamiento)
                 If oDoCatalogoServicioHosp.PrecioUnitario > 0 Then
                     lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
                 End If
'                 If lnPrecioUnitario > 0 Then
                     'Crear orden de servicio
                     With oDoFactOrdenServ
                         .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                         .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
                         .IdServicioPaciente = oDoAtencion.IdServicioEgreso
                         .IdEstadoFacturacion = 1               'Registrado
                         .idPaciente = oDoAtencion.idPaciente
                         .IdPuntoCarga = IIf(oDoAtencion.idTipoServicio = sghHospitalizacion, 9, 10)
                         .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                         .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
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
                           .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                           .IdEstadoFacturacion = 1   'Registrado
                           .idorden = oDoFactOrdenServ.idorden
                           .idUsuario = oDoAtencion.IdUsuarioAuditoria
                           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                       End With
                       If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
                           bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                       End If
                     End If
                     'Crear Detalle de servicio
                     With oDoFacturacionServicioDesp
                         .cantidad = lnDiasEstancia
                         .idorden = oDoFactOrdenServ.idorden
                         .idproducto = lnIdServicio
                         .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                         .Precio = lnPrecioUnitario
                         .total = lnDiasEstancia * lnPrecioUnitario
                         .idReceta = 0
                     End With
                     If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                            bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                     End If
                     If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
                        '***********Contado ***********
                        With oDoFacturacionServicioPagos
                            .cantidad = lnDiasEstancia
                            .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                            .idproducto = lnIdServicio
                            .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            .Precio = lnPrecioUnitario
                            .total = lnDiasEstancia * lnPrecioUnitario
                        End With
                        If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                            bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                        End If
                     Else
                        '***********Sis,Soat,exoneracion, convenio ***********
                        With oDoFacturacionServicioFinanc
                            .CantidadFinanciada = lnDiasEstancia
                            .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                            .idorden = oDoFactOrdenServ.idorden
                            .idproducto = lnIdServicio
                            .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                            .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            .IdUsuarioAutoriza = oDoAtencion.IdUsuarioAuditoria
                            .PrecioFinanciado = lnPrecioUnitario
                            .TotalFinanciado = lnDiasEstancia * lnPrecioUnitario
                            .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
                        End With
                        If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
                            bProcesoOK = False: GoTo Terminar
                        End If
                     End If
                 'End If
            End If
        'End If
    End If
    '-----Chequea Si la "Cama de Ingreso" no pertenece al "Servicio de Ingreso"
    '-----de ser asi la "cama" pasar�  al "servicio" como PRESTAMO en forma automatica
    If oDoAtencion.IdCamaIngreso > 0 Then
        oDOCama.IdCama = oDoAtencion.IdCamaIngreso
        If Not oCamas.SeleccionarPorId(oDOCama) Then
            bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
        End If
        If oDOCama.IdServicioUbicacionActual <> oDoAtencion.idServicioIngreso Then
           oDOCama.IdServicioUbicacionActual = oDoAtencion.idServicioIngreso
           oDOCama.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamas.Modificar(oDOCama) Then
                bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
           End If
           oDOCamasMovimientos.IdCama = oDOCama.IdCama
           oDOCamasMovimientos.IdFechaIngreso = lcBuscaParametro.RetornaFechaHoraServidorSQL
           oDOCamasMovimientos.IdServicio = oDOCama.IdServicioUbicacionActual
           oDOCamasMovimientos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamasMovimientos.Insertar(oDOCamasMovimientos) Then
                bProcesoOK = False: ms_MensajeError = oCamasMovimientos.MensajeError: GoTo Terminar
           End If
        End If
    End If
    '-----Chequea Si la "Cama de Egreso" no pertenece al "Servicio de Egreso"
    '-----de ser asi la "cama" pasar�  al "servicio" como PRESTAMO en forma automatica
    If oDoAtencion.IdCamaEgreso > 0 Then
        oDOCama.IdCama = oDoAtencion.IdCamaEgreso
        If Not oCamas.SeleccionarPorId(oDOCama) Then
            bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
        End If
        If oDOCama.IdServicioUbicacionActual <> oDoAtencion.IdServicioEgreso Then
           oDOCama.IdServicioUbicacionActual = oDoAtencion.IdServicioEgreso
           oDOCama.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamas.Modificar(oDOCama) Then
                bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
           End If
           oDOCamasMovimientos.IdCama = oDOCama.IdCama
           oDOCamasMovimientos.IdFechaIngreso = lcBuscaParametro.RetornaFechaHoraServidorSQL
           oDOCamasMovimientos.IdServicio = oDOCama.IdServicioUbicacionActual
           oDOCamasMovimientos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamasMovimientos.Insertar(oDOCamasMovimientos) Then
                bProcesoOK = False: ms_MensajeError = oCamasMovimientos.MensajeError: GoTo Terminar
           End If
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
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    If Not oAtencionesDatosAdicionales.Modificar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    '
    ms_MensajeError = ""
Terminar:

    If bProcesoOK Then
        AdmisionAlojadosModificar = True
        oConexion.CommitTrans
    Else
        AdmisionAlojadosModificar = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
    Set oCamas = Nothing
    Set oEstanciaHospitalaria = Nothing
    Set oCamasMovimientos = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oBuscaDiasPaciente = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oDoCatalogoServicioHosp = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oDoFacturacionServicioFinanc = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oFacturacionServicioFinan = Nothing
    Set oFactServicioPagos = Nothing
    Set oAtencionesDatosAdicionales = Nothing
    Set oRsTmp = Nothing
    Set oRsTmp1 = Nothing
    Set oDOAtencionNacimiento = Nothing
    Set oDoAtencionesHijoMadre = Nothing
    Set oAtencionesHijoMadre = Nothing
    Set oAtencionesNacimientos = Nothing
End Function

Function AdmisionAlojadosAnular(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oDOEstanciaHospitalaria As DOEstanciaHospitalaria, lbPacienteNN As Boolean, lnIdTablaLISTBARITEMS As Long, lcNombrePc As String, lcObservacionesAuditoria As String, lnIdNacimientoSeleccionado As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim oCamas As New Camas
Dim oDOCama As New DOCama
Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
Dim oDOCamasMovimientos As New DOCamasMovimientos
Dim oCamasMovimientos As New CamasMovimientos
Dim oDOAtencionNacimiento As New DOAtencionNacimiento, oAtencionesNacimientos As New AtencionesNacimientos
Dim oDoAtencionesHijoMadre As New DoAtencionesHijoMadre, oAtencionesHijoMadre As New AtencionesHijoMadre
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim oRsTmp As New Recordset

    oConexion.Open sighEntidades.CadenaConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oCamas.Conexion = oConexion
    Set oEstanciaHospitalaria.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oCamasMovimientos.Conexion = oConexion
    Set oAtencionesNacimientos.Conexion = oConexion
    Set oAtencionesHijoMadre.Conexion = oConexion
    
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    bPacienteNuevo = False
    '
    'atencion
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "E", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)     'ListBarItems.idListItem
    '
    'cuenta atenci�n
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '
    'Desocupa cama
    If Not oCamas.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
        bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
    End If
    '
    '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento
    '****Elimina la Cuenta de la madre con la cuenta con el hijo..................tabla: AtencionesHijoMadre
    If oAtencionesNacimientos.AsignaNULLidPacienteNacido(oDOPaciente.idPaciente) = False Then
       ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
    End If
    oDoAtencionesHijoMadre.idAtencion = oDoAtencion.idAtencion
    oDoAtencionesHijoMadre.IdUsuarioAuditoria = oDOPaciente.IdUsuarioAuditoria
    If oAtencionesHijoMadre.Eliminar(oDoAtencionesHijoMadre) = False Then
       ms_MensajeError = oAtencionesHijoMadre.MensajeError: GoTo Terminar
    End If
    
    
    ms_MensajeError = ""
    '
Terminar:
    If bProcesoOK Then
        AdmisionAlojadosAnular = True
        oConexion.CommitTrans
    Else
        AdmisionAlojadosAnular = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
    Set oCamas = Nothing
    Set oEstanciaHospitalaria = Nothing
    Set oCamasMovimientos = Nothing
    Set oRsTmp = Nothing
    Set oDOAtencionNacimiento = Nothing
    Set oDoAtencionesHijoMadre = Nothing
    Set oAtencionesHijoMadre = Nothing
    Set oAtencionesNacimientos = Nothing
End Function

'debb-05/12/2015
Function BuscaSiEstaHospitalizado(lnIdPaciente As Long, oConexion As Connection, _
                                  lnTipoServicioLlamante As sghTipoServicio) As Boolean
    Dim oRsBuscaAtencPac As New Recordset
    Dim lcEstadosCta As String
    Dim lcEstadoActual As String
    Dim lnTotalDeuda As Double
    
    lcEstadosCta = ".4.5.9.11.13.14"
    BuscaSiEstaHospitalizado = False
    'Hospitalizacion
    Set oRsBuscaAtencPac = AtencionesSeleccionarPorIdPaciente(lnIdPaciente, 3)
    If oRsBuscaAtencPac.RecordCount > 0 Then
        oRsBuscaAtencPac.MoveLast
        lcEstadoActual = "." & Trim(Str(oRsBuscaAtencPac.Fields!IdEstado)) & "."
        If InStr(lcEstadosCta, lcEstadoActual) = 0 Then
            MsgBox "El paciente tiene una atenci�n pendiente en Hospitalizaci�n" + Chr(13) + "Fecha Ingreso: " & oRsBuscaAtencPac.Fields!FechaIngreso & "  Cuenta: " & Trim(Str(oRsBuscaAtencPac.Fields!IdCuentaAtencion)) & " " & oRsBuscaAtencPac.Fields!dplan & Chr(13) & "Debe dar de alta al paciente antes de agregar otra atenci�n", vbInformation, "Mensaje"
            BuscaSiEstaHospitalizado = True
            Exit Function
        End If
    End If
    'Emergencia -Consultorios
    Set oRsBuscaAtencPac = AtencionesSeleccionarPorIdPaciente(lnIdPaciente, 2)
    If oRsBuscaAtencPac.RecordCount > 0 Then
        oRsBuscaAtencPac.MoveLast
        lcEstadoActual = "." & Trim(Str(oRsBuscaAtencPac.Fields!IdEstado)) & "."
        If oRsBuscaAtencPac.Fields!IdEstado = 10 Then
           'con Alta Medica
           If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oRsBuscaAtencPac.Fields!IdFormaPago, oConexion) = False Then
              lnTotalDeuda = mo_ReglasFacturacion.RetornaConsumoFarmaciaServiciosPorNroCuenta(oRsBuscaAtencPac.Fields!IdCuentaAtencion, oConexion)
'              If MsgBox("El paciente tiene ALTA MEDICA en Consultorio-Emergencia" + Chr(13) + "Fecha Ingreso: " & oRsBuscaAtencPac.Fields!FechaIngreso & "  Cuenta: " & Trim(Str(oRsBuscaAtencPac.Fields!IdCuentaAtencion)) & " - " & oRsBuscaAtencPac.Fields!dplan & Chr(13) & Chr(13) & "�Desea realizar otra Admisi�n en Emergencia?", vbQuestion + vbYesNo, "Admisi�n") = vbNo Then
'                 BuscaSiEstaHospitalizado = True
'                 Exit Function
'              End If
           'Actualizado 16102014
              If MsgBox("El paciente tiene ALTA MEDICA en Consultorio-Emergencia" + Chr(13) + "Fecha Ingreso: " & oRsBuscaAtencPac.Fields!FechaIngreso & "  Cuenta: " & Trim(Str(oRsBuscaAtencPac.Fields!IdCuentaAtencion)) & " - " & oRsBuscaAtencPac.Fields!dplan & Chr(13) & Chr(13) & "�Desea realizar otra Admisi�n?", vbQuestion + vbYesNo, "Admisi�n") = vbNo Then 'A.Ya�ez 15/10/2014
                          BuscaSiEstaHospitalizado = True
                          Exit Function
              End If
           Else
              lnTotalDeuda = mo_ReglasFacturacion.RetornaTotalPagosPendientesPorNroCuentaDEBB(oRsBuscaAtencPac.Fields!IdCuentaAtencion, oConexion)
              If lnTotalDeuda > 0 Then
                    If MsgBox("El paciente tiene ALTA MEDICA en Consultorio-Emergencia" + Chr(13) + "Fecha Ingreso: " & oRsBuscaAtencPac.Fields!FechaIngreso & "  Cuenta: " & Trim(Str(oRsBuscaAtencPac.Fields!IdCuentaAtencion)) & " - " & oRsBuscaAtencPac.Fields!dplan + " - Debe: " & Format(lnTotalDeuda, "####,###,##0.00") & Chr(13) & Chr(13) & "�Desea realizar otra Admisi�n?", vbQuestion + vbYesNo, "Admisi�n") = vbNo Then
                       BuscaSiEstaHospitalizado = True
                       Exit Function
                    End If
              End If
           End If
        Else
            If InStr(lcEstadosCta, lcEstadoActual) = 0 Then
                MsgBox "El paciente tiene una atenci�n pendiente en Emergencia-Consultorios" + Chr(13) + "Fecha Ingreso: " & "  Cuenta: " & Trim(Str(oRsBuscaAtencPac.Fields!IdCuentaAtencion)) & " " & oRsBuscaAtencPac.Fields!dplan & Chr(13) & "Debe dar de alta al paciente antes de agregar otra atenci�n", vbInformation, "Mensaje"
                BuscaSiEstaHospitalizado = True
                Exit Function
            End If
        End If
    End If
    'CE
    If lnTipoServicioLlamante <> sghTipoServicio.sghConsultaExterna Then
        Set oRsBuscaAtencPac = AtencionesSeleccionarPorIdPaciente(lnIdPaciente, 1)
        If oRsBuscaAtencPac.RecordCount > 0 Then
            oRsBuscaAtencPac.MoveLast
            lcEstadoActual = "." & Trim(Str(oRsBuscaAtencPac.Fields!IdEstado)) & "."
            If InStr(lcEstadosCta, lcEstadoActual) = 0 Then
                If MsgBox("El paciente tiene una atenci�n pendiente en Consultorios Externo" + Chr(13) + "Fecha Ingreso: " & oRsBuscaAtencPac.Fields!FechaIngreso & "  Cuenta: " & Trim(Str(oRsBuscaAtencPac.Fields!IdCuentaAtencion)) & " " & oRsBuscaAtencPac.Fields!dplan & Chr(13) & Chr(13) & "�Desea Cerrar la Cuenta?", vbQuestion + vbYesNo, "Admisi�n") = vbYes Then
                    If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oRsBuscaAtencPac.Fields!IdFormaPago, oConexion) = False Then
                       CuentaAtencionPendientePagoSeguros oRsBuscaAtencPac.Fields!IdCuentaAtencion, oRsBuscaAtencPac.Fields!idPaciente, True
                    Else
                       CuentaAtencionCerradoAutomatico oRsBuscaAtencPac.Fields!IdCuentaAtencion, oRsBuscaAtencPac.Fields!idPaciente, True
                    End If
                Else
                    BuscaSiEstaHospitalizado = True
                End If
            End If
        End If
    End If
    Set oRsBuscaAtencPac = Nothing
End Function

Function AtencionesEstanciaHospitalariaSeleccionarPorIdAtencion(lnIdAtencion As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    Set AtencionesEstanciaHospitalariaSeleccionarPorIdAtencion = Nothing
    ms_MensajeError = ""
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesEstanciaHospitalariaSeleccionarPorIdAtencion"
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesEstanciaHospitalariaSeleccionarPorIdAtencion = oRecordset
    Set oCommand = Nothing
    Set oParameter = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function


Function DevuelveEspecialidadesServicioSegunUsuarioSistema(lnIdAreaLaboraUsuarioSistema As sghAreasLaboraEmpleado, lnIdUsuario As Long) As String
    Dim rsIdAlmacen As Recordset
    Dim oBuscaDondeLabora As New SIGHNegocios.ReglasComunes
    Dim lcEspecialidadesDelUsuario  As String
    Set rsIdAlmacen = oBuscaDondeLabora.DevuelveSubAreaDondeLaboraElUsuarioDelSistema(lnIdAreaLaboraUsuarioSistema, lnIdUsuario)
    lcEspecialidadesDelUsuario = ""
    If rsIdAlmacen.RecordCount > 0 Then
       lcEspecialidadesDelUsuario = " and ("
       rsIdAlmacen.MoveFirst
       Do While Not rsIdAlmacen.EOF
          lcEspecialidadesDelUsuario = lcEspecialidadesDelUsuario & " dbo.Servicios.idEspecialidad=" & Trim(Str(rsIdAlmacen.Fields!idLaboraSubArea)) & " or "
          rsIdAlmacen.MoveNext
       Loop
       DevuelveEspecialidadesServicioSegunUsuarioSistema = Left(lcEspecialidadesDelUsuario, Len(lcEspecialidadesDelUsuario) - 4) & ")"
    Else
       DevuelveEspecialidadesServicioSegunUsuarioSistema = lcEspecialidadesDelUsuario
    End If
    Set rsIdAlmacen = Nothing
    Set oBuscaDondeLabora = Nothing
End Function



Function BuscaAtencionesCEparaFormatoHIS(idServicioIngreso As Long, IdMedico As Long, lcFechaIngreso As String, lcFechaAlta As String) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesCEparaFormatoHIS"
        Set oParameter = .CreateParameter("@idServicioIngreso", adInteger, adParamInput, 0, idServicioIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdMedico", adInteger, adParamInput, 0, IdMedico): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFechaIngreso", adDBTimeStamp, adParamInput, 0, lcFechaIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFechaAlta", adDBTimeStamp, adParamInput, 0, lcFechaAlta): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set BuscaAtencionesCEparaFormatoHIS = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function BuscaAtencionesDxCEparaFormatoHIS(idAtencion As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDiagnosticosCEparaFormatoHIS"
        Set oParameter = .CreateParameter("@idAtencion", adInteger, adParamInput, 0, idAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set BuscaAtencionesDxCEparaFormatoHIS = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function




Sub CuentaAtencionCerradoAutomatico(lnIdCuentaAtencion As Long, lnIdPaciente As Long, EsConsultaExterna As Boolean)
    Dim oConexion As New ADODB.Connection
    Dim oRsTmp As New ADODB.Recordset
    Dim sSql As String
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    Dim lcHora As String
    On Error GoTo ErrCierre
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.BeginTrans
    '

    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CamasLimpiaIdPaciente"
        Set oParameter = .CreateParameter("@lIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        .Execute
    End With
    '
    lcHora = Format(Time, "hh:mm")
    Set oCommand = Nothing
    Set oParameter = Nothing
    With oCommand
       .CommandType = adCmdStoredProc
       Set .ActiveConnection = oConexion
       .CommandText = "FacturacionCuentasAtencionCerradoAutomatico"
        Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdUsuarioAuditoria", adInteger, adParamInput, 0, 738): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcHoraCierre", adChar, adParamInput, 5, lcHora): .Parameters.Append oParameter
       .Execute
    End With
    '
    oConexion.CommitTrans
    oConexion.Close
    Set oConexion = Nothing
    Set oCommand = Nothing
    Set oRsTmp = Nothing
    Exit Sub
ErrCierre:
    oConexion.RollbackTrans
    oConexion.Close
    Set oConexion = Nothing
    Set oCommand = Nothing
End Sub

Sub CuentaAtencionPendientePagoSeguros(lnIdCuentaAtencion As Long, lnIdPaciente As Long, EsConsultaExterna As Boolean)
    Dim oConexion As New ADODB.Connection
    Dim oRsTmp As New ADODB.Recordset
    Dim sSql As String
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    Dim lcHora As String
    Dim lnTotalDeuda As Double
    Dim mo_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
    On Error GoTo ErrCierre
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.BeginTrans
    '
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CamasLimpiaIdPaciente"
        Set oParameter = .CreateParameter("@lIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        .Execute
    End With
    '
    lnTotalDeuda = mo_ReglasFacturacion.RetornaConsumoFarmaciaServiciosPorNroCuenta(lnIdCuentaAtencion, oConexion)
    lcHora = Format(Time, "hh:mm")
    Set oCommand = Nothing
    Set oParameter = Nothing
    With oCommand
       .CommandType = adCmdStoredProc
       Set .ActiveConnection = oConexion
       .CommandText = "FacturacionCuentasAtencionPendientePagoSeguro"
        Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdUsuarioAuditoria", adInteger, adParamInput, 0, 738): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcHoraCierre", adChar, adParamInput, 5, lcHora): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lnDeudaPendiente", adCurrency, adParamInput, 0, lnTotalDeuda): .Parameters.Append oParameter
       .Execute
    End With
    '
    oConexion.CommitTrans
    oConexion.Close
    Set oCommand = Nothing
    Set oConexion = Nothing
    Set mo_ReglasFacturacion = Nothing
    Set oRsTmp = Nothing
    Exit Sub
ErrCierre:
    oConexion.RollbackTrans
    oConexion.Close
    Set oConexion = Nothing
    Set oCommand = Nothing
End Sub

Function CitasSeleccionarPorNroCuenta(lnIdCuentaAtencion As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    ms_MensajeError = ""
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CitasSeleccionarPorNroCuenta"
        Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set CitasSeleccionarPorNroCuenta = oRecordset
    Set oConexion = Nothing
    Set oCommand = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function


Function AtencionesSeleccionarHospEmergPorFechasDeEgresoMedico(ldFechaEgresoIni As Date, ldFechaEgresoFin As Date, lcOrdenFiltro As String) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    ms_MensajeError = ""
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarHospEmergPorFechasDeEgresoMedico"
        Set oParameter = .CreateParameter("@lcOrdenFiltro", adVarChar, adParamInput, 13, lcOrdenFiltro): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@ldFechaEgresoIni", adDBTimeStamp, adParamInput, 0, ldFechaEgresoIni): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@ldFechaEgresoFin", adDBTimeStamp, adParamInput, 0, ldFechaEgresoFin): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarHospEmergPorFechasDeEgresoMedico = oRecordset
   oConexion.Close
   Set oCommand = Nothing
   Set oConexion = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function DevuelveServiciosQueSonPuntosCarga(lcFiltro As String, lnIdTipoEstado As sghTipoEstados, lnOrden As sghOrdenDeServiciosHospital) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim lcSql As String, sWhere As String
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    ms_MensajeError = ""
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion

    lcSql = ""
    sWhere = ""
    If lnIdTipoEstado <> sghFiltraAnuladosYactivos Then
       lcSql = lcSql & " and  dbo.Servicios.idEstado=" & lnIdTipoEstado
    End If
    If lnOrden = sghPorDescTipoServicio Then
       lcSql = lcSql & " ORDER BY dbo.TiposServicio.Descripcion,dbo.Servicios.Nombre"
    Else
       lcSql = lcSql & " ORDER BY dbo.Servicios.Nombre"
    End If
    lcSql = lcFiltro & lcSql
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "DevuelveServiciosQueSonPuntosCarga"
        Set oParameter = .CreateParameter("@lcFiltro", adVarChar, adParamInput, 1000, lcSql): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set DevuelveServiciosQueSonPuntosCarga = oRecordset
   oConexion.Close
   Set oCommand = Nothing
   Set oConexion = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AdmisionPacienteExternoConSeguroAgregar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, _
                                                 oDOPaciente As doPaciente, lnIdTablaLISTBARITEMS As Long, _
                                                 lcNombrePc As String, mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, ml_idPaciente) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim oDoHistoria As New DOHistoriaClinica
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    bPacienteNuevo = False
    If ml_idPaciente = 0 Then
        'Paciente nuevo
        bPacienteNuevo = True
        'crea la historia clinica, si es difrenete a manual
        If oDOPaciente.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
           oDOPaciente.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
        End If
        'Agregar paciente
        If Not PacientesAgregar(oDOPaciente) Then
            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
        End If
        oDoHistoria.IdTipoNumeracion = oDOPaciente.IdTipoNumeracion
        'Agregar historia clinica (Si es historia definitiva)
        Select Case oDoHistoria.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            oDoHistoria.FechaCreacion = lcBuscaParametro.RetornaFechaServidorSQL
            oDoHistoria.idEstadoHistoria = 1
            oDoHistoria.idPaciente = oDOPaciente.idPaciente
            oDoHistoria.IdTipoHistoria = 1
            oDoHistoria.NroHistoriaClinica = oDOPaciente.NroHistoriaClinica
            oDoHistoria.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            If Not oHistoria.Insertar(oDoHistoria) Then
                bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
            End If
        End Select
        
    Else
        '********Paciente antiguo
'        If Not PacientesModificar(oDoPaciente, True) Then
'            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
'        End If
    End If
    '
    'Agregar cuenta atenci�n
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.idPaciente = oDOPaciente.idPaciente
    oDOCuentaAtencion.idPaciente = ml_idPaciente
    If Not oCuentaAtencion.Insertar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '
    'Agregar atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    oDoAtencion.idPaciente = ml_idPaciente
    oDoAtencion.IdCuentaAtencion = oDOCuentaAtencion.IdCuentaAtencion
    If Not oAtencion.Insertar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    If Not oAtencionesDatosAdicionales.Insertar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "A", oDoAtencion.IdCuentaAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, "N� Cuenta: " & Trim(Str(oDoAtencion.IdCuentaAtencion)) & " Pac.Ext.Con.Seguro")

Terminar:
    If bProcesoOK Then
        AdmisionPacienteExternoConSeguroAgregar = True
        oConexion.CommitTrans
    Else
        AdmisionPacienteExternoConSeguroAgregar = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
    Set oDoHistoria = Nothing
    Set oAtencionesDatosAdicionales = Nothing
End Function

Function AdmisionPacienteExternoConSeguroModificar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, _
                                                   oDOPaciente As doPaciente, lnIdTablaLISTBARITEMS As Long, _
                                                   lcNombrePc As String, mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim lnIdServicio As Long
Dim lnIdtipoFinanciamiento As Long
Dim lnPrecioUnitario As Double
Dim oRsTmp As New Recordset
Dim oRsTmp1 As New Recordset

    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    bPacienteNuevo = False
    '********Paciente antiguo
'    oDoPaciente.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
'    If Not PacientesModificar(oDoPaciente, True) Then
'        bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
'    End If
    '
    'atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    'oDoAtencion.idPaciente = ml_idPaciente
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.IdCuentaAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, "N� Cuenta: " & Trim(Str(oDoAtencion.IdCuentaAtencion)) & " Pac.Ext.Con.Seguro")
    '
    'cuenta atenci�n
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    'datos adicionales
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    If Not oAtencionesDatosAdicionales.Modificar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    '
Terminar:
    If bProcesoOK Then
        AdmisionPacienteExternoConSeguroModificar = True
        oConexion.CommitTrans
    Else
        AdmisionPacienteExternoConSeguroModificar = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
    Set oRsTmp = Nothing
    Set oRsTmp1 = Nothing
    Set oAtencionesDatosAdicionales = Nothing
End Function

Function AdmisionPacienteExternoConSeguroAnular(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, _
                                                oDOPaciente As doPaciente, lnIdTablaLISTBARITEMS As Long, _
                                                lcNombrePc As String) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean

    oConexion.Open sighEntidades.CadenaConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    bPacienteNuevo = False
    '
    'atencion
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "E", oDoAtencion.IdCuentaAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, "N� Cuenta: " & Trim(Str(oDoAtencion.IdCuentaAtencion)) & " Pac.Ext.Con.Seguro")
    '
    'cuenta atenci�n
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
Terminar:
    If bProcesoOK Then
        AdmisionPacienteExternoConSeguroAnular = True
        oConexion.CommitTrans
    Else
        AdmisionPacienteExternoConSeguroAnular = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
End Function



Function VerificaSiTieneMovimientoFarmaciaOservicio(lnIdCuenta As Long, lnIdTipoServicio As Long, oConexion As Connection) As String
    Dim oRsTmp As New Recordset
    Dim mo_ReglasFarmacia As New SIGHNegocios.ReglasFarmacia
    Dim mo_Facturacion As New SIGHNegocios.ReglasFacturacion
    Dim oConexion1 As New Connection
    oConexion1.Open sighEntidades.CadenaConexion
    oConexion1.CursorLocation = adUseClient
    VerificaSiTieneMovimientoFarmaciaOservicio = ""
    Set oRsTmp = mo_ReglasFarmacia.FarmMovimientoVentasDetalleSeleccionarPorCuenta(lnIdCuenta, oConexion1)
    If oRsTmp.RecordCount > 0 Then
       VerificaSiTieneMovimientoFarmaciaOservicio = "Existen despachos registrados en FARMACIA con esa Cuenta"
    Else
       Set oRsTmp = mo_Facturacion.FactOrdenServicioFiltraPorIdCuenta(lnIdCuenta)
       Select Case lnIdTipoServicio
       Case 1
          oRsTmp.Filter = "idPuntocarga<>6 and idPuntocarga<>1 and IdEstadoFacturacion <>9"   'CE
       Case 3
          oRsTmp.Filter = "idPuntoCarga<>9 and IdEstadoFacturacion = 1"   'HOSP
       Case 2
          oRsTmp.Filter = "idPuntoCarga<>10 and IdEstadoFacturacion = 1"  'EMERG
       Case Else
          oRsTmp.Filter = "idEstadoFacturacion=1 or idEstadoFacturacion=4"
       End Select
       If oRsTmp.RecordCount > 0 Then
          oRsTmp.MoveFirst
          Do While Not oRsTmp.EOF
             If oRsTmp.Fields!IdEstadoFacturacion = 1 Or oRsTmp.Fields!IdEstadoFacturacion = 4 Then
                VerificaSiTieneMovimientoFarmaciaOservicio = "Existen atenciones registradas en OTROS SERVICIOS DEL HOSPITAL con esa Cuenta"
                Exit Do
             End If
             oRsTmp.MoveNext
          Loop
       Else
            'NO hay movimientos
       End If
    End If
    Set mo_ReglasFarmacia = Nothing
    Set oRsTmp = Nothing
    Set mo_Facturacion = Nothing
    Set oConexion1 = Nothing
End Function

Function ExisteNroHistoria(lcNroHistoriaClinica As String) As String
  Dim oRecordset As New ADODB.Recordset
  On Error GoTo ManejadorDeError
  Set oRecordset = PacientesSeleccionarPorNroHistoria(Val(lcNroHistoriaClinica))
  If oRecordset.RecordCount > 0 Then
     ExisteNroHistoria = Trim(oRecordset!ApellidoPaterno) + " " + Trim(oRecordset!ApellidoMaterno) + ", " + oRecordset!PrimerNombre
  Else
     ExisteNroHistoria = ""
  End If
  oRecordset.Close
  Set oRecordset = Nothing
  Exit Function
ManejadorDeError:
  ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
  Exit Function
End Function


Function AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServPARTIC(lnHistoriaClinica As Long, lnIdCuentaAtencion As Long, lcApellidoPaterno As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServPARTIC = oTabla.AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServPARTIC(lnHistoriaClinica, lnIdCuentaAtencion, lcApellidoPaterno)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function

Function AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServSEGUROS(lnHistoriaClinica As Long, lnIdCuentaAtencion As Long, lcApellidoPaterno As String, lcApellidoVacio As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServSEGUROS = oTabla.AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServSEGUROS(lnHistoriaClinica, lnIdCuentaAtencion, lcApellidoPaterno, lcApellidoVacio)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function


Function AtencionesSeleccionarPacExtPorFechas1(ldFechaIni As Date, ldFechaFin As Date) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarPacExtPorFechas1 = oTabla.AtencionesSeleccionarPacExtPorFechas1(ldFechaIni, ldFechaFin)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function


Function AdmisionPacienteExternoParticularAgregar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oRsItems As Recordset, lnIdPuntoCarga As Long, lnIdTablaLISTBARITEMS As Long, lcNombrePc As String) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim oDoHistoria As New DOHistoriaClinica
Dim oDoFactOrdenServ As New DoFactOrdenServ
Dim oFactOrdenesServicio As New FactOrdenServicio
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oDoFactPreventa As New DoFactPreventa
Dim oFactPreventa As New FactPreventa
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim lnIdServicio As Long

    oConexion.Open sighEntidades.CadenaConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFactPreventa.Conexion = oConexion
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    bPacienteNuevo = False
    If oDOPaciente.idPaciente = 0 Then
        'Paciente nuevo
        bPacienteNuevo = True
        'crea la historia clinica, si es difrenete a manual
        If oDOPaciente.IdTipoNumeracion <> sghHistoriaDefinitivaManual Then
           oDOPaciente.NroHistoriaClinica = oHistoria.GenerarNroHistoria(oDOPaciente.IdTipoNumeracion)
        End If
        'Agregar paciente
        If Not PacientesAgregar(oDOPaciente) Then
            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
        End If
        oDoHistoria.IdTipoNumeracion = oDOPaciente.IdTipoNumeracion
        'Agregar historia clinica (Si es historia definitiva)
        Select Case oDoHistoria.IdTipoNumeracion
        Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
            oDoHistoria.FechaCreacion = lcBuscaParametro.RetornaFechaServidorSQL
            oDoHistoria.idEstadoHistoria = 1
            oDoHistoria.idPaciente = oDOPaciente.idPaciente
            oDoHistoria.IdTipoHistoria = 1
            oDoHistoria.NroHistoriaClinica = oDOPaciente.NroHistoriaClinica
            oDoHistoria.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            If Not oHistoria.Insertar(oDoHistoria) Then
                bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
            End If
        End Select
        
    Else
        '********Paciente antiguo
        If Not PacientesModificar(oDOPaciente, True) Then
            bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
        End If
    End If
    '
    'Agregar cuenta atenci�n
    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oCuentaAtencion.Insertar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '
    'Agregar atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    oDoAtencion.IdCuentaAtencion = oDOCuentaAtencion.IdCuentaAtencion
    If Not oAtencion.Insertar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "A", oDoAtencion.IdCuentaAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, "Cuenta N� " & Trim(Str(oDoAtencion.IdCuentaAtencion)) & " Pac.Ext.Particular")

    '
    oRsItems.Sort = "idPreventa"
    oRsItems.MoveFirst
    Do While Not oRsItems.EOF
       With oDoFactOrdenServ
            .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
            .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
            .IdServicioPaciente = oDoAtencion.idServicioIngreso
            .IdEstadoFacturacion = sghConPreVenta
            .idPaciente = oDoAtencion.idPaciente
            .IdPuntoCarga = lnIdPuntoCarga   'Cajero � CE
            .IdTipoFinanciamiento = oDoAtencion.IdFormaPago
            .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
            .idUsuario = oDoAtencion.IdUsuarioAuditoria
            .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            .fechaDespacho = .FechaCreacion
            .IdUsuarioDespacho = oDoAtencion.IdUsuarioAuditoria
       End With
       If Not oFactOrdenesServicio.Insertar(oDoFactOrdenServ) Then
            bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
       End If
       With oDOFactOrdenServicioPagos
           .FechaCreacion = oDoFactOrdenServ.FechaCreacion
           .IdEstadoFacturacion = sghConPreVenta
           .idorden = oDoFactOrdenServ.idorden
           .idUsuario = oDoAtencion.IdUsuarioAuditoria
           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
       End With
       If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
           bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
       End If
       oDoFactPreventa.idFactPreventa = oRsItems.Fields!idPreVenta
       If Not oFactPreventa.SeleccionarPorId(oDoFactPreventa) Then
           bProcesoOK = False: ms_MensajeError = oFactPreventa.MensajeError: GoTo Terminar
       End If
       oDoFactPreventa.idorden = oDoFactOrdenServ.idorden
       oDoFactPreventa.idAtencion = oDoAtencion.idAtencion
       oDoFactPreventa.idEstadoPreventa = 2    'Con Documento
       If Not oFactPreventa.Modificar(oDoFactPreventa) Then
           bProcesoOK = False: ms_MensajeError = oFactPreventa.MensajeError: GoTo Terminar
       End If
       lnIdServicio = oRsItems.Fields!IdServicio
       Do While Not oRsItems.EOF And lnIdServicio = oRsItems.Fields!IdServicio
            With oDoFacturacionServicioDesp
                .cantidad = oRsItems.Fields!cantidad
                .idorden = oDoFactOrdenServ.idorden
                .idproducto = oRsItems.Fields!idproducto
                .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                .Precio = oRsItems.Fields!Precio
                .total = oRsItems.Fields!total
                '.idReceta = 0
            End With
            If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                   bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
            End If
            With oDoFacturacionServicioPagos
                .cantidad = oRsItems.Fields!cantidad
                .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                .idproducto = oRsItems.Fields!idproducto
                .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                .Precio = oRsItems.Fields!Precio
                .total = oRsItems.Fields!total
            End With
            If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
            End If
            oRsItems.MoveNext
            If oRsItems.EOF Then
               Exit Do
            End If
       Loop
    Loop
Terminar:
    If bProcesoOK Then
        AdmisionPacienteExternoParticularAgregar = True
        oConexion.CommitTrans
    Else
        AdmisionPacienteExternoParticularAgregar = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
    Set oDoHistoria = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oFactServicioPagos = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oDoFactPreventa = Nothing
    Set oFactPreventa = Nothing
End Function


Function AdmisionPacienteExternoParticularModificar(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, oRsItems As Recordset, lnIdPuntoCarga As Long, lnIdTablaLISTBARITEMS As Long, lcNombrePc As String) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim oDoFactOrdenServ As New DoFactOrdenServ
Dim oFactOrdenesServicio As New FactOrdenServicio
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oDoFactPreventa As New DoFactPreventa
Dim oFactPreventa As New FactPreventa
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim lnIdServicio As Long
Dim lnIdtipoFinanciamiento As Long
Dim lnPrecioUnitario As Double
Dim oRsTmp As New Recordset


    oConexion.Open sighEntidades.CadenaConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFactPreventa.Conexion = oConexion
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    bPacienteNuevo = False
    '********Paciente antiguo
    oDOPaciente.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not PacientesModificar(oDOPaciente, True) Then
        bProcesoOK = False: ms_MensajeError = oPaciente.MensajeError: GoTo Terminar
    End If
    '
    'atencion
    oDoAtencion.idPaciente = oDOPaciente.idPaciente
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.IdCuentaAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, "Cuenta N� " & Trim(Str(oDoAtencion.IdCuentaAtencion)) & " Pac.Ext.Particular")
    '
    'cuenta atenci�n
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '*************************Servicios***********************
    'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion}
    Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioPagosPorIdCuentaAtencion(oDoAtencion.IdCuentaAtencion)
    If oRsTmp.RecordCount > 0 Then
       oRsTmp.MoveFirst
       Do While Not oRsTmp.EOF
            If oRsTmp.Fields!IdEstadoFacturacion = sghConPreVenta Then   'Preventa Sin Despacho
                 oDoFacturacionServicioPagos.idOrdenPago = oRsTmp.Fields!idOrdenPago
                 oDoFacturacionServicioPagos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFacturacionServicioPagos.Eliminar(oDoFacturacionServicioPagos) Then
                    bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                 End If
                 oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp.Fields!idOrdenPago
                 oDOFactOrdenServicioPagos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFactServicioPagos.Eliminar(oDOFactOrdenServicioPagos) Then
                    bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                 End If
                 oDoFacturacionServicioDesp.idorden = oRsTmp.Fields!idorden
                 oDoFacturacionServicioDesp.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                    bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                 End If
                 If Not oFactPreventa.SeleccionarPorIdOrden(oRsTmp.Fields!idorden, oDoFactPreventa) Then
                    bProcesoOK = False: ms_MensajeError = oFactPreventa.MensajeError: GoTo Terminar
                 End If
                 oDoFactPreventa.idEstadoPreventa = 1   'registrado
                 oDoFactPreventa.idorden = 0
                 oDoFactPreventa.idAtencion = 0
                 oDoFactPreventa.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFactPreventa.Modificar(oDoFactPreventa) Then
                    bProcesoOK = False: ms_MensajeError = oFactPreventa.MensajeError: GoTo Terminar
                 End If
                 oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                 oDoFactOrdenServ.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFactOrdenesServicio.Eliminar(oDoFactOrdenServ) Then
                    bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                 End If
                 
            End If
            oRsTmp.MoveNext
       Loop
    End If
    oRsTmp.Close
    'Agrega Servicios
    oRsItems.Sort = "idPreventa"
    oRsItems.MoveFirst
    Do While Not oRsItems.EOF
       With oDoFactOrdenServ
            .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
            .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
            .IdServicioPaciente = oDoAtencion.idServicioIngreso
            .IdEstadoFacturacion = sghConPreVenta
            .idPaciente = oDoAtencion.idPaciente
            .IdPuntoCarga = lnIdPuntoCarga   'Cajero � CE
            .IdTipoFinanciamiento = oDoAtencion.IdFormaPago
            .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
            .idUsuario = oDoAtencion.IdUsuarioAuditoria
            .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            .fechaDespacho = .FechaCreacion
            .IdUsuarioDespacho = oDoAtencion.IdUsuarioAuditoria
       End With
       If Not oFactOrdenesServicio.Insertar(oDoFactOrdenServ) Then
            bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
       End If
       With oDOFactOrdenServicioPagos
           .FechaCreacion = oDoFactOrdenServ.FechaCreacion
           .IdEstadoFacturacion = sghConPreVenta
           .idorden = oDoFactOrdenServ.idorden
           .idUsuario = oDoAtencion.IdUsuarioAuditoria
           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
       End With
       If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
           bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
       End If
       oDoFactPreventa.idFactPreventa = oRsItems.Fields!idPreVenta
       If Not oFactPreventa.SeleccionarPorId(oDoFactPreventa) Then
           bProcesoOK = False: ms_MensajeError = oFactPreventa.MensajeError: GoTo Terminar
       End If
       oDoFactPreventa.idorden = oDoFactOrdenServ.idorden
       oDoFactPreventa.idAtencion = oDoAtencion.idAtencion
       oDoFactPreventa.idEstadoPreventa = 2    'Con Documento
       If Not oFactPreventa.Modificar(oDoFactPreventa) Then
           bProcesoOK = False: ms_MensajeError = oFactPreventa.MensajeError: GoTo Terminar
       End If
       lnIdServicio = oRsItems.Fields!IdServicio
       Do While Not oRsItems.EOF And lnIdServicio = oRsItems.Fields!IdServicio
            With oDoFacturacionServicioDesp
                .cantidad = oRsItems.Fields!cantidad
                .idorden = oDoFactOrdenServ.idorden
                .idproducto = oRsItems.Fields!idproducto
                .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                .Precio = oRsItems.Fields!Precio
                .total = oRsItems.Fields!total
            End With
            If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                   bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
            End If
            With oDoFacturacionServicioPagos
                .cantidad = oRsItems.Fields!cantidad
                .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                .idproducto = oRsItems.Fields!idproducto
                .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                .Precio = oRsItems.Fields!Precio
                .total = oRsItems.Fields!total
            End With
            If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
            End If
            oRsItems.MoveNext
            If oRsItems.EOF Then
               Exit Do
            End If
       Loop
    Loop

Terminar:
    If bProcesoOK Then
        AdmisionPacienteExternoParticularModificar = True
        oConexion.CommitTrans
    Else
        AdmisionPacienteExternoParticularModificar = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oFactServicioPagos = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oDoFactPreventa = Nothing
    Set oFactPreventa = Nothing
    Set oRsTmp = Nothing
End Function

Function AdmisionPacienteExternoParticularAnular(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, oDOPaciente As doPaciente, lnIdTablaLISTBARITEMS As Long, lcNombrePc As String) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oHistoria As New HistoriasClinicas
Dim oDoFactOrdenServ As New DoFactOrdenServ
Dim oFactOrdenesServicio As New FactOrdenServicio
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oDoFactPreventa As New DoFactPreventa
Dim oFactPreventa As New FactPreventa
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim oRsTmp As New Recordset

    oConexion.Open sighEntidades.CadenaConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oPaciente.Conexion = oConexion
    Set oHistoria.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFactPreventa.Conexion = oConexion
    '
    oConexion.BeginTrans
    bProcesoOK = True
    '
    bPacienteNuevo = False
    '
    'atencion
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "E", oDoAtencion.IdCuentaAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, "Cuenta N� " & Trim(Str(oDoAtencion.IdCuentaAtencion)) & " Pac.Ext.Particular")
    '
    'cuenta atenci�n
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion}
    Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioPagosPorIdCuentaAtencion(oDoAtencion.IdCuentaAtencion)
    If oRsTmp.RecordCount > 0 Then
       oRsTmp.MoveFirst
       Do While Not oRsTmp.EOF
            If oRsTmp.Fields!IdEstadoFacturacion = sghConPreVenta Then   'Preventa Sin Despacho
                 oDoFacturacionServicioPagos.idOrdenPago = oRsTmp.Fields!idOrdenPago
                 oDoFacturacionServicioPagos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFacturacionServicioPagos.Eliminar(oDoFacturacionServicioPagos) Then
                    bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                 End If
                 oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp.Fields!idOrdenPago
                 oDOFactOrdenServicioPagos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFactServicioPagos.Eliminar(oDOFactOrdenServicioPagos) Then
                    bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                 End If
                 oDoFacturacionServicioDesp.idorden = oRsTmp.Fields!idorden
                 oDoFacturacionServicioDesp.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                    bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                 End If
                 If Not oFactPreventa.SeleccionarPorIdOrden(oRsTmp.Fields!idorden, oDoFactPreventa) Then
                    bProcesoOK = False: ms_MensajeError = oFactPreventa.MensajeError: GoTo Terminar
                 End If
                 oDoFactPreventa.idEstadoPreventa = 0   'anulado
                 oDoFactPreventa.idorden = 0
                 oDoFactPreventa.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFactPreventa.Modificar(oDoFactPreventa) Then
                    bProcesoOK = False: ms_MensajeError = oFactPreventa.MensajeError: GoTo Terminar
                 End If
                 oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                 oDoFactOrdenServ.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                 If Not oFactOrdenesServicio.Eliminar(oDoFactOrdenServ) Then
                    bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                 End If
            End If
            oRsTmp.MoveNext
       Loop
    End If
    oRsTmp.Close


Terminar:
    If bProcesoOK Then
        AdmisionPacienteExternoParticularAnular = True
        oConexion.CommitTrans
    Else
        AdmisionPacienteExternoParticularAnular = False
        oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oHistoria = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oFactServicioPagos = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oDoFactPreventa = Nothing
    Set oFactPreventa = Nothing
    Set oRsTmp = Nothing
End Function
Sub GeneraEstanciaPorCadaServicioHospitalizado(lnIdCuentaAtencion As Long, ldFechaAltaMedica As Date, lcHoraAltaMedica As String, ByRef mrs_FacturacionProductos As ADODB.Recordset, ByRef lnTotalPagarEstancia As Double, ByRef lnDiasEstanciaTotal As Long, oConexion As Connection)
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oRs As New Recordset
    Dim oRsTmpProductos As New Recordset
    Dim mo_ReglasCaja As New SIGHNegocios.ReglasCaja
    Dim mo_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
    Dim oBuscaDiasPaciente As New SIGHDatos.Parametros
    Dim lnNroTransferenciaServicios As Long, lnHorasEstanciaTotal As Long
    Dim lnComoSeTrabajaEnEstadoCuenta As sghComoSeTrabajaEnEstadoCuentaLosSeguros
    Dim lnIdtipoFinanciamiento As Long, lnIdFuenteFinanciamiento As Long
    Dim lnHorasAcumuladas As Long, lnTransferencia As Long, lnDiasAcumuladas As Long
    Dim lnPrecioDespacho As Double, lnCantidad As Double
    Dim lnCantidadSIS As Long, lnPrecioSIS As Double, lnImporteSIS As Double
    Dim lnCantidadSOAT As Long: Dim lnPrecioSOAT As Double: Dim lnImporteSOAT As Double
    Dim lnCantidadCONV As Long, lnPrecioCONV As Double, lnImporteCONV As Double, lcEsCONVENIO As String
    Dim lnImporteEXO As Double, lnCantidadPagar As Long, lnPrecioPagar As Double, lnTotalPagar As Double
    Dim lnPrecioParticular As Double, lnCantidadEstancia As Long, lnPrecioEstancia As Double
    Dim lnidEstadoFacturacion As Long, lnImporteEnBoleta As Double, lbNuevoProducto As Boolean
    Dim lcHoraEstanciaMax As String
    '
    Set oRsTmp = mo_ReglasFacturacion.AtencionesEstanciaHospitalariaSeleccionarPorIdCuentaAtencion(lnIdCuentaAtencion)
    lnNroTransferenciaServicios = oRsTmp.RecordCount
    If lnNroTransferenciaServicios > 0 Then
       lcHoraEstanciaMax = lcBuscaParametro.SeleccionaFilaParametro(201)
       '
        With oRsTmpProductos
              .Fields.Append "IdProducto", adInteger, 4, adFldIsNullable
              .LockType = adLockOptimistic
              .Open
        End With
       '
       oRsTmp.MoveFirst
       lnDiasEstanciaTotal = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oRsTmp.Fields!FechaIngreso, oRsTmp.Fields!HoraIngreso, ldFechaAltaMedica, lcHoraAltaMedica, lcHoraEstanciaMax)
       'lnHorasEstanciaTotal = lnDiasEstanciaTotal * 24
       lnComoSeTrabajaEnEstadoCuenta = mo_ReglasFacturacion.TiposFinanciamientoDevuelveComoSeTrabajaEnEstadoCuenta(oRsTmp.Fields!IdTipoFinanciamiento, oConexion)
       lnIdtipoFinanciamiento = oRsTmp.Fields!IdTipoFinanciamiento
       lnIdFuenteFinanciamiento = oRsTmp.Fields!idFuenteFinanciamiento
       lnHorasAcumuladas = 0
       lnDiasAcumuladas = 0
       lnTransferencia = 1
       lnTotalPagarEstancia = 0
       Do While Not oRsTmp.EOF
            
            lnPrecioParticular = mo_ReglasCaja.FactCatalogoServicioDevuelvePrecioUnitario(oRsTmp.Fields!idproducto, 1)
            'lnPrecioParticular = lnPrecioParticular / 24
            lnPrecioParticular = lnPrecioParticular
            lnPrecioDespacho = mo_ReglasCaja.FactCatalogoServicioDevuelvePrecioUnitario(oRsTmp.Fields!idproducto, oRsTmp.Fields!IdTipoFinanciamiento)
            'lnPrecioDespacho = Round(lnPrecioDespacho / 24, 4)
            'lnPrecioDespacho = lnPrecioDespacho / 24
            If lnNroTransferenciaServicios = 1 Then
               'Solo estuvo en 1 Servicio
               lnCantidad = lnDiasEstanciaTotal
            ElseIf lnNroTransferenciaServicios = lnTransferencia Then
               'Es el ultimo servicio
               'PAOLA
'               lnCantidad = lnHorasEstanciaTotal - lnHorasAcumuladas
'               lnHorasAcumuladas = lnHorasAcumuladas + lnCantidad
                'lnCantidad = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oRsTmp.Fields!fechaOcupacion, oRsTmp.Fields!HoraOcupacion, ldFechaAltaMedica, lcHoraAltaMedica, lcHoraEstanciaMax)
                'lnDiasAcumuladas = lnDiasAcumuladas + lnCantidad
                 lnCantidad = lnDiasEstanciaTotal - lnDiasAcumuladas
                 lnDiasAcumuladas = lnDiasAcumuladas + lnCantidad

            Else
               'primer Servicio, 2do servicio,....penUltimo Servicio
               If IsNull(oRsTmp.Fields!fechaDesocupacion) Then
                  'lnCantidad = oBuscaDiasPaciente.HorasDelPacienteEnHospitalizacionEmergencia(oRsTmp.Fields!FechaOcupacion, _
                   '                               oRsTmp.Fields!HoraOcupacion, ldFechaAltaMedica, lcHoraAltaMedica)
                   lnCantidad = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oRsTmp.Fields!fechaOcupacion, _
                                                   oRsTmp.Fields!HoraOcupacion, ldFechaAltaMedica, lcHoraAltaMedica, lcHoraEstanciaMax)
                  'lnDiasAcumuladas = lnDiasEstanciaTotal - lnCantidad
               Else
                  'lnCantidad = oBuscaDiasPaciente.HorasDelPacienteEnHospitalizacionEmergencia(oRsTmp.Fields!FechaOcupacion, _
                  '                                oRsTmp.Fields!HoraOcupacion, oRsTmp.Fields!fechaDesocupacion, _
                  '                               oRsTmp.Fields!HoraDesocupacion)
'
                  lnCantidad = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oRsTmp.Fields!fechaOcupacion, oRsTmp.Fields!HoraOcupacion, oRsTmp.Fields!fechaDesocupacion, _
                                                  oRsTmp.Fields!HoraDesocupacion, lcHoraEstanciaMax)
                  
               End If
               
               lnDiasAcumuladas = lnDiasAcumuladas + lnCantidad
            End If
            lnTransferencia = lnTransferencia + 1
            '
            lnidEstadoFacturacion = 1
            lnImporteEnBoleta = 0
            lbNuevoProducto = True
            If oRsTmpProductos.RecordCount > 0 Then
               oRsTmpProductos.MoveFirst
               oRsTmpProductos.Find "idProducto=" & oRsTmp!idproducto
               If oRsTmpProductos.EOF Then
                  lbNuevoProducto = False
               End If
            End If
            If lbNuevoProducto = True Then
                 Set oRs = mo_ReglasFacturacion.FacturacionServicioPagosPorIdCuentaIdProducto(lnIdCuentaAtencion, oRsTmp!idproducto)
                 If oRs.RecordCount > 0 Then
                    oRs.MoveFirst
                    lnPrecioDespacho = oRs.Fields!Precio
                    lnidEstadoFacturacion = 4
                    Do While Not oRs.EOF
                        lnImporteEnBoleta = Round(oRs.Fields!cantidad * oRs.Fields!Precio, 2)
                        oRs.MoveNext
                    Loop
                 End If
                 oRs.Close
                 oRsTmpProductos.AddNew
                 oRsTmpProductos.Fields!idproducto = oRsTmp!idproducto
                 oRsTmpProductos.Update
            End If
            '
            Select Case lnComoSeTrabajaEnEstadoCuenta
            Case sghTrabajaSeguroSIS
                 lnCantidadSIS = lnCantidad
                 lnPrecioSIS = lnPrecioDespacho
                 'lnImporteSIS = Round(lnCantidad * lnPrecioDespacho, 2) PAOLA
                 lnImporteSIS = Round(lnCantidad * lnPrecioDespacho, 2)
                 lnTotalPagarEstancia = lnTotalPagarEstancia + lnImporteSIS
                 lnCantidadEstancia = lnCantidadSIS
                 lnPrecioEstancia = lnPrecioSIS
            Case sghTrabajaSeguroSOAT
                 lnCantidadSOAT = lnCantidad
                 lnPrecioSOAT = lnPrecioDespacho
                 lnImporteSOAT = Round(lnCantidad * lnPrecioDespacho, 2)
                 lnTotalPagarEstancia = lnTotalPagarEstancia + lnImporteSOAT
                 lnCantidadEstancia = lnCantidadSOAT
                 lnPrecioEstancia = lnPrecioSOAT
            Case sghTrabajaSeguroConvenios
                 lnPrecioCONV = lnPrecioDespacho
                 lcEsCONVENIO = "Si"
                 lnCantidadCONV = lnCantidad
                 lnImporteCONV = Round(lnCantidad * lnPrecioDespacho, 2)
                 lnTotalPagarEstancia = lnTotalPagarEstancia + lnImporteCONV
                 lnCantidadEstancia = lnCantidadCONV
                 lnPrecioEstancia = lnPrecioCONV
            Case Else           'exoneraciones/particular hospitalizado
                 lnImporteEXO = 0
                 lnCantidadPagar = lnCantidad
                 lnTotalPagar = Round(lnCantidad * lnPrecioDespacho, 2)
                 lnTotalPagarEstancia = lnTotalPagarEstancia + lnTotalPagar
                 lnCantidadEstancia = lnCantidadPagar
                 lnPrecioEstancia = lnPrecioDespacho
            End Select
             '
             mrs_FacturacionProductos.AddNew
             mrs_FacturacionProductos!idproducto = oRsTmp!idproducto
             mrs_FacturacionProductos!Codigo = Trim(Str(oRsTmp!codigoSIS))
             'PAOLA
             'mrs_FacturacionProductos!nombreProducto = Left(Trim(oRsTmp!nombre) & "  (Estancia: " & Trim(Str(Round(lnCantidad / 24, 2))) & " d�as)", 254)
             mrs_FacturacionProductos!nombreProducto = Left(Trim(oRsTmp!nombreProducto), 254)
             mrs_FacturacionProductos!CantidadPagar = lnCantidad  'cantidad inicial (no varia) ' ver anterior codigo
             mrs_FacturacionProductos!PrecioUnitario = lnPrecioParticular    'rs!precio  'precio de venta
             mrs_FacturacionProductos!TotalPagar = Round(lnCantidad * lnPrecioParticular, 2)    'rs!Total
             mrs_FacturacionProductos!CantidadSIS = lnCantidadSIS
             mrs_FacturacionProductos!PrecioSIS = lnPrecioSIS
             mrs_FacturacionProductos!ImporteSIS = lnImporteSIS
             mrs_FacturacionProductos!CantidadSOAT = lnCantidadSOAT
             mrs_FacturacionProductos!PrecioSOAT = lnPrecioSOAT
             mrs_FacturacionProductos!ImporteSOAT = lnImporteSOAT
             mrs_FacturacionProductos!importeEXO = lnImporteEXO
             mrs_FacturacionProductos!IdPuntoCarga = sghPtoCargaAdmisionHospitalizacion
             mrs_FacturacionProductos!IdEstadoFacturacion = lnidEstadoFacturacion
             mrs_FacturacionProductos!cantidad = lnCantidadPagar 'cantidad a pagar en caja (varia)
             mrs_FacturacionProductos!totalPorPagar = lnTotalPagar  '(a pagar en caja)
             'mrs_FacturacionProductos!IdComprobantePago = lnIdComprobantePago
             mrs_FacturacionProductos!idorden = 0
             mrs_FacturacionProductos!IdUsuarioAutorizaSeguro = 738
             'If lnIdTipoConceptoFarmacia > 0 Then
             '   mrs_FacturacionProductos!FechaAutorizaSeguro = ldFechaAutorizaSeguro
             'End If
             mrs_FacturacionProductos!IdUsuarioAutorizaDevolucion = 738
             'mrs_FacturacionProductos!FechaAutorizaDevolucion = IIf(lnCantidadDev = 0, 0, Date)
             'mrs_FacturacionProductos!IdComprobantePagoDevolucion = lnIdComprobDev
             'mrs_FacturacionProductos!NroComprobante = IIf(lcDocumentoPago = "", "", lcDocumentoPago)  'si ya se PAGO muestra BOLETA sino muestra TICKET
             mrs_FacturacionProductos!IdTipoFinanciamiento = lnIdtipoFinanciamiento
             mrs_FacturacionProductos!PrecioConv = lnPrecioCONV
             mrs_FacturacionProductos!esConvenio = lcEsCONVENIO
             mrs_FacturacionProductos!FechaOrden = Date
             mrs_FacturacionProductos!cantidadConv = lnCantidadCONV
             mrs_FacturacionProductos!ImporteConv = lnImporteCONV
             'mrs_FacturacionProductos!idTipoConceptoFarmacia = lnIdTipoConceptoFarmacia
             mrs_FacturacionProductos!idFuenteFinanciamiento = lnIdFuenteFinanciamiento
             'If Not IsNull(rs!IdServicioPaciente) Then
             '    mrs_FacturacionProductos!ServicioDeEstancia = IIf(IsNull(rs!IdServicioPaciente), ".", mo_ReglasFacturacion.BuscaServicioActualDelPaciente(rs!IdServicioPaciente))
             '    mrs_FacturacionProductos!idServicioDeEstancia = IIf(IsNull(rs!IdServicioPaciente), 0, rs!IdServicioPaciente)
             'End If
             'If ml_AgruparPor = 3 Or ml_AgruparPor = 5 Then
             '   mrs_FacturacionProductos!Descripcion = rs!dfinanciamiento
             'End If
             mrs_FacturacionProductos!ImporteEnBoleta = lnImporteEnBoleta
             'mrs_FacturacionProductos!nroDcto = lcNroDcto
             mrs_FacturacionProductos!ComoSeTrabajaEnEstadoCuenta = lnComoSeTrabajaEnEstadoCuenta
             'mrs_FacturacionProductos!idOrdenPago = lnIdOrdenPago
             mrs_FacturacionProductos!fechaDespacho = Date
             mrs_FacturacionProductos!CantidadEstancia = lnCantidadEstancia
             mrs_FacturacionProductos!PrecioEstancia = lnPrecioEstancia
             oRsTmp.MoveNext
      Loop
    End If
    oRsTmp.Close
    If oRsTmpProductos.State = 1 Then oRsTmpProductos.Close
    Set oRsTmpProductos = Nothing
    Set oRsTmp = Nothing
    Set mo_ReglasCaja = Nothing
    Set oRs = Nothing
End Sub


Function PacientesFiltrarTodosSoloHistoriasDefinitivas(ByVal oPaciente As doPaciente, ms_FechaNacimiento As String, _
                                                       lcSinApellido As String, _
                                                       oConexion As Connection) As ADODB.Recordset
    Dim oTabla As New Pacientes
    Set oTabla.Conexion = oConexion
    Set PacientesFiltrarTodosSoloHistoriasDefinitivas = oTabla.FiltrarTodosSoloHistoriasDefinitivas(oPaciente, ms_FechaNacimiento, lcSinApellido)
    ms_MensajeError = oTabla.MensajeError
    Set oTabla = Nothing
End Function


Function DevuelveDatosDeLaMadreDelPacienteActual(ByRef lnIdNacimientoSeleccionado1 As Long, lnTipoSexoPacienteActual As Long, oConexion As Connection) As String
       DevuelveDatosDeLaMadreDelPacienteActual = ""
       Dim oRsTmp As New Recordset
       Set oRsTmp = AtencionesNacimientosSeleccionarPorFiltro("idNacimiento=" & lnIdNacimientoSeleccionado1)
       If oRsTmp.RecordCount > 0 Then
          If oRsTmp.Fields!IdTipoSexo <> lnTipoSexoPacienteActual Then
             MsgBox "El Sexo del Reci�n Nacido Elegido.....no corresponde con el Sexo del Paciente Ingresado", vbInformation, ""
             lnIdNacimientoSeleccionado1 = 0
             Exit Function
          End If
       Else
          lnIdNacimientoSeleccionado1 = 0
       End If
       oRsTmp.Close
       '
         Dim oCommand As New ADODB.Command
         Dim oParameter As ADODB.Parameter
         ms_MensajeError = ""
         With oCommand
             .CommandType = adCmdStoredProc
             Set .ActiveConnection = oConexion
             .CommandTimeout = 150
             .CommandText = "DevuelveDatosDeLaMadreDelPacienteActual "
             Set oRsTmp = .CreateParameter("@lnIdNacimientoSeleccionado1", adInteger, adParamInput, 0, lnIdNacimientoSeleccionado1): .Parameters.Append oParameter
             Set oRsTmp = .Execute
             Set oRsTmp.ActiveConnection = Nothing
        End With
       '
       ms_MensajeError = ""
       If oRsTmp.RecordCount > 0 Then
          DevuelveDatosDeLaMadreDelPacienteActual = Trim(oRsTmp.Fields!NroHistoriaClinica) & " " & Trim(oRsTmp.Fields!ApellidoPaterno) & " " & Trim(oRsTmp.Fields!ApellidoMaterno) & " " & Trim(oRsTmp.Fields!PrimerNombre)
       Else
          lnIdNacimientoSeleccionado1 = 0
       End If
       oRsTmp.Close
       Set oRsTmp = Nothing
End Function


'debb-Jamo
Function AtencionCEAgregar(oDoAtencionTriaje As DOAtencionesCE, mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcObservacion As String) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oConexionSIGH As New ADODB.Connection
    Dim oAtencionesCE As New AtencionesCE
    AtencionCEAgregar = False
    oConexionSIGH.Open sighEntidades.CadenaConexion
    oConexionSIGH.BeginTrans
    oConexion.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
    oConexion.BeginTrans
    Set oAtencionesCE.Conexion = oConexion
    If oDoAtencionTriaje.TriajeFecha = 0 Then
       oDoAtencionTriaje.TriajeFecha = lcBuscaParametro.RetornaFechaHoraServidorSQL
    End If
    If oAtencionesCE.Insertar(oDoAtencionTriaje) Then
        Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencionTriaje.IdUsuarioAuditoria, "A", oDoAtencionTriaje.idAtencion, "AtencionesCE", oConexionSIGH, mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, lcObservacion)          'ListBarItems.idListItem
        AtencionCEAgregar = True
        oConexion.CommitTrans
        oConexionSIGH.CommitTrans
    Else
        ms_MensajeError = oAtencionesCE.MensajeError
        oConexion.RollbackTrans
        oConexionSIGH.RollbackTrans
    End If
    oConexion.Close
    oConexionSIGH.Close
    Set oConexionSIGH = Nothing
    Set oConexion = Nothing
    Set oAtencionesCE = Nothing
    Exit Function
ErrCeAgr:
End Function

Function AtencionCEModificar(oDoAtencionTriaje As DOAtencionesCE, mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcObservacion As String) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oConexionSIGH As New ADODB.Connection
    Dim oAtencionesCE As New AtencionesCE
    AtencionCEModificar = False
    oConexionSIGH.Open sighEntidades.CadenaConexion
    oConexionSIGH.BeginTrans
    oConexion.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
    oConexion.BeginTrans
    Set oAtencionesCE.Conexion = oConexion
    If oDoAtencionTriaje.TriajeFecha = 0 Then
       oDoAtencionTriaje.TriajeFecha = lcBuscaParametro.RetornaFechaHoraServidorSQL
    End If
    If oAtencionesCE.Modificar(oDoAtencionTriaje) Then
        '
        Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencionTriaje.IdUsuarioAuditoria, "M", oDoAtencionTriaje.idAtencion, "AtencionesCE", oConexionSIGH, mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, lcObservacion)           'ListBarItems.idListItem
        AtencionCEModificar = True
        oConexionSIGH.CommitTrans
        oConexion.CommitTrans
    Else
        ms_MensajeError = oAtencionesCE.MensajeError
        oConexionSIGH.RollbackTrans
        oConexion.RollbackTrans
    End If
    oConexion.Close
    oConexionSIGH.Close
    Set oConexion = Nothing
    Set oConexionSIGH = Nothing
    Set oAtencionesCE = Nothing
    Exit Function
ErrCeAgr:
End Function


Function AtencionCESeleccionarPorId(lnIdAtencion As Long) As DOAtencionesCE
Dim oAtencionesCE As New AtencionesCE
Dim oDOAtencionesCE As New DOAtencionesCE
Dim oConexion As New Connection
    oConexion.CommandTimeout = 300
    oConexion.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
    oConexion.CursorLocation = adUseClient
    Set AtencionCESeleccionarPorId = Nothing
    Set oAtencionesCE.Conexion = oConexion
    oDOAtencionesCE.idAtencion = lnIdAtencion
    If oAtencionesCE.SeleccionarPorId(oDOAtencionesCE) Then
        Set AtencionCESeleccionarPorId = oDOAtencionesCE
    End If
    ms_MensajeError = oAtencionesCE.MensajeError
    oConexion.Close
    Set oAtencionesCE = Nothing
    Set oConexion = Nothing
End Function



Function AtencionesSeleccionarNroCuentaSegunIdAtencion(lnIdAtencion As Long) As Long
    Dim oRsTmp As New Recordset
    Set oRsTmp = AtencionesSeleccionarPorIdAtencion(lnIdAtencion)
    AtencionesSeleccionarNroCuentaSegunIdAtencion = 0
    If oRsTmp.RecordCount > 0 Then
       AtencionesSeleccionarNroCuentaSegunIdAtencion = oRsTmp.Fields!IdCuentaAtencion
    End If
    oRsTmp.Close
    Set oRsTmp = Nothing
End Function

Function AtencionCEeliminar(oDoAtencionTriaje As DOAtencionesCE, mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcObservacion As String) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oConexionSIGH As New ADODB.Connection
    Dim oAtencionesCE As New AtencionesCE
    AtencionCEeliminar = False
    oConexionSIGH.Open sighEntidades.CadenaConexion
    oConexionSIGH.BeginTrans
    oConexion.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
    oConexion.BeginTrans
    Set oAtencionesCE.Conexion = oConexion
    If oAtencionesCE.Eliminar(oDoAtencionTriaje) Then
        '
        Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencionTriaje.IdUsuarioAuditoria, "E", oDoAtencionTriaje.idAtencion, "AtencionesCE", oConexionSIGH, mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, lcObservacion)            'ListBarItems.idListItem
        AtencionCEeliminar = True
        oConexionSIGH.CommitTrans
        oConexion.CommitTrans
    Else
        ms_MensajeError = oAtencionesCE.MensajeError
        oConexionSIGH.RollbackTrans
        oConexion.RollbackTrans
    End If
    oConexionSIGH.Close
    oConexion.Close
    Set oConexion = Nothing
    Set oConexionSIGH = Nothing
    Set oAtencionesCE = Nothing
    Exit Function
ErrCeAgr:
End Function

'debb-jamo
Function AtencionesCEFiltrarPorPaciente(ByVal oTabla As doPaciente, lnIdCuentaAtencion As Long, _
                              lcFechaTriaje As String, oConexion As Connection, _
                              lbUsaApellidoMaternoVacio As Boolean, _
                              lbUsaApellidoPaternoVacio As Boolean, lcApellidoVacio As String) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
'Dim oConexion As New ADODB.Connection
Dim sSql As String
Dim sWhere As String
Dim ldFechaInicio As Date, ldFechaFin As Date
Dim oParameter As ADODB.Parameter
     If lcFechaTriaje <> "" Then
        ldFechaInicio = CDate(lcFechaTriaje & " 00:00:01")
        ldFechaFin = CDate(lcFechaTriaje & " 23:23:59")
     End If
     Set AtencionesCEFiltrarPorPaciente = Nothing
     With oCommand
        .CommandType = adCmdText
        Set .ActiveConnection = oConexion
        .CommandType = adCmdStoredProc
       .CommandText = "AtencionesCEFiltrarPorPaciente"
        Set oParameter = .CreateParameter("@NroHistoriaClinica", adInteger, adParamInput, 0, oTabla.NroHistoriaClinica): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@ApellidoPaterno", adVarChar, adParamInput, 40, oTabla.ApellidoPaterno): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@ApellidoMaterno", adVarChar, adParamInput, 40, oTabla.ApellidoMaterno): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@PrimerNombre", adVarChar, adParamInput, 40, oTabla.PrimerNombre): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@dni", adVarChar, adParamInput, 12, oTabla.NroDocumento): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFechaTriaje", adVarChar, adParamInput, 10, lcFechaTriaje): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@ldFechaTriaje1", adDBTimeStamp, adParamInput, 0, ldFechaInicio): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@ldFechaTriaje2", adDBTimeStamp, adParamInput, 0, ldFechaFin): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
        sWhere = ""
        If lbUsaApellidoPaternoVacio = True Then
           sWhere = sWhere & "ApellidoPaterno='" & lcApellidoVacio & "' and "
        End If
        If lbUsaApellidoMaternoVacio = True Then
           sWhere = sWhere & "ApellidoMaterno='" & lcApellidoVacio & "' and "
        End If
        If sWhere <> "" Then
           oRecordset.Filter = Left(sWhere, Len(sWhere) - 5)
        End If
     End With
     Set AtencionesCEFiltrarPorPaciente = oRecordset
     ms_MensajeError = ""
     Set oCommand = Nothing
     Set oRecordset = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function



Function PacientesFiltraPorHistoriaClinicaDefinitiva(ByVal oTabla As doPaciente, Optional oConexion1 As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
 
   If oConexion1 Is Nothing Then
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 150
        oConexion.Open sighEntidades.CadenaConexion
   End If
   With oCommand
     .CommandType = adCmdStoredProc
     If oConexion1 Is Nothing Then
        Set .ActiveConnection = oConexion
     Else
        Set .ActiveConnection = oConexion1
     End If
     .CommandText = "PacientesSeleccionarPorHistoriaClinicaDefinitiva"
       Set oParameter = .CreateParameter("@NroHistoriaClinica", adInteger, adParamInput, 0, oTabla.NroHistoriaClinica): .Parameters.Append oParameter
     Set oRecordset = .Execute
     If oConexion1 Is Nothing Then
        Set oRecordset.ActiveConnection = Nothing
     End If
   End With
     Set PacientesFiltraPorHistoriaClinicaDefinitiva = oRecordset
     ms_MensajeError = ""
     If oConexion1 Is Nothing Then
        oConexion.Close
        Set oRecordset = Nothing
     End If
     Set oCommand = Nothing
     Set oConexion = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function

End Function


Function ElServicioNecesitaTriaje(lnIdServicio As Long, oConexion As Connection, _
          ByRef lbElConsultorioUsaModuloPerinatal As Boolean, _
          ByRef lbElConsultorioUsaModuloMaterno As Boolean, _
          Optional ByRef lbElMedicoNOregistraDatosCE As Boolean) As Boolean
    Dim oRsTmp As New Recordset
    
    Set oRsTmp = mo_ReglasComunes.ServiciosSeleccionarXidentificador(lnIdServicio)
    ElServicioNecesitaTriaje = False
    lbElConsultorioUsaModuloPerinatal = False
    lbElConsultorioUsaModuloMaterno = False
    lbElMedicoNOregistraDatosCE = False
    If oRsTmp.RecordCount > 0 Then
       If oRsTmp.Fields!triaje = True Then
          ElServicioNecesitaTriaje = True
       End If
       If oRsTmp.Fields!UsaModuloNinoSano = True Then
          lbElConsultorioUsaModuloPerinatal = True
       End If
       If oRsTmp.Fields!UsaModuloMaterno = True Then
          lbElConsultorioUsaModuloMaterno = True
       End If
       If oRsTmp.Fields!UsaGalenHos = True Then
          lbElMedicoNOregistraDatosCE = True
       End If
    End If
    oRsTmp.Close
    Set oRsTmp = Nothing
End Function

Function EsServicioCostoCero(lnIdServicio As Long) As Boolean
    Dim oRsTmp As New Recordset
    EsServicioCostoCero = False
    Set oRsTmp = mo_ReglasComunes.ServiciosSeleccionarXidentificador(lnIdServicio)

    If oRsTmp.RecordCount > 0 Then
       If oRsTmp.Fields!CostoCeroCE = "S" Then
          EsServicioCostoCero = True
       End If
    End If
    oRsTmp.Close
    Set oRsTmp = Nothing
End Function

Function AtencionesDiagnosticosSeleccionarTodosPorIdAtencion(lnIdAtencion As Long) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesDiagnosticos
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set AtencionesDiagnosticosSeleccionarTodosPorIdAtencion = oTabla.SeleccionarTodosPorIdAtencion(lnIdAtencion)
    ms_MensajeError = oTabla.MensajeError
    Set oTabla = Nothing

End Function

Function SunasaPacientesHistoricosSeleccionarPorIdPaciente(idPaciente As Long, oConexion As Connection) As DoSunasaPacientesHistoricos
Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
Dim oDoSunasaPacientesHistoricos As New DoSunasaPacientesHistoricos
    
    Set SunasaPacientesHistoricosSeleccionarPorIdPaciente = Nothing
    
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    oDoSunasaPacientesHistoricos.idPaciente = idPaciente
    If oSunasaPacientesHistoricos.SeleccionarPorIdPaciente(oDoSunasaPacientesHistoricos) Then
        Set SunasaPacientesHistoricosSeleccionarPorIdPaciente = oDoSunasaPacientesHistoricos
    End If
    ms_MensajeError = oSunasaPacientesHistoricos.MensajeError
    Set oSunasaPacientesHistoricos = Nothing
    Set oDoSunasaPacientesHistoricos = Nothing
End Function


Function SunasaPacientesHistoricosSeleccionarPorId(idSunasaPacienteHistorico As Long) As DoSunasaPacientesHistoricos
Dim oConexion As New ADODB.Connection
Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
Dim oDoSunasaPacientesHistoricos As New DoSunasaPacientesHistoricos
    
    Set SunasaPacientesHistoricosSeleccionarPorId = Nothing
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oSunasaPacientesHistoricos.Conexion = oConexion
    oDoSunasaPacientesHistoricos.idSunasaPacienteHistorico = idSunasaPacienteHistorico
    If oSunasaPacientesHistoricos.SeleccionarPorId(oDoSunasaPacientesHistoricos) Then
        Set SunasaPacientesHistoricosSeleccionarPorId = oDoSunasaPacientesHistoricos
    End If
    oConexion.Close
    Set oConexion = Nothing
    ms_MensajeError = oSunasaPacientesHistoricos.MensajeError
    Set oSunasaPacientesHistoricos = Nothing
    Set oDoSunasaPacientesHistoricos = Nothing
End Function

Function AtencionesDatosAdicionalesSeleccionarPorId(IdAtenciones As Long, oConexion As Connection) As DoAtencionDatosAdicionales
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOAtencionDatosAdicionales As New DoAtencionDatosAdicionales
    
    Set AtencionesDatosAdicionalesSeleccionarPorId = Nothing
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    oDOAtencionDatosAdicionales.idAtencion = IdAtenciones
    If oAtencionesDatosAdicionales.SeleccionarPorId(oDOAtencionDatosAdicionales) Then
        Set AtencionesDatosAdicionalesSeleccionarPorId = oDOAtencionDatosAdicionales
    End If
    ms_MensajeError = oAtencionesDatosAdicionales.MensajeError
    Set oAtencionesDatosAdicionales = Nothing

End Function

'GR 16012018
Function AtencionesDatosAdicionalesSeleccionarPorId1(IdAtenciones As Long) As DoAtencionDatosAdicionales
Dim oConexion As New ADODB.Connection
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOAtencionDatosAdicionales As New DoAtencionDatosAdicionales

    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set AtencionesDatosAdicionalesSeleccionarPorId1 = Nothing
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    oDOAtencionDatosAdicionales.idAtencion = IdAtenciones
    If oAtencionesDatosAdicionales.SeleccionarPorId(oDOAtencionDatosAdicionales) Then
        Set AtencionesDatosAdicionalesSeleccionarPorId1 = oDOAtencionDatosAdicionales
    End If
    ms_MensajeError = oAtencionesDatosAdicionales.MensajeError
    Set AtencionesDatosAdicionalesSeleccionarPorId1 = Nothing

End Function
'GR 16012018
Function CitasSeleccionarFechaReferencia(IdAtenciones As Long, oConexion As Connection) As doCita
Dim oCitas As New Citas
Dim oDOCita As New doCita
    
    Set CitasSeleccionarFechaReferencia = Nothing
    Set oCitas.Conexion = oConexion
    oDOCita.idAtencion = IdAtenciones
    If oCitas.SeleccionarPorIdCuenta(oDOCita) Then
        Set CitasSeleccionarFechaReferencia = oDOCita
    End If
    ms_MensajeError = oCitas.MensajeError
    Set oCitas = Nothing

End Function


Function AtencionesDatosAdicionalesSeleccionarPorIdNroExp(IdAtenciones As Long, oConexion As Connection) As DoAtencionDatosAdicionales
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOAtencionDatosAdicionales As New DoAtencionDatosAdicionales
    
    Set AtencionesDatosAdicionalesSeleccionarPorIdNroExp = Nothing
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    oDOAtencionDatosAdicionales.idAtencion = IdAtenciones
    If oAtencionesDatosAdicionales.SeleccionarPorIdNroExp(oDOAtencionDatosAdicionales) Then
        Set AtencionesDatosAdicionalesSeleccionarPorIdNroExp = oDOAtencionDatosAdicionales
    End If
    ms_MensajeError = oAtencionesDatosAdicionales.MensajeError
    Set oAtencionesDatosAdicionales = Nothing

End Function

'GR 17012018
Function SeleccionarNroExpXIdAtencion(lnIdAtencion As Long) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New AtencionesDatosAdicionales
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set SeleccionarNroExpXIdAtencion = oTabla.SeleccionarTodosPorIdAtencionNroExp(lnIdAtencion)
    ms_MensajeError = oTabla.MensajeError
    Set oTabla = Nothing

End Function


Function AtencionesDatosAdicionalesSeleccionarPorIdNroExpxCuenta(IdAtenciones As Long) As DoAtencionDatosAdicionales
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOAtencionDatosAdicionales As New DoAtencionDatosAdicionales
Dim oConexion As New Connection
oConexion.CommandTimeout = 300
oConexion.CursorLocation = adUseClient
    
    Set AtencionesDatosAdicionalesSeleccionarPorIdNroExpxCuenta = Nothing
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    oDOAtencionDatosAdicionales.idAtencion = IdAtenciones
    If oAtencionesDatosAdicionales.SeleccionarPorIdNroExp(oDOAtencionDatosAdicionales) Then
        Set AtencionesDatosAdicionalesSeleccionarPorIdNroExpxCuenta = oDOAtencionDatosAdicionales
    End If
    ms_MensajeError = oAtencionesDatosAdicionales.MensajeError
    Set oAtencionesDatosAdicionales = Nothing

End Function



Function PerinatalCatalogoCptAutomaticosXidModulo(lnIdModulo As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PerinatalCatalogoCptAutomaticosXidModulo"
        Set oParameter = .CreateParameter("@idModulo", adInteger, adParamInput, 0, lnIdModulo): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PerinatalCatalogoCptAutomaticosXidModulo = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function PerinatalCatalogoCptXidModulo(lnIdModulo As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PerinatalCatalogoCptXidModulo"
        Set oParameter = .CreateParameter("@idModulo", adInteger, adParamInput, 0, lnIdModulo): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PerinatalCatalogoCptXidModulo = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function PerinatalCatalogoCie10xidModulo(lnIdModulo As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PerinatalCatalogoCie10xidModulo"
        Set oParameter = .CreateParameter("@idModulo", adInteger, adParamInput, 0, lnIdModulo): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PerinatalCatalogoCie10xidModulo = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function PerinatalAtencionDiariaXIdAtencion(lnIdAtencion As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PerinatalAtencionDiariaXIdAtencion"
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PerinatalAtencionDiariaXIdAtencion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function PerinatalAtencionDiariaXidPerinatalAtencion(idPerinatalAtencion As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PerinatalAtencionDiariaXidPerinatalAtencion"
        Set oParameter = .CreateParameter("@idPerinatalAtencion", adInteger, adParamInput, 0, idPerinatalAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PerinatalAtencionDiariaXidPerinatalAtencion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto(lnIdProducto As Long, lnIdCuentaAtencion As Long, _
                              lnIdComprobantePago As Long, lnIdOrdenPago As Long, lbNOActualizaConNULL As Boolean, oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto"
        Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdComprobantePago", adInteger, adParamInput, 0, lnIdComprobantePago): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idOrdenPago", adInteger, adParamInput, 0, lnIdOrdenPago): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idProducto", adInteger, adParamInput, 0, lnIdProducto): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lbEsNull", adBoolean, adParamInput, 0, lbNOActualizaConNULL): .Parameters.Append oParameter
        .Execute
   End With
   FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto = True
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function CajaComprobantesPagoActualizaXpacienteYComprobante(lnIdPaciente As Long, lnIdComprobantePago As Long, _
                                             lbActualizaConNULL As Boolean, oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CajaComprobantesPagoActualizaXpacienteYComprobante"
        Set oParameter = .CreateParameter("@idPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdComprobantePago", adInteger, adParamInput, 0, lnIdComprobantePago): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lbEsNull", adBoolean, adParamInput, 0, lbActualizaConNULL): .Parameters.Append oParameter
        .Execute
   End With
   CajaComprobantesPagoActualizaXpacienteYComprobante = True
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function PerinatalCEAgregar(oDoPerinatalAtencion As DoPerinatalAtencion, oRsCptInmunizaciones As Recordset, oRsCptFrecuentes As Recordset, oRsDxDesarrollo As Recordset, oRsDxMorbilidadFrec As Recordset, oRsMedicamentos As Recordset, oRsCred As Recordset, oDoPerinatalAtencionCred1 As DoPerinatalAtencionCred1, lnIdAtencion As Long) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oPerinatalAtencion As New PerinatalAtencion
    Dim oDoPerinatalAtencionCpt As New DoPerinatalAtencionCpt, oPerinatalAtencioncpt As New PerinatalAtencionCpt
    Dim oDoPerinatalAtencionDx As New DoPerinatalAtencionDx, oPerinatalAtencionDx As New PerinatalAtencionDx
    Dim oDoPerinatalAtencionMedicamentos As New DOPerinatalAtencionMed, oPerinatalAtencionMedicamentos As New PerinatalAtencionMed
    Dim oDoPerinatalAtencionCred As New DoPerinatalAtencionCred, oPerinatalAtencionCred As New PerinatalAtencionCred
    Dim oDOAtencionDiagnostico As New DOAtencionDiagnostico, oAtencionesDiagnosticos As New AtencionesDiagnosticos
    Dim oPerinatalAtencionCred1 As New PerinatalAtencionCred1
    Dim oPerinatalAtencionDiaria As New PerinatalAtencionDiaria, oDoPerinatalAtencionDiaria As New DoPerinatalAtencionDiaria
    Dim oRsTmpAutomatico As New Recordset, oRsTmpCodigoHis As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    PerinatalCEAgregar = False
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    '
    oConexion.BeginTrans
    '
    Set oPerinatalAtencion.Conexion = oConexion
    Set oPerinatalAtencioncpt.Conexion = oConexion
    Set oPerinatalAtencionDx.Conexion = oConexion
    Set oPerinatalAtencionMedicamentos.Conexion = oConexion
    Set oPerinatalAtencionCred.Conexion = oConexion
    Set oAtencionesDiagnosticos.Conexion = oConexion
    Set oPerinatalAtencionCred1.Conexion = oConexion
    Set oPerinatalAtencionDiaria.Conexion = oConexion
    '
    If Not oPerinatalAtencion.Insertar(oDoPerinatalAtencion) Then
        ms_MensajeError = oPerinatalAtencion.MensajeError: GoTo ErrCeAgr
    End If
    '
    oDoPerinatalAtencionDiaria.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionDiaria.idAtencion = lnIdAtencion
    oDoPerinatalAtencionDiaria.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    If Not oPerinatalAtencionDiaria.Insertar(oDoPerinatalAtencionDiaria) Then
        ms_MensajeError = oPerinatalAtencionDiaria.MensajeError: GoTo ErrCeAgr
    End If
    '

    Set oRsTmpAutomatico = PerinatalCatalogoCptAutomaticosXidModulo(oDoPerinatalAtencion.idModulo, oConexion)
    Set oRsTmpCodigoHis = PerinatalCatalogoCptXidModulo(oDoPerinatalAtencion.idModulo, oConexion)
    '
    If oRsCptInmunizaciones.RecordCount > 0 Then
       oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighInmunizaciones
       oDoPerinatalAtencionCpt.idLista = sghPerinatalListas.sighInmunizaciones
       oDoPerinatalAtencionCpt.idModulo = oDoPerinatalAtencion.idModulo
       oDoPerinatalAtencionCpt.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionCpt.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       oRsCptInmunizaciones.MoveFirst
       Do While Not oRsCptInmunizaciones.EOF
          oDoPerinatalAtencionCpt.idproducto = oRsCptInmunizaciones.Fields!id
          oDoPerinatalAtencionCpt.CptEsAutomatico = False
          oDoPerinatalAtencionCpt.idAtencion = oRsCptInmunizaciones.Fields!idAtencion
          'elegidos
          oDoPerinatalAtencionCpt.CodigoHIS = ""
          If oRsTmpCodigoHis.RecordCount > 0 Then
             oRsTmpCodigoHis.MoveFirst
             oRsTmpCodigoHis.Find "idProducto=" & oRsCptInmunizaciones.Fields!id
             If Not oRsTmpCodigoHis.EOF Then
                oDoPerinatalAtencionCpt.CodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
             End If
          End If
          '
          If Not oPerinatalAtencioncpt.Insertar(oDoPerinatalAtencionCpt) Then
             ms_MensajeError = oPerinatalAtencioncpt.MensajeError: GoTo ErrCeAgr
          End If
          'automaticos
          If oRsTmpAutomatico.RecordCount > 0 Then
             oRsTmpAutomatico.MoveFirst
             oRsTmpAutomatico.Find "idProducto=" & oRsCptInmunizaciones.Fields!id
             If oRsTmpAutomatico.EOF = False Then
                oDoPerinatalAtencionCpt.idproducto = oRsTmpAutomatico.Fields!idProductoAutomatico
                oDoPerinatalAtencionCpt.CptEsAutomatico = True
                oDoPerinatalAtencionCpt.CodigoHIS = ""
                If Not oPerinatalAtencioncpt.Insertar(oDoPerinatalAtencionCpt) Then
                   ms_MensajeError = oPerinatalAtencioncpt.MensajeError: GoTo ErrCeAgr
                End If
             End If
          End If
          '
          oRsCptInmunizaciones.MoveNext
       Loop
    End If
    '
    If oRsCptFrecuentes.RecordCount > 0 Then
       oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighCptFrecuentes
       oDoPerinatalAtencionCpt.idLista = sghPerinatalListas.sighCptFrecuentes
       oDoPerinatalAtencionCpt.idModulo = oDoPerinatalAtencion.idModulo
       oDoPerinatalAtencionCpt.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionCpt.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       oRsCptFrecuentes.MoveFirst
       Do While Not oRsCptFrecuentes.EOF
          oDoPerinatalAtencionCpt.idproducto = oRsCptFrecuentes.Fields!id
          oDoPerinatalAtencionCpt.CptEsAutomatico = False
          oDoPerinatalAtencionCpt.idAtencion = oRsCptFrecuentes.Fields!idAtencion
          '
          oDoPerinatalAtencionCpt.CodigoHIS = ""
          If oRsTmpCodigoHis.RecordCount > 0 Then
             oRsTmpCodigoHis.MoveFirst
             oRsTmpCodigoHis.Find "idProducto=" & oRsCptFrecuentes.Fields!id
             If Not oRsTmpCodigoHis.EOF Then
                oDoPerinatalAtencionCpt.CodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
             End If
          End If
          'mgaray201411a
            If Not IsNull(oRsCptFrecuentes.Fields!labConfHIS) Then
                oDoPerinatalAtencionCpt.labConfHIS = oRsCptFrecuentes.Fields!labConfHIS
            Else
                oDoPerinatalAtencionCpt.labConfHIS = Space(3)
            End If
          If Not oPerinatalAtencioncpt.Insertar(oDoPerinatalAtencionCpt) Then
             ms_MensajeError = oPerinatalAtencioncpt.MensajeError: GoTo ErrCeAgr
          End If
          oRsCptFrecuentes.MoveNext
       Loop
       
    End If
    '
    oDOAtencionDiagnostico.idAtencion = lnIdAtencion
    oDOAtencionDiagnostico.IdClasificacionDx = 1 'no usuado despues de agregra tipo dx
    oDOAtencionDiagnostico.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    '
    oRsTmpCodigoHis.Close
    With oCommand
      .CommandType = adCmdStoredProc
      Set .ActiveConnection = oConexion
      .CommandTimeout = 150
      .CommandText = "PerinatalCatalogoCie10xidModulo"
      Set oParameter = .CreateParameter("@IdModulo", adInteger, adParamInput, 0, oDoPerinatalAtencion.idModulo): .Parameters.Append oParameter
      Set oRsTmpCodigoHis = .Execute
      Set oRsTmpCodigoHis.ActiveConnection = Nothing
    End With
    Set oParameter = Nothing
    Set oCommand = Nothing
    '
    If oRsDxDesarrollo.RecordCount > 0 Then
       oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighMorbilidadDesarrollo
       oDoPerinatalAtencionDx.idLista = sghPerinatalListas.sighMorbilidadDesarrollo
       oDoPerinatalAtencionDx.idModulo = oDoPerinatalAtencion.idModulo
       oDoPerinatalAtencionDx.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionDx.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       oRsDxDesarrollo.MoveFirst
       Do While Not oRsDxDesarrollo.EOF
            oDoPerinatalAtencionDx.IdDiagnostico = oRsDxDesarrollo.Fields!id
            oDoPerinatalAtencionDx.idAtencion = oRsDxDesarrollo.Fields!idAtencion
            oDoPerinatalAtencionDx.labConfHIS = IIf(IsNull(oRsDxDesarrollo.Fields!labConfHIS), "", oRsDxDesarrollo.Fields!labConfHIS)
            'mgaray201411a
            oDoPerinatalAtencionDx.IdClasificacionDx = IIf(IsNull(oRsDxDesarrollo.Fields!IdClasificacionDx), 0, oRsDxDesarrollo.Fields!IdClasificacionDx)
            oDoPerinatalAtencionDx.IdSubclasificacionDx = IIf(IsNull(oRsDxDesarrollo.Fields!IdSubclasificacionDx), 0, oRsDxDesarrollo.Fields!IdSubclasificacionDx)
            oDoPerinatalAtencionDx.CodigoHIS = ""
            If oRsTmpCodigoHis.RecordCount > 0 Then
               oRsTmpCodigoHis.MoveFirst
               oRsTmpCodigoHis.Find "idDiagnostico=" & oRsDxDesarrollo.Fields!id
               If Not oRsTmpCodigoHis.EOF Then
                  oDoPerinatalAtencionDx.CodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
               End If
            End If
            
            If Not oPerinatalAtencionDx.Insertar(oDoPerinatalAtencionDx) Then
                ms_MensajeError = oPerinatalAtencionDx.MensajeError: GoTo ErrCeAgr
            End If
            'mgaray201411a
            If Not AgregarDiagnosticosAtencionDesdePerinatal(oRsDxDesarrollo, oAtencionesDiagnosticos, oDOAtencionDiagnostico, oRsTmpCodigoHis) Then
                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
            End If
'            oDOAtencionDiagnostico.IdDiagnostico = oRsDxDesarrollo.Fields!ID
'            oDOAtencionDiagnostico.idAtencion = oRsDxDesarrollo.Fields!idAtencion
'            oDOAtencionDiagnostico.IdClasificacionDx = oRsDxDesarrollo.Fields!IdClasificacionDx
'            oDOAtencionDiagnostico.IdSubClasificacionDX = oRsDxDesarrollo.Fields!IdSubClasificacionDX
'            If Not IsNull(oRsDxDesarrollo.Fields!LabConfHIS) Then
'                oDOAtencionDiagnostico.LabConfHIS = oRsDxDesarrollo.Fields!LabConfHIS
'            Else
'                If Not oRsTmpCodigoHis.EOF Then
'                    oDOAtencionDiagnostico.LabConfHIS = Left(oRsTmpCodigoHis.Fields!LabHis, InStr(oRsTmpCodigoHis.Fields!LabHis, "-") - 1)
'                Else
'                    oDOAtencionDiagnostico.LabConfHIS = Space(3)
'                End If
'            End If
'            If Not AtencionesDiagnosticoAgregarOModificar(oAtencionesDiagnosticos, oDOAtencionDiagnostico) Then
'                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
'            End If
          
            oRsDxDesarrollo.MoveNext
       Loop
    End If
    '
    If oRsDxMorbilidadFrec.RecordCount > 0 Then
       oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighMorbilidadFrecuente
       oDoPerinatalAtencionDx.idLista = sghPerinatalListas.sighMorbilidadFrecuente
       oDoPerinatalAtencionDx.idModulo = oDoPerinatalAtencion.idModulo
       oDoPerinatalAtencionDx.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionDx.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       oRsDxMorbilidadFrec.MoveFirst
       Do While Not oRsDxMorbilidadFrec.EOF
            oDoPerinatalAtencionDx.IdDiagnostico = oRsDxMorbilidadFrec.Fields!id
            oDoPerinatalAtencionDx.idAtencion = oRsDxMorbilidadFrec.Fields!idAtencion
            oDoPerinatalAtencionDx.labConfHIS = IIf(IsNull(oRsDxMorbilidadFrec.Fields!labConfHIS), "", oRsDxMorbilidadFrec.Fields!labConfHIS)
            'mgaray201411a
            oDoPerinatalAtencionDx.IdClasificacionDx = IIf(IsNull(oRsDxMorbilidadFrec.Fields!IdClasificacionDx), 0, oRsDxMorbilidadFrec.Fields!IdClasificacionDx)
            oDoPerinatalAtencionDx.IdSubclasificacionDx = IIf(IsNull(oRsDxMorbilidadFrec.Fields!IdSubclasificacionDx), 0, oRsDxMorbilidadFrec.Fields!IdSubclasificacionDx)
            
            oDoPerinatalAtencionDx.CodigoHIS = ""
            If oRsTmpCodigoHis.RecordCount > 0 Then
               oRsTmpCodigoHis.MoveFirst
               oRsTmpCodigoHis.Find "idDiagnostico=" & oRsDxMorbilidadFrec.Fields!id
               If Not oRsTmpCodigoHis.EOF Then
                  oDoPerinatalAtencionDx.CodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
               End If
            End If
            
            If Not oPerinatalAtencionDx.Insertar(oDoPerinatalAtencionDx) Then
               ms_MensajeError = oPerinatalAtencionDx.MensajeError: GoTo ErrCeAgr
            End If
            'mgaray201410a
            If Not AgregarDiagnosticosAtencionDesdePerinatal(oRsDxMorbilidadFrec, oAtencionesDiagnosticos, oDOAtencionDiagnostico, oRsTmpCodigoHis) Then
                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
            End If
'            oDOAtencionDiagnostico.IdDiagnostico = oRsDxMorbilidadFrec.Fields!ID
'            oDOAtencionDiagnostico.idAtencion = lnIdAtencion 'oRsDxMorbilidadFrec.Fields!idAtencion
'            oDOAtencionDiagnostico.IdClasificacionDx = oRsDxMorbilidadFrec.Fields!IdClasificacionDx
'            oDOAtencionDiagnostico.IdSubClasificacionDX = oRsDxMorbilidadFrec.Fields!IdSubClasificacionDX
'
'            If Not IsNull(oRsDxMorbilidadFrec.Fields!LabConfHIS) Then
'                oDOAtencionDiagnostico.LabConfHIS = oRsDxMorbilidadFrec.Fields!LabConfHIS
'            Else
'                If Not oRsTmpCodigoHis.EOF Then
'                    oDOAtencionDiagnostico.LabConfHIS = Left(oRsTmpCodigoHis.Fields!LabHis, InStr(oRsTmpCodigoHis.Fields!LabHis, "-") - 1)
'                Else
'                    oDOAtencionDiagnostico.LabConfHIS = Space(3)
'                End If
'            End If
'            If Not AtencionesDiagnosticoAgregarOModificar(oAtencionesDiagnosticos, oDOAtencionDiagnostico) Then
'                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
'            End If
            
          oRsDxMorbilidadFrec.MoveNext
       Loop
    End If
    '
    oRsMedicamentos.Filter = "seleccionar=true"
    If oRsMedicamentos.RecordCount > 0 Then
       oDoPerinatalAtencionMedicamentos.idModulo = oDoPerinatalAtencion.idModulo
       oDoPerinatalAtencionMedicamentos.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionMedicamentos.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       oRsMedicamentos.MoveFirst
       Do While Not oRsMedicamentos.EOF
          oDoPerinatalAtencionMedicamentos.idproducto = oRsMedicamentos.Fields!id
          oDoPerinatalAtencionMedicamentos.idAtencion = oRsMedicamentos.Fields!idAtencion
          If Not oPerinatalAtencionMedicamentos.Insertar(oDoPerinatalAtencionMedicamentos) Then
             ms_MensajeError = oPerinatalAtencionMedicamentos.MensajeError: GoTo ErrCeAgr
          End If
          oRsMedicamentos.MoveNext
       Loop
    End If
    '
    If oRsCred.RecordCount > 0 Then
       oDoPerinatalAtencionCred.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionCred.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       oRsCred.MoveFirst
       Do While Not oRsCred.EOF
          If oRsCred.Fields!idAtencion = lnIdAtencion Then
                oDoPerinatalAtencionCred.credCheck = oRsCred.Fields!credCheck
                oDoPerinatalAtencionCred.credNumero = oRsCred.Fields!credNumero
                oDoPerinatalAtencionCred.edadEnAnios = oRsCred.Fields!edadEnAnios
                oDoPerinatalAtencionCred.idAtencion = oRsCred.Fields!idAtencion
                If Not oPerinatalAtencionCred.Insertar(oDoPerinatalAtencionCred) Then
                   ms_MensajeError = oPerinatalAtencionCred.MensajeError: GoTo ErrCeAgr
                End If
          End If
          oRsCred.MoveNext
       Loop
    End If
    '
    If oDoPerinatalAtencionCred1.idAtencion > 0 Then
       oDoPerinatalAtencionCred1.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionCred1.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       If Not oPerinatalAtencionCred1.Insertar(oDoPerinatalAtencionCred1) Then
          ms_MensajeError = oPerinatalAtencionCred1.MensajeError: GoTo ErrCeAgr
       End If
    End If
    
    If grabarDatosPerinatalAtencionIntegral(oDoPerinatalAtencion, lnIdAtencion, oConexion) = False Then
        ms_MensajeError = "No se Puedieron Modificar los datos de atencion Integral"
    End If
    '
    PerinatalCEAgregar = True
    oRsTmpCodigoHis.Close
    oRsTmpAutomatico.Close
    oConexion.Close
ErrCeAgr:
'Resume
    If PerinatalCEAgregar = True Then
       oConexion.CommitTrans
    Else
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPerinatalAtencion = Nothing
    Set oDoPerinatalAtencionCpt = Nothing
    Set oPerinatalAtencioncpt = Nothing
    Set oDoPerinatalAtencionDx = Nothing
    Set oPerinatalAtencionDx = Nothing
    Set oDoPerinatalAtencionMedicamentos = Nothing
    Set oPerinatalAtencionMedicamentos = Nothing
    Set oDoPerinatalAtencionCred = Nothing
    Set oPerinatalAtencionCred = Nothing
    Set oRsTmpAutomatico = Nothing
    Set oRsTmpCodigoHis = Nothing
    Set oDOAtencionDiagnostico = Nothing
    Set oAtencionesDiagnosticos = Nothing
    Set oPerinatalAtencionCred1 = Nothing
    Set oPerinatalAtencionDiaria = Nothing
    Set oDoPerinatalAtencionDiaria = Nothing
    Set oCommand = Nothing
End Function

Function PerinatalCEModificar(oDoPerinatalAtencion As DoPerinatalAtencion, oRsCptInmunizaciones As Recordset, oRsCptFrecuentes As Recordset, oRsDxDesarrollo As Recordset, oRsDxMorbilidadFrec As Recordset, oRsMedicamentos As Recordset, oRsCred As Recordset, oDoPerinatalAtencionCred1 As DoPerinatalAtencionCred1, lnIdAtencion As Long) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oPerinatalAtencion As New PerinatalAtencion
    Dim oDoPerinatalAtencionCpt As New DoPerinatalAtencionCpt, oPerinatalAtencioncpt As New PerinatalAtencionCpt
    Dim oDoPerinatalAtencionDx As New DoPerinatalAtencionDx, oPerinatalAtencionDx As New PerinatalAtencionDx
    Dim oDoPerinatalAtencionMedicamentos As New DOPerinatalAtencionMed, oPerinatalAtencionMedicamentos As New PerinatalAtencionMed
    Dim oDoPerinatalAtencionCred As New DoPerinatalAtencionCred, oPerinatalAtencionCred As New PerinatalAtencionCred
    Dim oDOAtencionDiagnostico As New DOAtencionDiagnostico, oAtencionesDiagnosticos As New AtencionesDiagnosticos
    Dim oPerinatalAtencionCred1 As New PerinatalAtencionCred1
    Dim oPerinatalAtencionDiaria As New PerinatalAtencionDiaria, oDoPerinatalAtencionDiaria As New DoPerinatalAtencionDiaria
    Dim oRsTmpAutomatico As New Recordset, oRsTmpCodigoHis As New Recordset, oRsTmp9 As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    Dim lbContinuar As Boolean
    PerinatalCEModificar = False
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    '
    Set oRsTmpAutomatico = PerinatalAtencionDiariaXIdAtencion(lnIdAtencion, oConexion)
    '
    oConexion.BeginTrans
    '
    Set oPerinatalAtencion.Conexion = oConexion
    Set oPerinatalAtencioncpt.Conexion = oConexion
    Set oPerinatalAtencionDx.Conexion = oConexion
    Set oPerinatalAtencionMedicamentos.Conexion = oConexion
    Set oPerinatalAtencionCred.Conexion = oConexion
    Set oAtencionesDiagnosticos.Conexion = oConexion
    Set oPerinatalAtencionCred1.Conexion = oConexion
    Set oPerinatalAtencionDiaria.Conexion = oConexion
    '
    If Not oPerinatalAtencion.Modificar(oDoPerinatalAtencion) Then
        ms_MensajeError = oPerinatalAtencion.MensajeError: GoTo ErrCeAgr
    End If
    '
    '** esta al inicio del SUB
    '
    If oRsTmpAutomatico.RecordCount = 0 Then
        oDoPerinatalAtencionDiaria.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
        oDoPerinatalAtencionDiaria.idAtencion = lnIdAtencion
        oDoPerinatalAtencionDiaria.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
        If Not oPerinatalAtencionDiaria.Insertar(oDoPerinatalAtencionDiaria) Then
            ms_MensajeError = oPerinatalAtencionDiaria.MensajeError: GoTo ErrCeAgr
        End If
    End If
    oRsTmpAutomatico.Close
    
    Set oRsTmpAutomatico = PerinatalCatalogoCptAutomaticosXidModulo(oDoPerinatalAtencion.idModulo, oConexion)
    Set oRsTmpCodigoHis = PerinatalCatalogoCptXidModulo(oDoPerinatalAtencion.idModulo, oConexion)
    '
    oDoPerinatalAtencionCpt.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionCpt.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    If Not oPerinatalAtencioncpt.Eliminar(oDoPerinatalAtencionCpt) Then
       ms_MensajeError = oPerinatalAtencioncpt.MensajeError: GoTo ErrCeAgr
    End If
    If oRsCptInmunizaciones.RecordCount > 0 Then
       oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighInmunizaciones
       oDoPerinatalAtencionCpt.idLista = sghPerinatalListas.sighInmunizaciones
       oDoPerinatalAtencionCpt.idModulo = oDoPerinatalAtencion.idModulo
       oRsCptInmunizaciones.MoveFirst
       Do While Not oRsCptInmunizaciones.EOF
          oDoPerinatalAtencionCpt.idproducto = oRsCptInmunizaciones.Fields!id
          oDoPerinatalAtencionCpt.CptEsAutomatico = False
          oDoPerinatalAtencionCpt.idAtencion = oRsCptInmunizaciones.Fields!idAtencion
          'elegidos
          oDoPerinatalAtencionCpt.CodigoHIS = ""
          If oRsTmpCodigoHis.RecordCount > 0 Then
             oRsTmpCodigoHis.MoveFirst
             oRsTmpCodigoHis.Find "idProducto=" & oRsCptInmunizaciones.Fields!id
             If Not oRsTmpCodigoHis.EOF Then
                oDoPerinatalAtencionCpt.CodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
             End If
          End If
          '
          If Not oPerinatalAtencioncpt.Insertar(oDoPerinatalAtencionCpt) Then
             ms_MensajeError = oPerinatalAtencioncpt.MensajeError: GoTo ErrCeAgr
          End If
          'automaticos
          If oRsTmpAutomatico.RecordCount > 0 Then
             oRsTmpAutomatico.MoveFirst
             oRsTmpAutomatico.Find "idProducto=" & oRsCptInmunizaciones.Fields!id
             If oRsTmpAutomatico.EOF = False Then
                oDoPerinatalAtencionCpt.idproducto = oRsTmpAutomatico.Fields!idProductoAutomatico
                oDoPerinatalAtencionCpt.CptEsAutomatico = True
                oDoPerinatalAtencionCpt.CodigoHIS = ""
                If Not oPerinatalAtencioncpt.Insertar(oDoPerinatalAtencionCpt) Then
                   ms_MensajeError = oPerinatalAtencioncpt.MensajeError: GoTo ErrCeAgr
                End If
             End If
          End If
          '
          oRsCptInmunizaciones.MoveNext
       Loop
    End If
    '
    If oRsCptFrecuentes.RecordCount > 0 Then
       oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighCptFrecuentes
       oDoPerinatalAtencionCpt.idLista = sghPerinatalListas.sighCptFrecuentes
       oDoPerinatalAtencionCpt.idModulo = oDoPerinatalAtencion.idModulo
       oDoPerinatalAtencionCpt.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionCpt.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       oRsCptFrecuentes.MoveFirst
       Do While Not oRsCptFrecuentes.EOF
          oDoPerinatalAtencionCpt.idproducto = oRsCptFrecuentes.Fields!id
          oDoPerinatalAtencionCpt.CptEsAutomatico = False
          oDoPerinatalAtencionCpt.idAtencion = oRsCptFrecuentes.Fields!idAtencion
          
          oDoPerinatalAtencionCpt.CodigoHIS = ""
          If oRsTmpCodigoHis.RecordCount > 0 Then
             oRsTmpCodigoHis.MoveFirst
             oRsTmpCodigoHis.Find "idProducto=" & oRsCptFrecuentes.Fields!id
             If Not oRsTmpCodigoHis.EOF Then
                oDoPerinatalAtencionCpt.CodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
             End If
          End If
          'mgaray201411a
            If Not IsNull(oRsCptFrecuentes.Fields!labConfHIS) Then
                oDoPerinatalAtencionCpt.labConfHIS = oRsCptFrecuentes.Fields!labConfHIS
            Else
                oDoPerinatalAtencionCpt.labConfHIS = Space(3)
            End If
            
          If Not oPerinatalAtencioncpt.Insertar(oDoPerinatalAtencionCpt) Then
             ms_MensajeError = oPerinatalAtencioncpt.MensajeError: GoTo ErrCeAgr
          End If
          oRsCptFrecuentes.MoveNext
       Loop
    End If
    '
    
    lbContinuar = True
    If oRsDxMorbilidadFrec.RecordCount = 0 Then
        Dim oRsTmp99 As New Recordset
        Set oRsTmp99 = oAtencionesDiagnosticos.SeleccionarTodosPorIdAtencion(lnIdAtencion)
        If oRsTmp99.RecordCount > 0 Then
           lbContinuar = False
        End If
        Set oRsTmp99 = Nothing
    End If
    oDOAtencionDiagnostico.idAtencion = lnIdAtencion
    oDOAtencionDiagnostico.IdClasificacionDx = 1
    oDOAtencionDiagnostico.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
'    mgaray201411a
    If lbContinuar = True Then
        If Not oAtencionesDiagnosticos.EliminarDiagnosticosPorAtencion(lnIdAtencion) Then
           ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
        End If
    End If
    oRsTmpCodigoHis.Close
    
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PerinatalCatalogoCie10xidModulo"
        Set oParameter = .CreateParameter("@IdModulo", adInteger, adParamInput, 0, oDoPerinatalAtencion.idModulo): .Parameters.Append oParameter
        Set oRsTmpCodigoHis = .Execute
        Set oRsTmpCodigoHis.ActiveConnection = Nothing
    End With
    Set oParameter = Nothing
    Set oCommand = Nothing
    '
    oDoPerinatalAtencionDx.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionDx.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    If Not oPerinatalAtencionDx.Eliminar(oDoPerinatalAtencionDx) Then
       ms_MensajeError = oPerinatalAtencionDx.MensajeError: GoTo ErrCeAgr
    End If
    If oRsDxDesarrollo.RecordCount > 0 Then
       oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighMorbilidadDesarrollo
       oDoPerinatalAtencionDx.idLista = sghPerinatalListas.sighMorbilidadDesarrollo
       oDoPerinatalAtencionDx.idModulo = oDoPerinatalAtencion.idModulo
       oRsDxDesarrollo.MoveFirst
       Do While Not oRsDxDesarrollo.EOF
          oDoPerinatalAtencionDx.IdDiagnostico = oRsDxDesarrollo.Fields!id
          oDoPerinatalAtencionDx.idAtencion = oRsDxDesarrollo.Fields!idAtencion
          oDoPerinatalAtencionDx.labConfHIS = IIf(IsNull(oRsDxDesarrollo.Fields!labConfHIS), "", oRsDxDesarrollo.Fields!labConfHIS)
          'mgaray201411a
            oDoPerinatalAtencionDx.IdClasificacionDx = IIf(IsNull(oRsDxDesarrollo.Fields!IdClasificacionDx), 0, oRsDxDesarrollo.Fields!IdClasificacionDx)
            oDoPerinatalAtencionDx.IdSubclasificacionDx = IIf(IsNull(oRsDxDesarrollo.Fields!IdSubclasificacionDx), 0, oRsDxDesarrollo.Fields!IdSubclasificacionDx)
            
          oDoPerinatalAtencionDx.CodigoHIS = ""
          If oRsTmpCodigoHis.RecordCount > 0 Then
             oRsTmpCodigoHis.MoveFirst
             oRsTmpCodigoHis.Find "idDiagnostico=" & oRsDxDesarrollo.Fields!id
             If Not oRsTmpCodigoHis.EOF Then
                oDoPerinatalAtencionDx.CodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
             End If
          End If
          '
          If Not oPerinatalAtencionDx.Insertar(oDoPerinatalAtencionDx) Then
             ms_MensajeError = oPerinatalAtencionDx.MensajeError: GoTo ErrCeAgr
          End If
          'mgaray201411a
            If Not AgregarDiagnosticosAtencionDesdePerinatal(oRsDxDesarrollo, oAtencionesDiagnosticos, oDOAtencionDiagnostico, oRsTmpCodigoHis) Then
                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
            End If
          
'          If Not oRsTmpCodigoHis.EOF Then
'            If Not IsNull(oRsDxDesarrollo.Fields!LabConfHIS) Then
'                oDOAtencionDiagnostico.LabConfHIS = oRsDxDesarrollo.Fields!LabConfHIS
'            Else
'                oDOAtencionDiagnostico.LabConfHIS = Left(oRsTmpCodigoHis.Fields!LabHis, InStr(oRsTmpCodigoHis.Fields!LabHis, "-") - 1)
'             End If
'             oDOAtencionDiagnostico.IdDiagnostico = oRsDxDesarrollo.Fields!ID
'             oDOAtencionDiagnostico.IdSubClasificacionDX = 102 'Definitivo
'             oDOAtencionDiagnostico.idAtencion = oRsDxDesarrollo.Fields!idAtencion
'             If Not AtencionesDiagnosticoAgregarOModificar(oAtencionesDiagnosticos, oDOAtencionDiagnostico) Then
'                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
'             End If
'          Else
'            If Not IsNull(oRsDxDesarrollo.Fields!LabConfHIS) Then
'                oDOAtencionDiagnostico.LabConfHIS = oRsDxDesarrollo.Fields!LabConfHIS
'            Else
'                oDOAtencionDiagnostico.LabConfHIS = Space(3)
'             End If
'             oDOAtencionDiagnostico.IdDiagnostico = oRsDxDesarrollo.Fields!ID
'             oDOAtencionDiagnostico.IdSubClasificacionDX = 102 'Definitivo
'             oDOAtencionDiagnostico.idAtencion = oRsDxDesarrollo.Fields!idAtencion
'             If Not AtencionesDiagnosticoAgregarOModificar(oAtencionesDiagnosticos, oDOAtencionDiagnostico) Then
'                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
'             End If
'          End If

          oRsDxDesarrollo.MoveNext
       Loop
    End If
    '
    If oRsDxMorbilidadFrec.RecordCount > 0 Then
       oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighMorbilidadFrecuente
       oDoPerinatalAtencionDx.idLista = sghPerinatalListas.sighMorbilidadFrecuente
       oDoPerinatalAtencionDx.idModulo = oDoPerinatalAtencion.idModulo
       oDoPerinatalAtencionDx.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
       oDoPerinatalAtencionDx.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       oRsDxMorbilidadFrec.MoveFirst
       Do While Not oRsDxMorbilidadFrec.EOF
          oDoPerinatalAtencionDx.IdDiagnostico = oRsDxMorbilidadFrec.Fields!id
          oDoPerinatalAtencionDx.idAtencion = oRsDxMorbilidadFrec.Fields!idAtencion
          oDoPerinatalAtencionDx.labConfHIS = IIf(IsNull(oRsDxMorbilidadFrec.Fields!labConfHIS), "", oRsDxMorbilidadFrec.Fields!labConfHIS)
          'mgaray201411a
            oDoPerinatalAtencionDx.IdClasificacionDx = IIf(IsNull(oRsDxMorbilidadFrec.Fields!IdClasificacionDx), 0, oRsDxMorbilidadFrec.Fields!IdClasificacionDx)
            oDoPerinatalAtencionDx.IdSubclasificacionDx = IIf(IsNull(oRsDxMorbilidadFrec.Fields!IdSubclasificacionDx), 0, oRsDxMorbilidadFrec.Fields!IdSubclasificacionDx)
            
          oDoPerinatalAtencionDx.CodigoHIS = ""
          If oRsTmpCodigoHis.RecordCount > 0 Then
             oRsTmpCodigoHis.MoveFirst
             oRsTmpCodigoHis.Find "idDiagnostico=" & oRsDxMorbilidadFrec.Fields!id
             If Not oRsTmpCodigoHis.EOF Then
                oDoPerinatalAtencionDx.CodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
             End If
          End If
          '
          If Not oPerinatalAtencionDx.Insertar(oDoPerinatalAtencionDx) Then
             ms_MensajeError = oPerinatalAtencionDx.MensajeError: GoTo ErrCeAgr
          End If
          'mgaray201411a
            If Not AgregarDiagnosticosAtencionDesdePerinatal(oRsDxMorbilidadFrec, oAtencionesDiagnosticos, oDOAtencionDiagnostico, oRsTmpCodigoHis) Then
                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
            End If
            
'          If Not oRsTmpCodigoHis.EOF Then
'            'mgaray20141003
'            If Not IsNull(oRsDxMorbilidadFrec.Fields!LabConfHIS) Then
'                oDOAtencionDiagnostico.LabConfHIS = oRsDxMorbilidadFrec.Fields!LabConfHIS
'            Else
'                'mgaray20141015
'                oDOAtencionDiagnostico.LabConfHIS = Left(oRsTmpCodigoHis.Fields!LabHis, InStr(oRsTmpCodigoHis.Fields!LabHis, "-") - 1)
'            End If
'             oDOAtencionDiagnostico.IdDiagnostico = oRsDxMorbilidadFrec.Fields!ID
'
'             oDOAtencionDiagnostico.idAtencion = oRsDxMorbilidadFrec.Fields!idAtencion
'             oDOAtencionDiagnostico.IdSubClasificacionDX = 102 'Definitivo
'             'mgaray20141015
''             If Not oAtencionesDiagnosticos.Insertar(oDOAtencionDiagnostico) Then
'             If Not AtencionesDiagnosticoAgregarOModificar(oAtencionesDiagnosticos, oDOAtencionDiagnostico) Then
'                 ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
'             End If
'
''             If InStr(oRsTmpCodigoHis.Fields!TipoDx, "D") > 0 Then
''                oDOAtencionDiagnostico.IdSubclasificacionDx = 102 'Definitivo
''                If Not oAtencionesDiagnosticos.Insertar(oDOAtencionDiagnostico) Then
''                   ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
''                End If
''             End If
''             If InStr(oRsTmpCodigoHis.Fields!TipoDx, "P") > 0 Then
''                oDOAtencionDiagnostico.IdSubclasificacionDx = 101 'Presuntivo
''                If Not oAtencionesDiagnosticos.Insertar(oDOAtencionDiagnostico) Then
''                   ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
''                End If
''             End If
''             If InStr(oRsTmpCodigoHis.Fields!TipoDx, "R") > 0 Then
''                oDOAtencionDiagnostico.IdSubclasificacionDx = 103 'Repetido
''                If Not oAtencionesDiagnosticos.Insertar(oDOAtencionDiagnostico) Then
''                   ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
''                End If
''             End If
'          Else
'            'mgaray20141003
'            If Not IsNull(oRsDxMorbilidadFrec.Fields!LabConfHIS) Then
'                oDOAtencionDiagnostico.LabConfHIS = oRsDxMorbilidadFrec.Fields!LabConfHIS
'            Else
'                oDOAtencionDiagnostico.LabConfHIS = Space(3)
'             End If
'             oDOAtencionDiagnostico.IdDiagnostico = oRsDxMorbilidadFrec.Fields!ID
'             oDOAtencionDiagnostico.IdSubClasificacionDX = 102 'Definitivo
'             oDOAtencionDiagnostico.idAtencion = oRsDxMorbilidadFrec.Fields!idAtencion
'             'mgaray20141015
''             If Not oAtencionesDiagnosticos.Insertar(oDOAtencionDiagnostico) Then
'             If Not AtencionesDiagnosticoAgregarOModificar(oAtencionesDiagnosticos, oDOAtencionDiagnostico) Then
'                ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
'             End If
'          End If
          
          oRsDxMorbilidadFrec.MoveNext
       Loop
    End If
    '
    oDoPerinatalAtencionMedicamentos.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionMedicamentos.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    If Not oPerinatalAtencionMedicamentos.Eliminar(oDoPerinatalAtencionMedicamentos) Then
       ms_MensajeError = oPerinatalAtencionMedicamentos.MensajeError: GoTo ErrCeAgr
    End If
    oRsMedicamentos.Filter = "seleccionar=true"
    If oRsMedicamentos.RecordCount > 0 Then
       oDoPerinatalAtencionMedicamentos.idModulo = oDoPerinatalAtencion.idModulo
       oRsMedicamentos.MoveFirst
       Do While Not oRsMedicamentos.EOF
          oDoPerinatalAtencionMedicamentos.idproducto = oRsMedicamentos.Fields!id
          oDoPerinatalAtencionMedicamentos.idAtencion = oRsMedicamentos.Fields!idAtencion
          If Not oPerinatalAtencionMedicamentos.Insertar(oDoPerinatalAtencionMedicamentos) Then
             ms_MensajeError = oPerinatalAtencionMedicamentos.MensajeError: GoTo ErrCeAgr
          End If
          oRsMedicamentos.MoveNext
       Loop
    End If
    '
    oDoPerinatalAtencionCred.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionCred.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    oDoPerinatalAtencionCred.idAtencion = lnIdAtencion
    If Not oPerinatalAtencionCred.EliminarXatencion(oDoPerinatalAtencionCred) Then
       ms_MensajeError = oPerinatalAtencionCred.MensajeError: GoTo ErrCeAgr
    End If
    If oRsCred.RecordCount > 0 Then
       oRsCred.MoveFirst
       Do While Not oRsCred.EOF
          If oRsCred.Fields!idAtencion = lnIdAtencion Then
                oDoPerinatalAtencionCred.credCheck = oRsCred.Fields!credCheck
                oDoPerinatalAtencionCred.credNumero = oRsCred.Fields!credNumero
                oDoPerinatalAtencionCred.edadEnAnios = oRsCred.Fields!edadEnAnios
                oDoPerinatalAtencionCred.idAtencion = oRsCred.Fields!idAtencion
                If Not oPerinatalAtencionCred.Insertar(oDoPerinatalAtencionCred) Then
                   ms_MensajeError = oPerinatalAtencionCred.MensajeError: GoTo ErrCeAgr
                End If
          End If
          oRsCred.MoveNext
       Loop
    End If
    '
    If oDoPerinatalAtencionCred1.idAtencion > 0 Then
       oDoPerinatalAtencionCred1.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
       Set oRsTmp9 = oPerinatalAtencionCred1.PerinatalAtencionCred1SeleccionarTodoPorIdAtencion(lnIdAtencion)
       If oRsTmp9.RecordCount = 0 Then
            If Not oPerinatalAtencionCred1.Insertar(oDoPerinatalAtencionCred1) Then
               ms_MensajeError = oPerinatalAtencionCred1.MensajeError: GoTo ErrCeAgr
            End If
       Else
            If Not oPerinatalAtencionCred1.Modificar(oDoPerinatalAtencionCred1) Then
               ms_MensajeError = oPerinatalAtencionCred1.MensajeError: GoTo ErrCeAgr
            End If
       End If
       oRsTmp9.Close
    End If
    
    If grabarDatosPerinatalAtencionIntegral(oDoPerinatalAtencion, lnIdAtencion, oConexion) = False Then
        ms_MensajeError = "No se Puedieron Modificar los datos de atencion Integral"
    End If
    '
    PerinatalCEModificar = True
    oRsTmpCodigoHis.Close
    oRsTmpAutomatico.Close
    oConexion.Close
ErrCeAgr:
    If PerinatalCEModificar = True Then
       oConexion.CommitTrans
    Else
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPerinatalAtencion = Nothing
    Set oDoPerinatalAtencionCpt = Nothing
    Set oPerinatalAtencioncpt = Nothing
    Set oDoPerinatalAtencionDx = Nothing
    Set oPerinatalAtencionDx = Nothing
    Set oDoPerinatalAtencionMedicamentos = Nothing
    Set oPerinatalAtencionMedicamentos = Nothing
    Set oDoPerinatalAtencionCred = Nothing
    Set oPerinatalAtencionCred = Nothing
    Set oRsTmpAutomatico = Nothing
    Set oRsTmpCodigoHis = Nothing
    Set oDOAtencionDiagnostico = Nothing
    Set oAtencionesDiagnosticos = Nothing
    Set oPerinatalAtencionCred1 = Nothing
    Set oPerinatalAtencionDiaria = Nothing
    Set oDoPerinatalAtencionDiaria = Nothing
    Set oRsTmp9 = Nothing
    Set oCommand = Nothing
End Function


Function PerinatalCEeliminar(oDoPerinatalAtencion As DoPerinatalAtencion, lnIdAtencion As Long) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oPerinatalAtencion As New PerinatalAtencion
    Dim oDoPerinatalAtencionCpt As New DoPerinatalAtencionCpt, oPerinatalAtencioncpt As New PerinatalAtencionCpt
    Dim oDoPerinatalAtencionDx As New DoPerinatalAtencionDx, oPerinatalAtencionDx As New PerinatalAtencionDx
    Dim oDoPerinatalAtencionMedicamentos As New DOPerinatalAtencionMed, oPerinatalAtencionMedicamentos As New PerinatalAtencionMed
    Dim oDoPerinatalAtencionCred As New DoPerinatalAtencionCred, oPerinatalAtencionCred As New PerinatalAtencionCred
    Dim oDOAtencionDiagnostico As New DOAtencionDiagnostico, oAtencionesDiagnosticos As New AtencionesDiagnosticos
    Dim oPerinatalAtencionCred1 As New PerinatalAtencionCred1
    Dim oPerinatalAtencionDiaria As New PerinatalAtencionDiaria, oDoPerinatalAtencionDiaria As New DoPerinatalAtencionDiaria
    Dim oRsTmpAutomatico As New Recordset
    PerinatalCEeliminar = False
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    '
    Set oRsTmpAutomatico = PerinatalAtencionDiariaXidPerinatalAtencion(oDoPerinatalAtencion.idPerinatalAtencion, oConexion)
    '
    oConexion.BeginTrans
    '
    Set oPerinatalAtencion.Conexion = oConexion
    Set oPerinatalAtencioncpt.Conexion = oConexion
    Set oPerinatalAtencionDx.Conexion = oConexion
    Set oPerinatalAtencionMedicamentos.Conexion = oConexion
    Set oPerinatalAtencionCred.Conexion = oConexion
    Set oAtencionesDiagnosticos.Conexion = oConexion
    Set oPerinatalAtencionCred1.Conexion = oConexion
    Set oPerinatalAtencionDiaria.Conexion = oConexion
    '
    oDoPerinatalAtencionCpt.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionCpt.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    If Not oPerinatalAtencioncpt.EliminarXatencion(oDoPerinatalAtencionCpt) Then
       ms_MensajeError = oPerinatalAtencioncpt.MensajeError: GoTo ErrCeAgr
    End If
    '
    oDoPerinatalAtencionDx.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionDx.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    If Not oPerinatalAtencionDx.EliminarXatencion(oDoPerinatalAtencionDx) Then
       ms_MensajeError = oPerinatalAtencionDx.MensajeError: GoTo ErrCeAgr
    End If
    '
    oDoPerinatalAtencionMedicamentos.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionMedicamentos.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    If Not oPerinatalAtencionMedicamentos.EliminarXatencion(oDoPerinatalAtencionMedicamentos) Then
       ms_MensajeError = oPerinatalAtencionMedicamentos.MensajeError: GoTo ErrCeAgr
    End If
    '
    oDoPerinatalAtencionCred.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionCred.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    oDoPerinatalAtencionCred.idAtencion = lnIdAtencion
    If Not oPerinatalAtencionCred.EliminarXatencion(oDoPerinatalAtencionCred) Then
       ms_MensajeError = oPerinatalAtencionCred.MensajeError: GoTo ErrCeAgr
    End If
    '
    If Not oAtencionesDiagnosticos.EliminarDiagnosticosPorAtencion(lnIdAtencion) Then
       ms_MensajeError = oAtencionesDiagnosticos.MensajeError: GoTo ErrCeAgr
    End If
    '
    oDoPerinatalAtencionDiaria.idPerinatalAtencion = oDoPerinatalAtencion.idPerinatalAtencion
    oDoPerinatalAtencionDiaria.idAtencion = lnIdAtencion
    oDoPerinatalAtencionDiaria.IdUsuarioAuditoria = oDoPerinatalAtencion.IdUsuarioAuditoria
    If Not oPerinatalAtencionDiaria.EliminarXidAtencion(oDoPerinatalAtencionDiaria) Then
        ms_MensajeError = oPerinatalAtencionDiaria.MensajeError: GoTo ErrCeAgr
    End If
    '***esta al inicio del SUB
    '
    If oRsTmpAutomatico.RecordCount = 0 Then
        If Not oPerinatalAtencion.Eliminar(oDoPerinatalAtencion) Then
            ms_MensajeError = oPerinatalAtencion.MensajeError: GoTo ErrCeAgr
        End If
    End If
    
    If eliminarDatosAtencionIntegral(oDoPerinatalAtencion, lnIdAtencion, oConexion) = False Then
        ms_MensajeError = "No se Pudieron Eliminar los Datos Relacionados al Plan Integral"
    End If
    oRsTmpAutomatico.Close
    '
    PerinatalCEeliminar = True
    oConexion.Close
ErrCeAgr:
    If PerinatalCEeliminar = True Then
       oConexion.CommitTrans
    Else
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oPerinatalAtencion = Nothing
    Set oDoPerinatalAtencionCpt = Nothing
    Set oPerinatalAtencioncpt = Nothing
    Set oDoPerinatalAtencionDx = Nothing
    Set oPerinatalAtencionDx = Nothing
    Set oDoPerinatalAtencionMedicamentos = Nothing
    Set oPerinatalAtencionMedicamentos = Nothing
    Set oDoPerinatalAtencionCred = Nothing
    Set oPerinatalAtencionCred = Nothing
    Set oDOAtencionDiagnostico = Nothing
    Set oAtencionesDiagnosticos = Nothing
    Set oPerinatalAtencionCred1 = Nothing
    Set oPerinatalAtencionDiaria = Nothing
    Set oDoPerinatalAtencionDiaria = Nothing
    Set oRsTmpAutomatico = Nothing
End Function

Function AtencionesDePacienteElmismoDiaCE(lnIdPaciente As Long, ldFecha As Date) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDePacienteElmismoDiaCE"
        Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@ldFecha", adDBTimeStamp, adParamInput, 0, CDate(Format(ldFecha, sighEntidades.FormatoFechaCorta))): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesDePacienteElmismoDiaCE = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Set oRecordset = Nothing
   Exit Function
ManejadorDeError:
   
End Function



Function RecetaAgregar(lnIdCuentaAtencion As Long, lnIdServicio As Long, lnIdUsuario As Long, _
                       ByRef lnRecetaRayosX As Long, ByRef lnRecetaEcografiaO As Long, ByRef lnRecetaEcografiaG As Long, _
                       ByRef lnRecetaTomografia As Long, ByRef lnRecetaAnatomiaP As Long, ByRef lnRecetaPatologiaC As Long, _
                       ByRef lnRecetaBancoS As Long, ByRef lnRecetaFarmacia As Long, _
                       oRsRayosX As Recordset, oRsEcografiaO As Recordset, oRsEcografiaG As Recordset, _
                       oRsTomografia As Recordset, oRsAnatomia As Recordset, oRsPatologia As Recordset, _
                       oRsBanco As Recordset, oRsFarmacia As Recordset, _
                       mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcObservacion As String, lnIdMedicoReceta As Long) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oRecetaCabecera As New RecetaCabecera, oDoRecetaCabecera As New DoRecetaCabecera
    Dim oRecetaDetalle As New RecetaDetalle, oDoRecetaDetalle As New DoRecetaDetalle
    Dim oRsDetalleReceta As New Recordset
    Dim oRsTemp1 As New Recordset
    RecetaAgregar = False
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    oConexion.BeginTrans
    '
    Set oRecetaCabecera.Conexion = oConexion
    Set oRecetaDetalle.Conexion = oConexion
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(lnIdUsuario, "A", lnIdCuentaAtencion, "RecetaCabecera", oConexion, _
           mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, "(" + lcBuscaParametro.RetornaFechaHoraServidorSQL() + ") " + lcObservacion)
    'Datos comunes para todos
    oDoRecetaCabecera.FechaReceta = lcBuscaParametro.RetornaFechaHoraServidorSQL()
    oDoRecetaCabecera.IdCuentaAtencion = lnIdCuentaAtencion
    oDoRecetaCabecera.IdEstado = sghRecetaEstados.sighRecetaRegistrada
    oDoRecetaCabecera.idServicioReceta = lnIdServicio
    oDoRecetaCabecera.IdUsuarioAuditoria = lnIdUsuario
    oDoRecetaCabecera.idMedicoReceta = lnIdMedicoReceta
    oDoRecetaDetalle.IdUsuarioAuditoria = oDoRecetaCabecera.IdUsuarioAuditoria
    'Rayos X
'     If oRsRayosX.RecordCount > 0 Then
'       Dim rayos As String
'       oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaRayosX
'       If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
'            ms_MensajeError = "Rx: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
'       End If
'       lnRecetaRayosX = oDoRecetaCabecera.idReceta
'       oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
'       rayos = oRsRayosX.Fields!CODIGO1
'       Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(rayos)
'       oRsRayosX.MoveFirst
'       Do While Not oRsRayosX.EOF
'          oDoRecetaDetalle.cantidadPedida = oRsRayosX.Fields!cantidad
'          oDoRecetaDetalle.idItem = oRsRayosX.Fields!id
'          oDoRecetaDetalle.Precio = oRsRayosX.Fields!Precio
'          oDoRecetaDetalle.SaldoEnRegistroReceta = oRsRayosX.Fields!saldoActual
'          oDoRecetaDetalle.total = Round(oRsRayosX.Fields!cantidad * oRsRayosX.Fields!Precio, 2)
'          oDoRecetaDetalle.observaciones = IIf(IsNull(oRsRayosX.Fields!observaciones), "", oRsRayosX.Fields!observaciones)
'          oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
'          If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
'                 ms_MensajeError = "Rx: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
'          End If
'          oRsRayosX.MoveNext
'       Loop
'    End If
'    'Ecografia Obstetrica
'    If oRsEcografiaO.RecordCount > 0 Then
'       Dim Eco As String
'       oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogObstetrica
'       If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
'            ms_MensajeError = "E.O: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
'       End If
'       lnRecetaEcografiaO = oDoRecetaCabecera.idReceta
'       oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
'       Eco = oRsEcografiaO.Fields!CODIGO1
'       Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(Eco)
'       oRsEcografiaO.MoveFirst
'       Do While Not oRsEcografiaO.EOF
'          oDoRecetaDetalle.cantidadPedida = oRsEcografiaO.Fields!cantidad
'          oDoRecetaDetalle.idItem = oRsEcografiaO.Fields!id
'          oDoRecetaDetalle.Precio = oRsEcografiaO.Fields!Precio
'          oDoRecetaDetalle.SaldoEnRegistroReceta = oRsEcografiaO.Fields!saldoActual
'          oDoRecetaDetalle.total = Round(oRsEcografiaO.Fields!cantidad * oRsEcografiaO.Fields!Precio, 2)
'          oDoRecetaDetalle.observaciones = IIf(IsNull(oRsEcografiaO.Fields!observaciones), "", oRsEcografiaO.Fields!observaciones)
'          oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
'          If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
'                 ms_MensajeError = "E.O: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
'          End If
'          oRsEcografiaO.MoveNext
'       Loop
'    End If
'    'Ecografia General
'    If oRsEcografiaG.RecordCount > 0 Then
'       Dim EcoG As String
'       oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogGeneral
'       If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
'            ms_MensajeError = "Eg: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
'       End If
'       lnRecetaEcografiaG = oDoRecetaCabecera.idReceta
'       oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
'       EcoG = oRsEcografiaG.Fields!CODIGO1
'       Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(EcoG)
'       oRsEcografiaG.MoveFirst
'       Do While Not oRsEcografiaG.EOF
'          oDoRecetaDetalle.cantidadPedida = oRsEcografiaG.Fields!cantidad
'          oDoRecetaDetalle.idItem = oRsEcografiaG.Fields!id
'          oDoRecetaDetalle.Precio = oRsEcografiaG.Fields!Precio
'          oDoRecetaDetalle.SaldoEnRegistroReceta = oRsEcografiaG.Fields!saldoActual
'          oDoRecetaDetalle.total = Round(oRsEcografiaG.Fields!cantidad * oRsEcografiaG.Fields!Precio, 2)
'          oDoRecetaDetalle.observaciones = IIf(IsNull(oRsEcografiaG.Fields!observaciones), "", oRsEcografiaG.Fields!observaciones)
'          oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
'          If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
'                 ms_MensajeError = "Eg: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
'          End If
'          oRsEcografiaG.MoveNext
'       Loop
'    End If
'    'Tomografia
'    If oRsTomografia.RecordCount > 0 Then
'       Dim Tomo As String
'       oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaTomografia
'       If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
'            ms_MensajeError = "To: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
'       End If
'       lnRecetaTomografia = oDoRecetaCabecera.idReceta
'       oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
'       Tomo = oRsTomografia.Fields!CODIGO1
'       Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(Tomo)
'       oRsTomografia.MoveFirst
'       Do While Not oRsTomografia.EOF
'          oDoRecetaDetalle.cantidadPedida = oRsTomografia.Fields!cantidad
'          oDoRecetaDetalle.idItem = oRsTomografia.Fields!id
'          oDoRecetaDetalle.Precio = oRsTomografia.Fields!Precio
'          oDoRecetaDetalle.SaldoEnRegistroReceta = oRsTomografia.Fields!saldoActual
'          oDoRecetaDetalle.total = Round(oRsTomografia.Fields!cantidad * oRsTomografia.Fields!Precio, 2)
'          oDoRecetaDetalle.observaciones = IIf(IsNull(oRsTomografia.Fields!observaciones), "", oRsTomografia.Fields!observaciones)
'          oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
'          If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
'                 ms_MensajeError = "To: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
'          End If
'          oRsTomografia.MoveNext
'       Loop
'    End If
'    'Anatomia Patologica
'    If oRsAnatomia.RecordCount > 0 Then
'       Dim ana As String
'       oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaAnatomiaPatologica1
'       If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
'            ms_MensajeError = "Ap: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
'       End If
'       lnRecetaAnatomiaP = oDoRecetaCabecera.idReceta
'       oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
'       ana = oRsAnatomia.Fields!Codigo2
'       Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(ana)
'       oRsAnatomia.MoveFirst
'       Do While Not oRsAnatomia.EOF
'          oDoRecetaDetalle.cantidadPedida = oRsAnatomia.Fields!cantidad
'          oDoRecetaDetalle.idItem = oRsAnatomia.Fields!id
'          oDoRecetaDetalle.Precio = oRsAnatomia.Fields!Precio
'          oDoRecetaDetalle.SaldoEnRegistroReceta = oRsAnatomia.Fields!saldoActual
'          oDoRecetaDetalle.total = Round(oRsAnatomia.Fields!cantidad * oRsAnatomia.Fields!Precio, 2)
'          oDoRecetaDetalle.observaciones = IIf(IsNull(oRsAnatomia.Fields!observaciones), "", oRsAnatomia.Fields!observaciones)
'          oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
'          If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
'                 ms_MensajeError = "Ap: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
'          End If
'          oRsAnatomia.MoveNext
'       Loop
'    End If
'    'Patologia Clinica
'    If oRsPatologia.RecordCount > 0 Then
'       Dim Pato As String
'       oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaPatologiaClinica
'       If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
'            ms_MensajeError = "Pc: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
'       End If
'       lnRecetaPatologiaC = oDoRecetaCabecera.idReceta
'       oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
'       Pato = oRsPatologia.Fields!Codigo2
'       Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(Pato)
'       oRsPatologia.MoveFirst
'       Do While Not oRsPatologia.EOF
'          oDoRecetaDetalle.cantidadPedida = oRsPatologia.Fields!cantidad
'          oDoRecetaDetalle.idItem = oRsPatologia.Fields!id
'          oDoRecetaDetalle.Precio = oRsPatologia.Fields!Precio
'          oDoRecetaDetalle.SaldoEnRegistroReceta = oRsPatologia.Fields!saldoActual
'          oDoRecetaDetalle.total = Round(oRsPatologia.Fields!cantidad * oRsPatologia.Fields!Precio, 2)
'          oDoRecetaDetalle.observaciones = IIf(IsNull(oRsPatologia.Fields!observaciones), "", oRsPatologia.Fields!observaciones)
'          If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
'                 ms_MensajeError = "Pc: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
'          End If
'          oRsPatologia.MoveNext
'       Loop
'    End If
'    'Banco de Sangre
'    If oRsBanco.RecordCount > 0 Then
'       Dim banco As String
'       oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaBancoSangre1
'       If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
'            ms_MensajeError = "Bs: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
'       End If
'       lnRecetaBancoS = oDoRecetaCabecera.idReceta
'       oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
'       banco = oRsBanco.Fields!Codigo2
'       Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(banco)
'       oRsBanco.MoveFirst
'       Do While Not oRsBanco.EOF
'          oDoRecetaDetalle.cantidadPedida = oRsBanco.Fields!cantidad
'          oDoRecetaDetalle.idItem = oRsBanco.Fields!id
'          oDoRecetaDetalle.Precio = oRsBanco.Fields!Precio
'          oDoRecetaDetalle.SaldoEnRegistroReceta = oRsBanco.Fields!saldoActual
'          oDoRecetaDetalle.total = Round(oRsBanco.Fields!cantidad * oRsBanco.Fields!Precio, 2)
'          oDoRecetaDetalle.observaciones = IIf(IsNull(oRsBanco.Fields!observaciones), "", oRsBanco.Fields!observaciones)
'          If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
'                 ms_MensajeError = "Bs: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
'          End If
'          oRsBanco.MoveNext
'       Loop
'    End If
'    'Farmacia
'    If oRsFarmacia.RecordCount > 0 Then
'
'        Dim farm As String
'       'debb-24/06/2015
'       oRsFarmacia.MoveFirst
'       oDoRecetaCabecera.FechaVigencia = oRsFarmacia!FechaVigencia
'       '
'       oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaFarmacia
'       If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
'            ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
'       End If
'       lnRecetaFarmacia = oDoRecetaCabecera.idReceta
'       oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
'       farm = oRsFarmacia.Fields!Codigo
'       Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(farm)
'       oRsFarmacia.MoveFirst
'       Do While Not oRsFarmacia.EOF
'          oDoRecetaDetalle.cantidadPedida = oRsFarmacia.Fields!cantidad
'          oDoRecetaDetalle.idItem = oRsFarmacia.Fields!id
'          oDoRecetaDetalle.Precio = oRsFarmacia.Fields!Precio
'          oDoRecetaDetalle.SaldoEnRegistroReceta = oRsFarmacia.Fields!saldoActual
'          oDoRecetaDetalle.total = Round(oRsFarmacia.Fields!cantidad * oRsFarmacia.Fields!Precio, 2)
'          oDoRecetaDetalle.observaciones = IIf(IsNull(oRsFarmacia.Fields!observaciones), "", oRsFarmacia.Fields!observaciones)
'          oDoRecetaDetalle.idDosisRecetada = oRsFarmacia.Fields!idDosisRecetada
'          oDoRecetaDetalle.IdViaAdministracion = oRsFarmacia.Fields!IdViaAdministracion
'          oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
'          If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
'                 ms_MensajeError = "Fa: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
'          End If
'          oRsFarmacia.MoveNext
'       Loop
'    End If
'    '
    
        If oRsRayosX.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaRayosX
            If oRsRayosX.RecordCount > 0 Then
          
           oRsRayosX.MoveFirst
           Do While Not oRsRayosX.EOF
              If oRsRayosX.Fields!CODIGO1 = "       " Or IsNull(oRsRayosX.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Rayos X" & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
                Exit Function
              End If
              oRsRayosX.MoveNext
           Loop
         End If
               
               
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Rx: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
            End If
            lnRecetaRayosX = oDoRecetaCabecera.idReceta
            oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
            Dim rayos As String
            oRsRayosX.MoveFirst
            Do While Not oRsRayosX.EOF
              rayos = oRsRayosX.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsRayosX.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsRayosX.Fields!id
              oDoRecetaDetalle.Precio = oRsRayosX.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsRayosX.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsRayosX.Fields!cantidad * oRsRayosX.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0
              'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsRayosX.Fields!observaciones), "", oRsRayosX.Fields!observaciones)
         '               oDoRecetaDetalle.IdDiagnostico = oRsRayosX.Fields!Codigo1
'              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
               Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(rayos)
               oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
               If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Rx: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
               End If
               oRsRayosX.MoveNext
           Loop
        End If
  
    'Ecografia Obstetrica
    
    
    
        If oRsEcografiaO.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogObstetrica
            If oRsEcografiaO.RecordCount > 0 Then
           
            oRsEcografiaO.MoveFirst
            Do While Not oRsEcografiaO.EOF
              If oRsEcografiaO.Fields!CODIGO1 = "       " Or IsNull(oRsEcografiaO.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Ecograf�a Obst�trica " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
                Exit Function
              End If
              oRsEcografiaO.MoveNext
            Loop
            End If
         
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "E.O: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
            End If
            lnRecetaEcografiaO = oDoRecetaCabecera.idReceta
            oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
            Dim eco1 As String
            oRsEcografiaO.MoveFirst
           
            Do While Not oRsEcografiaO.EOF
              eco1 = oRsEcografiaO.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsEcografiaO.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsEcografiaO.Fields!id
              oDoRecetaDetalle.Precio = oRsEcografiaO.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsEcografiaO.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsEcografiaO.Fields!cantidad * oRsEcografiaO.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsEcografiaO.Fields!observaciones), "", oRsEcografiaO.Fields!observaciones)
              
               Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(eco1)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "E.O: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
              End If
              oRsEcografiaO.MoveNext
             Loop
        End If
    

    'Ecografia General
    
        If oRsEcografiaG.RecordCount > 0 Then
        
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogGeneral
            If oRsEcografiaG.RecordCount > 0 Then
           
            oRsEcografiaG.MoveFirst
             Do While Not oRsEcografiaG.EOF
              If oRsEcografiaG.Fields!CODIGO1 = "       " Or IsNull(oRsEcografiaG.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Ecograf�a General " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
                Exit Function
              End If
              oRsEcografiaG.MoveNext
            Loop
            End If
         
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Eg: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
            End If
            lnRecetaEcografiaG = oDoRecetaCabecera.idReceta
            oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
            Dim eco2 As String
            oRsEcografiaG.MoveFirst
          
            Do While Not oRsEcografiaG.EOF
              eco2 = oRsEcografiaG.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsEcografiaG.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsEcografiaG.Fields!id
              oDoRecetaDetalle.Precio = oRsEcografiaG.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsEcografiaG.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsEcografiaG.Fields!cantidad * oRsEcografiaG.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsEcografiaG.Fields!observaciones), "", oRsEcografiaG.Fields!observaciones)
              
               Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(eco2)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Eg: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
              End If
              oRsEcografiaG.MoveNext
           Loop
        End If
 
    'Tomografia
    
        If oRsTomografia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaTomografia
             If oRsTomografia.RecordCount > 0 Then
           
           oRsTomografia.MoveFirst
           Do While Not oRsTomografia.EOF
              If oRsTomografia.Fields!CODIGO1 = "       " Or IsNull(oRsTomografia.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Tomograf�a " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
                Exit Function
              End If
              oRsTomografia.MoveNext
           Loop
        End If
        
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "To: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
            End If
            lnRecetaTomografia = oDoRecetaCabecera.idReceta
            oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
            Dim Tomo As String
            oRsTomografia.MoveFirst
            Do While Not oRsTomografia.EOF
           
              Tomo = oRsTomografia.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsTomografia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsTomografia.Fields!id
              oDoRecetaDetalle.Precio = oRsTomografia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsTomografia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsTomografia.Fields!cantidad * oRsTomografia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsTomografia.Fields!observaciones), "", oRsTomografia.Fields!observaciones)
              
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(Tomo)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
    
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "To: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
              End If
              oRsTomografia.MoveNext
           Loop
        End If
    
    'Anatomia Patologica
   
        If oRsAnatomia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaAnatomiaPatologica1
             If oRsAnatomia.RecordCount > 0 Then
           
             oRsAnatomia.MoveFirst
              Do While Not oRsAnatomia.EOF
              If oRsAnatomia.Fields!Codigo2 = "       " Or IsNull(oRsAnatomia.Fields!Codigo2) Then
                ms_MensajeError = "Debe selecionar un diagn�stico en la orden m�dica de Anatomia Patologica " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
                Exit Function
              End If
              oRsAnatomia.MoveNext
              Loop
             End If
        
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Ap: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
            End If
            lnRecetaAnatomiaP = oDoRecetaCabecera.idReceta
            oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
            Dim ana As String
            oRsAnatomia.MoveFirst
            Do While Not oRsAnatomia.EOF
              ana = oRsAnatomia.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsAnatomia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsAnatomia.Fields!id
              oDoRecetaDetalle.Precio = oRsAnatomia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsAnatomia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsAnatomia.Fields!cantidad * oRsAnatomia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsAnatomia.Fields!observaciones), "", oRsAnatomia.Fields!observaciones)
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(ana)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Ap: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
              End If
              oRsAnatomia.MoveNext
           Loop
        End If
    
    'Patologia Clinica
    
        If oRsPatologia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaPatologiaClinica
            If oRsPatologia.RecordCount > 0 Then
           
           oRsPatologia.MoveFirst
           Do While Not oRsPatologia.EOF
              If oRsPatologia.Fields!Codigo2 = "       " Or IsNull(oRsPatologia.Fields!Codigo2) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Patologia Clinica " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
                Exit Function
              End If
              oRsPatologia.MoveNext
             Loop
           End If
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Pc: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
            End If
            lnRecetaPatologiaC = oDoRecetaCabecera.idReceta
            oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
            Dim Pato As String
            oRsPatologia.MoveFirst
            Do While Not oRsPatologia.EOF
              Pato = oRsPatologia.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsPatologia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsPatologia.Fields!id
              oDoRecetaDetalle.Precio = oRsPatologia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsPatologia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsPatologia.Fields!cantidad * oRsPatologia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsPatologia.Fields!observaciones), "", oRsPatologia.Fields!observaciones)

              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(Pato)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico



              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Pc: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
              End If
              oRsPatologia.MoveNext
           Loop
        End If
    
    'Banco de Sangre
    
        If oRsBanco.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaBancoSangre1
            If oRsBanco.RecordCount > 0 Then
           
           oRsBanco.MoveFirst
           Do While Not oRsBanco.EOF
              If oRsBanco.Fields!Codigo2 = "       " Or IsNull(oRsBanco.Fields!Codigo2) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Banco de Sangre " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
                Exit Function
              End If
                oRsBanco.MoveNext
            Loop
           End If
        
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Bs: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
            End If
            lnRecetaBancoS = oDoRecetaCabecera.idReceta
            oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
            Dim banco As String
            oRsBanco.MoveFirst
            Do While Not oRsBanco.EOF
              banco = oRsBanco.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsBanco.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsBanco.Fields!id
              oDoRecetaDetalle.Precio = oRsBanco.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsBanco.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsBanco.Fields!cantidad * oRsBanco.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsBanco.Fields!observaciones), "", oRsBanco.Fields!observaciones)


              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(banco)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Bs: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
              End If
              oRsBanco.MoveNext
           Loop
        End If
    
    'Farmacia
   
        'debb-24/06/2015
        If oRsFarmacia.RecordCount > 0 Then
           If oRsFarmacia.RecordCount > 0 Then
           
           oRsFarmacia.MoveFirst
           Do While Not oRsFarmacia.EOF
              If oRsFarmacia.Fields!Codigo = "       " Or IsNull(oRsFarmacia.Fields!Codigo) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la receta m�dica " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
                Exit Function
              End If
              oRsFarmacia.MoveNext
           Loop
           End If
        
            oRsFarmacia.MoveFirst
            oDoRecetaCabecera.FechaVigencia = oRsFarmacia!FechaVigencia
        
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaFarmacia
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrCeAgr
            End If
            lnRecetaFarmacia = oDoRecetaCabecera.idReceta
            oDoRecetaDetalle.idReceta = oDoRecetaCabecera.idReceta
           ' Dim oRsDetalleReceta As New Recordset
            
            oRsFarmacia.MoveFirst
            Do While Not oRsFarmacia.EOF
              Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(oRsFarmacia.Fields!Codigo)
              oDoRecetaDetalle.cantidadPedida = oRsFarmacia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsFarmacia.Fields!id
              oDoRecetaDetalle.Precio = oRsFarmacia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsFarmacia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsFarmacia.Fields!cantidad * oRsFarmacia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = oRsFarmacia.Fields!idDosisRecetada
              oDoRecetaDetalle.IdViaAdministracion = oRsFarmacia.Fields!IdViaAdministracion 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsFarmacia.Fields!observaciones), "", oRsFarmacia.Fields!observaciones)
              
              oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Fa: " & oRecetaDetalle.MensajeError: GoTo ErrCeAgr
              End If
              oRsFarmacia.MoveNext
           Loop
        End If
  
    RecetaAgregar = True
ErrCeAgr:
'Resume
    If RecetaAgregar = True Then
       oConexion.CommitTrans
    Else
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oRecetaCabecera = Nothing
    Set oDoRecetaCabecera = Nothing
    Set oRecetaDetalle = Nothing
    Set oDoRecetaDetalle = Nothing
End Function
Function RecetaModificar2(lnIdCuentaAtencion As Long, lnIdServicio As Long, lnIdUsuario As Long, _
                       ByRef lnRecetaRayosX As Long, ByRef lnRecetaEcografiaO As Long, ByRef lnRecetaEcografiaG As Long, _
                       ByRef lnRecetaTomografia As Long, ByRef lnRecetaAnatomiaP As Long, ByRef lnRecetaPatologiaC As Long, _
                       ByRef lnRecetaBancoS As Long, ByRef lnRecetaFarmacia As Long, _
                       oRsRayosX As Recordset, oRsEcografiaO As Recordset, oRsEcografiaG As Recordset, _
                       oRsTomografia As Recordset, oRsAnatomia As Recordset, oRsPatologia As Recordset, _
                       oRsBanco As Recordset, oRsFarmacia As Recordset, ldFechaReceta As Date, _
                       mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcObservacion As String, _
                       lnIdMedicoReceta As Long, lbModificaCabecera As Boolean, odoEspecialidad As DOASolicitudEspecialidades) As Boolean
    On Error GoTo ErrModif
    Dim oConexion As New ADODB.Connection
    Dim oRecetaCabecera As New RecetaCabecera, oDoRecetaCabecera As New DoRecetaCabecera
    Dim oRecetaDetalle As New RecetaDetalle, oDoRecetaDetalle As New DoRecetaDetalle
    Dim oRsTemp1 As New Recordset
    Dim oDatos As New ASEspecialidades ' GR 22122017
    RecetaModificar2 = False
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    
    oConexion.BeginTrans
    '
    Set oRecetaCabecera.Conexion = oConexion
    Set oRecetaDetalle.Conexion = oConexion
    '
    ms_MensajeError = IIf(lnRecetaRayosX > 0, "Rx: " + Trim(Str(lnRecetaRayosX)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaEcografiaO > 0, "Eco.Obs: " + Trim(Str(lnRecetaEcografiaO)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaEcografiaG > 0, "Eco.Gen: " + Trim(Str(lnRecetaEcografiaG)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaTomografia > 0, "Tomog: " + Trim(Str(lnRecetaTomografia)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaAnatomiaP > 0, "Ana.Pat: " + Trim(Str(lnRecetaAnatomiaP)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaPatologiaC > 0, "Pat.Cli: " + Trim(Str(lnRecetaPatologiaC)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaBancoS > 0, "Bco.San: " + Trim(Str(lnRecetaBancoS)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaFarmacia > 0, "Farm: " + Trim(Str(lnRecetaFarmacia)), "")
    Call mo_ReglasSeguridad.AuditoriaAgregarV(lnIdUsuario, "M", lnIdCuentaAtencion, "RecetaCabecera", oConexion, _
        mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, "(" + ms_MensajeError + ") " + lcObservacion)
    ms_MensajeError = ""
    
    'Datos comunes para todos
    oDoRecetaCabecera.FechaReceta = ldFechaReceta
    oDoRecetaCabecera.IdCuentaAtencion = lnIdCuentaAtencion
    oDoRecetaCabecera.IdEstado = sghRecetaEstados.sighRecetaRegistrada
    oDoRecetaCabecera.idServicioReceta = lnIdServicio
    oDoRecetaCabecera.IdUsuarioAuditoria = lnIdUsuario
    oDoRecetaCabecera.idMedicoReceta = lnIdMedicoReceta
    oDoRecetaDetalle.IdUsuarioAuditoria = oDoRecetaCabecera.IdUsuarioAuditoria
    'Rayos X
    If lnRecetaRayosX <> -100 Then
        If oRsRayosX.RecordCount > 0 Then
          
           oRsRayosX.MoveFirst
           Do While Not oRsRayosX.EOF
              If oRsRayosX.Fields!CODIGO1 = "       " Or IsNull(oRsRayosX.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Rayos X" & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsRayosX.MoveNext
           Loop
         End If
               
               
        If lnRecetaRayosX = 0 And oRsRayosX.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaRayosX
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Rx: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaRayosX = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaRayosX
            oDoRecetaCabecera.idReceta = lnRecetaRayosX
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Rx: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaRayosX
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Rx: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsRayosX.RecordCount > 0 Then
           Dim rayos As String
           oRsRayosX.MoveFirst
           Do While Not oRsRayosX.EOF
                           
              rayos = oRsRayosX.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsRayosX.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsRayosX.Fields!id
              oDoRecetaDetalle.Precio = oRsRayosX.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsRayosX.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsRayosX.Fields!cantidad * oRsRayosX.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0
              'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsRayosX.Fields!observaciones), "", oRsRayosX.Fields!observaciones)
         '               oDoRecetaDetalle.IdDiagnostico = oRsRayosX.Fields!Codigo1
'              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
               Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(rayos)
               oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
               If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Rx: " & oRecetaDetalle.MensajeError: GoTo ErrModif
               End If
               oRsRayosX.MoveNext
               
           Loop
        End If
    End If
    'Ecografia Obstetrica
    
    
    If lnRecetaEcografiaO <> -100 Then
        If oRsEcografiaO.RecordCount > 0 Then
           
           oRsEcografiaO.MoveFirst
           Do While Not oRsEcografiaO.EOF
              If oRsEcografiaO.Fields!CODIGO1 = "       " Or IsNull(oRsEcografiaO.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Ecograf�a Obst�trica " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsEcografiaO.MoveNext
           Loop
         End If
         
         
        If lnRecetaEcografiaO = 0 And oRsEcografiaO.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogObstetrica
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "E.O: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaEcografiaO = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogObstetrica
            oDoRecetaCabecera.idReceta = lnRecetaEcografiaO
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "E.O: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaEcografiaO
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Eo: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsEcografiaO.RecordCount > 0 Then
            Dim eco1 As String
           oRsEcografiaO.MoveFirst
           
           Do While Not oRsEcografiaO.EOF
             
              eco1 = oRsEcografiaO.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsEcografiaO.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsEcografiaO.Fields!id
              oDoRecetaDetalle.Precio = oRsEcografiaO.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsEcografiaO.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsEcografiaO.Fields!cantidad * oRsEcografiaO.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsEcografiaO.Fields!observaciones), "", oRsEcografiaO.Fields!observaciones)
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(eco1)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "E.O: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsEcografiaO.MoveNext
             
           Loop
        End If
    End If

    'Ecografia General
    If lnRecetaEcografiaG <> -100 Then
        If oRsEcografiaG.RecordCount > 0 Then
           
           oRsEcografiaG.MoveFirst
           Do While Not oRsEcografiaG.EOF
              If oRsEcografiaG.Fields!CODIGO1 = "       " Or IsNull(oRsEcografiaG.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Ecograf�a General " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
               oRsEcografiaG.MoveNext
           Loop
        End If
         
        If lnRecetaEcografiaG = 0 And oRsEcografiaG.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogGeneral
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Eg: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaEcografiaG = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogGeneral
            oDoRecetaCabecera.idReceta = lnRecetaEcografiaG
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Eg: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaEcografiaG
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Eg: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsEcografiaG.RecordCount > 0 Then
           Dim eco2 As String
           oRsEcografiaG.MoveFirst
          
           Do While Not oRsEcografiaG.EOF
              
              eco2 = oRsEcografiaG.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsEcografiaG.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsEcografiaG.Fields!id
              oDoRecetaDetalle.Precio = oRsEcografiaG.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsEcografiaG.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsEcografiaG.Fields!cantidad * oRsEcografiaG.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsEcografiaG.Fields!observaciones), "", oRsEcografiaG.Fields!observaciones)
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(eco2)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Eg: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsEcografiaG.MoveNext
              
           Loop
        End If
    End If
    'Tomografia
    If lnRecetaTomografia <> -100 Then
        If oRsTomografia.RecordCount > 0 Then
           
           oRsTomografia.MoveFirst
           Do While Not oRsTomografia.EOF
              If oRsTomografia.Fields!CODIGO1 = "       " Or IsNull(oRsTomografia.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Tomograf�a " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsTomografia.MoveNext
           Loop
        End If
        
        If lnRecetaTomografia = 0 And oRsTomografia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaTomografia
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "To: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaTomografia = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaTomografia
            oDoRecetaCabecera.idReceta = lnRecetaTomografia
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "To: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaTomografia
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "To: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsTomografia.RecordCount > 0 Then
           Dim Tomo As String
           oRsTomografia.MoveFirst
           Do While Not oRsTomografia.EOF
             
              Tomo = oRsTomografia.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsTomografia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsTomografia.Fields!id
              oDoRecetaDetalle.Precio = oRsTomografia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsTomografia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsTomografia.Fields!cantidad * oRsTomografia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsTomografia.Fields!observaciones), "", oRsTomografia.Fields!observaciones)
              
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(Tomo)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
    
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "To: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsTomografia.MoveNext
              
           Loop
        End If
    End If
    'Anatomia Patologica
    If lnRecetaAnatomiaP <> -100 Then
       If oRsAnatomia.RecordCount > 0 Then
           
           oRsAnatomia.MoveFirst
           Do While Not oRsAnatomia.EOF
              If oRsAnatomia.Fields!Codigo2 = "       " Or IsNull(oRsAnatomia.Fields!Codigo2) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Anatomia Patol�gica " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsAnatomia.MoveNext
           Loop
        End If
        If lnRecetaAnatomiaP = 0 And oRsAnatomia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaAnatomiaPatologica1
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Ap: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaAnatomiaP = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaAnatomiaPatologica1
            oDoRecetaCabecera.idReceta = lnRecetaAnatomiaP
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Ap: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaAnatomiaP
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Ap: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsAnatomia.RecordCount > 0 Then
            Dim ana As String
           oRsAnatomia.MoveFirst
           Do While Not oRsAnatomia.EOF
           
              ana = oRsAnatomia.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsAnatomia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsAnatomia.Fields!id
              oDoRecetaDetalle.Precio = oRsAnatomia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsAnatomia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsAnatomia.Fields!cantidad * oRsAnatomia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsAnatomia.Fields!observaciones), "", oRsAnatomia.Fields!observaciones)
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(ana)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Ap: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsAnatomia.MoveNext
            
           Loop
        End If
    End If
    'Patologia Clinica
    If lnRecetaPatologiaC <> -100 Then
        If oRsPatologia.RecordCount > 0 Then
           
           oRsPatologia.MoveFirst
           Do While Not oRsPatologia.EOF
              If oRsPatologia.Fields!Codigo2 = "       " Or IsNull(oRsPatologia.Fields!Codigo2) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Patolog�a Cl�nica" & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsPatologia.MoveNext
           Loop
        End If
        
        
        If lnRecetaPatologiaC = 0 And oRsPatologia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaPatologiaClinica
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Pc: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaPatologiaC = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaPatologiaClinica
            oDoRecetaCabecera.idReceta = lnRecetaPatologiaC
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Pc: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaPatologiaC
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Pc: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsPatologia.RecordCount > 0 Then
            Dim Pato As String
           oRsPatologia.MoveFirst
           Do While Not oRsPatologia.EOF
              Pato = oRsPatologia.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsPatologia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsPatologia.Fields!id
              oDoRecetaDetalle.Precio = oRsPatologia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsPatologia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsPatologia.Fields!cantidad * oRsPatologia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsPatologia.Fields!observaciones), "", oRsPatologia.Fields!observaciones)

              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(Pato)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico



              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Pc: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsPatologia.MoveNext
             
           Loop
        End If
    End If
    'Banco de Sangre
    If lnRecetaBancoS <> -100 Then
       If oRsBanco.RecordCount > 0 Then
           
           oRsBanco.MoveFirst
           Do While Not oRsBanco.EOF
              If oRsBanco.Fields!Codigo2 = "       " Or IsNull(oRsBanco.Fields!Codigo2) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Banco de Sangre " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
                oRsBanco.MoveNext
           Loop
        End If
        If lnRecetaBancoS = 0 And oRsBanco.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaBancoSangre1
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Bs: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaBancoS = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaBancoSangre1
            oDoRecetaCabecera.idReceta = lnRecetaBancoS
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Bs: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaBancoS
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Bs: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsBanco.RecordCount > 0 Then
           Dim banco As String
           oRsBanco.MoveFirst
           Do While Not oRsBanco.EOF
             
              banco = oRsBanco.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsBanco.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsBanco.Fields!id
              oDoRecetaDetalle.Precio = oRsBanco.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsBanco.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsBanco.Fields!cantidad * oRsBanco.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsBanco.Fields!observaciones), "", oRsBanco.Fields!observaciones)


              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(banco)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Bs: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsBanco.MoveNext
              
           Loop
        End If
    End If
    'Farmacia
    If lnRecetaFarmacia <> -100 Then
        'debb-24/06/2015
       If oRsFarmacia.RecordCount > 0 Then
           
           oRsFarmacia.MoveFirst
           Do While Not oRsFarmacia.EOF
              If oRsFarmacia.Fields!Codigo = "       " Or IsNull(oRsFarmacia.Fields!Codigo) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la receta m�dica" & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsFarmacia.MoveNext
           Loop
        End If
        
        If oRsFarmacia.RecordCount > 0 Then
            oRsFarmacia.MoveFirst
            oDoRecetaCabecera.FechaVigencia = oRsFarmacia!FechaVigencia
        End If
        '
        If lnRecetaFarmacia = 0 And oRsFarmacia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaFarmacia
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaFarmacia = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaFarmacia
            oDoRecetaCabecera.idReceta = lnRecetaFarmacia
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        ElseIf oRsFarmacia.RecordCount > 0 Then                                                'debb-24/06/2015
            oDoRecetaCabecera.idReceta = lnRecetaFarmacia
            If Not oRecetaCabecera.SeleccionarPorId(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            oRsFarmacia.MoveFirst
            oDoRecetaCabecera.FechaVigencia = oRsFarmacia!FechaVigencia
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaFarmacia
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Fa: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsFarmacia.RecordCount > 0 Then
            Dim oRsDetalleReceta As New Recordset
            
           oRsFarmacia.MoveFirst
           Do While Not oRsFarmacia.EOF
            
              Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(oRsFarmacia.Fields!Codigo)
              oDoRecetaDetalle.cantidadPedida = oRsFarmacia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsFarmacia.Fields!id
              oDoRecetaDetalle.Precio = oRsFarmacia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsFarmacia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsFarmacia.Fields!cantidad * oRsFarmacia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = oRsFarmacia.Fields!idDosisRecetada
              oDoRecetaDetalle.IdViaAdministracion = oRsFarmacia.Fields!IdViaAdministracion 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsFarmacia.Fields!observaciones), "", oRsFarmacia.Fields!observaciones)
              
              oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Fa: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsFarmacia.MoveNext
              
           Loop
        End If
    End If
    
      If Not oDatos.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "To: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
    '
    RecetaModificar2 = True
ErrModif:
'Resume
    If RecetaModificar2 = True Then
       oConexion.CommitTrans
    Else
'Resume
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oRecetaCabecera = Nothing
    Set oDoRecetaCabecera = Nothing
    Set oRecetaDetalle = Nothing
    Set oDoRecetaDetalle = Nothing
End Function


Function RecetaModificar(lnIdCuentaAtencion As Long, lnIdServicio As Long, lnIdUsuario As Long, _
                       ByRef lnRecetaRayosX As Long, ByRef lnRecetaEcografiaO As Long, ByRef lnRecetaEcografiaG As Long, _
                       ByRef lnRecetaTomografia As Long, ByRef lnRecetaAnatomiaP As Long, ByRef lnRecetaPatologiaC As Long, _
                       ByRef lnRecetaBancoS As Long, ByRef lnRecetaFarmacia As Long, _
                       oRsRayosX As Recordset, oRsEcografiaO As Recordset, oRsEcografiaG As Recordset, _
                       oRsTomografia As Recordset, oRsAnatomia As Recordset, oRsPatologia As Recordset, _
                       oRsBanco As Recordset, oRsFarmacia As Recordset, ldFechaReceta As Date, _
                       mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcObservacion As String, _
                       lnIdMedicoReceta As Long, lbModificaCabecera As Boolean) As Boolean
    On Error GoTo ErrModif
    Dim oConexion As New ADODB.Connection
    Dim oRecetaCabecera As New RecetaCabecera, oDoRecetaCabecera As New DoRecetaCabecera
    Dim oRecetaDetalle As New RecetaDetalle, oDoRecetaDetalle As New DoRecetaDetalle
    Dim oRsTemp1 As New Recordset
    Dim oDatos As New ASEspecialidades ' GR 22122017
    RecetaModificar = False
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    
    oConexion.BeginTrans
    '
    Set oRecetaCabecera.Conexion = oConexion
    Set oRecetaDetalle.Conexion = oConexion
    '
    ms_MensajeError = IIf(lnRecetaRayosX > 0, "Rx: " + Trim(Str(lnRecetaRayosX)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaEcografiaO > 0, "Eco.Obs: " + Trim(Str(lnRecetaEcografiaO)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaEcografiaG > 0, "Eco.Gen: " + Trim(Str(lnRecetaEcografiaG)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaTomografia > 0, "Tomog: " + Trim(Str(lnRecetaTomografia)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaAnatomiaP > 0, "Ana.Pat: " + Trim(Str(lnRecetaAnatomiaP)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaPatologiaC > 0, "Pat.Cli: " + Trim(Str(lnRecetaPatologiaC)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaBancoS > 0, "Bco.San: " + Trim(Str(lnRecetaBancoS)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaFarmacia > 0, "Farm: " + Trim(Str(lnRecetaFarmacia)), "")
    Call mo_ReglasSeguridad.AuditoriaAgregarV(lnIdUsuario, "M", lnIdCuentaAtencion, "RecetaCabecera", oConexion, _
        mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, "(" + ms_MensajeError + ") " + lcObservacion)
    ms_MensajeError = ""
    
    'Datos comunes para todos
    oDoRecetaCabecera.FechaReceta = ldFechaReceta
    oDoRecetaCabecera.IdCuentaAtencion = lnIdCuentaAtencion
    oDoRecetaCabecera.IdEstado = sghRecetaEstados.sighRecetaRegistrada
    oDoRecetaCabecera.idServicioReceta = lnIdServicio
    oDoRecetaCabecera.IdUsuarioAuditoria = lnIdUsuario
    oDoRecetaCabecera.idMedicoReceta = lnIdMedicoReceta
    oDoRecetaDetalle.IdUsuarioAuditoria = oDoRecetaCabecera.IdUsuarioAuditoria
    'Rayos X
    If lnRecetaRayosX <> -100 Then
        If oRsRayosX.RecordCount > 0 Then
          
           oRsRayosX.MoveFirst
           Do While Not oRsRayosX.EOF
              If oRsRayosX.Fields!CODIGO1 = "       " Or IsNull(oRsRayosX.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Rayos X" & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsRayosX.MoveNext
           Loop
         End If
               
               
        If lnRecetaRayosX = 0 And oRsRayosX.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaRayosX
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Rx: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaRayosX = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaRayosX
            oDoRecetaCabecera.idReceta = lnRecetaRayosX
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Rx: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaRayosX
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Rx: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsRayosX.RecordCount > 0 Then
           Dim rayos As String
           oRsRayosX.MoveFirst
           Do While Not oRsRayosX.EOF
                           
              rayos = oRsRayosX.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsRayosX.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsRayosX.Fields!id
              oDoRecetaDetalle.Precio = oRsRayosX.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsRayosX.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsRayosX.Fields!cantidad * oRsRayosX.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0
              'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsRayosX.Fields!observaciones), "", oRsRayosX.Fields!observaciones)
         '               oDoRecetaDetalle.IdDiagnostico = oRsRayosX.Fields!Codigo1
'              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
               Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(rayos)
               oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
               If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Rx: " & oRecetaDetalle.MensajeError: GoTo ErrModif
               End If
               oRsRayosX.MoveNext
               
           Loop
        End If
    End If
    'Ecografia Obstetrica
    
    
    If lnRecetaEcografiaO <> -100 Then
        If oRsEcografiaO.RecordCount > 0 Then
           
           oRsEcografiaO.MoveFirst
           Do While Not oRsEcografiaO.EOF
              If oRsEcografiaO.Fields!CODIGO1 = "       " Or IsNull(oRsEcografiaO.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Ecograf�a Obst�trica " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsEcografiaO.MoveNext
           Loop
         End If
         
         
        If lnRecetaEcografiaO = 0 And oRsEcografiaO.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogObstetrica
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "E.O: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaEcografiaO = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogObstetrica
            oDoRecetaCabecera.idReceta = lnRecetaEcografiaO
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "E.O: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaEcografiaO
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Eo: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsEcografiaO.RecordCount > 0 Then
            Dim eco1 As String
           oRsEcografiaO.MoveFirst
           
           Do While Not oRsEcografiaO.EOF
             
              eco1 = oRsEcografiaO.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsEcografiaO.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsEcografiaO.Fields!id
              oDoRecetaDetalle.Precio = oRsEcografiaO.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsEcografiaO.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsEcografiaO.Fields!cantidad * oRsEcografiaO.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsEcografiaO.Fields!observaciones), "", oRsEcografiaO.Fields!observaciones)
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(eco1)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "E.O: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsEcografiaO.MoveNext
             
           Loop
        End If
    End If

    'Ecografia General
    If lnRecetaEcografiaG <> -100 Then
        If oRsEcografiaG.RecordCount > 0 Then
           
           oRsEcografiaG.MoveFirst
           Do While Not oRsEcografiaG.EOF
              If oRsEcografiaG.Fields!CODIGO1 = "       " Or IsNull(oRsEcografiaG.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Ecograf�a General " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
               oRsEcografiaG.MoveNext
           Loop
        End If
         
        If lnRecetaEcografiaG = 0 And oRsEcografiaG.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogGeneral
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Eg: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaEcografiaG = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaEcogGeneral
            oDoRecetaCabecera.idReceta = lnRecetaEcografiaG
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Eg: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaEcografiaG
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Eg: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsEcografiaG.RecordCount > 0 Then
           Dim eco2 As String
           oRsEcografiaG.MoveFirst
          
           Do While Not oRsEcografiaG.EOF
              
              eco2 = oRsEcografiaG.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsEcografiaG.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsEcografiaG.Fields!id
              oDoRecetaDetalle.Precio = oRsEcografiaG.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsEcografiaG.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsEcografiaG.Fields!cantidad * oRsEcografiaG.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsEcografiaG.Fields!observaciones), "", oRsEcografiaG.Fields!observaciones)
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(eco2)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Eg: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsEcografiaG.MoveNext
              
           Loop
        End If
    End If
    'Tomografia
    If lnRecetaTomografia <> -100 Then
        If oRsTomografia.RecordCount > 0 Then
           
           oRsTomografia.MoveFirst
           Do While Not oRsTomografia.EOF
              If oRsTomografia.Fields!CODIGO1 = "       " Or IsNull(oRsTomografia.Fields!CODIGO1) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Tomograf�a " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsTomografia.MoveNext
           Loop
        End If
        
        If lnRecetaTomografia = 0 And oRsTomografia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaTomografia
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "To: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaTomografia = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaTomografia
            oDoRecetaCabecera.idReceta = lnRecetaTomografia
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "To: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaTomografia
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "To: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsTomografia.RecordCount > 0 Then
           Dim Tomo As String
           oRsTomografia.MoveFirst
           Do While Not oRsTomografia.EOF
             
              Tomo = oRsTomografia.Fields!CODIGO1
              oDoRecetaDetalle.cantidadPedida = oRsTomografia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsTomografia.Fields!id
              oDoRecetaDetalle.Precio = oRsTomografia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsTomografia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsTomografia.Fields!cantidad * oRsTomografia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsTomografia.Fields!observaciones), "", oRsTomografia.Fields!observaciones)
              
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(Tomo)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
    
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "To: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsTomografia.MoveNext
              
           Loop
        End If
    End If
    'Anatomia Patologica
    If lnRecetaAnatomiaP <> -100 Then
       If oRsAnatomia.RecordCount > 0 Then
           
           oRsAnatomia.MoveFirst
           Do While Not oRsAnatomia.EOF
              If oRsAnatomia.Fields!Codigo2 = "       " Or IsNull(oRsAnatomia.Fields!Codigo2) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Anatomia Patol�gica " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsAnatomia.MoveNext
           Loop
        End If
        If lnRecetaAnatomiaP = 0 And oRsAnatomia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaAnatomiaPatologica1
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Ap: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaAnatomiaP = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaAnatomiaPatologica1
            oDoRecetaCabecera.idReceta = lnRecetaAnatomiaP
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Ap: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaAnatomiaP
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Ap: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsAnatomia.RecordCount > 0 Then
            Dim ana As String
           oRsAnatomia.MoveFirst
           Do While Not oRsAnatomia.EOF
           
              ana = oRsAnatomia.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsAnatomia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsAnatomia.Fields!id
              oDoRecetaDetalle.Precio = oRsAnatomia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsAnatomia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsAnatomia.Fields!cantidad * oRsAnatomia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsAnatomia.Fields!observaciones), "", oRsAnatomia.Fields!observaciones)
              
              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(ana)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Ap: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsAnatomia.MoveNext
            
           Loop
        End If
    End If
    'Patologia Clinica
    If lnRecetaPatologiaC <> -100 Then
        If oRsPatologia.RecordCount > 0 Then
           
           oRsPatologia.MoveFirst
           Do While Not oRsPatologia.EOF
              If oRsPatologia.Fields!Codigo2 = "       " Or IsNull(oRsPatologia.Fields!Codigo2) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Patolog�a Cl�nica" & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsPatologia.MoveNext
           Loop
        End If
        
        
        If lnRecetaPatologiaC = 0 And oRsPatologia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaPatologiaClinica
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Pc: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaPatologiaC = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaPatologiaClinica
            oDoRecetaCabecera.idReceta = lnRecetaPatologiaC
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Pc: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaPatologiaC
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Pc: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsPatologia.RecordCount > 0 Then
            Dim Pato As String
           oRsPatologia.MoveFirst
           Do While Not oRsPatologia.EOF
              Pato = oRsPatologia.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsPatologia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsPatologia.Fields!id
              oDoRecetaDetalle.Precio = oRsPatologia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsPatologia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsPatologia.Fields!cantidad * oRsPatologia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsPatologia.Fields!observaciones), "", oRsPatologia.Fields!observaciones)

              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(Pato)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico



              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Pc: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsPatologia.MoveNext
             
           Loop
        End If
    End If
    'Banco de Sangre
    If lnRecetaBancoS <> -100 Then
       If oRsBanco.RecordCount > 0 Then
           
           oRsBanco.MoveFirst
           Do While Not oRsBanco.EOF
              If oRsBanco.Fields!Codigo2 = "       " Or IsNull(oRsBanco.Fields!Codigo2) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la orden m�dica de Banco de Sangre " & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
                oRsBanco.MoveNext
           Loop
        End If
        If lnRecetaBancoS = 0 And oRsBanco.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaBancoSangre1
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Bs: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaBancoS = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaBancoSangre1
            oDoRecetaCabecera.idReceta = lnRecetaBancoS
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Bs: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaBancoS
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Bs: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsBanco.RecordCount > 0 Then
           Dim banco As String
           oRsBanco.MoveFirst
           Do While Not oRsBanco.EOF
             
              banco = oRsBanco.Fields!Codigo2
              oDoRecetaDetalle.cantidadPedida = oRsBanco.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsBanco.Fields!id
              oDoRecetaDetalle.Precio = oRsBanco.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsBanco.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsBanco.Fields!cantidad * oRsBanco.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = 0
              oDoRecetaDetalle.IdViaAdministracion = 0 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsBanco.Fields!observaciones), "", oRsBanco.Fields!observaciones)


              Set oRsTemp1 = mo_ReglasComunes.ObtenerIdDiagnostico(banco)
              oDoRecetaDetalle.IdDiagnostico = oRsTemp1.Fields!IdDiagnostico
              
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Bs: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsBanco.MoveNext
              
           Loop
        End If
    End If
    'Farmacia
    If lnRecetaFarmacia <> -100 Then
        'debb-24/06/2015
       If oRsFarmacia.RecordCount > 0 Then
           
           oRsFarmacia.MoveFirst
           Do While Not oRsFarmacia.EOF
              If oRsFarmacia.Fields!Codigo = "       " Or IsNull(oRsFarmacia.Fields!Codigo) Then
                ms_MensajeError = "Debe seleccionar un diagn�stico en la receta m�dica" & oRecetaCabecera.MensajeError: GoTo ErrModif
                Exit Function
              End If
              oRsFarmacia.MoveNext
           Loop
        End If
        
        If oRsFarmacia.RecordCount > 0 Then
            oRsFarmacia.MoveFirst
            oDoRecetaCabecera.FechaVigencia = oRsFarmacia!FechaVigencia
        End If
        '
        If lnRecetaFarmacia = 0 And oRsFarmacia.RecordCount > 0 Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaFarmacia
            If Not oRecetaCabecera.Insertar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            lnRecetaFarmacia = oDoRecetaCabecera.idReceta
        ElseIf lbModificaCabecera = True Then
            oDoRecetaCabecera.IdPuntoCarga = sghPtoCargaFarmacia
            oDoRecetaCabecera.idReceta = lnRecetaFarmacia
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        ElseIf oRsFarmacia.RecordCount > 0 Then                                                'debb-24/06/2015
            oDoRecetaCabecera.idReceta = lnRecetaFarmacia
            If Not oRecetaCabecera.SeleccionarPorId(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
            oRsFarmacia.MoveFirst
            oDoRecetaCabecera.FechaVigencia = oRsFarmacia!FechaVigencia
            If Not oRecetaCabecera.Modificar(oDoRecetaCabecera) Then
                 ms_MensajeError = "Fa: " & oRecetaCabecera.MensajeError: GoTo ErrModif
            End If
        End If
        oDoRecetaDetalle.idReceta = lnRecetaFarmacia
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Fa: " & oRecetaDetalle.MensajeError: GoTo ErrModif
        End If
        If oRsFarmacia.RecordCount > 0 Then
            Dim oRsDetalleReceta As New Recordset
            
           oRsFarmacia.MoveFirst
           Do While Not oRsFarmacia.EOF
            
              Set oRsDetalleReceta = mo_ReglasComunes.ObtenerIdDiagnostico(oRsFarmacia.Fields!Codigo)
              oDoRecetaDetalle.cantidadPedida = oRsFarmacia.Fields!cantidad
              oDoRecetaDetalle.idItem = oRsFarmacia.Fields!id
              oDoRecetaDetalle.Precio = oRsFarmacia.Fields!Precio
              oDoRecetaDetalle.SaldoEnRegistroReceta = oRsFarmacia.Fields!saldoActual
              oDoRecetaDetalle.total = Round(oRsFarmacia.Fields!cantidad * oRsFarmacia.Fields!Precio, 2)
              oDoRecetaDetalle.idEstadoDetalle = sghRecetasEstadosDetalle.sghRecetado
              oDoRecetaDetalle.idDosisRecetada = oRsFarmacia.Fields!idDosisRecetada
              oDoRecetaDetalle.IdViaAdministracion = oRsFarmacia.Fields!IdViaAdministracion 'Actualizado 2609
              oDoRecetaDetalle.observaciones = IIf(IsNull(oRsFarmacia.Fields!observaciones), "", oRsFarmacia.Fields!observaciones)
              
              oDoRecetaDetalle.IdDiagnostico = oRsDetalleReceta.Fields!IdDiagnostico
              If Not oRecetaDetalle.Insertar(oDoRecetaDetalle) Then
                     ms_MensajeError = "Fa: " & oRecetaDetalle.MensajeError: GoTo ErrModif
              End If
              oRsFarmacia.MoveNext
              
           Loop
        End If
    End If
    
     
    '
    RecetaModificar = True
ErrModif:
'Resume
    If RecetaModificar = True Then
       oConexion.CommitTrans
    Else
'Resume
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oRecetaCabecera = Nothing
    Set oDoRecetaCabecera = Nothing
    Set oRecetaDetalle = Nothing
    Set oDoRecetaDetalle = Nothing
End Function

Function RecetaEliminar(lnIdCuentaAtencion As Long, lnIdServicio As Long, lnIdUsuario As Long, _
                       lnRecetaRayosX As Long, lnRecetaEcografiaO As Long, lnRecetaEcografiaG As Long, _
                       lnRecetaTomografia As Long, lnRecetaAnatomiaP As Long, lnRecetaPatologiaC As Long, _
                       lnRecetaBancoS As Long, lnRecetaFarmacia As Long, _
                       oRsRayosX As Recordset, oRsEcografiaO As Recordset, oRsEcografiaG As Recordset, _
                       oRsTomografia As Recordset, oRsAnatomia As Recordset, oRsPatologia As Recordset, _
                       oRsBanco As Recordset, oRsFarmacia As Recordset, _
                       mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, lcObservacion As String) As Boolean
                       
    On Error GoTo ErrEliminar
    Dim oConexion As New ADODB.Connection
    Dim oRecetaCabecera As New RecetaCabecera, oDoRecetaCabecera As New DoRecetaCabecera
    Dim oRecetaDetalle As New RecetaDetalle, oDoRecetaDetalle As New DoRecetaDetalle
    RecetaEliminar = False
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    oConexion.BeginTrans
    '
    Set oRecetaCabecera.Conexion = oConexion
    Set oRecetaDetalle.Conexion = oConexion
    '
    ms_MensajeError = IIf(lnRecetaRayosX > 0, "Rx: " + Trim(Str(lnRecetaRayosX)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaEcografiaO > 0, "Eco.Obs: " + Trim(Str(lnRecetaEcografiaO)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaEcografiaG > 0, "Eco.Gen: " + Trim(Str(lnRecetaEcografiaG)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaTomografia > 0, "Tomog: " + Trim(Str(lnRecetaTomografia)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaAnatomiaP > 0, "Ana.Pat: " + Trim(Str(lnRecetaAnatomiaP)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaPatologiaC > 0, "Pat.Cli: " + Trim(Str(lnRecetaPatologiaC)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaBancoS > 0, "Bco.San: " + Trim(Str(lnRecetaBancoS)), "")
    ms_MensajeError = ms_MensajeError + IIf(lnRecetaFarmacia > 0, "Farm: " + Trim(Str(lnRecetaFarmacia)), "")
    Call mo_ReglasSeguridad.AuditoriaAgregarV(lnIdUsuario, "E", lnIdCuentaAtencion, "RecetaCabecera", oConexion, _
                                               mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, "(" + ms_MensajeError + ") " + lcObservacion)
    ms_MensajeError = ""
    'Datos comunes para todos
    oDoRecetaDetalle.IdUsuarioAuditoria = lnIdUsuario
    'Rayos X
    If lnRecetaRayosX <> -100 Then
        oDoRecetaDetalle.idReceta = lnRecetaRayosX
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Rx: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
        oDoRecetaCabecera.idReceta = lnRecetaRayosX
        If Not oRecetaCabecera.Eliminar(oDoRecetaCabecera) Then
               ms_MensajeError = "Rx: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
    End If
    'Ecografia Obstetrica
    If lnRecetaEcografiaO <> -100 Then
        oDoRecetaDetalle.idReceta = lnRecetaEcografiaO
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Eo: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
        oDoRecetaCabecera.idReceta = lnRecetaEcografiaO
        If Not oRecetaCabecera.Eliminar(oDoRecetaCabecera) Then
               ms_MensajeError = "Eo: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
    End If
    'Ecografia General
    If lnRecetaEcografiaG <> -100 Then
        oDoRecetaDetalle.idReceta = lnRecetaEcografiaG
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Eg: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
        oDoRecetaCabecera.idReceta = lnRecetaEcografiaG
        If Not oRecetaCabecera.Eliminar(oDoRecetaCabecera) Then
               ms_MensajeError = "Eg: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
    End If
    'Tomografia
    If lnRecetaTomografia <> -100 Then
        oDoRecetaDetalle.idReceta = lnRecetaTomografia
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "To: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
        oDoRecetaCabecera.idReceta = lnRecetaTomografia
        If Not oRecetaCabecera.Eliminar(oDoRecetaCabecera) Then
               ms_MensajeError = "To: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
    End If
    'Anatomia Patologica
    If lnRecetaAnatomiaP <> -100 Then
        oDoRecetaDetalle.idReceta = lnRecetaAnatomiaP
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Ap: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
        oDoRecetaCabecera.idReceta = lnRecetaAnatomiaP
        If Not oRecetaCabecera.Eliminar(oDoRecetaCabecera) Then
               ms_MensajeError = "Ap: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
    End If
    'Patologia Clinica
    If lnRecetaPatologiaC <> -100 Then
        oDoRecetaDetalle.idReceta = lnRecetaPatologiaC
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Pc: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
        oDoRecetaCabecera.idReceta = lnRecetaPatologiaC
        If Not oRecetaCabecera.Eliminar(oDoRecetaCabecera) Then
               ms_MensajeError = "Pc: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
    End If
    'Banco de Sangre
    If lnRecetaBancoS <> -100 Then
        oDoRecetaDetalle.idReceta = lnRecetaBancoS
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Bs: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
        oDoRecetaCabecera.idReceta = lnRecetaBancoS
        If Not oRecetaCabecera.Eliminar(oDoRecetaCabecera) Then
               ms_MensajeError = "Bs: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
    End If
    'Farmacia
    If lnRecetaFarmacia <> -100 Then
        oDoRecetaDetalle.idReceta = lnRecetaFarmacia
        If Not oRecetaDetalle.Eliminar(oDoRecetaDetalle) Then
               ms_MensajeError = "Fa: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
        oDoRecetaCabecera.idReceta = lnRecetaFarmacia
        If Not oRecetaCabecera.Eliminar(oDoRecetaCabecera) Then
               ms_MensajeError = "Fa: " & oRecetaDetalle.MensajeError: GoTo ErrEliminar
        End If
    End If
    '
    RecetaEliminar = True
ErrEliminar:
'Resume
    If RecetaEliminar = True Then
       oConexion.CommitTrans
    Else
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oRecetaCabecera = Nothing
    Set oDoRecetaCabecera = Nothing
    Set oRecetaDetalle = Nothing
    Set oDoRecetaDetalle = Nothing
End Function

Function RecetaFiltrar(oPaciente As doPaciente, lnNreceta As Long, lnIdCuenta As Long, _
                       lnIdTipoServicio As Long, lcSinApellido As String) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim lcSql As String
    lcSql = ""
    If lnIdTipoServicio = 3 Then
       lcSql = lcSql & " dbo.Atenciones.idTipoServicio=3 and"
    ElseIf lnIdTipoServicio = 1 Then
       lcSql = lcSql & " dbo.Atenciones.idTipoServicio=1 and"
    Else
       lcSql = lcSql & " (dbo.Atenciones.idTipoServicio=2 or dbo.Atenciones.idTipoServicio=4) and"
    End If
    If oPaciente.ApellidoPaterno <> "" Then
       If lcSinApellido = oPaciente.ApellidoPaterno Then
          lcSql = lcSql & "  dbo.Pacientes.ApellidoPaterno='" & oPaciente.ApellidoPaterno & "' and"
       Else
          lcSql = lcSql & "  dbo.Pacientes.ApellidoPaterno like '%" & oPaciente.ApellidoPaterno & "%' and"
       End If
    End If
    If oPaciente.ApellidoMaterno <> "" Then
       If lcSinApellido = oPaciente.ApellidoPaterno Then
          lcSql = lcSql & "  dbo.Pacientes.ApellidoMaterno='" & oPaciente.ApellidoMaterno & "' and"
       Else
          lcSql = lcSql & "  dbo.Pacientes.ApellidoMaterno like '%" & oPaciente.ApellidoMaterno & "%' and"
       End If
    End If
    If oPaciente.NroHistoriaClinica <> 0 Then
       lcSql = lcSql & "  dbo.Pacientes.NroHistoriaClinica= " & oPaciente.NroHistoriaClinica & " and"
    End If
    If oPaciente.NroDocumento <> "" Then
       lcSql = lcSql & "  dbo.Pacientes.NroDocumento= '" & oPaciente.NroDocumento & "' and"
    End If
    If lnNreceta > 0 Then
       lcSql = lcSql & "  dbo.RecetaCabecera.idReceta= " & lnNreceta & " and"
    End If
    If lnIdCuenta > 0 Then
       lcSql = lcSql & "  dbo.RecetaCabecera.idCuentaAtencion= " & lnIdCuenta & " and"
    End If
    lcSql = Left(lcSql, Len(lcSql) - 4)
    lcSql = lcSql & " Order by dbo.RecetaCabecera.FechaReceta desc,dbo.Pacientes.ApellidoPaterno,dbo.Pacientes.ApellidoMaterno,dbo.Pacientes.PrimerNombre"
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "RecetaFiltrar"
        Set oParameter = .CreateParameter("@filtro", adVarChar, adParamInput, 1000, lcSql): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set RecetaFiltrar = oRecordset
   oConexion.Close
   'Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
   MsgBox Err.Description
End Function



Function TiposDestinoAtencionDevuelveIdSis(lnIdDestinoAtencionGalenHos As Long) As String
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "TiposDestinoAtencionDevuelveIdSis"
        Set oParameter = .CreateParameter("@lnIdDestinoAtencionGalenHos", adInteger, adParamInput, 0, lnIdDestinoAtencionGalenHos): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   TiposDestinoAtencionDevuelveIdSis = "0"
    If oRecordset.RecordCount > 0 Then
           TiposDestinoAtencionDevuelveIdSis = oRecordset.Fields!id_DestinoAseguradoSIS
   End If
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function TiposDocIdentidadDevuelveIdSis(lnIdTipoDocumentoGalenHos As Long) As String
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "TiposDocIdentidadDevuelveIdSis"
        Set oParameter = .CreateParameter("@lnIdTipoDocumentoGalenHos", adInteger, adParamInput, 0, lnIdTipoDocumentoGalenHos): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   TiposDocIdentidadDevuelveIdSis = "2"
    If oRecordset.RecordCount > 0 Then
           TiposDocIdentidadDevuelveIdSis = oRecordset.Fields!codigoSIS
   End If
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function BuscaAtencionesCptCEparaFormatoHIS(lnIdCuentaAtencion As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "BuscaAtencionesCptCEparaFormatoHIS"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set BuscaAtencionesCptCEparaFormatoHIS = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
'PJLLE 22022017
Function ValidarRegistroAtencion(lnIdCuentaAtencion As Long) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
ValidarRegistroAtencion = False
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
     oConexion.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
    'oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ValidadRegistroCE"
        Set oParameter = .CreateParameter("@idatencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   'Set ValidarRegistroAtencion = oRecordset
   
   If oRecordset.RecordCount > 0 Then
           ValidarRegistroAtencion = True
   End If
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function RetornaIdClasificacion(lnIdCuentaAtencion As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "RetornaIdTipoServicio"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set RetornaIdClasificacion = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function



Function ExisteFichaFamiliar(lcFichaFamiliar As String, lnIdPaciente As Long) As String
  Dim oRecordset As New ADODB.Recordset
  On Error GoTo ManejadorDeError
  Set oRecordset = PacientesSeleccionarPorFichaFamiliar(lcFichaFamiliar)
  ExisteFichaFamiliar = ""
  If oRecordset.RecordCount > 0 Then
     oRecordset.MoveFirst
     Do While Not oRecordset.EOF
        If oRecordset!idPaciente <> lnIdPaciente Then
           ExisteFichaFamiliar = Trim(oRecordset!ApellidoPaterno) + " " + Trim(oRecordset!ApellidoMaterno) + ", " + oRecordset!PrimerNombre
           Exit Do
        End If
        oRecordset.MoveNext
     Loop
  End If
  oRecordset.Close
  Set oRecordset = Nothing
  Exit Function
ManejadorDeError:
  ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
  Exit Function
End Function


Function AtencionesSeleccionarPorIdFuenteFinanciamiento(lnIdFuenteFinanciamiento As Long) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarPorIdFuenteFinanciamiento"
        Set oParameter = .CreateParameter("@lnIdFuenteFinanciamiento", adInteger, adParamInput, 0, lnIdFuenteFinanciamiento): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarPorIdFuenteFinanciamiento = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesSeleccionarPorFichaFamiliar(lcFichaFamiliar As String) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarPorFichaFamiliar"
        Set oParameter = .CreateParameter("@lcFichaFamiliar", adVarChar, adParamInput, 30, lcFichaFamiliar): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PacientesSeleccionarPorFichaFamiliar = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesNacimientosSeleccionarPorFiltro(lcFiltro As String, Optional oConexion1 As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    ms_MensajeError = ""
    If oConexion1 Is Nothing Then
        oConexion.CursorLocation = adUseClient
        oConexion.Open sighEntidades.CadenaConexion
    End If
    With oCommand
        .CommandType = adCmdStoredProc
        If oConexion1 Is Nothing Then
           Set .ActiveConnection = oConexion
        Else
           Set .ActiveConnection = oConexion1
        End If
        .CommandTimeout = 150
        .CommandText = "AtencionesNacimientosSeleccionarPorFiltro"
        Set oParameter = .CreateParameter("@filtro", adVarChar, adParamInput, 500, lcFiltro): .Parameters.Append oParameter
        Set oRecordset = .Execute
        If oConexion1 Is Nothing Then
           Set oRecordset.ActiveConnection = Nothing
        End If
   End With
   Set AtencionesNacimientosSeleccionarPorFiltro = oRecordset


      Set oConexion = Nothing

   Set oCommand = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
End Function

Function AtencionesCEseleccionarPorFechaServicioMedico(lcFechaIngreso As String, lnIdServicioIngreso As Long, lnIdMedicoIngreso As Long, lIdProgramacion As Long) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = " AtencionesCEseleccionarPorFechaServicioMedico"
        Set oParameter = .CreateParameter("@lnIdMedicoIngreso", adInteger, adParamInput, 0, lnIdMedicoIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lnIdServicioIngreso", adInteger, adParamInput, 0, lnIdServicioIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFechaIngreso", adDBTimeStamp, adParamInput, 0, lcFechaIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdProgramacion", adInteger, adParamInput, 0, lIdProgramacion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesCEseleccionarPorFechaServicioMedico = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesCEseleccionarPorFechaServicioMedicoCuenta(lcFechaIngreso As String, lnIdServicioIngreso As Long, lnIdMedicoIngreso As Long, lnIdCuentaAtencion As Long) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesCEseleccionarPorFechaServicioMedicoCuenta"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lnIdMedicoIngreso", adInteger, adParamInput, 0, lnIdMedicoIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lnIdServicioIngreso", adInteger, adParamInput, 0, lnIdServicioIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFechaIngreso", adDBTimeStamp, adParamInput, 0, lcFechaIngreso): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesCEseleccionarPorFechaServicioMedicoCuenta = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesSeleccionarPorNroHistoria(lnNroHistoriaClinica As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarPorNroHistoria"
        Set oParameter = .CreateParameter("@lnNroHistoriaClinica", adInteger, adParamInput, 0, lnNroHistoriaClinica): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PacientesSeleccionarPorNroHistoria = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesDiagnosticosSeleccionarXidAtencion(ml_idAtencion As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDiagnosticosSeleccionarXidAtencion"
        Set oParameter = .CreateParameter("@ml_idAtencion", adInteger, adParamInput, 0, ml_idAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesDiagnosticosSeleccionarXidAtencion = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description

End Function

Function AtencionesDiagnosticosSeleccionarXidAtencionFUA(ml_idAtencion As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDiagnosticosSeleccionarXidAtencionFUA"
        Set oParameter = .CreateParameter("@ml_idAtencion", adInteger, adParamInput, 0, ml_idAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesDiagnosticosSeleccionarXidAtencionFUA = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description

End Function


Function AtencionesSeleccionarPorIdTipoFinanciamiento(lnIdtipoFinanciamiento As Long) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "atencionesSeleccionarXtipoFinanciamiento"
        Set oParameter = .CreateParameter("@lnIdtipoFinanciamiento", adInteger, adParamInput, 0, lnIdtipoFinanciamiento): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarPorIdTipoFinanciamiento = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function PacientesSeleccionarTodos() As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarTodos"
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PacientesSeleccionarTodos = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionCESeleccionarPorIdAtencion(lnIdAtencion As Long, Optional oConexion1 As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    If oConexion1 Is Nothing Then
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 300
        oConexion.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
    End If
    With oCommand
        .CommandType = adCmdStoredProc
        If oConexion1 Is Nothing Then
           Set .ActiveConnection = oConexion
        Else
           Set .ActiveConnection = oConexion1
        End If
        .CommandTimeout = 150
        .CommandText = "atencionesCESeleccionarPorId"
        Set oParameter = .CreateParameter("@idAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        If oConexion1 Is Nothing Then
           Set oRecordset.ActiveConnection = Nothing
        End If
   End With
   Set AtencionCESeleccionarPorIdAtencion = oRecordset

        Set oConexion = Nothing

   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function PacientesSeleccionarPorDNI(lcDni As String) As doPaciente
    Dim oPaciente As New Pacientes, oDOPaciente As New doPaciente
    Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    Set PacientesSeleccionarPorDNI = Nothing
    Set oPaciente.Conexion = oConexion
    If oPaciente.PacientesSeleccionarPorDNI(lcDni, oDOPaciente) Then
        Set PacientesSeleccionarPorDNI = oDOPaciente
    End If
    ms_MensajeError = oPaciente.MensajeError
    Set oPaciente = Nothing
    Set oDOPaciente = Nothing
End Function


Function PacientesDatosAdicionalesSeleccionarPorId(idPaciente As Long, oConexion As Connection) As DoPacienteDatosAdd
    Dim oPacientesDatosAdd As New PacientesDatosAdd
    Dim oDOPacienteDatosAdd As New DoPacienteDatosAdd
    Set PacientesDatosAdicionalesSeleccionarPorId = Nothing
    Set oPacientesDatosAdd.Conexion = oConexion
    oDOPacienteDatosAdd.idPaciente = idPaciente
    If oPacientesDatosAdd.SeleccionarPorId(oDOPacienteDatosAdd) Then
        Set PacientesDatosAdicionalesSeleccionarPorId = oDOPacienteDatosAdd
    End If
    ms_MensajeError = oPacientesDatosAdd.MensajeError
    Set oPacientesDatosAdd = Nothing
End Function

Function AtencionesDatosAdicionalesSeleccionarPorIdCuenta(lnIdCuentaAtencion As Long) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDatosAdicionalesSeleccionarPorIdCuenta"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesDatosAdicionalesSeleccionarPorIdCuenta = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function



Function TiposOrigenAtencionDevuelveIdSis(lnIdOrigenAtencionGalenHos As Long) As String
    TiposOrigenAtencionDevuelveIdSis = "0"
    If lnIdOrigenAtencionGalenHos > 0 Then
         Dim oRsTmp As New Recordset
         Dim oCommand As New ADODB.Command
         Dim oParameter As ADODB.Parameter
         Dim oConexion As New ADODB.Connection
         oConexion.CursorLocation = adUseClient
         oConexion.CommandTimeout = 300
         oConexion.Open sighEntidades.CadenaConexion
         With oCommand
             .CommandType = adCmdStoredProc
             Set .ActiveConnection = oConexion
             .CommandTimeout = 150
             .CommandText = "TiposOrigenAtencionXorigenAtencion"
             Set oParameter = .CreateParameter("@lnIdOrigenAtencionGalenHos", adInteger, adParamInput, 0, lnIdOrigenAtencionGalenHos): .Parameters.Append oParameter
             Set oRsTmp = .Execute
             Set oRsTmp.ActiveConnection = Nothing
        End With
        oConexion.Close
        Set oConexion = Nothing
        Set oCommand = Nothing
        '
        If oRsTmp.RecordCount > 0 Then
           If Not IsNull(oRsTmp.Fields!id_origenAseguradoSIS) Then
              TiposOrigenAtencionDevuelveIdSis = oRsTmp.Fields!id_origenAseguradoSIS
           End If
        End If
        oRsTmp.Close
        Set oRsTmp = Nothing
    End If
End Function

'debb-12/08/2015
Function AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS(lnIdCuentaAtencion As Long, wxParametro302 As String, _
                                                              lnIdFuenteFinanciamiento As Long) As Boolean
    If lnIdCuentaAtencion > 0 And wxParametro302 = "S" And lnIdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS Then
        Dim lcSql As String, oRsTmp1 As New Recordset
        Dim lcMensaje As String
        Dim oCommand As New ADODB.Command
        Dim oParameter As ADODB.Parameter
        Dim oConexion As New ADODB.Connection
        AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS = False
         oConexion.CursorLocation = adUseClient
         oConexion.CommandTimeout = 300
         oConexion.Open sighEntidades.CadenaConexion
         ms_MensajeError = ""
         With oCommand
            .CommandType = adCmdStoredProc
            Set .ActiveConnection = oConexion
            .CommandTimeout = 150
            .CommandText = "AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS"
            Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
            Set oRsTmp1 = .Execute
            Set oRsTmp1.ActiveConnection = Nothing
        End With
        Set oCommand = Nothing
        Set oParameter = Nothing
'        oConexion.Close
'        Set oConexion = Nothing
'        Set oCommand = Nothing
        '
        If oRsTmp1.RecordCount > 0 Then
           '****Editado por DBB 30032015
           If oRsTmp1.Fields!idSiaSis = 0 Then
                AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS = True
           End If
           '*****************************
           If Not IsNull(oRsTmp1.Fields!FuaCodigoPrestacion) Then
              If Len(Trim(oRsTmp1.Fields!FuaCodigoPrestacion)) > 0 Then
                 AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS = True
              End If
           End If
           If sghTipoServicio.sghConsultaExterna = oRsTmp1.Fields!idTipoServicio Or _
              sghTipoServicio.sghEmergenciaConsultorios = oRsTmp1.Fields!idTipoServicio Or _
              sghTipoServicio.sghHospitalizacion = oRsTmp1.Fields!idTipoServicio Then
                If IsNull(oRsTmp1.Fields!UsaFua) Or oRsTmp1.Fields!UsaFua = False Then
                   AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS = True
                End If
           End If
        Else
            AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS = True  '****Editado por DBB 30032015
        End If
        If AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS = False Then
           'debb-09/07/2015 (inicio)
           If oRsTmp1.RecordCount > 0 Then
                lcMensaje = ""
                Select Case oRsTmp1.Fields!idTipoServicio
                Case sghEmergenciaConsultorios
                     If oRsTmp1.Fields!UsaGalenHos = False Then
                        lcMensaje = "El M�dico de Admisi�n debe asignarle el 'C�digo de Prestaci�n' opci�n SIGH: Admisi�n de Emergencia"
                     End If
                Case sghHospitalizacion
                     If oRsTmp1.Fields!UsaGalenHos = False Then
                        lcMensaje = "El M�dico de Admisi�n debe asignarle el 'C�digo de Prestaci�n' opci�n SIGH: Admisi�n de Hospitalizaci�n"
                     End If
                Case sghConsultaExterna
                     If oRsTmp1.Fields!UsaGalenHos = False Then
                        Dim lbHayProblemas As Boolean
                        lbHayProblemas = True
                        If oRsTmp1!idSiaSis > 0 And IsNull(oRsTmp1.Fields!FuaCodigoPrestacion) Then
                            Dim oRsTmp2 As New Recordset
                            Dim oRsTmp3 As New Recordset
                            Dim oConexionExterna As New Connection
                            Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
                            Dim oDOAtencionDatosAdicionales As New DoAtencionDatosAdicionales
                            oConexionExterna.CommandTimeout = 300
                            oConexionExterna.CursorLocation = adUseClient
                            oConexionExterna.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
                            With oCommand
                                 .CommandType = adCmdStoredProc
                                 Set .ActiveConnection = oConexionExterna
                                 .CommandTimeout = 150
                                 .CommandText = "SisFuaAtencionSeleccionarPorId"
                                 Set oParameter = .CreateParameter("@idCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
                                 Set oRsTmp2 = .Execute
                                 Set oRsTmp2.ActiveConnection = Nothing
                            End With
                            Set oCommand = Nothing
                            Set oParameter = Nothing
                            If oRsTmp2.RecordCount > 0 Then
                               If Not IsNull(oRsTmp2!FuaCodigoPrestacion) Then
                                    With oCommand
                                         .CommandType = adCmdStoredProc
                                         Set .ActiveConnection = oConexion
                                         .CommandTimeout = 150
                                         .CommandText = "atencionesXIdCuentaAtencion"
                                         Set oParameter = .CreateParameter("@idCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
                                         Set oRsTmp3 = .Execute
                                         Set oRsTmp3.ActiveConnection = Nothing
                                    End With
                                    Set oCommand = Nothing
                                    Set oParameter = Nothing
                                    oDOAtencionDatosAdicionales.idAtencion = oRsTmp3!idAtencion
                                    Set oAtencionesDatosAdicionales.Conexion = oConexion
                                    If oAtencionesDatosAdicionales.SeleccionarPorId(oDOAtencionDatosAdicionales) = True Then
                                       oDOAtencionDatosAdicionales.FuaCodigoPrestacion = oRsTmp2!FuaCodigoPrestacion
                                       If oAtencionesDatosAdicionales.Modificar(oDOAtencionDatosAdicionales) = True Then
                                       End If
                                    End If
                                    lbHayProblemas = False
                               End If
                            End If
                            oConexionExterna.Close
                            Set oRsTmp2 = Nothing
                            Set oRsTmp3 = Nothing
                            Set oConexionExterna = Nothing
                            Set oAtencionesDatosAdicionales = Nothing
                            Set oDOAtencionDatosAdicionales = Nothing
                        End If
                        If lbHayProblemas = True Then
                           lcMensaje = "El M�dico de Admisi�n debe asignarle el 'C�digo de Prestaci�n', opci�n SIGH: 'Registro de Atenciones'"
                        End If
                     End If
                Case Else
                     'debb-18/08/2015 (inicio)
                     'lcMensaje = "En el Documento debe aparecer 'C�digo de Prestaci�n' opci�n SIGH: 'Pacientes Externos con cuenta (seguro)'"
                     'debb-18/08/2015 (fin)
                End Select
                If lcMensaje <> "" Then
                   MsgBox "Esa Cuenta no tiene 'C�digo de Prestaci�n' (Formato FUA del SIS)" & Chr(13) & lcMensaje, vbInformation, "SIS"
                Else
                   AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS = True
                End If
           End If
           'debb-09/07/2015 (fin)
        End If
        oRsTmp1.Close
        Set oRsTmp1 = Nothing
        oConexion.Close
        Set oConexion = Nothing
        Set oCommand = Nothing
    Else
        AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS = True
    End If
End Function

Function AtencionesPacientesCitasDatosadicionalesSeleccionarPorId(oDOPaciente As doPaciente, _
                                                   oDoAtencion As DOAtencion, _
                                                   oDOAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
                                                   oConexion As Connection, mo_CuentasAtencion As DOCuentaAtencion, _
                                                   lbConsidearTablaCita As Boolean, Optional oDOCita As doCita) As Boolean
    Dim oAtenciones As New Atenciones
    Set oAtenciones.Conexion = oConexion
    If oAtenciones.AtencionesPacientesCitasDatosadicionalesSeleccionarPorId(oDoAtencion, _
                                                           oDOAtencionDatosAdicionales, oDOPaciente, _
                                                           mo_CuentasAtencion, lbConsidearTablaCita, oDOCita) Then
            AtencionesPacientesCitasDatosadicionalesSeleccionarPorId = True
    End If
    ms_MensajeError = oAtenciones.MensajeError
    Set oAtenciones = Nothing
End Function

Function CitasBloqueadasSeleccionarPorIdCitaBloqueada(lnIdCitaBloqueada As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CitasBloqueadasSeleccionarPorId"
        Set oParameter = .CreateParameter("@IdCitaBloqueada", adInteger, adParamInput, 0, lnIdCitaBloqueada): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set CitasBloqueadasSeleccionarPorIdCitaBloqueada = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesDatosAdicionalesSeleccionarPorIdPaciente(lnIdPaciente As Long) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesDatosAdicionalesSeleccionarPorIdPaciente"
        Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set PacientesDatosAdicionalesSeleccionarPorIdPaciente = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesCEXSeleccionarPorId(lnIdAtencion As Long, oConexionExterna As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexionExterna
        .CommandTimeout = 150
        .CommandText = "atencionesCESeleccionarPorId"
        Set oParameter = .CreateParameter("@idAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesCEXSeleccionarPorId = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description

End Function

Function AtencionesSeleccionarPorPaciente(lnIdPaciente As Long) As Recordset
    Dim lcSql As String, oRsTmp1 As New Recordset
    Dim oRsTmp2 As New Recordset, oRsTmp3 As New Recordset, oRsTmp4 As New Recordset
    Dim mo_AdminFacturacion As New ReglasFacturacion
    Dim mo_ReglasServiciosHosp As New ReglasServiciosHosp
    Dim oDODiagnostico As New doDiagnostico
    Dim lcDx As String, lcMotivo As String, lcTratamiento As String, lcUPS As String
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    Dim oConexionExterna As New Connection
    Dim oConexion As New Connection
    
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    
    oConexionExterna.CommandTimeout = 300
    oConexionExterna.CursorLocation = adUseClient
    oConexionExterna.Open lcBuscaParametro.SeleccionaFilaParametro(sghBaseDatosExterna.sghJamo)
    With oRsTmp3
          .Fields.Append "IdCuentaAtencion", adInteger, 4, adFldIsNullable
          .Fields.Append "IdAtencion", adInteger, 4, adFldIsNullable
          .Fields.Append "FechaIngreso", adDate, 8, adFldIsNullable
          .Fields.Append "HoraIngreso", adVarChar, 5, adFldIsNullable
          .Fields.Append "TipoServicio", adVarChar, 50, adFldIsNullable
          .Fields.Append "Especialidad", adVarChar, 50, adFldIsNullable
          .Fields.Append "Motivo", adVarChar, 1000, adFldIsNullable
          .Fields.Append "Dx", adVarChar, 100, adFldIsNullable
          .Fields.Append "Tratamiento", adVarChar, 1000, adFldIsNullable
          .Fields.Append "Medico", adVarChar, 100, adFldIsNullable
          .LockType = adLockOptimistic
          .Open
    End With
    

    Set oCommand = Nothing
    Set oParameter = Nothing
    With oCommand
           .CommandType = adCmdStoredProc
           Set .ActiveConnection = oConexion
           .CommandTimeout = 150
           .CommandText = "AtencionesXidPaciente"
           Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
           Set oRsTmp1 = .Execute
    End With
    '
    If oRsTmp1.RecordCount > 0 Then
       oRsTmp1.MoveFirst
       Do While Not oRsTmp1.EOF
          '
          Set oDODiagnostico = mo_AdminFacturacion.DevuelveDxAltaMedica(oRsTmp1.Fields!idAtencion, oRsTmp1.Fields!idTipoServicio)
          If oDODiagnostico.Descripcion <> "" Then
               lcDx = Left(Trim(oDODiagnostico.CodigoCIE2004) & " " & oDODiagnostico.Descripcion, 100)
          Else
               lcDx = Left(mo_AdminFacturacion.DevuelveDxAltaMedicaTodosDx(oRsTmp1.Fields!idAtencion, oRsTmp1.Fields!idTipoServicio), 100)
          End If
          '
          lcMotivo = "": lcTratamiento = ""
          If oRsTmp1.Fields!idTipoServicio = sghTipoServicio.sghConsultaExterna Then
             Set oRsTmp2 = AtencionesCEXSeleccionarPorId(oRsTmp1.Fields!idAtencion, oConexionExterna)
             '
             If oRsTmp2.RecordCount > 0 Then
                lcMotivo = IIf(IsNull(oRsTmp2.Fields!citaMotivo), "", oRsTmp2.Fields!citaMotivo)
                lcTratamiento = IIf(IsNull(oRsTmp2.Fields!citaTratamiento), "", oRsTmp2.Fields!citaTratamiento)
             End If
             oRsTmp2.Close
          End If
          '
          oRsTmp3.AddNew
          oRsTmp3.Fields!IdCuentaAtencion = oRsTmp1.Fields!IdCuentaAtencion
          oRsTmp3.Fields!idAtencion = oRsTmp1.Fields!idAtencion
          oRsTmp3.Fields!FechaIngreso = oRsTmp1.Fields!FechaIngreso
          oRsTmp3.Fields!HoraIngreso = oRsTmp1.Fields!HoraIngreso
          oRsTmp3.Fields!tipoServicio = IIf(oRsTmp1.Fields!idTipoServicio = sghTipoServicio.sghConsultaExterna, "Cons. Externa", _
                                        IIf(oRsTmp1.Fields!idTipoServicio = sghTipoServicio.sghEmergenciaConsultorios, "Emergencia     ", _
                                        IIf(oRsTmp1.Fields!idTipoServicio = sghTipoServicio.sghHospitalizacion, "Hospitalizaci�n", "Externo")))
          oRsTmp3.Fields!Especialidad = oRsTmp1.Fields!Especialidad
          oRsTmp3.Fields!motivo = lcMotivo
          oRsTmp3.Fields!Dx = lcDx
          oRsTmp3.Fields!Tratamiento = lcTratamiento
          oRsTmp3.Fields!medico = oRsTmp1.Fields!medico
          oRsTmp3.Update
          oRsTmp1.MoveNext
       Loop
    End If
    oRsTmp1.Close
    'Atenciones Historicas desde el HIS
    Set oRsTmp4 = mo_ReglasComunes.UPServiciosSeleccionarTodos
    Set oRsTmp1 = mo_ReglasComunes.his_historicoAtencionesSeleccionarPorId(lnIdPaciente, oConexion)
    If oRsTmp1.RecordCount > 0 Then
       oRsTmp1.MoveFirst
       Do While Not oRsTmp1.EOF
          lcUPS = ""
          If Len(Trim(oRsTmp1.Fields!ups)) > 0 Then
            oRsTmp4.MoveFirst
            oRsTmp4.Find "upsHis='" & Trim(oRsTmp1.Fields!ups) & "'"
            If Not oRsTmp4.EOF Then
               lcUPS = Left(oRsTmp4.Fields!Descripcion, 50)
            End If
          End If
          '
          lcDx = ""
          If Len(Trim(oRsTmp1.Fields!diagnost)) > 0 Then
             Set oRsTmp2 = mo_ReglasComunes.DiagnosticosSeleccionarXcodigoCIEsinPto(oRsTmp1.Fields!diagnost)
             If oRsTmp2.RecordCount > 0 Then
                lcDx = Left(Trim(oRsTmp1.Fields!diagnost) & " " & oRsTmp2.Fields!Descripcion, 100)
             End If
             oRsTmp2.Close
          End If
          '
          oRsTmp3.AddNew
          oRsTmp3.Fields!IdCuentaAtencion = 0
          oRsTmp3.Fields!idAtencion = 0
          oRsTmp3.Fields!FechaIngreso = oRsTmp1.Fields!fecha
          oRsTmp3.Fields!HoraIngreso = ""
          oRsTmp3.Fields!tipoServicio = "Cons. Externa"
          oRsTmp3.Fields!Especialidad = lcUPS
          oRsTmp3.Fields!motivo = ""
          oRsTmp3.Fields!Dx = lcDx
          oRsTmp3.Fields!Tratamiento = ""
          oRsTmp3.Fields!medico = "(hist.HIS)"
          oRsTmp3.Update
          oRsTmp1.MoveNext
       Loop
    End If
    oRsTmp1.Close
    
    
    
    If oRsTmp3.RecordCount > 0 Then
       oRsTmp3.MoveFirst
    End If
    oConexionExterna.Close
    Set oConexionExterna = Nothing
    Set AtencionesSeleccionarPorPaciente = oRsTmp3
    Set oRsTmp1 = Nothing
    Set oRsTmp2 = Nothing
    Set mo_AdminFacturacion = Nothing
    Set oDODiagnostico = Nothing
    Set mo_ReglasServiciosHosp = Nothing
End Function

'***debb-14/05/2015
Function ServiciosIntermediosSeleccionarPorPaciente(lnIdPaciente As Long, _
                                                    lbMuestraReceta As Boolean, _
                                                    lbMuestraConsumoEnServicio As Boolean, _
                                                    lnIdCuenta As Long) As Recordset
    Dim lcSql As String, oRsTmp1 As New Recordset
    Dim oRsTmp2 As New Recordset, oRsTmp3 As New Recordset, oRsTmp4 As New Recordset
    Dim mo_AdminFacturacion As New ReglasFacturacion
    Dim mo_ReglasLaboratorio As New ReglasLaboratorio
    Dim mo_ReglasCaja As New ReglasCaja
    Dim lcDx As String, lcMotivo As String, lcTratamiento As String, lnCantidadDev As Long
    Dim lcFecha As String, lcHora As String, lcResultado As String, lcEspecialista As String, lcServicioApDx As String
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    Dim oConexion As New Connection
    Dim lbAdiciona As Boolean, lcDocDespacho As String
    Dim lnIdReceta1 As Long, ldFechaReceta1 As Date, lcDocDespacho1 As String, lnCantidadPedida1 As Long
    Const lcLaboratorio As String = "Laboratorio", lcImagenologia As String = "Imagenolog�a"
    Const lcConsumoServicio As String = "Cons.en Servicio", lcFarmaciaVta As String = "Farmacia-Vtas"
    Const lcFarmaciaIS As String = "Farmacia-IS"
    
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    

    With oRsTmp3
          If lbMuestraReceta = True Then
             .Fields.Append "Receta", adInteger, 4, adFldIsNullable
             .Fields.Append "FReceta", adDate, 8, adFldIsNullable
             .Fields.Append "CantPedida", adInteger, 4, adFldIsNullable
             .Fields.Append "DocDespacho", adVarChar, 20, adFldIsNullable
          End If
          .Fields.Append "IdCuentaAtencion", adInteger, 4, adFldIsNullable
          .Fields.Append "idOrden", adInteger, 4, adFldIsNullable
          .Fields.Append "IdProducto", adInteger, 4, adFldIsNullable
          .Fields.Append "Codigo", adVarChar, 20, adFldIsNullable
          .Fields.Append "Fecha", adDate, 8, adFldIsNullable
          .Fields.Append "Hora", adVarChar, 5, adFldIsNullable
          .Fields.Append "ServicioApDx", adVarChar, 50, adFldIsNullable
          .Fields.Append "Item", adVarChar, 250, adFldIsNullable
          .Fields.Append "Cantidad", adInteger, 4, adFldIsNullable
          .Fields.Append "Resultado", adVarChar, 400, adFldIsNullable
          .Fields.Append "Especialista", adVarChar, 100, adFldIsNullable
          .Fields.Append "CantDevuelta", adInteger, 4, adFldIsNullable
          
          .LockType = adLockOptimistic
          .Open
    End With
    If lbMuestraReceta = True Then
        'Cpt- se a�ade Recetas sin despacho
        Set oCommand = Nothing
        Set oParameter = Nothing
        With oCommand
               .CommandType = adCmdStoredProc
               Set .ActiveConnection = oConexion
               .CommandTimeout = 150
               .CommandText = "RecetasCPTconSinDespachoXcuenta"
               Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuenta): .Parameters.Append oParameter
               Set oRsTmp4 = .Execute
        End With
        
        If oRsTmp4.RecordCount > 1 Then
            
        End If
        'oRsTmp4.Filter = "docDespacho=null"
        If oRsTmp4.RecordCount > 0 Then
           oRsTmp4.MoveFirst
           Do While Not oRsTmp4.EOF
                Select Case oRsTmp4.Fields!IdPuntoCarga
                Case sghPuntosCargaBasicos.sghPtoCargaAnatomiaPatologica1, sghPuntosCargaBasicos.sghPtoCargaAnatomiaPatologica2, _
                     sghPuntosCargaBasicos.sghPtoCargaBancoSangre1, sghPuntosCargaBasicos.sghPtoCargaBancoSangre2, _
                     sghPuntosCargaBasicos.sghPtoCargaPatologiaClinica
                     lcServicioApDx = lcLaboratorio
                Case sghPuntosCargaBasicos.sghPtoCargaEcogGeneral, sghPuntosCargaBasicos.sghPtoCargaEcogObstetrica, _
                     sghPuntosCargaBasicos.sghPtoCargaRayosX, sghPuntosCargaBasicos.sghPtoCargaTomografia
                     lcServicioApDx = lcImagenologia
                Case Else
                     lcServicioApDx = lcConsumoServicio
                End Select
                oRsTmp3.AddNew
                oRsTmp3.Fields!IdCuentaAtencion = lnIdCuenta
                oRsTmp3.Fields!idorden = 0
                oRsTmp3.Fields!idproducto = oRsTmp4.Fields!idItem
                oRsTmp3.Fields!Codigo = oRsTmp4.Fields!Codigo
                On Error Resume Next ' GR 1112017
                oRsTmp3.Fields!fecha = CDate(lcFecha)
                oRsTmp3.Fields!Hora = lcHora
                oRsTmp3.Fields!ServicioApDx = lcServicioApDx
                oRsTmp3.Fields!Item = oRsTmp4.Fields!nombre
                'oRsTmp3.Fields!cantidad = oRsTmp1.Fields!cantidad
                'oRsTmp3.Fields!Resultado = lcResultado
                'oRsTmp3.Fields!Especialista = lcEspecialista
                oRsTmp3.Fields!Receta = oRsTmp4.Fields!idReceta
                oRsTmp3.Fields!FReceta = oRsTmp4.Fields!FechaReceta
                oRsTmp3.Fields!docDespacho = oRsTmp4.Fields!docDespacho
                oRsTmp3.Fields!CantPedida = oRsTmp4.Fields!cantidadPedida
                oRsTmp3.Fields!CantDevuelta = 0
                oRsTmp3.Update
                oRsTmp4.MoveNext
           Loop
        End If
        oRsTmp4.Filter = "docDespacho<>null"
    End If
    'Cpt
    Set oCommand = Nothing
    Set oParameter = Nothing
    With oCommand
           .CommandType = adCmdStoredProc
           Set .ActiveConnection = oConexion
           .CommandTimeout = 150
           .CommandText = "ProcedimientosXpaciente"
           Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
           Set oRsTmp1 = .Execute
    End With
    
    If lnIdCuenta > 0 Then
       oRsTmp1.Filter = "idCuentaAtencion=" & lnIdCuenta
    End If
    If oRsTmp1.RecordCount > 0 Then
       oRsTmp1.MoveFirst
       Do While Not oRsTmp1.EOF
          '
          lbAdiciona = True: lcDocDespacho = ""
          lcFecha = "": lcHora = "": lcResultado = "": lcEspecialista = ""
          Select Case oRsTmp1.Fields!IdPuntoCarga
          Case sghPuntosCargaBasicos.sghPtoCargaAnatomiaPatologica1, sghPuntosCargaBasicos.sghPtoCargaAnatomiaPatologica2, _
               sghPuntosCargaBasicos.sghPtoCargaBancoSangre1, sghPuntosCargaBasicos.sghPtoCargaBancoSangre2, _
               sghPuntosCargaBasicos.sghPtoCargaPatologiaClinica
               lcServicioApDx = lcLaboratorio
               If mo_ReglasLaboratorio.PruebaTieneResultado(oRsTmp1!Codigo, oRsTmp1!idorden) = True Then
                   lcResultado = "SI"
               Else
                   lcResultado = "NO"
               End If

               Set oCommand = Nothing
               Set oParameter = Nothing
               With oCommand
                      .CommandType = adCmdStoredProc
                      Set .ActiveConnection = oConexion
                      .CommandTimeout = 150
                      .CommandText = "LaboratorioXidOrden"
                      Set oParameter = .CreateParameter("@IdOrden", adInteger, adParamInput, 0, oRsTmp1.Fields!idorden): .Parameters.Append oParameter
                      Set oRsTmp2 = .Execute
               End With
               '
               If oRsTmp2.RecordCount > 0 Then
                    lcFecha = Format(oRsTmp2.Fields!fecha, "dd/mm/yyyy")
                    lcHora = Format(oRsTmp2.Fields!fecha, "hh:mm")
                    lcEspecialista = oRsTmp2.Fields!Especialista
                    lcDocDespacho = Trim(Str(oRsTmp2.Fields!IdMovimiento))
               End If
               oRsTmp2.Close
          Case sghPuntosCargaBasicos.sghPtoCargaEcogGeneral, sghPuntosCargaBasicos.sghPtoCargaEcogObstetrica, _
               sghPuntosCargaBasicos.sghPtoCargaRayosX, sghPuntosCargaBasicos.sghPtoCargaTomografia
               lcServicioApDx = lcImagenologia

               Set oCommand = Nothing
               Set oParameter = Nothing
               With oCommand
                      .CommandType = adCmdStoredProc
                      Set .ActiveConnection = oConexion
                      .CommandTimeout = 150
                      .CommandText = "ImagenesXidOrden"
                      Set oParameter = .CreateParameter("@IdOrden", adInteger, adParamInput, 0, oRsTmp1.Fields!idorden): .Parameters.Append oParameter
                      Set oRsTmp2 = .Execute
               End With
               '
               If oRsTmp2.RecordCount > 0 Then
                    lcFecha = Format(oRsTmp2.Fields!fecha, "dd/mm/yyyy")
                    lcHora = Format(oRsTmp2.Fields!fecha, "hh:mm")
                    lcResultado = IIf(IsNull(oRsTmp2.Fields!resultadoFinal), "", oRsTmp2.Fields!resultadoFinal)
                    lcEspecialista = oRsTmp2.Fields!Especialista
                    lcDocDespacho = Trim(Str(oRsTmp2.Fields!IdMovimiento))
               End If
               oRsTmp2.Close
          Case Else
               If lbMuestraConsumoEnServicio = False Then
                  lbAdiciona = False
               End If
               lcServicioApDx = lcConsumoServicio
               lcFecha = Format(oRsTmp1.Fields!fechaDespacho, "dd/mm/yyyy")
               lcHora = Format(oRsTmp1.Fields!fechaDespacho, "hh:mm")
               lcResultado = ""
               lcEspecialista = ""
          End Select
          '
          If lbAdiciona = True Then
                lnIdReceta1 = 0: ldFechaReceta1 = 0: lcDocDespacho1 = "": lnCantidadPedida1 = 0
                If lbMuestraReceta = True And lcDocDespacho <> "" Then
                    If oRsTmp4.RecordCount > 0 Then
                       oRsTmp4.MoveFirst
                       Do While Not oRsTmp4.EOF
                          If oRsTmp4.Fields!IdPuntoCarga = oRsTmp1.Fields!IdPuntoCarga And Trim(oRsTmp4.Fields!docDespacho) = lcDocDespacho Then
                                lnIdReceta1 = oRsTmp4.Fields!idReceta
                                ldFechaReceta1 = oRsTmp4.Fields!FechaReceta
                                lcDocDespacho1 = oRsTmp4.Fields!docDespacho
                                lnCantidadPedida1 = oRsTmp4.Fields!cantidadPedida
                                Exit Do
                          End If
                          oRsTmp4.MoveNext
                       Loop
                    End If
                End If
                oRsTmp3.AddNew
                oRsTmp3.Fields!IdCuentaAtencion = oRsTmp1.Fields!IdCuentaAtencion
                oRsTmp3.Fields!idorden = oRsTmp1.Fields!idorden
                oRsTmp3.Fields!idproducto = oRsTmp1.Fields!idproducto
                oRsTmp3.Fields!Codigo = oRsTmp1.Fields!Codigo
                'oRsTmp3.Fields!fecha = CDate(lcFecha)
                oRsTmp3.Fields!Hora = lcHora
                oRsTmp3.Fields!ServicioApDx = lcServicioApDx
'                oRsTmp3.Fields!Item = oRsTmp1.Fields!Item
                oRsTmp3.Fields!Item = IIf(IsNull(oRsTmp1.Fields!Item) = True, "", Trim(Left(oRsTmp1.Fields!Item, 250)))
                oRsTmp3.Fields!cantidad = oRsTmp1.Fields!cantidad
                oRsTmp3.Fields!Resultado = lcResultado
                oRsTmp3.Fields!Especialista = lcEspecialista
                oRsTmp3.Fields!CantDevuelta = 0
                If lbMuestraReceta = True And lcDocDespacho <> "" And lnIdReceta1 > 0 Then
                    oRsTmp3.Fields!Receta = lnIdReceta1
                    oRsTmp3.Fields!FReceta = ldFechaReceta1
                    oRsTmp3.Fields!docDespacho = lcDocDespacho1
                    oRsTmp3.Fields!CantPedida = lnCantidadPedida1
                End If
                oRsTmp3.Update
          End If
          oRsTmp1.MoveNext
       Loop
    End If
    oRsTmp1.Close
    '******************************* farmacia *********************
 lcServicioApDx = lcFarmaciaVta
    If lbMuestraReceta = True Then
        'Farmacia- se a�ade Recetas sin despacho
        Set oCommand = Nothing
        Set oParameter = Nothing
        With oCommand
               .CommandType = adCmdStoredProc
               Set .ActiveConnection = oConexion
               .CommandTimeout = 150
               .CommandText = "RecetasFarmaciaConSinDespachoXcuenta"
               Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuenta): .Parameters.Append oParameter
               Set oRsTmp4 = .Execute
        End With
        oRsTmp4.Filter = "docDespacho=null"
        If oRsTmp4.RecordCount > 0 Then
           oRsTmp4.MoveFirst
           Do While Not oRsTmp4.EOF
                oRsTmp3.AddNew
                oRsTmp3.Fields!IdCuentaAtencion = lnIdCuenta
                oRsTmp3.Fields!idorden = 0
                oRsTmp3.Fields!idproducto = oRsTmp4.Fields!idItem
                oRsTmp3.Fields!Codigo = oRsTmp4.Fields!Codigo
                'oRsTmp3.Fields!fecha = CDate(lcFecha)
                'oRsTmp3.Fields!Hora = lcHora
                oRsTmp3.Fields!ServicioApDx = lcServicioApDx
                oRsTmp3.Fields!Item = oRsTmp4.Fields!nombre
                'oRsTmp3.Fields!cantidad = oRsTmp1.Fields!cantidad
                'oRsTmp3.Fields!Resultado = lcResultado
                'oRsTmp3.Fields!Especialista = lcEspecialista
                oRsTmp3.Fields!Receta = oRsTmp4.Fields!idReceta
                oRsTmp3.Fields!FReceta = oRsTmp4.Fields!FechaReceta
                oRsTmp3.Fields!docDespacho = oRsTmp4.Fields!docDespacho
                oRsTmp3.Fields!CantPedida = oRsTmp4.Fields!cantidadPedida
                oRsTmp3.Fields!CantDevuelta = 0
                oRsTmp3.Update
                oRsTmp4.MoveNext
           Loop
        End If
        oRsTmp4.Filter = "docDespacho<>null"
    End If
    
    'Farmacia - despachos Ventas
    
    Set oCommand = Nothing
    Set oParameter = Nothing
    With oCommand
          .CommandType = adCmdStoredProc
          Set .ActiveConnection = oConexion
          .CommandTimeout = 150
          .CommandText = "FarmVentasXpaciente"
          Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
          Set oRsTmp1 = .Execute
    End With
    '
    If lnIdCuenta > 0 Then
       oRsTmp1.Filter = "idCuentaAtencion=" & lnIdCuenta
    End If
    If oRsTmp1.RecordCount > 0 Then
       oRsTmp1.MoveFirst
       Do While Not oRsTmp1.EOF
          'Devoluciones

          Set oCommand = Nothing
          Set oParameter = Nothing
          With oCommand
                .CommandType = adCmdStoredProc
                Set .ActiveConnection = oConexion
                .CommandTimeout = 150
                .CommandText = "DevolucionesMedicamentosXcuentaIdproductoMovNumero"
                Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, oRsTmp1.Fields!IdCuentaAtencion): .Parameters.Append oParameter
                Set oParameter = .CreateParameter("@idProducto", adInteger, adParamInput, 0, oRsTmp1.Fields!idproducto): .Parameters.Append oParameter
                Set oParameter = .CreateParameter("@MovNumero", adVarChar, adParamInput, 9, oRsTmp1.Fields!MovNumero): .Parameters.Append oParameter
                Set oRsTmp2 = .Execute
          End With
          '
          lnCantidadDev = 0
          If oRsTmp2.RecordCount > 0 Then
            Do While Not oRsTmp2.EOF
               lnCantidadDev = lnCantidadDev + oRsTmp2.Fields!cantidadAdevolver
               oRsTmp2.MoveNext
            Loop
          End If
          oRsTmp2.Close
          lcFecha = Format(oRsTmp1.Fields!FechaCreacion, "dd/mm/yyyy")
          lcHora = Format(oRsTmp1.Fields!FechaCreacion, "hh:mm")
          lcDocDespacho = oRsTmp1.Fields!DocumentoNumero
          If lnCantidadDev < oRsTmp1.Fields!cantidad Then
                lnIdReceta1 = 0: ldFechaReceta1 = 0: lcDocDespacho1 = "": lnCantidadPedida1 = 0
                If lbMuestraReceta = True And lcDocDespacho <> "" Then
                     If oRsTmp4.RecordCount > 0 Then
                       oRsTmp4.MoveFirst
                       Do While Not oRsTmp4.EOF
                          If Trim(oRsTmp4.Fields!docDespacho) = lcDocDespacho And oRsTmp4.Fields!idItem = oRsTmp1.Fields!idproducto Then
                                lnIdReceta1 = oRsTmp4.Fields!idReceta
                                ldFechaReceta1 = oRsTmp4.Fields!FechaReceta
                                lcDocDespacho1 = oRsTmp4.Fields!docDespacho
                                lnCantidadPedida1 = oRsTmp4.Fields!cantidadPedida
                                Exit Do
                          End If
                          oRsTmp4.MoveNext
                       Loop
                    End If
                End If
          
                oRsTmp3.AddNew
                oRsTmp3.Fields!IdCuentaAtencion = oRsTmp1.Fields!IdCuentaAtencion
                oRsTmp3.Fields!fecha = CDate(lcFecha)
                oRsTmp3.Fields!Hora = lcHora
                oRsTmp3.Fields!ServicioApDx = lcServicioApDx
                oRsTmp3.Fields!Item = oRsTmp1.Fields!Item
                oRsTmp3.Fields!cantidad = oRsTmp1.Fields!cantidad - lnCantidadDev
                oRsTmp3.Fields!Resultado = ""
                oRsTmp3.Fields!Especialista = oRsTmp1.Fields!Especialista
                oRsTmp3.Fields!CantDevuelta = lnCantidadDev
                If lbMuestraReceta = True And lcDocDespacho <> "" And lnIdReceta1 > 0 Then
                    oRsTmp3.Fields!Receta = lnIdReceta1
                    oRsTmp3.Fields!FReceta = ldFechaReceta1
                    oRsTmp3.Fields!docDespacho = lcDocDespacho1
                    oRsTmp3.Fields!CantPedida = lnCantidadPedida1
                End If
                oRsTmp3.Update
          End If
          oRsTmp1.MoveNext
       Loop
    End If
    oRsTmp1.Close
    'Farmacia-Intervenciones Sanitarias
    lcServicioApDx = lcFarmaciaIS

    Set oCommand = Nothing
    Set oParameter = Nothing
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "farmMovimientoProgramasXpaciente"
        Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oRsTmp1 = .Execute
    End With
    '
    If oRsTmp1.RecordCount > 0 Then
       oRsTmp1.MoveFirst
       Do While Not oRsTmp1.EOF
          lcFecha = Format(oRsTmp1.Fields!FechaCreacion, "dd/mm/yyyy")
          lcHora = Format(oRsTmp1.Fields!FechaCreacion, "hh:mm")
          oRsTmp3.AddNew
          oRsTmp3.Fields!IdCuentaAtencion = 0
          oRsTmp3.Fields!fecha = CDate(lcFecha)
          oRsTmp3.Fields!Hora = lcHora
          oRsTmp3.Fields!ServicioApDx = lcServicioApDx
          oRsTmp3.Fields!Item = oRsTmp1.Fields!Item
          oRsTmp3.Fields!cantidad = oRsTmp1.Fields!cantidad
          oRsTmp3.Fields!Resultado = oRsTmp1.Fields!Descripcion
          oRsTmp3.Fields!Especialista = oRsTmp1.Fields!Especialista
          oRsTmp3.Fields!CantDevuelta = 0
          oRsTmp3.Update
          oRsTmp1.MoveNext
       Loop
    End If
    oRsTmp1.Close
    
    'Atenciones Historicas desde el HIS
    Set oRsTmp1 = mo_ReglasComunes.his_historicoAtencionesSeleccionarPorId(lnIdPaciente, oConexion)
    If oRsTmp1.RecordCount > 0 Then
       oRsTmp1.MoveFirst
       Do While Not oRsTmp1.EOF
          lcServicioApDx = ""
          If Len(Trim(oRsTmp1.Fields!cpt)) > 0 Then
            Set oRsTmp2 = mo_ReglasCaja.FactCatalogoServiciosSeleccionarPorCodigoOnombre(Trim(oRsTmp1.Fields!cpt), "", oConexion)
            If oRsTmp2.RecordCount > 0 Then
               lcServicioApDx = Left(oRsTmp2.Fields!nombre, 250)
            End If
            oRsTmp2.Close
          End If
          '
          If lcServicioApDx <> "" Then
            oRsTmp3.AddNew
            oRsTmp3.Fields!IdCuentaAtencion = 0
            oRsTmp3.Fields!fecha = oRsTmp1.Fields!fecha
            oRsTmp3.Fields!Hora = ""
            oRsTmp3.Fields!ServicioApDx = ""
            oRsTmp3.Fields!Item = lcServicioApDx
            oRsTmp3.Fields!cantidad = 1
            oRsTmp3.Fields!Resultado = ""
            oRsTmp3.Fields!Especialista = "(hist.HIS)"
            oRsTmp3.Update
          End If
          oRsTmp1.MoveNext
       Loop
    End If
    oRsTmp1.Close
    
    '
    If oRsTmp3.RecordCount > 0 Then
       If lbMuestraReceta = True Then
          oRsTmp3.Sort = "freceta desc,fecha desc,hora desc"
       Else
          oRsTmp3.Sort = "fecha desc,hora desc"
       End If
       oRsTmp3.MoveFirst
    End If
    oConexion.Close
    Set ServiciosIntermediosSeleccionarPorPaciente = oRsTmp3
    Set oRsTmp1 = Nothing
    Set oRsTmp2 = Nothing
    Set mo_AdminFacturacion = Nothing
    Set mo_ReglasLaboratorio = Nothing
    Set oConexion = Nothing
    Set oCommand = Nothing
    Set mo_ReglasCaja = Nothing
    Set oRsTmp4 = Nothing
End Function

Function CentrosPobladosSeleccionarTodos() As Recordset
   On Error GoTo ErrCPSt
   Dim oCentroPoblados As New CentroPoblados
   Dim oConexion As New Connection
   oConexion.CommandTimeout = 300
   oConexion.CursorLocation = adUseClient
   oConexion.Open sighEntidades.CadenaConexion
   Set oCentroPoblados.Conexion = oConexion
   Set CentrosPobladosSeleccionarTodos = oCentroPoblados.SeleccionarTodos
   Exit Function
ErrCPSt:
   MsgBox Err.Description
End Function

Function PacientesSeleccionarPorIdentificador(lnIdPaciente As Long, Optional oConexion1 As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    If oConexion1 Is Nothing Then
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 300
        oConexion.Open sighEntidades.CadenaConexion
    End If
    With oCommand
        .CommandType = adCmdStoredProc
        If oConexion1 Is Nothing Then
           Set .ActiveConnection = oConexion
        Else
           Set .ActiveConnection = oConexion1
        End If
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarPorIdentificador"
        Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oRecordset = .Execute
        If oConexion1 Is Nothing Then
           Set oRecordset.ActiveConnection = Nothing
        End If
   End With
   Set PacientesSeleccionarPorIdentificador = oRecordset
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function BuscaAtencionesCE(lcFechaAtencionInicial As String, lcFechaAtencionFinal As String, lnIdResponsable As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "BuscaAtencionesCE"
        Set oParameter = .CreateParameter("@lcFechaAtencionInicial", adDBTimeStamp, adParamInput, 0, lcFechaAtencionInicial): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFechaAtencionFinal", adDBTimeStamp, adParamInput, 0, lcFechaAtencionFinal): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   If oRecordset.RecordCount > 0 And lnIdResponsable > 0 Then
      oRecordset.Filter = "IdMedicoIngreso=" & lnIdResponsable
   End If
   Set BuscaAtencionesCE = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesNacimientosSeleccionarXidPaciente(lnIdPaciente As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesNacimientosSeleccionarXidPaciente"
        Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesNacimientosSeleccionarXidPaciente = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

'Modificado 07122017
'GR se agrego un parametro FecNac
Function ExisteAlgunPaciente(ap As String, am As String, PN As String, SN As String, TN As String, FecNac As String, IdTipoSexo As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
Dim C1 As String, C2 As String
Dim lcFiltro As String
    lcFiltro = ""
    If SN <> "" Then
      lcFiltro = lcFiltro & " AND segundoNombre='" & SN & "' "
    End If
    If TN <> "" Then
      lcFiltro = lcFiltro & " AND tercernombre='" & TN & "' "
    End If
    
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesFiltraPorApellidosYnombre"
        Set oParameter = .CreateParameter("@ap", adVarChar, adParamInput, 40, ap): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@am", adVarChar, adParamInput, 40, am): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@PN", adVarChar, adParamInput, 40, PN): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@FecNac", adVarChar, adParamInput, 10, FecNac): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdTipoSexo", adInteger, adParamInput, 1, IdTipoSexo): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   If lcFiltro <> "" Then
      lcFiltro = Mid(lcFiltro, 5)
      oRecordset.Filter = lcFiltro
   End If
   Set ExisteAlgunPaciente = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesCeXnrohistoria(ml_NroHistoriaClinica As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesCeXnrohistoria"
        Set oParameter = .CreateParameter("@ml_NroHistoriaClinica", adInteger, adParamInput, 0, ml_NroHistoriaClinica): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesCeXnrohistoria = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesFiltraDatosParaFormatoSIS(lnIdAtencion As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesFiltraDatosParaFormatoSIS"
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesFiltraDatosParaFormatoSIS = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesDatosParaImpresionFiliacion(lnIdPaciente As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesDatosParaImpresionFiliacion"
        Set oParameter = .CreateParameter("@lnIdPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesDatosParaImpresionFiliacion = oRecordset
   'Set oRecordSet = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesXidAtencionCondicionAlta(ml_idAtencion As Long, ml_dCondicionAlta As String, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesXidAtencionCondicionAlta"
        Set oParameter = .CreateParameter("@ml_dCondicionAlta", adVarChar, adParamInput, 100, ml_dCondicionAlta): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@ml_idAtencion", adInteger, adParamInput, 0, ml_idAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesXidAtencionCondicionAlta = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesListaCuentasXpaciente(ml_idPaciente As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesListaCuentasXpaciente"
        Set oParameter = .CreateParameter("@ml_idPaciente", adInteger, adParamInput, 0, ml_idPaciente): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesListaCuentasXpaciente = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesFiltraDatosCabecera(lnIdCuentaAtencion As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesFiltraDatosCabecera"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesFiltraDatosCabecera = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesXdni(lcDni As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesXdni"
        Set oParameter = .CreateParameter("@lcDni", adVarChar, adParamInput, 12, lcDni): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesXdni = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesXnroHistoriaTipoNumeracion(lnNroHistoriaClinica As Long, lnIdTipoNumeracion As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesXnroHistoriaTipoNumeracion"
        Set oParameter = .CreateParameter("@lnNroHistoriaClinica", adInteger, adParamInput, 0, lnNroHistoriaClinica): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lnIdTipoNumeracion", adInteger, adParamInput, 0, lnIdTipoNumeracion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesXnroHistoriaTipoNumeracion = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function atencionesXtipoFinanciamiento(lIdcuentaAtencion As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "atencionesXtipoFinanciamiento"
        Set oParameter = .CreateParameter("@lIdCuentaAtencion", adInteger, adParamInput, 0, lIdcuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set atencionesXtipoFinanciamiento = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function FacturacionCuentasAtencionXnroCuentaConexion(lnIdCuentaAtencion As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "FacturacionCuentasAtencionXnroCuentaConexion"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set FacturacionCuentasAtencionXnroCuentaConexion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function



Function TiposDocIdentidadXfiltro(lcFiltro As String, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "TiposDocIdentidadXfiltro"
        Set oParameter = .CreateParameter("@Filtro", adVarChar, adParamInput, 500, lcFiltro): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set TiposDocIdentidadXfiltro = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function atencionesDatosAdicionalesXfiltro(lcFiltro As String, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "atencionesDatosAdicionalesXfiltro"
        Set oParameter = .CreateParameter("@Filtro", adVarChar, adParamInput, 500, lcFiltro): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set atencionesDatosAdicionalesXfiltro = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesDiagnosticosXidAtencion(lnIdAtencion As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDiagnosticosXidAtencion"
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesDiagnosticosXidAtencion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesSeleccionarPorFechasDeIngresoYtipoServicioOconexion(lcMes As String, lcAnio As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarPorFechasDeIngresoYtipoServicioOconexion"
        Set oParameter = .CreateParameter("@lcMes", adInteger, adParamInput, 0, Val(lcMes)): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcAnio", adInteger, adParamInput, 0, Val(lcAnio)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesSeleccionarPorFechasDeIngresoYtipoServicioOconexion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesEmergenciaXidAtencion(lnIdAtencion As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesEmergenciaXidAtencion"
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesEmergenciaXidAtencion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function TiposDestinoAtencionXidDestinoAtencion(lnIdDestinoAtencion As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "TiposDestinoAtencionXidDestinoAtencion"
        Set oParameter = .CreateParameter("@lnIdDestinoAtencion", adInteger, adParamInput, 0, lnIdDestinoAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set TiposDestinoAtencionXidDestinoAtencion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesEstanciaHospitalariaXidAtencionIdServicioIngreso(lnIdServicioIngreso As Long, lnIdAtencion As Long, _
                         oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesEstanciaHospitalariaXidAtencionIdServicioIngreso"
        Set oParameter = .CreateParameter("@lnIdServicioIngreso", adInteger, adParamInput, 0, lnIdServicioIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesEstanciaHospitalariaXidAtencionIdServicioIngreso = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesParaSip2000(lcFechaInicio As String, lcFechaFinal As String, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesParaSip2000"
        Set oParameter = .CreateParameter("@lcFechaInicio", adDBTimeStamp, adParamInput, 0, lcFechaInicio): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFechaFinal", adDBTimeStamp, adParamInput, 0, lcFechaFinal): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesParaSip2000 = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesDiagnosticosParaSip2000(lnIdAtencion As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDiagnosticosParaSip2000"
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesDiagnosticosParaSip2000 = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description

End Function

Function AtencionesNacimientosXidAtencion(lnIdAtencion As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesNacimientosXidAtencion"
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesNacimientosXidAtencion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesSisPorFechas(lcFechaInicio As String, lcFechaFinal As String) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSisPorFechas"
        Set oParameter = .CreateParameter("@lcFechaInicio", adDBTimeStamp, adParamInput, 0, lcFechaInicio): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lcFechaFinal", adDBTimeStamp, adParamInput, 0, lcFechaFinal): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSisPorFechas = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function CitasBloqueadasSeleccionarTodas(oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CitasBloqueadasSeleccionarTodas"
        Set oRecordset = .Execute
   End With
   Set CitasBloqueadasSeleccionarTodas = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function CitasWebCuposSeleccionarTodas(oConexionExterna As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexionExterna
        .CommandTimeout = 150
        .CommandText = "CitasWebCuposSeleccionarTodas"
        Set oRecordset = .Execute
   End With
   Set CitasWebCuposSeleccionarTodas = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function atencionesCExServicio(lnIdServicioIngreso As Long, lcFechaIngreso As Date, oConexionExterna As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexionExterna
        .CommandTimeout = 150
        .CommandText = "atencionesCExServicio"
        Set oParameter = .CreateParameter("@lnIdServicioIngreso", adInteger, adParamInput, 0, lnIdServicioIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@FechaIngreso", adDBTimeStamp, adParamInput, 0, lcFechaIngreso): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set atencionesCExServicio = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description


End Function

Function AtencionesParaAtencionPagantesDelMedico(lnIdServicioIngreso As Long, ldFechaIngreso As Date, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesParaAtencionPagantesDelMedico"
        Set oParameter = .CreateParameter("@ldFechaIngreso", adDBTimeStamp, adParamInput, 0, ldFechaIngreso): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@lnIdServicioIngreso", adInteger, adParamInput, 0, lnIdServicioIngreso): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesParaAtencionPagantesDelMedico = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesTFinanciamientoXidAtencion(lnIdAtencion As Long, oConexion As Connection) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesTFinanciamientoXidAtencion"
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set AtencionesTFinanciamientoXidAtencion = oRecordset
   Set oRecordset = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function atencionesSeleccionarPorIdCuentaAtencion(lnIdCuentaAtencion As Long, mda_FechaInicio As Date, mda_FechaFin As Date) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "atencionesSeleccionarPorIdCuentaAtencion"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@mda_FechaInicio", adDBTimeStamp, adParamInput, 0, mda_FechaInicio): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@mda_FechaFin", adDBTimeStamp, adParamInput, 0, mda_FechaFin): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set atencionesSeleccionarPorIdCuentaAtencion = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function BuscaCEAtencionesDx(idAtencion As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "BuscaCEAtencionesDx"
        Set oParameter = .CreateParameter("@idAtencion", adInteger, adParamInput, 0, idAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set BuscaCEAtencionesDx = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesActivasFiltraXanioIngreso(lcAnio As String) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesActivasFiltraXanioIngreso"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnio)): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesActivasFiltraXanioIngreso = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function TiposDestinoAtencionSoloSIS(lnIdTipoServicio As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "TiposDestinoAtencionSoloSIS"
        Set oParameter = .CreateParameter("@lnIdTipoServicio", adInteger, adParamInput, 0, lnIdTipoServicio): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set TiposDestinoAtencionSoloSIS = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function ChequeaSiTuboDxParto(mo_Diagnosticos As Collection) As Boolean
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    ChequeaSiTuboDxParto = False
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "DiagnosticosSoloPartosSeleccionarTodos"
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   If oRecordset.RecordCount > 0 Then
        Dim oDODiagnostico As DOAtencionDiagnostico
        For Each oDODiagnostico In mo_Diagnosticos
            If oDODiagnostico.IdClasificacionDx = sghHospitalizacionEgreso Then
                oRecordset.MoveFirst
                oRecordset.Find "idDiagnostico=" & oDODiagnostico.IdDiagnostico
                If Not oRecordset.EOF Then
                   ChequeaSiTuboDxParto = True
                   Exit For
                End If
            End If
        Next
   End If
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Set oRecordset = Nothing
End Function

Function AtencionesNacimientosXidPacienteDeMadre(ml_IdPacienteMadre As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError As String
Dim oConexion As New ADODB.Connection
    ms_MensajeError = ""
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesNacimientosXidPacienteDeMadre"
        Set oParameter = .CreateParameter("@ml_IdPacienteMadre", adInteger, adParamInput, 0, ml_IdPacienteMadre): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesNacimientosXidPacienteDeMadre = oRecordset
   Set oConexion = Nothing
   Set oCommand = Nothing
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
End Function

Function AtencionesSeleccionarSoloNULLenEpisodiosDetalle(oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarSoloNULLenEpisodiosDetalle"
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarSoloNULLenEpisodiosDetalle = oRecordset
   Set oCommand = Nothing
Exit Function
ManejadorDeError:
   MsgBox Err.Description
End Function

Function AtencionesEpisodiosCabeceraSeleccionarPorId(lnIdPaciente As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesEpisodiosCabeceraSeleccionarPorId"
        Set oParameter = .CreateParameter("@idPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesEpisodiosCabeceraSeleccionarPorId = oRecordset
   Set oCommand = Nothing
Exit Function
ManejadorDeError:
   MsgBox Err.Description
End Function


Function AtencionesEpisodiosDetalleSeleccionarXpaciente(lnIdPaciente As Long, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesEpisodiosDetalleSeleccionarXpaciente"
        Set oParameter = .CreateParameter("@idPaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesEpisodiosDetalleSeleccionarXpaciente = oRecordset
   Set oCommand = Nothing
Exit Function
ManejadorDeError:
   MsgBox Err.Description
End Function


Function EpisodioClinicoActualizar(
    oEpisodioClinico As EpisodioClinico,
    oDoAtencionesEpisodiosCab As DoAtencionesEpisodiosCab,
    oAtencionesEpisodiosCab As AtencionesEpisodiosCab,
    oDoAtencionesEpisodiosDet As DoAtencionesEpisodiosDet,
    oAtencionesEpisodiosDet As AtencionesEpisodiosDet,
    oDoAtencion As DOAtencion,
    oConexion As Connection,
    mi_opcion As sghOpciones
) As String

        Dim oRsTmp2 As New Recordset
        Dim mo_ReglasAdmision As New SIGHNegocios.ReglasAdmision
        Dim lnIdEpisodio As Long
        EpisodioClinicoActualizar = ""

        If mi_opcion = sghEliminar Then
                Set oRsTmp2 = AtencionesEpisodiosDetalleSeleccionarXpaciente(oDoAtencion.idPaciente, oConexion)
                oDoAtencionesEpisodiosDet.idAtencion = oDoAtencion.idAtencion
                oDoAtencionesEpisodiosDet.idEpisodio = oEpisodioClinico.idEpisodio
                oDoAtencionesEpisodiosDet.idPaciente = oDoAtencion.idPaciente
                If oAtencionesEpisodiosDet.Eliminar(oDoAtencionesEpisodiosDet) = False Then
                   EpisodioClinicoActualizar = oAtencionesEpisodiosDet.MensajeError: GoTo Terminar
                End If
                oRsTmp2.Filter = "idEpisodio=" & oEpisodioClinico.idEpisodio
                If oRsTmp2.RecordCount = 1 Then
                    oDoAtencionesEpisodiosCab.idEpisodio = oEpisodioClinico.idEpisodio
                    oDoAtencionesEpisodiosCab.idPaciente = oDoAtencion.idPaciente
                    oDoAtencionesEpisodiosCab.IdUsuarioAuditoria = 1
                    If oAtencionesEpisodiosCab.Eliminar(oDoAtencionesEpisodiosCab) = False Then
                       EpisodioClinicoActualizar = oAtencionesEpisodiosCab.MensajeError: GoTo Terminar
                    End If
                End If
        ElseIf mi_opcion = sghModificar Then
            If oEpisodioClinico.lbNuevoEpisodio = True Then
                Set oRsTmp2 = AtencionesEpisodiosDetalleSeleccionarXpaciente(oDoAtencion.idPaciente, oConexion)
                oRsTmp2.Filter = "idEpisodio=" & oEpisodioClinico.idEpisodio & " and idAtencion=" & oDoAtencion.idAtencion
                If oRsTmp2.RecordCount = 0 Then
                    Set oRsTmp2 = mo_ReglasAdmision.AtencionesEpisodiosCabeceraSeleccionarPorId(oDoAtencion.idPaciente, oConexion)
                    If oRsTmp2.RecordCount = 0 Then
                        lnIdEpisodio = 1
                    Else
                        oRsTmp2.MoveLast
                        lnIdEpisodio = oRsTmp2!idEpisodio + 1
                    End If
                    oRsTmp2.Close
                    oDoAtencionesEpisodiosCab.FechaApertura = oDoAtencion.FechaIngreso
                    If oEpisodioClinico.lbCierreEpisodio = True Then
                        oDoAtencionesEpisodiosCab.FechaCierre = oDoAtencion.fechaEgreso
                    End If
                    oDoAtencionesEpisodiosCab.idEpisodio = lnIdEpisodio
                    oDoAtencionesEpisodiosCab.idPaciente = oDoAtencion.idPaciente
                    oDoAtencionesEpisodiosCab.IdUsuarioAuditoria = 1
                    If oAtencionesEpisodiosCab.Insertar(oDoAtencionesEpisodiosCab) = False Then
                        EpisodioClinicoActualizar = oAtencionesEpisodiosCab.MensajeError: GoTo Terminar
                    End If
                    oDoAtencionesEpisodiosDet.idAtencion = oDoAtencion.idAtencion
                    oDoAtencionesEpisodiosDet.idEpisodio = lnIdEpisodio
                    oDoAtencionesEpisodiosDet.idPaciente = oDoAtencion.idPaciente
                    oDoAtencionesEpisodiosDet.IdUsuarioAuditoria = 1
                    If oAtencionesEpisodiosDet.Insertar(oDoAtencionesEpisodiosDet) = False Then
                        EpisodioClinicoActualizar = oAtencionesEpisodiosDet.MensajeError: GoTo Terminar
                    End If
                    Else
                    'Ya existe: Paciente/Episodio/N�Atencion
                    oDoAtencionesEpisodiosCab.idPaciente = oDoAtencion.idPaciente
                    oDoAtencionesEpisodiosCab.idEpisodio = oEpisodioClinico.idEpisodio
                    If oAtencionesEpisodiosCab.SeleccionarPorId(oDoAtencionesEpisodiosCab) = True Then
                        If oEpisodioClinico.lbCierreEpisodio = True Then
                            oDoAtencionesEpisodiosCab.FechaCierre = oDoAtencion.fechaEgreso
                        Else
                            oDoAtencionesEpisodiosCab.FechaCierre = 0
                        End If
                        oDoAtencionesEpisodiosCab.IdUsuarioAuditoria = 1
                        If oAtencionesEpisodiosCab.Modificar(oDoAtencionesEpisodiosCab) = False Then
                            EpisodioClinicoActualizar = oAtencionesEpisodiosCab.MensajeError: GoTo Terminar
                        End If
                    End If
                End If
            ElseIf oEpisodioClinico.lbCierreEpisodio = True And oEpisodioClinico.idEpisodio > 0 Then
                oDoAtencionesEpisodiosCab.idPaciente = oDoAtencion.idPaciente
                oDoAtencionesEpisodiosCab.idEpisodio = oEpisodioClinico.idEpisodio
                If oAtencionesEpisodiosCab.SeleccionarPorId(oDoAtencionesEpisodiosCab) = True Then
                    oDoAtencionesEpisodiosCab.FechaCierre = oDoAtencion.fechaEgreso
                    oDoAtencionesEpisodiosCab.IdUsuarioAuditoria = 1
                    If oAtencionesEpisodiosCab.Modificar(oDoAtencionesEpisodiosCab) = False Then
                        EpisodioClinicoActualizar = oAtencionesEpisodiosCab.MensajeError: GoTo Terminar
                    End If
                End If
            End If
        End If
        Set oRsTmp2 = Nothing
        Set mo_ReglasAdmision = Nothing
Terminar:
End Function


Function ModificarDiagnosticoPE(oDoAtencion As DOAtencion, oDiagnosticos As Collection, _
                             mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, lnIdTablaLISTBARITEMS As Long, _
                             lcNombrePc As String, lcObservacionesAuditoria As String, _
                             oEpisodioClinico As EpisodioClinico, ldFechaCita As Date) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oAtencion As New Atenciones
Dim bProcesoOK As Boolean
Dim oAtencionesDx As New AtencionesDiagnosticos, oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDoAtencionesEpisodiosCab As New DoAtencionesEpisodiosCab, oAtencionesEpisodiosCab As New AtencionesEpisodiosCab
Dim oDoAtencionesEpisodiosDet As New DoAtencionesEpisodiosDet, oAtencionesEpisodiosDet As New AtencionesEpisodiosDet
Dim oRsTmp As New Recordset
Dim oRsTmp1 As New Recordset
Dim lcCodigoNombre As String
Dim lnPrecioUnitario As Double
Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
Dim ml_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
Dim mo_ReglasArchivoClinico As New SIGHNegocios.ReglasArchivoClinico
Dim oBuscaCodigoNombre As New SIGHNegocios.ReglasComunes
Dim lcSql As String

    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oAtencion.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oAtencionesEpisodiosCab.Conexion = oConexion
    Set oAtencionesEpisodiosDet.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    
    
   
    'Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)   'ListBarItems.idListItem
    'Modificar Datos Adicionales
    
    'Agregar diagnosticos
    If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDx.MensajeError: GoTo Terminar
    End If
            
    
    'Episodio Clinico
  
    '
Terminar:
    If bProcesoOK Then
        ModificarDiagnosticoPE = True
        oConexion.CommitTrans
    Else
        ModificarDiagnosticoPE = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oAtencion = Nothing
    Set oAtencionesDx = Nothing
    Set oBuscaCodigoNombre = Nothing
    Set oDoCatalogoServicioHosp = Nothing
    Set ml_ReglasFacturacion = Nothing
    Set oRsTmp1 = Nothing
    Set oRsTmp = Nothing
    Set mo_ReglasArchivoClinico = Nothing
    Set oDoAtencionesEpisodiosCab = Nothing
    Set oAtencionesEpisodiosCab = Nothing
    Set oDoAtencionesEpisodiosDet = Nothing
    Set oAtencionesEpisodiosDet = Nothing
    Set oAtencionesDatosAdicionales = Nothing
End Function
Function AtencionesSeleccionaCitasPagadas(lnIdAtencion As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionaCitasPagadas"
        Set oParameter = .CreateParameter("@idAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionaCitasPagadas = oRecordset
   Set oCommand = Nothing
   Set oConexion = Nothing
Exit Function
ManejadorDeError:
   MsgBox Err.Description
End Function


Function AdmisionCEModificarAM(oDoAtencion As DOAtencion, oDiagnosticos As Collection, _
                             mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, lnIdTablaLISTBARITEMS As Long, _
                             lcNombrePc As String, lcObservacionesAuditoria As String, _
                             oEpisodioClinico As EpisodioClinico, ldFechaCita As Date, oDOSExBasiloscopia As DOSExBasiloscopia, ml_Basiloscopia As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oAtencion As New Atenciones
Dim oSExBasiloscopia As New SExBasiloscopia
Dim bProcesoOK As Boolean
Dim oAtencionesDx As New AtencionesDiagnosticos, oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDoAtencionesEpisodiosCab As New DoAtencionesEpisodiosCab, oAtencionesEpisodiosCab As New AtencionesEpisodiosCab
Dim oDoAtencionesEpisodiosDet As New DoAtencionesEpisodiosDet, oAtencionesEpisodiosDet As New AtencionesEpisodiosDet

Dim oRsTmp As New Recordset
Dim oRsTmp1 As New Recordset
Dim lcCodigoNombre As String
Dim lnPrecioUnitario As Double
Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
Dim ml_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
Dim mo_ReglasArchivoClinico As New SIGHNegocios.ReglasArchivoClinico
Dim oBuscaCodigoNombre As New SIGHNegocios.ReglasComunes
Dim lcSql As String
Dim orstBasiloscopia As ADODB.Recordset

    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oAtencion.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oAtencionesEpisodiosCab.Conexion = oConexion
    Set oAtencionesEpisodiosDet.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    Set oSExBasiloscopia.Conexion = oConexion
    oConexion.BeginTrans
    bProcesoOK = True
    
    
    '
    'Modificar atencion
    If lnIdTablaLISTBARITEMS = sghOpcionGalenHos.sghRegistroAtencionCE Then
        oDoAtencion.HoraEgreso = lcBuscaParametro.RetornaHoraServidorSQL
        oDoAtencion.fechaEgreso = ldFechaCita
    'Else
    '    oDoAtencion.HoraEgreso = "__/__"
    '    oDoAtencion.FechaEgreso = 0
    End If
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)   'ListBarItems.idListItem
    'Modificar Datos Adicionales
    
    If Not oAtencionesDatosAdicionales.Modificar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    'Agregar diagnosticos
    If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDx.MensajeError: GoTo Terminar
    End If
    
    If ml_Basiloscopia = 1 Then
    
        '  GR  16012018
         Set orstBasiloscopia = oSExBasiloscopia.ListarBasiloscopiaporCuenta(oDoAtencion.IdCuentaAtencion)
    
          'GR 04012018
         If orstBasiloscopia.Fields!Cant = 0 Then
    
            If Not oSExBasiloscopia.Insertar(oDOSExBasiloscopia) Then
                bProcesoOK = False: ms_MensajeError = oSExBasiloscopia.MensajeError: GoTo Terminar
            End If
    
         Else
    
             If Not oSExBasiloscopia.Modificar(oDOSExBasiloscopia) Then
                bProcesoOK = False: ms_MensajeError = oSExBasiloscopia.MensajeError: GoTo Terminar
            End If
    
         End If
    
    End If
    
    'Episodio Clinico
    If lnIdTablaLISTBARITEMS = sghOpcionGalenHos.sghRegistroAtencionCE Then
       ms_MensajeError = EpisodioClinicoActualizar(oEpisodioClinico, oDoAtencionesEpisodiosCab, oAtencionesEpisodiosCab, _
                                                   oDoAtencionesEpisodiosDet, oAtencionesEpisodiosDet, oDoAtencion, _
                                                   oConexion, sghModificar)
       If ms_MensajeError <> "" Then
          bProcesoOK = False: GoTo Terminar
       End If
    End If
    '
Terminar:
    If bProcesoOK Then
        AdmisionCEModificarAM = True
        oConexion.CommitTrans
    Else
        AdmisionCEModificarAM = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oAtencion = Nothing
    Set oAtencionesDx = Nothing
    Set oBuscaCodigoNombre = Nothing
    Set oDoCatalogoServicioHosp = Nothing
    Set oSExBasiloscopia = Nothing
    Set oDOSExBasiloscopia = Nothing
    Set ml_ReglasFacturacion = Nothing
    Set oRsTmp1 = Nothing
    Set oRsTmp = Nothing
    Set mo_ReglasArchivoClinico = Nothing
    Set oDoAtencionesEpisodiosCab = Nothing
    Set oAtencionesEpisodiosCab = Nothing
    Set oDoAtencionesEpisodiosDet = Nothing
    Set oAtencionesEpisodiosDet = Nothing
    Set oAtencionesDatosAdicionales = Nothing
End Function
Function RegistrarCuentasEmerHosp(ml_IdCuentaAtencion As Long, ml_idPaciente As Long) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    RegistrarCuentasEmerHosp = False
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "GenerarCuentasEmergHospi"
   
    Set oParameter = .CreateParameter("@idpaciente", adInteger, adParamInput, 0, ml_idPaciente): .Parameters.Append oParameter
    Set oParameter = .CreateParameter("@idcuentaatencion", adInteger, adParamInput, 0, ml_IdCuentaAtencion): .Parameters.Append oParameter
   
   .Execute
End With
 
   RegistrarCuentasEmerHosp = True
   ms_MensajeError = ""
   Set oCommand = Nothing
   Set oConexion = Nothing
 
Exit Function
ManejadorDeError:
   MsgBox Err.Description
Exit Function
End Function
Function RegistrarListaEspera(ml_IdCuentaAtencion As Long, ml_IdEspecialidad, Estado As Long) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    RegistrarListaEspera = False
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "GenerarListaEspera"
    Set oParameter = .CreateParameter("@idcuentaatencion", adInteger, adParamInput, 0, ml_IdCuentaAtencion): .Parameters.Append oParameter
    Set oParameter = .CreateParameter("@idespecialidad", adInteger, adParamInput, 0, ml_IdEspecialidad): .Parameters.Append oParameter
    Set oParameter = .CreateParameter("@estado", adInteger, adParamInput, 0, Estado): .Parameters.Append oParameter
   .Execute
End With
 
   RegistrarListaEspera = True
   ms_MensajeError = ""
   Set oCommand = Nothing
   Set oConexion = Nothing
 
Exit Function
ManejadorDeError:
   MsgBox Err.Description
Exit Function
End Function
Function AdmisionHospModEGRESO(oDOCuentaAtencion As DOCuentaAtencion, oDoAtencion As DOAtencion, _
                               oOcupaciones As Collection, oDiagnosticos As Collection, oProcedimientos As Collection, _
                               oExamenes As Collection, oNacimientos As Collection, _
                               lTipoAccionAdmision As sghTipoAccionEmergenciaYHospitalizacion, _
                               ldFechaEgresoMedicoAnterior As Date, lbPacienteNN As Boolean, lnIdTablaLISTBARITEMS As Long, _
                               lcNombrePc As String, lcObservacionesAuditoria As String, _
                               oRsEstancia As Recordset, lnIdNacimientoSeleccionado As Long, _
                               mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
                               lbElServicioEsObservacionDeEmergencia As Boolean, _
                               oEpisodioClinico As EpisodioClinico) As Boolean
Dim oConexion As New ADODB.Connection
Dim oPaciente As New Pacientes
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oCama As New Camas
Dim bProcesoOK As Boolean
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
Dim oAtencionDiagnostico As New AtencionesDiagnosticos
Dim oAtencionesNacimientos As New AtencionesNacimientos
Dim oFactOrdenesServicio As New FactOrdenServicio
Dim oDOfactOrdenesServicio As New DOFactOrdenServicio
Dim oFacturacionServicios As New FacturacionServicios
Dim oDOFacturacionServicios As New DOFacturacionServicios
Dim lcBuscaParametro As New SIGHDatos.Parametros
Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
Dim oFacturacionServicioPagos As New FacturacionServicioPagos
Dim oFacturacionServicioFinan As New FacturacionServicioFin
Dim oFactServicioPagos As New FactOrdenServicioPagos
Dim oDOCama As New DOCama
Dim oCamas As New Camas
Dim oDOCamasMovimientos As New DOCamasMovimientos
Dim oCamasMovimientos As New CamasMovimientos
Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
Dim oBuscaDiasPaciente As New SIGHDatos.Parametros
Dim oDoFactOrdenServ As New DoFactOrdenServ

Dim oDoFactOrdenServFUA As New DoFactOrdenServ
Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim oDOAtencionNacimiento As New DOAtencionNacimiento
Dim oDoAtencionesHijoMadre As New DoAtencionesHijoMadre, oAtencionesHijoMadre As New AtencionesHijoMadre
Dim oDoAtencionesEpisodiosCab As New DoAtencionesEpisodiosCab, oAtencionesEpisodiosCab As New AtencionesEpisodiosCab
Dim oDoAtencionesEpisodiosDet As New DoAtencionesEpisodiosDet, oAtencionesEpisodiosDet As New AtencionesEpisodiosDet
Dim lnIdServicio As Long: Dim lnPrecioUnitario As Double
Dim oRsTmp As New ADODB.Recordset
Dim oRsTmp1 As New Recordset
Dim oRsTmp2 As New Recordset
Dim oRsBoletaPagada As New Recordset
Dim lnIdtipoFinanciamiento As Long
Dim oReglasCaja As New SIGHNegocios.ReglasCaja
Dim lcCodigoNombre As String, lcHoraEstanciaMax As String
   Dim CodPrestacion As String

    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    'Chequea si hay Boleta  Activa, sino crear PAGO DE CONSULTA EMERGENCIA  (DEBB 27/04/2012)
    lnIdServicio = mo_ReglasFacturacion.ObtenerCodigoDeConsultaDeEmergencia()
    Set oRsBoletaPagada = oReglasCaja.CajaComprobantesPagoChequeaSiYaPago(oDoAtencion.IdCuentaAtencion, lnIdServicio, oConexion)
    If oRsBoletaPagada.RecordCount > 0 Then
       lnIdServicio = 0
    End If
    oRsBoletaPagada.Close
    '
    Set oAtencion.Conexion = oConexion
    Set oCuentaAtencion.Conexion = oConexion
    Set oCama.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oEstanciaHospitalaria.Conexion = oConexion
    Set oAtencionDiagnostico.Conexion = oConexion
    Set oAtencionesNacimientos.Conexion = oConexion
    Set oAtencionesHijoMadre.Conexion = oConexion
    Set oFactOrdenesServicio.Conexion = oConexion
    Set oFacturacionServicios.Conexion = oConexion
    Set oFacturacionServicioPagos.Conexion = oConexion
    Set oFacturacionServicioFinan.Conexion = oConexion
    Set oFacturacionServicioDespacho.Conexion = oConexion
    Set oFactServicioPagos.Conexion = oConexion
    Set oCamas.Conexion = oConexion
    Set oCamasMovimientos.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    Set oAtencionesEpisodiosCab.Conexion = oConexion
    Set oAtencionesEpisodiosDet.Conexion = oConexion
    
    oConexion.BeginTrans
    bProcesoOK = True
    lcHoraEstanciaMax = lcBuscaParametro.SeleccionaFilaParametro(201)
    
    'Modificar atencion
    If Not oAtencion.Modificar(oDoAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
    End If
    '
    Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.idAtencion, "Atenciones", oConexion, lnIdTablaLISTBARITEMS, lcNombrePc, lcObservacionesAuditoria)  'ListBarItems.idListItem
    '
    If sighEntidades.EsFecha(oDoAtencion.fechaEgreso, "DD/MM/AAAA") Then
       oDOCuentaAtencion.IdEstado = sghEstadoCuenta.sghConAltaMedica
    End If
'    oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
    oDOCuentaAtencion.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
        bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
    End If
    '
    If oDoAtencion.IdEstadoAtencion = sghEstadoTabla.sghAnulado Then
        'Eliminar Id paciente de las camas ocupadas
        If oDoAtencion.idTipoServicio = sghHospitalizacion Or oDoAtencion.idTipoServicio = sghEmergenciaObservacion Then
            If Not oCama.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
                bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
            End If
        End If
    Else
        If Not oCama.ActualizarIdPaciente(oDoAtencion.idPaciente, oDoAtencion.IdCamaEgreso) Then
            bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
        End If
    End If
    
    'Agregar diagnosticos
    If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDx.MensajeError: GoTo Terminar
    End If
    
    'Modificar estancias hospitalaria solo si la cuenta aun esta abierta
    If oDOCuentaAtencion.IdEstado = sghEstadoCuenta.sghAbierto Or oDOCuentaAtencion.IdEstado = sghEstadoCuenta.sghConAltaMedica Then
        If Not oEstanciaHospitalaria.ActualizarEstanciaHospitalaria(oOcupaciones, oDoAtencion) Then
            bProcesoOK = False: ms_MensajeError = oEstanciaHospitalaria.MensajeError: GoTo Terminar
        End If
    End If
    
    'Actualizar ocupacion o desocupacion de cama
'    If oDoAtencion.idTipoServicio = sghHospitalizacion Or lbElServicioEsObservacionDeEmergencia = True Then
'        If Not oCama.ActualizarIdPaciente(oDoAtencion.idPaciente, ObtenerUltimaCamaOcupada(oDoAtencion.IdCamaEgreso, oOcupaciones, oDOCuentaAtencion.idEstado)) Then
'            bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
'        End If
'    End If
    
   ' If oDoAtencion.idTipoServicio = sghHospitalizacion Then
        'Agregar nacimientos
        If Not oAtencionesNacimientos.ActualizarNacimientosAtencion(oNacimientos, oDoAtencion.idAtencion) Then
            bProcesoOK = False: ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
        End If
   ' End If
    
    
    
 
    
    
    '***************daniel barrantes**************
    '***************Si el Paciente tiene ALTA MEDICA se genera
    '***************un SERVICIO a su CUENTA por los 'DIAS DE ESTANCIA'
    If sighEntidades.EsFecha(oDoAtencion.fechaEgreso, "DD/MM/AAAA") Then
        'Desocupa cama
        If oDoAtencion.idTipoServicio = sghHospitalizacion Then
           If lcBuscaParametro.SeleccionaFilaParametro(213) = "1" Then
                If Not oCama.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
                    bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
                End If
           End If
        ElseIf lcBuscaParametro.SeleccionaFilaParametro(214) = "1" Then
                If Not oCama.ActualizarIdPaciente(oDoAtencion.idPaciente, 0) Then
                    bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
                End If
        End If
        'Genera Facturacion por ESTADIA
        If ldFechaEgresoMedicoAnterior <> oDoAtencion.fechaEgreso Then
            Dim lnDiasEstancia As Integer: Dim lnHorasEstancia As Integer
            Dim lcCodServicio As String
            Dim lbEliminaConsultaEmerg As Boolean
            lbEliminaConsultaEmerg = False
            
            'Dias de Estancia
            '19062017
            lnDiasEstancia = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oDoAtencion.FechaIngreso, oDoAtencion.HoraIngreso, oDoAtencion.fechaEgreso, oDoAtencion.HoraEgreso, lcHoraEstanciaMax)
            If lnDiasEstancia = 0 Then
             lnDiasEstancia = 1
            End If
            'Horas de Estancia
            lnHorasEstancia = sighEntidades.HorasDelPacienteEnHospitalizacionEmergencia(oDoAtencion.FechaIngreso, oDoAtencion.HoraIngreso, oDoAtencion.fechaEgreso, oDoAtencion.HoraEgreso)
            
            'Codigo Servicio
            If oDoAtencion.idTipoServicio = sghHospitalizacion Then
               'lcCodServicio = "99221"
               lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(202))
            ElseIf lnHorasEstancia < 12 Then   'Emergencia Menor a 12 horas
               'lcCodServicio = "99234"
               lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(203))
               If oDoAtencion.idFuenteFinanciamiento = 4 Then  'solo SOAT
                  lbEliminaConsultaEmerg = True
               End If
            ElseIf lnHorasEstancia <= 24 Then  'Emergencia Entre 12 y 24 horas
               'lcCodServicio = "99235"
               lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(204))
               If oDoAtencion.idFuenteFinanciamiento = 4 Then  'solo SOAT
                  lbEliminaConsultaEmerg = True
               End If
            Else                               'Emergencia >24 horas
               'lcCodServicio = "99235"
               lnIdServicio = Val(lcBuscaParametro.SeleccionaFilaParametro(204))
               If oDoAtencion.idFuenteFinanciamiento = 4 Then  'solo SOAT
                  lbEliminaConsultaEmerg = True
               End If
            End If
            
            If lnIdServicio > 0 Then
                'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion
                Set oRsTmp = mo_ReglasFacturacion.FactOrdenServicioFiltraPorIdCuenta(oDoAtencion.IdCuentaAtencion)
                If oRsTmp.RecordCount > 0 Then
                    oRsTmp.MoveFirst
                    Do While Not oRsTmp.EOF
                        If oRsTmp.Fields!IdPuntoCarga = 9 Then
                            '**********solo Hospitalizacion
                            oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                            oDoFacturacionServicioFinanc.idorden = oRsTmp.Fields!idorden
                            oDoFacturacionServicioDesp.idorden = oRsTmp.Fields!idorden
                            Set oRsTmp1 = mo_ReglasFacturacion.FactOrdenServicioPagosSeleccionarPorIdOrden(oRsTmp.Fields!idorden, oConexion)
                            If oRsTmp1.RecordCount > 0 Then
                            If oRsTmp1.Fields!IdEstadoFacturacion = 1 Then
                                    oDOFactOrdenServicioPagos.idorden = oRsTmp1.Fields!idorden
                                    oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp1.Fields!idOrdenPago
                                    oDoFacturacionServicioPagos.idOrdenPago = oRsTmp1.Fields!idOrdenPago
                                    If Not oFacturacionServicioPagos.Eliminar(oDoFacturacionServicioPagos) Then
                                    bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                                    End If
                                    If Not oFactServicioPagos.Eliminar(oDOFactOrdenServicioPagos) Then
                                    bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                                    End If
                            End If
                            End If
                            oDoFacturacionServicioFinanc.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                                bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                            End If
                            oDoFacturacionServicioDesp.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                                bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                            End If
                            oDoFactOrdenServ.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                            If Not oFactOrdenesServicio.Eliminar(oDoFactOrdenServ) Then
                                bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                            End If
                        ElseIf oRsTmp.Fields!IdPuntoCarga = 10 Then
                            '*********solo Emergencia
                            If lbEliminaConsultaEmerg = True And oRsTmp.Fields!idproducto = Val(lcBuscaParametro.SeleccionaFilaParametro(202)) Then
                                'Consulta Emergencia/Solo SOAT
                                oDoFacturacionServicioFinanc.idorden = oRsTmp.Fields!idorden
                                oDoFacturacionServicioFinanc.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                                If Not oFacturacionServicioFinan.SeleccionarPorId(oDoFacturacionServicioFinanc) Then
                                bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                                End If
                                oDoFacturacionServicioFinanc.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                                If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                                bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                                End If
                                oDoFactOrdenServ.idorden = oRsTmp.Fields!idorden
                                If Not oFactOrdenesServicio.SeleccionarPorId(oDoFactOrdenServ) Then
                                bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                                End If
                                oDoFactOrdenServ.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                                oDoFactOrdenServ.IdEstadoFacturacion = 9   'Anulado
                                If Not oFactOrdenesServicio.Modificar(oDoFactOrdenServ) Then
                                bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                                End If
                            End If
                        End If
                        oRsTmp.MoveNext
                    Loop
                End If
                oRsTmp.Close
                lnIdtipoFinanciamiento = oDoAtencion.IdFormaPago
                'Crear orden de servicio
                With oDoFactOrdenServ
                    .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                    .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
                    .IdServicioPaciente = oDoAtencion.IdServicioEgreso
                    .IdEstadoFacturacion = 1               'Registrado
                    .idPaciente = oDoAtencion.idPaciente
                    .IdPuntoCarga = IIf(oDoAtencion.idTipoServicio = sghHospitalizacion, 9, 10)
                    .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                    .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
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
                    .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                    .IdEstadoFacturacion = 1   'Registrado
                    .idorden = oDoFactOrdenServ.idorden
                    .idUsuario = oDoAtencion.IdUsuarioAuditoria
                    .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                End With
                If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
                    bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                End If
                End If
                oRsEstancia.MoveFirst
                Do While Not oRsEstancia.EOF
                    'Crear Detalle de servicio
                    With oDoFacturacionServicioDesp
                        .cantidad = oRsEstancia.Fields!CantidadEstancia
                        .idorden = oDoFactOrdenServ.idorden
                        .idproducto = oRsEstancia.Fields!idproducto
                        .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                        .Precio = oRsEstancia.Fields!PrecioEstancia
                        .total = Round(oRsEstancia.Fields!CantidadEstancia * oRsEstancia.Fields!PrecioEstancia, 2)
                        .idReceta = 0
                    End With
                    If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                           bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                    End If
                    If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
                       '***********Contado ***********
                       With oDoFacturacionServicioPagos
                           .cantidad = oRsEstancia.Fields!CantidadEstancia
                           .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                           .idproducto = oRsEstancia.Fields!idproducto
                           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                           .Precio = oRsEstancia.Fields!PrecioEstancia
                           .total = Round(oRsEstancia.Fields!CantidadEstancia * oRsEstancia.Fields!PrecioEstancia, 2)
                       End With
                       If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                           bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                       End If
                    Else
                       '***********Sis,Soat,exoneracion, convenio ***********
                       With oDoFacturacionServicioFinanc
                           .CantidadFinanciada = oRsEstancia.Fields!CantidadEstancia
                           .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                           .idorden = oDoFactOrdenServ.idorden
                           .idproducto = oRsEstancia.Fields!idproducto
                           .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                           .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                           .IdUsuarioAutoriza = oDoAtencion.IdUsuarioAuditoria
                           .PrecioFinanciado = oRsEstancia.Fields!PrecioEstancia
                           .TotalFinanciado = Round(oRsEstancia.Fields!CantidadEstancia * oRsEstancia.Fields!PrecioEstancia, 2)
                           .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
                       End With
                       If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
                           bProcesoOK = False: GoTo Terminar
                       End If
                    End If
                    oRsEstancia.MoveNext
                Loop
            End If
        End If
        
        'PJLLE 01042017
        'If oDoAtencion.idFuenteFinanciamiento = 3 And oDoAtencion.idTipoServicio = sghEmergenciaConsultorios Then
        If lcBuscaParametro.SeleccionaFilaParametro(374) = "S" Then
            With oDoFactOrdenServFUA
                    .FechaCreacion = oDoAtencion.FechaIngreso                   'lcBuscaParametro.RetornaFechaHoraServidorSQL()
                    .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
                    .IdServicioPaciente = oDoAtencion.IdServicioEgreso
                    .IdEstadoFacturacion = 1               'Registrado
                    .idPaciente = oDoAtencion.idPaciente
                    .IdPuntoCarga = IIf(oDoAtencion.idTipoServicio = sghHospitalizacion, 1, 10)
                    .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                    .idFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
                    .idUsuario = oDoAtencion.IdUsuarioAuditoria
                    .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
                    .fechaDespacho = .FechaCreacion
                    .IdUsuarioDespacho = oDoAtencion.IdUsuarioAuditoria
                    
                End With

                If oDoAtencion.idFuenteFinanciamiento = 3 Then
                
                If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios And oDoAtencion.idFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS Then
                
                    CodPrestacion = oFactOrdenesServicio.ValidarCodPrestacion(oDoFactOrdenServFUA)
                    If CodPrestacion <> "" Then
                        mo_DoAtencionDatosAdicionales.FuaCodigoPrestacion = CodPrestacion
                    End If
                    
                    If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios And mo_DoAtencionDatosAdicionales.FuaCodigoPrestacion = "063" Then
                    'lnDiasEstancia = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oDoAtencion.FechaIngreso, oDoAtencion.HoraIngreso, oDoAtencion.fechaEgreso, oDoAtencion.HoraEgreso, lcHoraEstanciaMax)
                                                        
                        If Not oFactOrdenesServicio.generaAtencionObservacion(oDoFactOrdenServFUA) And oDoAtencion.idFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS Then
                        bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                        End If
                End If
                Else
                
                If oDoAtencion.idTipoServicio = sghHospitalizacion Then
                        CodPrestacion = oFactOrdenesServicio.ValidarCodPrestacionHosp(oDoFactOrdenServFUA)
                        If CodPrestacion <> "" Then
                        mo_DoAtencionDatosAdicionales.FuaCodigoPrestacion = CodPrestacion
                        End If
                        lnDiasEstancia = oBuscaDiasPaciente.DiasDelPacienteEnHospitalizacionEmergencia1(oDoAtencion.FechaIngreso, oDoAtencion.HoraIngreso, oDoAtencion.fechaEgreso, oDoAtencion.HoraEgreso, lcHoraEstanciaMax)
                        If Not oFactOrdenesServicio.generaAtencionEnfermeria(oDoFactOrdenServFUA, lnDiasEstancia) And oDoAtencion.idFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS Then
                        bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                        End If
                End If
                
                End If
            Else
                If oDoAtencion.idTipoServicio = sghEmergenciaConsultorios And oDoAtencion.idFuenteFinanciamiento <> 3 Then
                
                If Not oFactOrdenesServicio.ValidarAdmisionEmergencia(oDoFactOrdenServFUA) Then
                        bProcesoOK = False: GoTo Terminar
                    End If
                End If
            End If
        End If
    End If
    
    
    '
    '-----Chequea Si la "Cama de Egreso" no pertenece al "Servicio de Egreso"
    '-----de ser asi la "cama" pasar�  al "servicio" como PRESTAMO en forma automatica
    If oDoAtencion.IdCamaEgreso > 0 Then
        oDOCama.IdCama = oDoAtencion.IdCamaEgreso
        If Not oCamas.SeleccionarPorId(oDOCama) Then
            bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
        End If
        If oDOCama.IdServicioUbicacionActual <> oDoAtencion.IdServicioEgreso Then
           oDOCama.IdServicioUbicacionActual = oDoAtencion.IdServicioEgreso
           oDOCama.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamas.Modificar(oDOCama) Then
                bProcesoOK = False: ms_MensajeError = oCamas.MensajeError: GoTo Terminar
           End If
           oDOCamasMovimientos.IdCama = oDOCama.IdCama
           oDOCamasMovimientos.IdFechaIngreso = lcBuscaParametro.RetornaFechaHoraServidorSQL
           oDOCamasMovimientos.IdServicio = oDOCama.IdServicioUbicacionActual
           oDOCamasMovimientos.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
           If Not oCamasMovimientos.Insertar(oDOCamasMovimientos) Then
                bProcesoOK = False: ms_MensajeError = oCamasMovimientos.MensajeError: GoTo Terminar
           End If
        End If
    End If
    '
    '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento
    '****Asocia la Cuenta de la madre con la cuenta con el hijo..................tabla: AtencionesHijoMadre
    If oAtencionesNacimientos.AsignaNULLidPacienteNacido(oDoAtencion.idPaciente) = False Then
       bProcesoOK = False: ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
    End If
    oDoAtencionesHijoMadre.idAtencion = oDoAtencion.idAtencion
    oDoAtencionesHijoMadre.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
    If oAtencionesHijoMadre.Eliminar(oDoAtencionesHijoMadre) = False Then
       bProcesoOK = False: ms_MensajeError = oAtencionesHijoMadre.MensajeError: GoTo Terminar
    End If
    If lnIdNacimientoSeleccionado > 0 Then
       Dim lnIdAtencionMadre As Long
       oDOAtencionNacimiento.idNacimiento = lnIdNacimientoSeleccionado
       If oAtencionesNacimientos.SeleccionarPorId(oDOAtencionNacimiento) = True Then
          lnIdAtencionMadre = oDOAtencionNacimiento.idAtencion
          oDOAtencionNacimiento.idPacienteNacido = oDoAtencion.idPaciente
          oDOAtencionNacimiento.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
          If oAtencionesNacimientos.Modificar(oDOAtencionNacimiento) = True Then
             bProcesoOK = False: ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
          End If
          oDoAtencionesHijoMadre.idAtencion = oDoAtencion.idAtencion
          If oAtencionesHijoMadre.SeleccionarPorId(oDoAtencionesHijoMadre) = True Then
               oDoAtencionesHijoMadre.idAtencionMadre = lnIdAtencionMadre
               oDoAtencionesHijoMadre.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
               If oAtencionesHijoMadre.Modificar(oDoAtencionesHijoMadre) = True Then
                  bProcesoOK = False: ms_MensajeError = oAtencionesHijoMadre.MensajeError: GoTo Terminar
               End If
          Else
               oDoAtencionesHijoMadre.idAtencion = oDoAtencion.idAtencion
               oDoAtencionesHijoMadre.idAtencionMadre = lnIdAtencionMadre
               oDoAtencionesHijoMadre.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
               If oAtencionesHijoMadre.Insertar(oDoAtencionesHijoMadre) = True Then
                  bProcesoOK = False: ms_MensajeError = oAtencionesHijoMadre.MensajeError: GoTo Terminar
               End If
          End If
       End If
    End If

    'datos adicionales
    mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
    
    If Not oAtencionesDatosAdicionales.Modificar(mo_DoAtencionDatosAdicionales) Then
        bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
    End If
    If mo_DoAtencionDatosAdicionales.idSiaSis > 0 Then
       Call mo_ReglasSeguridad.AuditoriaAgregarV(oDoAtencion.IdUsuarioAuditoria, "M", oDoAtencion.IdCuentaAtencion, "FUA", oConexion, 1345, lcNombrePc, "Cod.Prestacion FUA: " & mo_DoAtencionDatosAdicionales.FuaCodigoPrestacion & " N� Cuenta: " & oDoAtencion.IdCuentaAtencion)
    End If
    'Episodio Clinico
    If sighEntidades.EsFecha(oDoAtencion.fechaEgreso, "DD/MM/AAAA") Then
       ms_MensajeError = EpisodioClinicoActualizar(oEpisodioClinico, oDoAtencionesEpisodiosCab, oAtencionesEpisodiosCab, _
                                                   oDoAtencionesEpisodiosDet, oAtencionesEpisodiosDet, oDoAtencion, _
                                                   oConexion, sghModificar)
       If ms_MensajeError <> "" Then
          bProcesoOK = False: GoTo Terminar
       End If
    End If
    '
    ms_MensajeError = ""
    '
Terminar:

    If bProcesoOK Then
        AdmisionHospModEGRESO = True
        oConexion.CommitTrans
    Else
        If Err.Description <> "" Then
           ms_MensajeError = Err.Description
        End If
        AdmisionHospModEGRESO = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oRsBoletaPagada = Nothing
    Set oConexion = Nothing
    Set oPaciente = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oCama = Nothing
    Set oAtencionesDx = Nothing
    Set oEstanciaHospitalaria = Nothing
    Set oAtencionDiagnostico = Nothing
    Set oAtencionesNacimientos = Nothing
    Set oFactOrdenesServicio = Nothing
    Set oDOfactOrdenesServicio = Nothing
    Set oFacturacionServicios = Nothing
    Set oDOFacturacionServicios = Nothing
    Set lcBuscaParametro = Nothing
    Set oFacturacionServicioDespacho = Nothing
    Set oFacturacionServicioPagos = Nothing
    Set oFacturacionServicioFinan = Nothing
    Set oFactServicioPagos = Nothing
    Set oDOCama = Nothing
    Set oCamas = Nothing
    Set oDOCamasMovimientos = Nothing
    Set oCamasMovimientos = Nothing
    Set oDoCatalogoServicioHosp = Nothing
    Set oBuscaDiasPaciente = Nothing
    Set oDoFactOrdenServ = Nothing
    Set oDoFacturacionServicioPagos = Nothing
    Set oDoFacturacionServicioFinanc = Nothing
    Set oDoFacturacionServicioDesp = Nothing
    Set oDoFactOrdenServFUA = Nothing
    Set oDOFactOrdenServicioPagos = Nothing
    Set oRsTmp = Nothing
    Set oRsTmp1 = Nothing
    Set oRsTmp2 = Nothing
    Set oAtencionesDatosAdicionales = Nothing
    Set oDOAtencionNacimiento = Nothing
    Set oDoAtencionesHijoMadre = Nothing
    Set oAtencionesHijoMadre = Nothing
    Set oDoAtencionesEpisodiosCab = Nothing
    Set oAtencionesEpisodiosCab = Nothing
    Set oDoAtencionesEpisodiosDet = Nothing
    Set oAtencionesEpisodiosDet = Nothing
End Function

'CREADO POR MARIO 21/03/14

Function AtencionesTiempoCE(lcAnio As String) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesTiempoAtencionCE"
        Set oParameter = .CreateParameter("@Anio", adInteger, adParamInput, 0, Val(lcAnio)): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesTiempoCE = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

'CREADO POR MARIO 02/04/2014

Function UsuarioPC(lnIdAtencion As Long) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesUsuarioPC"
        Set oParameter = .CreateParameter("@Atencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set UsuarioPC = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Sub his_historicoAtencionesEliminarTodas(oConexion As Connection)
On Error GoTo ManejadorDeError
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "his_historicoAtencionesEliminarTodas"
        .Execute
   End With
   Set oCommand = Nothing
   Exit Sub
ManejadorDeError:
    MsgBox Err.Description
End Sub


Function AtencionesDatosAdicionalesSeleccionarXidAtencion(lnIdAtencion As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDatosAdicionalesSeleccionarXidAtencion"
        Set oParameter = .CreateParameter("@lnIdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesDatosAdicionalesSeleccionarXidAtencion = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

'Franklin Cachay 06/03/2014 --- Modulo de Enfermerias
Function Enfermeria_CatalogoDominiosSeleccionar(oConexion As ADODB.Connection) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Set Enfermeria_CatalogoDominiosSeleccionar = Nothing

    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_CatalogoDominiosSeleccionar"
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_CatalogoDominiosSeleccionar = oRsTmp
    
    Set oRsTmp = Nothing
    Set oCommand = Nothing
End Function

Function Enfermeria_CatalogoVariablesSeleccionar(oConexion As ADODB.Connection) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Set Enfermeria_CatalogoVariablesSeleccionar = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_CatalogoVariablesSeleccionar"
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_CatalogoVariablesSeleccionar = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
End Function

Function Enfermeria_TotalDatosGrafico(oConexion As ADODB.Connection) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Set Enfermeria_TotalDatosGrafico = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_TotalDatosGrafico"
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_TotalDatosGrafico = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
End Function

Function Enfermeria_VariablesComboSeleccionarValores(oConexion As ADODB.Connection, lnIdVariable As Long) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_VariablesComboSeleccionarValores = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_VariablesComboSeleccionarValores"
         Set oParameter = .CreateParameter("@IdVariable", adInteger, adParamInput, 0, lnIdVariable): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_VariablesComboSeleccionarValores = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function Enfermeria_ConsultarUltimaVisita(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_ConsultarUltimaVisita = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_ConsultarUltimaVisita"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_ConsultarUltimaVisita = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function Enfermeria_ConsultarDatosActualesPaciente(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_ConsultarDatosActualesPaciente = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_ConsultarDatosActualesPaciente"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_ConsultarDatosActualesPaciente = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function EnfermeriaCargarDatosPacientePorVisita(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long, lnIdVisita As Integer) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set EnfermeriaCargarDatosPacientePorVisita = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "EnfermeriaCargarDatosPacientePorVisita"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdVisita", adInteger, adParamInput, 0, lnIdVisita): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set EnfermeriaCargarDatosPacientePorVisita = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function Enfermeria_CatalogoVisitas(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_CatalogoVisitas = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_CatalogoVisitas"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_CatalogoVisitas = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function EnfermeriaCargarDatosVariablePorVisita(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long, lnIdVisita As Integer) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set EnfermeriaCargarDatosVariablePorVisita = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "EnfermeriaCargarDatosVariablePorVisita"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdVisita", adInteger, adParamInput, 0, lnIdVisita): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set EnfermeriaCargarDatosVariablePorVisita = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function EnfermeriaDatosComboPorVisita(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long, lnIdVisita As Integer) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set EnfermeriaDatosComboPorVisita = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "EnfermeriaDatosComboPorVisita"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdVisita", adInteger, adParamInput, 0, lnIdVisita): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set EnfermeriaDatosComboPorVisita = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function Enfermeria_ConsultaValoresVariableGrafico(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long, lnIdVariable As Integer, lnIdVisita As Integer) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_ConsultaValoresVariableGrafico = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_ConsultaValoresVariableGrafico"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdVariable", adInteger, adParamInput, 0, lnIdVariable): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdVisita", adInteger, adParamInput, 0, lnIdVisita): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_ConsultaValoresVariableGrafico = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function


Function EnfermeriaVisitasAgregar(oDOEnfermeria_Visitas As DOEnfermeria_Visitas, oRsDatosEnfermeriaVariables As Recordset, oRsDatosEnfDatosValoresCombo As Recordset, oRsEnfermeriaTratamientoDosis As Recordset) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oEnfermeria_Visitas As New Enfermeria_Visitas
    Dim oEnfermeria_Variables As New Enfermeria_Variables, oDOEnfermeria_Variables As New DOEnfermeria_Variables
    Dim oEnfermeria_ValoresCombo As New Enfermeria_ValoresCombo, oDoEnfermeria_ValoresCombo As New DoEnfermeria_ValoresCombo
    Dim oEnfermeria_TratamientoDosis As New Enfermeria_TratamientoDosis, oDOEnfermeria_TratamientoDosis As New DOEnfermeria_TratamientoDosis
       
    Dim orsTemp As New ADODB.Recordset
    EnfermeriaVisitasAgregar = False
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    '
    oConexion.BeginTrans
    '
    Set oEnfermeria_Visitas.Conexion = oConexion
    Set oEnfermeria_Variables.Conexion = oConexion
    Set oEnfermeria_ValoresCombo.Conexion = oConexion
    Set oEnfermeria_TratamientoDosis.Conexion = oConexion

    If Not oEnfermeria_Visitas.Insertar(oDOEnfermeria_Visitas) Then
        ms_MensajeError = oEnfermeria_Visitas.MensajeError: GoTo ErrCeAgr
    End If
    'Inserta los datos de las variables
    If oRsDatosEnfermeriaVariables.RecordCount > 0 Then
        oRsDatosEnfermeriaVariables.MoveFirst
        Do While Not oRsDatosEnfermeriaVariables.EOF
           oDOEnfermeria_Variables.IdCuentaAtencion = oDOEnfermeria_Visitas.IdCuentaAtencion
           oDOEnfermeria_Variables.IdUsuarioAuditoria = oDOEnfermeria_Visitas.IdUsuarioAuditoria
           oDOEnfermeria_Variables.IdVisita = oDOEnfermeria_Visitas.IdVisita
           oDOEnfermeria_Variables.IdVariable = oRsDatosEnfermeriaVariables.Fields!IdVariable
           oDOEnfermeria_Variables.VariableDato = IIf(IsNull(oRsDatosEnfermeriaVariables.Fields!VariableDato), "", oRsDatosEnfermeriaVariables.Fields!VariableDato)
           If Not oEnfermeria_Variables.Insertar(oDOEnfermeria_Variables) Then
             ms_MensajeError = oEnfermeria_Variables.MensajeError: GoTo ErrCeAgr
           End If
           oRsDatosEnfermeriaVariables.MoveNext
        Loop
    End If
    'Inserta los datos de la variable combo
    If oRsDatosEnfDatosValoresCombo.RecordCount > 0 Then
        oRsDatosEnfDatosValoresCombo.MoveFirst
        Do While Not oRsDatosEnfDatosValoresCombo.EOF
           oDoEnfermeria_ValoresCombo.IdCuentaAtencion = oDOEnfermeria_Visitas.IdCuentaAtencion
           oDoEnfermeria_ValoresCombo.IdVisita = oDOEnfermeria_Visitas.IdVisita
           oDoEnfermeria_ValoresCombo.IdVariable = oRsDatosEnfDatosValoresCombo.Fields!IdVariable
           oDoEnfermeria_ValoresCombo.IdValorCombo = oRsDatosEnfDatosValoresCombo.Fields!IdValorCombo
           oDoEnfermeria_ValoresCombo.IdUsuarioAuditoria = oDOEnfermeria_Visitas.IdUsuarioAuditoria
           If Not oEnfermeria_ValoresCombo.Insertar(oDoEnfermeria_ValoresCombo) Then
             ms_MensajeError = oEnfermeria_ValoresCombo.MensajeError: GoTo ErrCeAgr
           End If
           oRsDatosEnfDatosValoresCombo.MoveNext
        Loop
    End If
    
     'Inserta los datos de medicamentos de la visita
    If oRsEnfermeriaTratamientoDosis.RecordCount > 0 Then
        oRsEnfermeriaTratamientoDosis.MoveFirst
        Do While Not oRsEnfermeriaTratamientoDosis.EOF
           oDOEnfermeria_TratamientoDosis.IdCuentaAtencion = oRsEnfermeriaTratamientoDosis.Fields!IdCuentaAtencion
           oDOEnfermeria_TratamientoDosis.IdVisita = oRsEnfermeriaTratamientoDosis.Fields!IdVisita
           oDOEnfermeria_TratamientoDosis.IdDiaVisita = oRsEnfermeriaTratamientoDosis.Fields!IdDiaVisita
           oDOEnfermeria_TratamientoDosis.idReceta = oRsEnfermeriaTratamientoDosis.Fields!idReceta
           oDOEnfermeria_TratamientoDosis.idItem = oRsEnfermeriaTratamientoDosis.Fields!idItem
           If Not IsNull(oRsEnfermeriaTratamientoDosis.Fields!Dosis) Then
                oDOEnfermeria_TratamientoDosis.Dosis = oRsEnfermeriaTratamientoDosis.Fields!Dosis
           Else
                If Not IsNull(oRsEnfermeriaTratamientoDosis.Fields!DatoProrenata) Then
                    oDOEnfermeria_TratamientoDosis.DatoProrenata = oRsEnfermeriaTratamientoDosis.Fields!DatoProrenata
                End If
           End If
           If Not oEnfermeria_TratamientoDosis.Insertar(oDOEnfermeria_TratamientoDosis) Then
             ms_MensajeError = oEnfermeria_TratamientoDosis.MensajeError: GoTo ErrCeAgr
           End If
           
           'Consultar si la dosificacion esta completa para cambiar estado
            If Not IsNull(oRsEnfermeriaTratamientoDosis.Fields!Dosis) Then
                 Set orsTemp = Enfermeria_ConsultarTotalDosificadoMedicamento(oConexion, oRsEnfermeriaTratamientoDosis.Fields!idReceta, oRsEnfermeriaTratamientoDosis.Fields!idItem)
                 If orsTemp.RecordCount > 0 Then
                     If orsTemp.Fields!cantidaddespachada = orsTemp.Fields!CantidadDosificada Then
                         If Not Enfermeria_RecDetalleModificarEstadoConcluido(oConexion, oRsEnfermeriaTratamientoDosis.Fields!idReceta, oRsEnfermeriaTratamientoDosis.Fields!idItem) Then
                         End If
                     End If
                 End If
            Else
                 If Not IsNull(oRsEnfermeriaTratamientoDosis.Fields!DatoProrenata) Then
                     Set orsTemp = Enfermeria_ConsultarTotalDosificadoProrenata(oConexion, oRsEnfermeriaTratamientoDosis.Fields!idReceta, oRsEnfermeriaTratamientoDosis.Fields!idItem)
                     If orsTemp.RecordCount > 0 Then
                         If orsTemp.Fields!cantidaddespachada <= orsTemp.Fields!CantidadDosificada Then
                             If Not Enfermeria_RecDetalleModificarEstadoConcluido(oConexion, oRsEnfermeriaTratamientoDosis.Fields!idReceta, oRsEnfermeriaTratamientoDosis.Fields!idItem) Then
                             End If
                         End If
                     End If
                 End If
            End If
            oRsEnfermeriaTratamientoDosis.MoveNext
        Loop
    End If
    
    

    EnfermeriaVisitasAgregar = True
    oConexion.Close
ErrCeAgr:
'Resume
    If EnfermeriaVisitasAgregar = True Then
       oConexion.CommitTrans
    Else
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oEnfermeria_Visitas = Nothing
    Set oEnfermeria_Variables = Nothing
    Set oDOEnfermeria_Variables = Nothing
    Set oEnfermeria_ValoresCombo = Nothing
    Set oDoEnfermeria_ValoresCombo = Nothing
End Function

Function EnfermeriaVisitasModificar(oDOEnfermeria_Visitas As DOEnfermeria_Visitas, oRsDatosEnfermeriaVariables As Recordset, oRsDatosEnfDatosValoresCombo As Recordset, oRsEnfermeriaTratamientoDosis As Recordset) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oEnfermeria_Visitas As New Enfermeria_Visitas
    Dim oEnfermeria_Variables As New Enfermeria_Variables, oDOEnfermeria_Variables As New DOEnfermeria_Variables
    Dim oEnfermeria_ValoresCombo As New Enfermeria_ValoresCombo, oDoEnfermeria_ValoresCombo As New DoEnfermeria_ValoresCombo
    Dim oEnfermeria_TratamientoDosis As New Enfermeria_TratamientoDosis, oDOEnfermeria_TratamientoDosis As New DOEnfermeria_TratamientoDosis
    Dim orsTemp As New ADODB.Recordset
    
    EnfermeriaVisitasModificar = False
    
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    '
    oConexion.BeginTrans
    '
    Set oEnfermeria_Visitas.Conexion = oConexion
    Set oEnfermeria_Variables.Conexion = oConexion
    Set oEnfermeria_ValoresCombo.Conexion = oConexion
    Set oEnfermeria_TratamientoDosis.Conexion = oConexion

    If Not oEnfermeria_Visitas.Modificar(oDOEnfermeria_Visitas) Then
        ms_MensajeError = oEnfermeria_Visitas.MensajeError: GoTo ErrCeAgr
    End If
    'Modificar los datos de las variables
    If oRsDatosEnfermeriaVariables.RecordCount > 0 Then
        oRsDatosEnfermeriaVariables.MoveFirst
        Do While Not oRsDatosEnfermeriaVariables.EOF
           oDOEnfermeria_Variables.IdCuentaAtencion = oDOEnfermeria_Visitas.IdCuentaAtencion
           oDOEnfermeria_Variables.IdUsuarioAuditoria = oDOEnfermeria_Visitas.IdUsuarioAuditoria
           oDOEnfermeria_Variables.IdVisita = oDOEnfermeria_Visitas.IdVisita
           oDOEnfermeria_Variables.IdVariable = oRsDatosEnfermeriaVariables.Fields!IdVariable
           oDOEnfermeria_Variables.VariableDato = IIf(IsNull(oRsDatosEnfermeriaVariables.Fields!VariableDato), "", oRsDatosEnfermeriaVariables.Fields!VariableDato)
           If Not oEnfermeria_Variables.Modificar(oDOEnfermeria_Variables) Then
             ms_MensajeError = oEnfermeria_Variables.MensajeError: GoTo ErrCeAgr
           End If
           oRsDatosEnfermeriaVariables.MoveNext
        Loop
    End If
    
    If Not oEnfermeria_ValoresCombo.Eliminar(oDOEnfermeria_Visitas.IdCuentaAtencion, oDOEnfermeria_Visitas.IdVisita) Then
      ms_MensajeError = oEnfermeria_ValoresCombo.MensajeError: GoTo ErrCeAgr
    End If
    'Inserta los datos de la variable combo
    If oRsDatosEnfDatosValoresCombo.RecordCount > 0 Then
        oRsDatosEnfDatosValoresCombo.MoveFirst
        Do While Not oRsDatosEnfDatosValoresCombo.EOF
           oDoEnfermeria_ValoresCombo.IdCuentaAtencion = oDOEnfermeria_Visitas.IdCuentaAtencion
           oDoEnfermeria_ValoresCombo.IdVisita = oDOEnfermeria_Visitas.IdVisita
           oDoEnfermeria_ValoresCombo.IdVariable = oRsDatosEnfDatosValoresCombo.Fields!IdVariable
           oDoEnfermeria_ValoresCombo.IdValorCombo = oRsDatosEnfDatosValoresCombo.Fields!IdValorCombo
           oDoEnfermeria_ValoresCombo.IdUsuarioAuditoria = oDOEnfermeria_Visitas.IdUsuarioAuditoria
           If Not oEnfermeria_ValoresCombo.Insertar(oDoEnfermeria_ValoresCombo) Then
             ms_MensajeError = oEnfermeria_ValoresCombo.MensajeError: GoTo ErrCeAgr
           End If
           oRsDatosEnfDatosValoresCombo.MoveNext
        Loop
    End If
    
     'Inserta los datos de medicamentos de la visita
    If oRsEnfermeriaTratamientoDosis.RecordCount > 0 Then
        oRsEnfermeriaTratamientoDosis.MoveFirst
        Do While Not oRsEnfermeriaTratamientoDosis.EOF
           oDOEnfermeria_TratamientoDosis.IdCuentaAtencion = oRsEnfermeriaTratamientoDosis.Fields!IdCuentaAtencion
           oDOEnfermeria_TratamientoDosis.IdVisita = oRsEnfermeriaTratamientoDosis.Fields!IdVisita
           oDOEnfermeria_TratamientoDosis.IdDiaVisita = oRsEnfermeriaTratamientoDosis.Fields!IdDiaVisita
           oDOEnfermeria_TratamientoDosis.idReceta = oRsEnfermeriaTratamientoDosis.Fields!idReceta
           oDOEnfermeria_TratamientoDosis.idItem = oRsEnfermeriaTratamientoDosis.Fields!idItem
           oDOEnfermeria_TratamientoDosis.Dosis = 0
           oDOEnfermeria_TratamientoDosis.DatoProrenata = 0
           If Not IsNull(oRsEnfermeriaTratamientoDosis.Fields!Dosis) Then
                oDOEnfermeria_TratamientoDosis.Dosis = oRsEnfermeriaTratamientoDosis.Fields!Dosis
           Else
                If Not IsNull(oRsEnfermeriaTratamientoDosis.Fields!DatoProrenata) Then
                    oDOEnfermeria_TratamientoDosis.DatoProrenata = oRsEnfermeriaTratamientoDosis.Fields!DatoProrenata
                End If
           End If
           If Not oEnfermeria_TratamientoDosis.Modificar(oDOEnfermeria_TratamientoDosis) Then
             ms_MensajeError = oEnfermeria_TratamientoDosis.MensajeError: GoTo ErrCeAgr
           End If
           
           'Consultar si la dosificacion esta completa para cambiar estado
            If Not IsNull(oRsEnfermeriaTratamientoDosis.Fields!Dosis) Then
                 Set orsTemp = Enfermeria_ConsultarTotalDosificadoMedicamento(oConexion, oRsEnfermeriaTratamientoDosis.Fields!idReceta, oRsEnfermeriaTratamientoDosis.Fields!idItem)
                 If orsTemp.RecordCount > 0 Then
                     If orsTemp.Fields!cantidaddespachada = orsTemp.Fields!CantidadDosificada Then
                         If Not Enfermeria_RecDetalleModificarEstadoConcluido(oConexion, oRsEnfermeriaTratamientoDosis.Fields!idReceta, oRsEnfermeriaTratamientoDosis.Fields!idItem) Then
                         End If
                     End If
                 End If
            Else
                 If Not IsNull(oRsEnfermeriaTratamientoDosis.Fields!DatoProrenata) Then
                     Set orsTemp = Enfermeria_ConsultarTotalDosificadoProrenata(oConexion, oRsEnfermeriaTratamientoDosis.Fields!idReceta, oRsEnfermeriaTratamientoDosis.Fields!idItem)
                     If orsTemp.RecordCount > 0 Then
                         If orsTemp.Fields!cantidaddespachada <= orsTemp.Fields!CantidadDosificada Then
                             If Not Enfermeria_RecDetalleModificarEstadoConcluido(oConexion, oRsEnfermeriaTratamientoDosis.Fields!idReceta, oRsEnfermeriaTratamientoDosis.Fields!idItem) Then
                             End If
                         End If
                     End If
                 End If
            End If
           oRsEnfermeriaTratamientoDosis.MoveNext
        Loop
    End If

    EnfermeriaVisitasModificar = True
    oConexion.Close
ErrCeAgr:
'Resume
    If EnfermeriaVisitasModificar = True Then
       oConexion.CommitTrans
    Else
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oEnfermeria_Visitas = Nothing
    Set oEnfermeria_Variables = Nothing
    Set oDOEnfermeria_Variables = Nothing
    Set oEnfermeria_ValoresCombo = Nothing
    Set oDoEnfermeria_ValoresCombo = Nothing
End Function

Function EnfermeriaVisitasEliminar(lnIdCuentaAtencion As Long, lnIdVisita As Integer) As Boolean
    On Error GoTo ErrCeAgr
    Dim oConexion As New ADODB.Connection
    Dim oEnfermeria_Visitas As New Enfermeria_Visitas
       
    EnfermeriaVisitasEliminar = False
    
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    '
    oConexion.BeginTrans
    '
    Set oEnfermeria_Visitas.Conexion = oConexion

    If Not oEnfermeria_Visitas.Eliminar(lnIdCuentaAtencion, lnIdVisita) Then
        ms_MensajeError = oEnfermeria_Visitas.MensajeError: GoTo ErrCeAgr
    End If

    EnfermeriaVisitasEliminar = True
    oConexion.Close
ErrCeAgr:
'Resume
    If EnfermeriaVisitasEliminar = True Then
       oConexion.CommitTrans
    Else
       oConexion.RollbackTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oEnfermeria_Visitas = Nothing
End Function

Function Enfermeria_RecetasDespachadasPorCuenta(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long, ldFechaVisita As String) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_RecetasDespachadasPorCuenta = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_RecetasDespachadasPorCuenta"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@FechaVisita", adDBTimeStamp, adParamInput, 0, ldFechaVisita): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_RecetasDespachadasPorCuenta = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function Enfermeria_ConsultarMedicamentosVisita(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long, ldIdVisita As Integer) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_ConsultarMedicamentosVisita = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_ConsultarMedicamentosVisita"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdVisita", adInteger, adParamInput, 0, ldIdVisita): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_ConsultarMedicamentosVisita = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function Enfermeria_ConsultarMedicamentoDosisDia(oConexion As ADODB.Connection, lnIdCuentaAtencion As Long, lnIdReceta As Long, _
                                                lnIdItem As Long, lnIdDiaVIsita As Integer, lnDosis As Integer) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_ConsultarMedicamentoDosisDia = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_ConsultarMedicamentoDosisDia"
         Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdReceta", adInteger, adParamInput, 0, lnIdReceta): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdItem", adInteger, adParamInput, 0, lnIdItem): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdDiaVIsita", adInteger, adParamInput, 0, lnIdDiaVIsita): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@Dosis", adInteger, adParamInput, 0, lnDosis): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_ConsultarMedicamentoDosisDia = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function Enfermeria_ConsultarTotalDosificadoProrenata(oConexion As ADODB.Connection, lnIdReceta As Long, lnIdItem As Long) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_ConsultarTotalDosificadoProrenata = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_ConsultarTotalDosificadoProrenata"
         Set oParameter = .CreateParameter("@IdReceta", adInteger, adParamInput, 0, lnIdReceta): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdItem", adInteger, adParamInput, 0, lnIdItem): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_ConsultarTotalDosificadoProrenata = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function

Function Enfermeria_ConsultarTotalDosificadoMedicamento(oConexion As ADODB.Connection, lnIdReceta As Long, lnIdItem As Long) As Recordset
    Dim lcSql As String
    Dim oRsTmp As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Set Enfermeria_ConsultarTotalDosificadoMedicamento = Nothing
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_ConsultarTotalDosificadoMedicamento"
         Set oParameter = .CreateParameter("@IdReceta", adInteger, adParamInput, 0, lnIdReceta): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdItem", adInteger, adParamInput, 0, lnIdItem): .Parameters.Append oParameter
         Set oRsTmp = .Execute
    End With
    Set Enfermeria_ConsultarTotalDosificadoMedicamento = oRsTmp

    Set oRsTmp = Nothing
    Set oCommand = Nothing
    Set oParameter = Nothing
End Function


Function Enfermeria_RecDetalleModificarEstadoConcluido(oConexion As ADODB.Connection, lnIdReceta As Long, lnIdItem As Long) As Boolean
    Dim lcSql As String
    Dim oCommand As New ADODB.Command
    Dim oParameter As New ADODB.Parameter
    Enfermeria_RecDetalleModificarEstadoConcluido = False
    
    With oCommand
         .CommandType = adCmdStoredProc
         Set .ActiveConnection = oConexion
         .CommandTimeout = 150
         .CommandText = "Enfermeria_RecDetalleModificarEstadoConcluido"
         Set oParameter = .CreateParameter("@IdReceta", adInteger, adParamInput, 0, lnIdReceta): .Parameters.Append oParameter
         Set oParameter = .CreateParameter("@IdItem", adInteger, adParamInput, 0, lnIdItem): .Parameters.Append oParameter
         .Execute
    End With
    Enfermeria_RecDetalleModificarEstadoConcluido = True

    Set oCommand = Nothing
    Set oParameter = Nothing
End Function


Function AtencionesSeleccionarXanioIngreso(lcAnio As String) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarXanioIngreso"
        Set oParameter = .CreateParameter("@Anio", adInteger, adParamInput, 0, Val(lcAnio)): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarXanioIngreso = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function AtencionesSeleccionarXanio(lcAnio As String) As Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesSeleccionarXanio"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnio)): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AtencionesSeleccionarXanio = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

'mgaray
Function PacientesDatosAdicionalesPersonalesAgregar(oDOPacienteAdd As DoPacienteDatosAdd, _
        oConexion As ADODB.Connection) As Boolean
    'Dim oConexion As New ADODB.Connection
    If Not (oDOPacienteAdd Is Nothing) Then
        Dim oPacienteAdd As New PacientesDatosAdd
        Set oPacienteAdd.Conexion = oConexion
        PacientesDatosAdicionalesPersonalesAgregar = oPacienteAdd.DatosPersonalesAgregar(oDOPacienteAdd)
        If PacientesDatosAdicionalesPersonalesAgregar = False Then
            ms_MensajeError = oPacienteAdd.MensajeError
        End If
        Set oPacienteAdd = Nothing
    End If
End Function


Function PacientesSeleccionarMayor30Menor60(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarMayor30Menor60"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarMayor30Menor60 = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function PacientesSeleccionarMayor18Menor30(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarMayor18Menor30"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarMayor18Menor30 = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesSeleccionarMayor12Menor18(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarMayor12Menor18"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarMayor12Menor18 = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesSelecionarMayor10Menor12(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSelecionarMayor10Menor12"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSelecionarMayor10Menor12 = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function PacientesSeleccionarMayor5Menor10(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarMayor5Menor10"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarMayor5Menor10 = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesSeleccionarMayor1menor5(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarMayor1menor5"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarMayor1menor5 = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesSeleccionarMenores1anio(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarMenores1anio"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarMenores1anio = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function PacientesSeleccionarRn(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarRn"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarRn = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function PacientesSeleccionarMujeresEdadFertil(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarMujeresEdadFertil"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarMujeresEdadFertil = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function PacientesSeleccionarTotalFemenino(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim ms_MensajeError  As String
Dim oParameter As ADODB.Parameter
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarTotalFemenino"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarTotalFemenino = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function PacientesSeleccionarTotalMasculino(lcAnioCreacionHC As String, oConexion As Connection) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "PacientesSeleccionarTotalMasculino"
        Set oParameter = .CreateParameter("@lnAnio", adInteger, adParamInput, 0, Val(lcAnioCreacionHC)): .Parameters.Append oParameter
        Set oRecordset = .Execute
   End With
   Set PacientesSeleccionarTotalMasculino = oRecordset
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Public Function RealizarBusquedaPacienteSiNo(ByVal BusquedaRapidaHabilitada As String, _
        ByVal ApellidoPaterno As String, ByVal ApellidoMaterno As String) As Boolean
        ' ByVal PrimerNombre As String, ByVal SegundoNombre As String) As Boolean
        
    Dim RealizarBusqueda As Boolean
    RealizarBusqueda = False
    
'    If Trim(PrimerNombre) <> "" Or Trim(SegundoNombre) <> "" Then
'        RealizarBusqueda = True
'    Else
    If Trim(ApellidoPaterno) <> "" Or Trim(ApellidoMaterno) <> "" Then
        If BusquedaRapidaHabilitada = "S" Then
            If Trim(ApellidoPaterno) <> "" And Trim(ApellidoMaterno) <> "" Then
                RealizarBusqueda = True
            End If
        Else
            RealizarBusqueda = True
        End If
    End If
    
    RealizarBusquedaPacienteSiNo = RealizarBusqueda
End Function

Private Function grabarDatosPerinatalAtencionIntegral(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    Call grabarDatosAtencionIntegralInmunizaciones(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    Call grabarDatosAtencionIntegralTamizajes(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    Call grabarDatosAtencionIntegralDesarrollo(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    Call grabarDatosAtencionIntegralCrecimiento(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    Call grabarDatosAtencionIntegralSuplemento(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    
    Call grabarDatosPlanInmunizaciones(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    Call grabarDatosPlanTamizajes(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    Call grabarDatosPlanDesarrollo(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    Call grabarDatosPlanCrecimiento(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    Call grabarDatosPlanSuplemento(oDoPerinatalAtencion, lnIdAtencion, oConexion)
    
    grabarDatosPerinatalAtencionIntegral = True
End Function

'====================================================================================
'
'====================================================================================

Private Function getCodigoHIS(oRsTmpCodigoHis As ADODB.Recordset, lIdProducto As Long) As String
    getCodigoHIS = ""
    If oRsTmpCodigoHis.RecordCount > 0 Then
        oRsTmpCodigoHis.MoveFirst
        oRsTmpCodigoHis.Find "idProducto=" & lIdProducto
        If Not oRsTmpCodigoHis.EOF Then
            getCodigoHIS = oRsTmpCodigoHis.Fields!CodigoHIS
        End If
    End If
End Function

Private Function grabarDatosAtencionIntegralProcedimiento(oRsAtenInteProcedimientos As ADODB.Recordset, _
                oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    Dim GraboDatos As Boolean
    Dim oDOAtenIntePlanProcedPaciente As New DOAtenIntePlanProcedPaciente
    Dim oAtenIntePlanProcedPaciente As New AtenIntePlanProcedPaciente
    Dim cCodigoHIS As String
    
    Dim oRsTmpCodigoHis As ADODB.Recordset
    
    Set oRsTmpCodigoHis = PerinatalCatalogoCptXidModulo(oDoPerinatalAtencion.idModulo, oConexion)
    oRsTmpCodigoHis.Filter = "idLista=" & sghPerinatalListas.sighInmunizaciones
    
    GraboDatos = True
    
    If Not (oRsAtenInteProcedimientos Is Nothing) Then
        If oRsAtenInteProcedimientos.RecordCount > 0 Then
            Set oAtenIntePlanProcedPaciente.Conexion = oConexion
            oRsAtenInteProcedimientos.MoveFirst
            While oRsAtenInteProcedimientos.EOF = False
                If IsNull(oRsAtenInteProcedimientos!CodigoHIS) Then
                    cCodigoHIS = getCodigoHIS(oRsTmpCodigoHis, oRsAtenInteProcedimientos!idproducto)
                ElseIf Trim(oRsAtenInteProcedimientos!CodigoHIS) = "" Then
                    cCodigoHIS = getCodigoHIS(oRsTmpCodigoHis, oRsAtenInteProcedimientos!idproducto)
                Else
                    cCodigoHIS = oRsAtenInteProcedimientos!CodigoHIS
                End If
                oDOAtenIntePlanProcedPaciente.IdPlanProcedimientoPaciente = IIf(IsNull(oRsAtenInteProcedimientos!IdPlanProcedimientoPaciente), 0, oRsAtenInteProcedimientos!IdPlanProcedimientoPaciente)
                oDOAtenIntePlanProcedPaciente.IdPlanIntegralPaciente = oRsAtenInteProcedimientos!IdPlanIntegralPaciente
                oDOAtenIntePlanProcedPaciente.idproducto = IIf(IsNull(oRsAtenInteProcedimientos!idproducto), 0, oRsAtenInteProcedimientos!idproducto)
                oDOAtenIntePlanProcedPaciente.IdPlanAtencion = IIf(IsNull(oRsAtenInteProcedimientos!IdPlanAtencion), 0, oRsAtenInteProcedimientos!IdPlanAtencion)
                'oDOAtenIntePlanProcedPaciente.IdAtenInteItemPlan = IIf(IsNull(oRsAtenInteProcedimientos!IdAtenInteItemPlan), 0, oRsAtenInteProcedimientos!IdAtenInteItemPlan)
                oDOAtenIntePlanProcedPaciente.FechaProgramada = IIf(IsNull(oRsAtenInteProcedimientos!FechaProgramada), 0, oRsAtenInteProcedimientos!FechaProgramada)
                oDOAtenIntePlanProcedPaciente.FechaEjecucion = IIf(IsNull(oRsAtenInteProcedimientos!FechaEjecucion), 0, oRsAtenInteProcedimientos!FechaEjecucion)
                oDOAtenIntePlanProcedPaciente.NumeroDosis = oRsAtenInteProcedimientos!NumeroDosis
                oDOAtenIntePlanProcedPaciente.CodigoHIS = cCodigoHIS
                oDOAtenIntePlanProcedPaciente.idAtencion = IIf(IsNull(oRsAtenInteProcedimientos!idAtencion), 0, oRsAtenInteProcedimientos!idAtencion)
                oDOAtenIntePlanProcedPaciente.IdEstablecimiento = IIf(IsNull(oRsAtenInteProcedimientos!IdEstablecimiento), 0, oRsAtenInteProcedimientos!IdEstablecimiento)
                
                If oAtenIntePlanProcedPaciente.Modificar(oDOAtenIntePlanProcedPaciente) = False Then
                    GraboDatos = False
                    Exit Function
                End If
                
                oRsAtenInteProcedimientos.MoveNext
            Wend
        End If
    End If
    grabarDatosAtencionIntegralProcedimiento = GraboDatos
End Function

Private Function grabarDatosPlanProcedimiento(oRsPlanProcedimientos As ADODB.Recordset, _
                oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    
    Dim GraboDatos As Boolean
    Dim oDOAtenIntePlanProcedPaciente As New DOAtenIntePlanProcedPaciente
    Dim oAtenIntePlanProcedPaciente As New AtenIntePlanProcedPaciente
    
    GraboDatos = True
    
    If Not (oRsPlanProcedimientos Is Nothing) Then
'        Set oDOAtenIntePlanDesPaciente = New DOAtenIntePlanDesPaciente
        If oRsPlanProcedimientos.RecordCount > 0 Then
            Set oAtenIntePlanProcedPaciente.Conexion = oConexion
            oRsPlanProcedimientos.MoveFirst
            While oRsPlanProcedimientos.EOF = False
            
                oDOAtenIntePlanProcedPaciente.IdPlanProcedimientoPaciente = IIf(IsNull(oRsPlanProcedimientos!IdPlanProcedimientoPaciente), 0, oRsPlanProcedimientos!IdPlanProcedimientoPaciente)
                oDOAtenIntePlanProcedPaciente.IdPlanIntegralPaciente = oRsPlanProcedimientos!IdPlanIntegralPaciente
                oDOAtenIntePlanProcedPaciente.FechaProgramada = IIf(IsNull(oRsPlanProcedimientos!FechaProgramada), 0, oRsPlanProcedimientos!FechaProgramada)
                
                If oAtenIntePlanProcedPaciente.ModificarFechaProgramada(oDOAtenIntePlanProcedPaciente) = False Then
                    GraboDatos = False
                    Exit Function
                End If
                oRsPlanProcedimientos.MoveNext
            Wend
        End If
    End If
    
    grabarDatosPlanProcedimiento = GraboDatos
End Function

Private Function grabarDatosAtencionIntegralInmunizaciones(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    grabarDatosAtencionIntegralInmunizaciones = grabarDatosAtencionIntegralProcedimiento(mo_rsAtenInteInmunizaciones, _
                                                oDoPerinatalAtencion, lnIdAtencion, oConexion)
'    Dim GraboDatos As Boolean
'    Dim oDOAtenIntePlanProcedPaciente As New DOAtenIntePlanProcedPaciente
'    Dim oAtenIntePlanProcedPaciente As New AtenIntePlanProcedPaciente
'
'    GraboDatos = True
'
'    If Not (mo_rsAtenInteInmunizaciones Is Nothing) Then
'        If mo_rsAtenInteInmunizaciones.RecordCount > 0 Then
'            Set oAtenIntePlanProcedPaciente.Conexion = oConexion
'            mo_rsAtenInteInmunizaciones.MoveFirst
'            While mo_rsAtenInteInmunizaciones.EOF = False
'
'                oDOAtenIntePlanProcedPaciente.IdPlanProcedimientoPaciente = IIf(IsNull(mo_rsAtenInteInmunizaciones!IdPlanProcedimientoPaciente), 0, mo_rsAtenInteInmunizaciones!IdPlanProcedimientoPaciente)
'                oDOAtenIntePlanProcedPaciente.IdPlanIntegralPaciente = mo_rsAtenInteInmunizaciones!IdPlanIntegralPaciente
'                oDOAtenIntePlanProcedPaciente.idProducto = IIf(IsNull(mo_rsAtenInteInmunizaciones!idProducto), 0, mo_rsAtenInteInmunizaciones!idProducto)
'                oDOAtenIntePlanProcedPaciente.IdPlanAtencion = IIf(IsNull(mo_rsAtenInteInmunizaciones!IdPlanAtencion), 0, mo_rsAtenInteInmunizaciones!IdPlanAtencion)
'                'oDOAtenIntePlanProcedPaciente.IdAtenInteItemPlan = IIf(IsNull(mo_rsAtenInteInmunizaciones!IdAtenInteItemPlan), 0, mo_rsAtenInteInmunizaciones!IdAtenInteItemPlan)
'                oDOAtenIntePlanProcedPaciente.FechaProgramada = IIf(IsNull(mo_rsAtenInteInmunizaciones!FechaProgramada), 0, mo_rsAtenInteInmunizaciones!FechaProgramada)
'                oDOAtenIntePlanProcedPaciente.FechaEjecucion = IIf(IsNull(mo_rsAtenInteInmunizaciones!FechaEjecucion), 0, mo_rsAtenInteInmunizaciones!FechaEjecucion)
'                oDOAtenIntePlanProcedPaciente.NumeroDosis = mo_rsAtenInteInmunizaciones!NumeroDosis
'                oDOAtenIntePlanProcedPaciente.CodigoHIS = IIf(IsNull(mo_rsAtenInteInmunizaciones!CodigoHIS), "", mo_rsAtenInteInmunizaciones!CodigoHIS)
'                oDOAtenIntePlanProcedPaciente.idAtencion = IIf(IsNull(mo_rsAtenInteInmunizaciones!idAtencion), 0, mo_rsAtenInteInmunizaciones!idAtencion)
'                oDOAtenIntePlanProcedPaciente.IdEstablecimiento = IIf(IsNull(mo_rsAtenInteInmunizaciones!IdEstablecimiento), 0, mo_rsAtenInteInmunizaciones!IdEstablecimiento)
'
'                If oAtenIntePlanProcedPaciente.modificar(oDOAtenIntePlanProcedPaciente) = False Then
'                    GraboDatos = False
'                    Exit Function
'                End If
'
'                mo_rsAtenInteInmunizaciones.MoveNext
'            Wend
'        End If
'    End If
'    grabarDatosAtencionIntegralInmunizaciones = GraboDatos
End Function

Private Function grabarDatosPlanInmunizaciones(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    grabarDatosPlanInmunizaciones = grabarDatosPlanProcedimiento(mo_rsPlanInmunizaciones, oDoPerinatalAtencion, _
                            lnIdAtencion, oConexion)
'    Dim GraboDatos As Boolean
'    Dim oDOAtenIntePlanProcedPaciente As New DOAtenIntePlanProcedPaciente
'    Dim oAtenIntePlanProcedPaciente As New AtenIntePlanProcedPaciente
'
'    GraboDatos = True
'
'    If Not (mo_rsPlanInmunizaciones Is Nothing) Then
''        Set oDOAtenIntePlanDesPaciente = New DOAtenIntePlanDesPaciente
'        If mo_rsPlanInmunizaciones.RecordCount > 0 Then
'            Set oAtenIntePlanProcedPaciente.Conexion = oConexion
'            mo_rsPlanInmunizaciones.MoveFirst
'            While mo_rsPlanInmunizaciones.EOF = False
'
'                oDOAtenIntePlanProcedPaciente.IdPlanDesarrolloPaciente = IIf(IsNull(mo_rsPlanInmunizaciones!IdPlanDesarrolloPaciente), 0, mo_rsPlanInmunizaciones!IdPlanDesarrolloPaciente)
'                oDOAtenIntePlanProcedPaciente.IdPlanIntegralPaciente = mo_rsPlanInmunizaciones!IdPlanIntegralPaciente
'                oDOAtenIntePlanProcedPaciente.FechaProgramada = IIf(IsNull(mo_rsPlanInmunizaciones!FechaProgramada), 0, mo_rsPlanInmunizaciones!FechaProgramada)
'
'                If oAtenIntePlanProcedPaciente.ModificarFechaProgramada(oDOAtenIntePlanProcedPaciente) = False Then
'                    GraboDatos = False
'                    Exit Function
'                End If
'                mo_rsPlanInmunizaciones.MoveNext
'            Wend
'        End If
'    End If
'
'    grabarDatosPlanInmunizaciones = GraboDatos
End Function

'====================================================================================
'
'====================================================================================
Private Function grabarDatosAtencionIntegralTamizajes(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    grabarDatosAtencionIntegralTamizajes = grabarDatosAtencionIntegralProcedimiento(mo_rsAtenInteTamizaje, _
                                                oDoPerinatalAtencion, lnIdAtencion, oConexion)
    'grabarDatosAtencionIntegralTamizajes = True
End Function

Private Function grabarDatosPlanTamizajes(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    grabarDatosPlanTamizajes = grabarDatosPlanProcedimiento(mo_rsPlanTamizaje, oDoPerinatalAtencion, _
                            lnIdAtencion, oConexion)
    'grabarDatosPlanTamizajes = True
End Function

'====================================================================================
'
'====================================================================================


Private Function grabarAtencionIntegralDesarrolloCabecera(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    Dim GraboDatos As Boolean
    GraboDatos = False
    
    If Not (mo_rsAtenInteDesarrolloCabecera Is Nothing) Then
        Dim oDOAtenIntePlanDesPaciente As New DOAtenIntePlanDesPaciente
        Dim oAtenIntePlanDesPaciente As New AtenIntePlanDesPaciente
        Set oAtenIntePlanDesPaciente.Conexion = oConexion
        
        oDOAtenIntePlanDesPaciente.IdPlanDesarrolloPaciente = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!IdPlanDesarrolloPaciente), 0, mo_rsAtenInteDesarrolloCabecera!IdPlanDesarrolloPaciente)
        oDOAtenIntePlanDesPaciente.IdPlanIntegralPaciente = mo_rsAtenInteDesarrolloCabecera!IdPlanIntegralPaciente
        oDOAtenIntePlanDesPaciente.Evaluacion = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!Evaluacion), 0, mo_rsAtenInteDesarrolloCabecera!Evaluacion)
        oDOAtenIntePlanDesPaciente.IdPlanAtencion = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!IdPlanAtencion), 0, mo_rsAtenInteDesarrolloCabecera!IdPlanAtencion)
        'oDOAtenIntePlanDesPaciente.IdAtenInteItemPlan = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!IdAtenInteItemPlan), 0, mo_rsAtenInteDesarrolloCabecera!IdAtenInteItemPlan)
        oDOAtenIntePlanDesPaciente.FechaProgramada = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!FechaProgramada), 0, mo_rsAtenInteDesarrolloCabecera!FechaProgramada)
        oDOAtenIntePlanDesPaciente.FechaEjecucion = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!FechaEjecucion), 0, mo_rsAtenInteDesarrolloCabecera!FechaEjecucion)
        oDOAtenIntePlanDesPaciente.NumeroSesion = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!NumeroSesion), 0, mo_rsAtenInteDesarrolloCabecera!NumeroSesion)
        oDOAtenIntePlanDesPaciente.idAtencion = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!idAtencion), 0, mo_rsAtenInteDesarrolloCabecera!idAtencion)
        oDOAtenIntePlanDesPaciente.IdEstablecimiento = IIf(IsNull(mo_rsAtenInteDesarrolloCabecera!IdEstablecimiento), 0, mo_rsAtenInteDesarrolloCabecera!IdEstablecimiento)
       
        If oAtenIntePlanDesPaciente.Modificar(oDOAtenIntePlanDesPaciente) = True Then
            GraboDatos = True
        End If
    End If
    grabarAtencionIntegralDesarrolloCabecera = GraboDatos
End Function

'mgaray20141012
Public Function grabarAtencionIntegralDesarrolloVencidos(lIdAtencion As Long, _
            oDOAtenIntePlanDesPaciente As DOAtenIntePlanDesPaciente, _
            oRsItemDesarrollo As ADODB.Recordset)
On Error GoTo miError
    Dim GraboDatos As Boolean
    Dim oConexion As New ADODB.Connection
    Dim oAtenIntePlanDesPaciente As New AtenIntePlanDesPaciente
    Dim oRsDesarrolloCabecera As ADODB.Recordset
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    
    Set oAtenIntePlanDesPaciente.Conexion = oConexion
    Set oRsDesarrolloCabecera = oAtenIntePlanDesPaciente.setRsSeleccionarPorId(oDOAtenIntePlanDesPaciente)
    
    If Not (oRsDesarrolloCabecera Is Nothing) Then
        oRsDesarrolloCabecera.Fields!FechaEjecucion = oDOAtenIntePlanDesPaciente.FechaEjecucion
        oRsDesarrolloCabecera.Fields!IdEstablecimiento = IIf(oDOAtenIntePlanDesPaciente.IdEstablecimiento = 0, Null, oDOAtenIntePlanDesPaciente.IdEstablecimiento)
        oRsDesarrolloCabecera.Fields!Evaluacion = oDOAtenIntePlanDesPaciente.Evaluacion
    End If
    'hacer refactory de esta funcionalidad
    Set mo_rsAtenInteDesarrollo = oRsItemDesarrollo
    Set mo_rsAtenInteDesarrolloCabecera = oRsDesarrolloCabecera
    
    GraboDatos = grabarDatosAtencionIntegralDesarrollo(Nothing, 0, oConexion)
    
    
    grabarAtencionIntegralDesarrolloVencidos = GraboDatos
     
    oConexion.Close
miError:
    If Err Then
        MsgBox Err.Number & " : " & Err.Description, vbInformation, "Error"
    End If
    Set oConexion = Nothing
End Function

Private Function grabarDatosAtencionIntegralDesarrollo(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    
    Dim GraboDatos As Boolean
    Dim oDOAtenIntePlanDesPacienteDet As New DOAtenIntePlanDesPacienteDet
    Dim oAtenIntePlanDesPacienteDet As New AtenIntePlanDesPacienteDet
    
    GraboDatos = True
    
    If Not (mo_rsAtenInteDesarrollo Is Nothing) Then
        
        If mo_rsAtenInteDesarrollo.RecordCount > 0 Then
            If grabarAtencionIntegralDesarrolloCabecera(oDoPerinatalAtencion, lnIdAtencion, oConexion) = True Then
                Set oAtenIntePlanDesPacienteDet.Conexion = oConexion
                mo_rsAtenInteDesarrollo.MoveFirst
                While mo_rsAtenInteDesarrollo.EOF = False
                
                    oDOAtenIntePlanDesPacienteDet.IdPlanDesarrolloPaciente = IIf(IsNull(mo_rsAtenInteDesarrollo!IdPlanDesarrolloPaciente), 0, mo_rsAtenInteDesarrollo!IdPlanDesarrolloPaciente)
                    oDOAtenIntePlanDesPacienteDet.IdPlanIntegralPaciente = mo_rsAtenInteDesarrollo!IdPlanIntegralPaciente
                    oDOAtenIntePlanDesPacienteDet.IdItemDesarrollo = IIf(IsNull(mo_rsAtenInteDesarrollo!IdItemDesarrollo), 0, mo_rsAtenInteDesarrollo!IdItemDesarrollo)
                    oDOAtenIntePlanDesPacienteDet.OrdenItem = IIf(IsNull(mo_rsAtenInteDesarrollo!OrdenItem), 0, mo_rsAtenInteDesarrollo!OrdenItem)
                    oDOAtenIntePlanDesPacienteDet.EjecutaAccion = IIf(IsNull(mo_rsAtenInteDesarrollo!EjecutaAccion), 0, mo_rsAtenInteDesarrollo!EjecutaAccion)
                    oDOAtenIntePlanDesPacienteDet.RespondioEjecutaAccion = IIf(IsNull(mo_rsAtenInteDesarrollo!EjecutaAccion), False, True)
                    If oAtenIntePlanDesPacienteDet.Modificar(oDOAtenIntePlanDesPacienteDet) = False Then
                        GraboDatos = False
                        Exit Function
                    End If
                    mo_rsAtenInteDesarrollo.MoveNext
                Wend
            End If
        End If
    End If
    
    grabarDatosAtencionIntegralDesarrollo = GraboDatos
End Function

Private Function grabarDatosPlanDesarrollo(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    
    Dim GraboDatos As Boolean
    Dim oDOAtenIntePlanDesPaciente As New DOAtenIntePlanDesPaciente
    Dim oAtenIntePlanDesPaciente As New AtenIntePlanDesPaciente
    
    GraboDatos = True
    
    If Not (mo_rsPlanDesarrollo Is Nothing) Then
'        Set oDOAtenIntePlanDesPaciente = New DOAtenIntePlanDesPaciente
        If mo_rsPlanDesarrollo.RecordCount > 0 Then
            Set oAtenIntePlanDesPaciente.Conexion = oConexion
            mo_rsPlanDesarrollo.MoveFirst
            While mo_rsPlanDesarrollo.EOF = False
            
                oDOAtenIntePlanDesPaciente.IdPlanDesarrolloPaciente = IIf(IsNull(mo_rsPlanDesarrollo!IdPlanDesarrolloPaciente), 0, mo_rsPlanDesarrollo!IdPlanDesarrolloPaciente)
                oDOAtenIntePlanDesPaciente.IdPlanIntegralPaciente = mo_rsPlanDesarrollo!IdPlanIntegralPaciente
                oDOAtenIntePlanDesPaciente.FechaProgramada = IIf(IsNull(mo_rsPlanDesarrollo!FechaProgramada), 0, mo_rsPlanDesarrollo!FechaProgramada)
                
                If oAtenIntePlanDesPaciente.ModificarFechaProgramada(oDOAtenIntePlanDesPaciente) = False Then
                    GraboDatos = False
                    Exit Function
                End If
                mo_rsPlanDesarrollo.MoveNext
            Wend
        End If
    End If
    
    grabarDatosPlanDesarrollo = GraboDatos
End Function

'====================================================================================
'
'====================================================================================

Private Function grabarDatosAtencionIntegralCrecimiento(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    grabarDatosAtencionIntegralCrecimiento = True
End Function

Private Function grabarDatosPlanCrecimiento(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    grabarDatosPlanCrecimiento = True
End Function

'====================================================================================
'
'====================================================================================

Private Function grabarDatosAtencionIntegralSuplemento(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    Dim GraboDatos As Boolean
    Dim oDOAtenIntePlanSuplemPaciente As New DOAtenIntePlanSuplemPaciente ' DoAtenIntePlanSuplPaciente
    Dim oAtenIntePlanSuplPaciente  As New AtenIntePlanSuplPaciente ' AtenIntePlanProcedPaciente
    
    GraboDatos = True
    
    If Not (mo_rsAtenInteSuplemento Is Nothing) Then
        If mo_rsAtenInteSuplemento.RecordCount > 0 Then
            Set oAtenIntePlanSuplPaciente.Conexion = oConexion
            mo_rsAtenInteSuplemento.MoveFirst
            While mo_rsAtenInteSuplemento.EOF = False
                oDOAtenIntePlanSuplemPaciente.IdPlanSuplementoPaciente = IIf(IsNull(mo_rsAtenInteSuplemento!IdPlanSuplementoPaciente), 0, mo_rsAtenInteSuplemento!IdPlanSuplementoPaciente)
                oDOAtenIntePlanSuplemPaciente.IdPlanIntegralPaciente = mo_rsAtenInteSuplemento!IdPlanIntegralPaciente
                oDOAtenIntePlanSuplemPaciente.idproducto = IIf(IsNull(mo_rsAtenInteSuplemento!idproducto), 0, mo_rsAtenInteSuplemento!idproducto)
                oDOAtenIntePlanSuplemPaciente.IdPlanAtencion = IIf(IsNull(mo_rsAtenInteSuplemento!IdPlanAtencion), 0, mo_rsAtenInteSuplemento!IdPlanAtencion)
                oDOAtenIntePlanSuplemPaciente.FechaProgramada = IIf(IsNull(mo_rsAtenInteSuplemento!FechaProgramada), 0, mo_rsAtenInteSuplemento!FechaProgramada)
                oDOAtenIntePlanSuplemPaciente.FechaEjecucion = IIf(IsNull(mo_rsAtenInteSuplemento!FechaEjecucion), 0, mo_rsAtenInteSuplemento!FechaEjecucion)
                oDOAtenIntePlanSuplemPaciente.NumeroDosis = mo_rsAtenInteSuplemento!NumeroDosis
                oDOAtenIntePlanSuplemPaciente.idAtencion = IIf(IsNull(mo_rsAtenInteSuplemento!idAtencion), 0, mo_rsAtenInteSuplemento!idAtencion)
                oDOAtenIntePlanSuplemPaciente.IdEstablecimiento = IIf(IsNull(mo_rsAtenInteSuplemento!IdEstablecimiento), 0, mo_rsAtenInteSuplemento!IdEstablecimiento)
                
                If oAtenIntePlanSuplPaciente.Modificar(oDOAtenIntePlanSuplemPaciente) = False Then
                    GraboDatos = False
                    Exit Function
                End If
                
                mo_rsAtenInteSuplemento.MoveNext
            Wend
        End If
    End If
    grabarDatosAtencionIntegralSuplemento = GraboDatos
End Function

Private Function grabarDatosPlanSuplemento(oDoPerinatalAtencion As DoPerinatalAtencion, _
                lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
    Dim GraboDatos As Boolean
    Dim oDOAtenIntePlanSuplemPaciente As New DOAtenIntePlanSuplemPaciente
    Dim oAtenIntePlanSuplPaciente As New AtenIntePlanSuplPaciente
    
    GraboDatos = True
    
    If Not (mo_rsPlanSuplemento Is Nothing) Then
'        Set oDOAtenIntePlanDesPaciente = New DOAtenIntePlanDesPaciente
        If mo_rsPlanSuplemento.RecordCount > 0 Then
            Set oAtenIntePlanSuplPaciente.Conexion = oConexion
            mo_rsPlanSuplemento.MoveFirst
            While mo_rsPlanSuplemento.EOF = False
            
                oDOAtenIntePlanSuplemPaciente.IdPlanSuplementoPaciente = IIf(IsNull(mo_rsPlanSuplemento!IdPlanSuplementoPaciente), 0, mo_rsPlanSuplemento!IdPlanSuplementoPaciente)
                oDOAtenIntePlanSuplemPaciente.IdPlanIntegralPaciente = mo_rsPlanSuplemento!IdPlanIntegralPaciente
                oDOAtenIntePlanSuplemPaciente.FechaProgramada = IIf(IsNull(mo_rsPlanSuplemento!FechaProgramada), 0, mo_rsPlanSuplemento!FechaProgramada)
                
                If oAtenIntePlanSuplPaciente.ModificarFechaProgramada(oDOAtenIntePlanSuplemPaciente) = False Then
                    GraboDatos = False
                    Exit Function
                End If
                mo_rsPlanSuplemento.MoveNext
            Wend
        End If
    End If
    
    grabarDatosPlanSuplemento = GraboDatos
End Function

'====================================================================================
'
'====================================================================================

Private Function eliminarDatosAtencionIntegral(oDoPerinatalAtencion As DoPerinatalAtencion, _
            lnIdAtencion As Long, oConexion As ADODB.Connection) As Boolean
            
    Dim oDoAtencion As New DOAtencion
    Dim oAtenIntePlanDesPaciente As New AtenIntePlanDesPaciente
    
    oDoAtencion.idAtencion = lnIdAtencion
    oDoAtencion.idPaciente = oDoPerinatalAtencion.idPaciente
    
    oAtenIntePlanDesPaciente.Conexion = oConexion
    eliminarDatosAtencionIntegral = oAtenIntePlanDesPaciente.EliminarAtencionIntegral(oDoAtencion)
End Function

'Actualizado 14102014
Function AdmisionBuscarPacientesAltaMedica(lcFecha As String, lnIdServicio As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New ADODB.Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
Dim ms_MensajeError As String
    Set AdmisionBuscarPacientesAltaMedica = Nothing
    ms_MensajeError = ""
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AdmisionBuscarPacientesAltaMedica"
        Set oParameter = .CreateParameter("@lcFecha", adVarChar, adParamInput, 10, lcFecha): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdServicio", adInteger, adParamInput, 0, lnIdServicio): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set AdmisionBuscarPacientesAltaMedica = oRecordset
    Set oCommand = Nothing
    Set oParameter = Nothing
   
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function

'mgaray20141015
Function AtencionesDiagnosticoAgregarOModificar(oAtencionesDiagnosticos As AtencionesDiagnosticos, _
            oDOAtencionDiagnostico As DOAtencionDiagnostico) As Boolean
    Dim oRsAtencionesDiagnotico As ADODB.Recordset
    
    Set oRsAtencionesDiagnotico = oAtencionesDiagnosticos.SeleccionPorIdAtencionDiagnosticoLab(oDOAtencionDiagnostico)
    
    If oRsAtencionesDiagnotico.RecordCount = 0 Then
        AtencionesDiagnosticoAgregarOModificar = oAtencionesDiagnosticos.Insertar(oDOAtencionDiagnostico)
    Else
        oRsAtencionesDiagnotico.MoveFirst
        oDOAtencionDiagnostico.IdAtencionDiagnostico = oRsAtencionesDiagnotico.Fields!IdAtencionDiagnostico
        AtencionesDiagnosticoAgregarOModificar = oAtencionesDiagnosticos.ModificarTodosCampos(oDOAtencionDiagnostico)
    End If
End Function
'mgaray20141024
Function PerinatalModicarOrdenServicio(lIdAtencion As Long, lidOrden As Long, _
                IdUsuarioAuditoria As Long, oConexion As Connection) As Boolean
    On Error GoTo ErrCeAgr
'    Dim oConexion As New ADODB.Connection
    Dim oPerinatalAtencioncpt As New PerinatalAtencionCpt
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    
    Dim oDoPerinatalAtencionCpt As New DoPerinatalAtencionCpt
    
    PerinatalModicarOrdenServicio = False
    
    oDoPerinatalAtencionCpt.idLista = sighItemPlanIntegral.Inmunizacion
    oDoPerinatalAtencionCpt.idAtencion = lIdAtencion
    oDoPerinatalAtencionCpt.idorden = lidOrden
    oDoPerinatalAtencionCpt.IdUsuarioAuditoria = IdUsuarioAuditoria
    
'    oConexion.CommandTimeout = 300
'    oConexion.CursorLocation = adUseClient
'    oConexion.Open sighentidades.CadenaConexion

    Set oPerinatalAtencioncpt.Conexion = oConexion
    PerinatalModicarOrdenServicio = oPerinatalAtencioncpt.ModificarOrdenServicio(oDoPerinatalAtencionCpt)
'    oConexion.Close
ErrCeAgr:
'    oConexion.Close
'    Set oConexion = Nothing
    Set oPerinatalAtencioncpt = Nothing
End Function

Function PerinatalBuscarOrdenServicioInmunizacion(lnIdAtencion As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
    Dim oRecordset As New ADODB.Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    Dim oConexion As New ADODB.Connection
    Dim ms_MensajeError As String
    Dim oPerinatalAtencioncpt As New PerinatalAtencionCpt
    Dim DoPerinatalAtencionCpt As New DoPerinatalAtencionCpt
    
    Set PerinatalBuscarOrdenServicioInmunizacion = Nothing
    
    ms_MensajeError = ""
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oPerinatalAtencioncpt.Conexion = oConexion
    DoPerinatalAtencionCpt.idAtencion = lnIdAtencion
    
    Set oRecordset = oPerinatalAtencioncpt.PerinatalAtenBuscarOrdenServicioInmunizaciones(DoPerinatalAtencionCpt)
 
   Set PerinatalBuscarOrdenServicioInmunizacion = oRecordset
    Set oCommand = Nothing
    Set oParameter = Nothing
   
Exit Function
ManejadorDeError:
   ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de acceso a datos"
Exit Function
End Function

'mgaray201410c
Public Function ValidarLabDiagnosticoAtencionCREDFromRs(oRsDiagnosticos As ADODB.Recordset, sNombreColumnaCie As String, _
                ByRef lNroSesion As String, sNombreColumnaLab As String, sCodigoCIE As String) As Boolean
'    Dim sCodigoCIE As String
    Dim bResultado As Boolean
    
    bResultado = True
'    sCodigoCIE = ObtenerCodigoCIEParaAtencionCRED
    
    If oRsDiagnosticos.RecordCount > 0 Then
        oRsDiagnosticos.MoveFirst
        While oRsDiagnosticos.EOF = False
            bResultado = ValidarLabDiagnosticoAtencionCRED(sCodigoCIE, oRsDiagnosticos.Fields(sNombreColumnaCie).Value, _
                                lNroSesion, IIf(IsNull(oRsDiagnosticos.Fields(sNombreColumnaLab).Value), "", oRsDiagnosticos.Fields(sNombreColumnaLab).Value))
            If bResultado = False Then
                bResultado = False
                oRsDiagnosticos.MoveLast
            End If
            oRsDiagnosticos.MoveNext
        Wend
        oRsDiagnosticos.MoveFirst
    End If
    ValidarLabDiagnosticoAtencionCREDFromRs = bResultado
End Function

'validar si en la atenci�n no hay una sesion por ejecutar validar que no se ingrese el codigo de diagnostico correspondiente a control rutinario del ni�o
Public Function ValidarIngresoDiagnosticoAtencionCREDFromRs(oRsDiagnosticos As ADODB.Recordset, sNombreColumnaCie As String, _
                ByRef lNroSesion As String, sCodigoCIE As String) As Boolean

    Dim bResultado As Boolean
    bResultado = True
    'si no hay sesion por ejecutar comprobar que no se este ingresando el diagnostico de control rutinario del ni�o
    If lNroSesion = "" Then
        If oRsDiagnosticos.RecordCount > 0 Then
            oRsDiagnosticos.MoveFirst
            While oRsDiagnosticos.EOF = False
                If UCase(Trim(oRsDiagnosticos.Fields(sNombreColumnaCie).Value)) = UCase(Trim(sCodigoCIE)) Then
                    bResultado = False
                    oRsDiagnosticos.MoveLast
                End If
                oRsDiagnosticos.MoveNext
            Wend
            oRsDiagnosticos.MoveFirst
        End If
    End If
    ValidarIngresoDiagnosticoAtencionCREDFromRs = bResultado
End Function

Public Function ObtenerCodigoCIEParaAtencionCRED() As String
    ObtenerCodigoCIEParaAtencionCRED = lcBuscaParametro.SeleccionaFilaParametro(349)
End Function

'validar que el codigo lab ingresado para el control rutinario del ni�o corresponda a la sesion que se esta ejecutando
Private Function ValidarLabDiagnosticoAtencionCRED(sCodigoCIE As String, sCodigoCIEDx As String, lNroSesion As String, sLab As String) As Boolean
    Dim bResultado As Boolean
    bResultado = True
    'solo verifica el lab si el codigo cie pertenece a control rutinario del ni�o
    If UCase(Trim(sCodigoCIEDx)) = UCase(Trim(sCodigoCIE)) Then
        If UCase(Trim(sLab)) <> UCase(Trim(lNroSesion)) Then
            bResultado = False
        End If
    End If
    ValidarLabDiagnosticoAtencionCRED = bResultado
End Function

Private Function AgregarDiagnosticosAtencionDesdePerinatal(oRsDxDesarrollo As ADODB.Recordset, _
            oAtencionesDiagnosticos As AtencionesDiagnosticos, oDOAtencionDiagnostico As DOAtencionDiagnostico, _
            oRsTmpCodigoHis As ADODB.Recordset) As Boolean
            
    oDOAtencionDiagnostico.IdDiagnostico = oRsDxDesarrollo.Fields!id
    oDOAtencionDiagnostico.idAtencion = oRsDxDesarrollo.Fields!idAtencion
    oDOAtencionDiagnostico.IdClasificacionDx = oRsDxDesarrollo.Fields!IdClasificacionDx
    oDOAtencionDiagnostico.IdSubclasificacionDx = oRsDxDesarrollo.Fields!IdSubclasificacionDx
    If Not IsNull(oRsDxDesarrollo.Fields!labConfHIS) Then
        oDOAtencionDiagnostico.labConfHIS = oRsDxDesarrollo.Fields!labConfHIS
    Else
        If Not oRsTmpCodigoHis.EOF Then
            oDOAtencionDiagnostico.labConfHIS = Left(oRsTmpCodigoHis.Fields!LabHis, InStr(oRsTmpCodigoHis.Fields!LabHis, "-") - 1)
        Else
            oDOAtencionDiagnostico.labConfHIS = Space(3)
        End If
    End If
    AgregarDiagnosticosAtencionDesdePerinatal = AtencionesDiagnosticoAgregarOModificar(oAtencionesDiagnosticos, oDOAtencionDiagnostico)
End Function

Function BuscaOtrosCPTyExamenesparaFormatoHIS(lnIdCuentaAtencion As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New ADODB.Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "BuscaOtrosCPTyExamenesparaFormatoHIS"
        Set oParameter = .CreateParameter("@lnIdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set BuscaOtrosCPTyExamenesparaFormatoHIS = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

'mgaray201503
Public Function UltimoNroHistoriaGenerado() As Long
On Error GoTo miError
    Dim oConexion As New ADODB.Connection
    Dim oHistoriasClinicas As New HistoriasClinicas
    
    Dim oRsDesarrolloCabecera As ADODB.Recordset
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    
    Set oHistoriasClinicas.Conexion = oConexion
    UltimoNroHistoriaGenerado = oHistoriasClinicas.UltimoNroHistoria()
    oConexion.Close
miError:
    If Err Then
        MsgBox Err.Number & " : " & Err.Description, vbInformation, "Error"
    End If
    Set oConexion = Nothing
End Function






'********************************debb-27/05/2015
Function AdmisionCEatenderAlaVezEnVariosCE(oDoAtencion As DOAtencion, oDiagnosticos As Collection, _
                             mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
                             oDOPaciente As doPaciente, oDOCuentaAtencion As DOCuentaAtencion, _
                             mi_opcion As sghOpciones) As Boolean
Dim oConexion As New ADODB.Connection
Dim oCuentaAtencion As New CuentasAtencion
Dim oAtencion As New Atenciones
Dim oAtencionesDx As New AtencionesDiagnosticos
Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
Dim ml_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
Dim oBuscaCodigoNombre As New SIGHNegocios.ReglasComunes
Dim mo_ReglasArchivoClinico As New SIGHNegocios.ReglasArchivoClinico
Dim lcMinutosCita As String
Dim lnPrecioUnitario As Double
Dim lcCodigoNombre As String
Dim oRsTmp1 As New Recordset
Dim lcSql As String
Dim bProcesoOK As Boolean
Dim bPacienteNuevo As Boolean
Dim lIdcuentaAtencion As Long
Dim lnFor As Long
'Dim rs As New Recordset

    
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.BeginTrans
    
    Set oCuentaAtencion.Conexion = oConexion
    Set oAtencion.Conexion = oConexion
    Set oAtencionesDx.Conexion = oConexion
    Set oAtencionesDatosAdicionales.Conexion = oConexion
    bProcesoOK = True
    '
    If mi_opcion = sghAgregar Then
        oDOCuentaAtencion.idPaciente = oDOPaciente.idPaciente
        oDOCuentaAtencion.FechaCreacion = CDate(oDoAtencion.FechaIngreso & " " & oDoAtencion.HoraIngreso)
        If Not oCuentaAtencion.Insertar(oDOCuentaAtencion) Then
            bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
        End If
    ElseIf mi_opcion = sghEliminar Then
        oDOCuentaAtencion.IdEstado = 9
        If Not oCuentaAtencion.Modificar(oDOCuentaAtencion) Then
            bProcesoOK = False: ms_MensajeError = oCuentaAtencion.MensajeError: GoTo Terminar
        End If
    End If
    '
    'IMPORTANTE!!!!!:    Aqui se crea ATENCION
    If mi_opcion = sghAgregar Then
        oDoAtencion.IdCuentaAtencion = oDOCuentaAtencion.IdCuentaAtencion   'Se acocia a su atenci�n
        If Not oAtencion.Insertar(oDoAtencion) Then
            bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
        End If
    Else
        If mi_opcion = sghEliminar Then
           oDoAtencion.IdEstadoAtencion = 0
        End If
        If Not oAtencion.Modificar(oDoAtencion) Then
            bProcesoOK = False: ms_MensajeError = oAtencion.MensajeError: GoTo Terminar
        End If
    End If
    'Agregar diagnosticos
    If mi_opcion = sghModificar Then
         If Not oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion) Then
             bProcesoOK = False: GoTo Terminar
         End If
    End If
    'datos adicionales
    If mi_opcion <> sghEliminar Then
        mo_DoAtencionDatosAdicionales.idAtencion = oDoAtencion.idAtencion
        If mi_opcion = sghAgregar Then
            If Not oAtencionesDatosAdicionales.Insertar(mo_DoAtencionDatosAdicionales) Then
                bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
            End If
        Else
            If Not oAtencionesDatosAdicionales.Modificar(mo_DoAtencionDatosAdicionales) Then
                bProcesoOK = False: ms_MensajeError = oAtencionesDatosAdicionales.MensajeError: GoTo Terminar
            End If
        End If
    End If
    '
Terminar:
    If bProcesoOK Then
        AdmisionCEatenderAlaVezEnVariosCE = True
        oConexion.CommitTrans
    Else
        AdmisionCEatenderAlaVezEnVariosCE = False
        oConexion.RollbackTrans
    End If
            
    oConexion.Close
    Set oConexion = Nothing
    Set oCuentaAtencion = Nothing
    Set oAtencion = Nothing
    Set oAtencionesDx = Nothing
    Set ml_ReglasFacturacion = Nothing
    Set oBuscaCodigoNombre = Nothing
    Set oRsTmp1 = Nothing
    Set mo_ReglasArchivoClinico = Nothing
    Set oAtencionesDatosAdicionales = Nothing
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaSeleccionarXidServicio(lnIdServicio As Long, oConexion As Connection) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaSeleccionarXidServicio"
        Set oParameter = .CreateParameter("@idServicio", adInteger, adParamInput, 0, lnIdServicio): .Parameters.Append oParameter
        Set oRecordset = .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaSeleccionarXidServicio = oRecordset
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaMovUltimo(oConexion As Connection) As Long
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaMovUltimo"
        Set oRecordset = .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   If oRecordset.RecordCount > 0 Then
     ServiciosAtenSimultaneaMovUltimo = oRecordset!AScorrelativo
   Else
     ServiciosAtenSimultaneaMovUltimo = 0
   End If
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

'debb-27/05/2015
Function ServiciosAtenSimultaneaMovAgregar(lnIdCorrelativo As Long, lnIdAtencion As Long, oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaMovAgregar"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   ServiciosAtenSimultaneaMovAgregar = True
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaMovXidatencion(lnIdAtencion As Long, oConexion As Connection) As Long
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaMovXidatencion"
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   If oRecordset.RecordCount = 0 Then
      ServiciosAtenSimultaneaMovXidatencion = 0
   Else
      ServiciosAtenSimultaneaMovXidatencion = oRecordset!AScorrelativo
   End If
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
'debb-27/05/2015
Function AtencionesEnOtrosConsultoriosAlMismoTiempo(mo_Paciente As doPaciente, mo_Atenciones As DOAtencion, _
                                                    mo_DoAtencionDatosAdicionales As DoAtencionDatosAdicionales, _
                                                    mo_CuentasAtencion As DOCuentaAtencion, _
                                                    mo_DOAtencionesCE As DOAtencionesCE, _
                                                    mo_lnIdTablaLISTBARITEMS As Long, mo_lcNombrePc As String, _
                                                    mi_opcion As sighEntidades.sghOpciones, _
                                                    Optional oRsDx As Recordset, _
                                                    Optional ml_TipoDiagnostico As sghTiposDiagnostico, _
                                                    Optional oRsCPT As Recordset, _
                                                    Optional lbSePulsoBOTON_CANCELAR As Boolean, _
                                                    Optional ml_AScorrelativo As Long) As Boolean
                                                    
                                                    
    On Error GoTo ErrImpCWEB
    Dim oConexion As New Connection
    Dim oRsAtencionSimultanea As New Recordset
    Dim oRsTmpBuscaAtencion As New Recordset
    Dim oRsTmp1 As New Recordset
    Dim oRsAtencionesExistentes As New Recordset
    Dim mo_Paciente1 As New doPaciente
    Dim mo_Atencion1 As New DOAtencion
    Dim mo_Diagnostico1 As New Collection
    Dim mo_DoAtencionDatosAdicional1 As New DoAtencionDatosAdicionales
    Dim oDOCuentaAtencion1 As New DOCuentaAtencion
    Dim mo_DOAtencionCE1 As New DOAtencionesCE
    Dim oDOAtencionDiagnostico As DOAtencionDiagnostico
    Dim lnIdAtencionNueva As Long
    Dim lbGrabaAtencionJamo As Boolean
    Dim lnUltimoCorrelativo As Long
    Dim mi_opcion1 As sghOpciones
    Dim lnFor As Integer, lbYaExistenAtenciones As Boolean, lbNuevo As Boolean
    Dim lnIdOrden As Long, lnIdProducto As Long, lcLabConfHIS As String, lbSeEliminaAtencion As Boolean
    '
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    '
    If ml_AScorrelativo > 0 Then
        Set oRsAtencionSimultanea = ServiciosAtenSimultaneaSeleccionarXidServicio(mo_Atenciones.idServicioIngreso, oConexion)
        If oRsAtencionSimultanea.RecordCount > 0 Then
            Set mo_Paciente1 = mo_Paciente
            Set mo_Atencion1 = mo_Atenciones
            
            Set mo_DoAtencionDatosAdicional1 = mo_DoAtencionDatosAdicionales
            Set oDOCuentaAtencion1 = mo_CuentasAtencion
            Set mo_DOAtencionCE1 = mo_DOAtencionesCE
            '
            If mi_opcion = sghAgregar Then
                lbYaExistenAtenciones = False
                lnUltimoCorrelativo = ServiciosAtenSimultaneaMovXidatencion(mo_Atenciones.idAtencion, oConexion)
                If lnUltimoCorrelativo > 0 Then
                    Set oRsAtencionesExistentes = ServiciosAtenSimultaneaMovXcorrelativo(lnUltimoCorrelativo, False)
                    oRsAtencionesExistentes.Filter = "idatencion<>" & mo_Atenciones.idAtencion
                    If oRsAtencionesExistentes.RecordCount > 0 Then
                       lbYaExistenAtenciones = True
                    End If
                Else
                    lnUltimoCorrelativo = ServiciosAtenSimultaneaMovUltimo(oConexion) + 1
                    If ServiciosAtenSimultaneaMovAgregar(lnUltimoCorrelativo, mo_Atenciones.idAtencion, oConexion) = True Then
                    End If
                End If
                oRsAtencionSimultanea.MoveFirst
                Do While Not oRsAtencionSimultanea.EOF
                    lbNuevo = True
                    If lbYaExistenAtenciones = True Then
                       oRsAtencionesExistentes.MoveFirst
                       oRsAtencionesExistentes.Find "idServicioIngreso=" & oRsAtencionSimultanea!idServicioAtencionSimultanea
                       If Not oRsAtencionesExistentes.EOF Then
                          lbNuevo = False
                       End If
                    End If
                    If lbNuevo = True Then
                        mo_Atencion1.idServicioIngreso = oRsAtencionSimultanea!idServicioAtencionSimultanea
                        mi_opcion1 = sghAgregar
                        If AdmisionCEatenderAlaVezEnVariosCE(mo_Atencion1, mo_Diagnostico1, mo_DoAtencionDatosAdicional1, _
                                                                              mo_Paciente1, oDOCuentaAtencion1, mi_opcion1) = False Then
                             MsgBox ms_MensajeError: GoTo ErrImpCWEB
                        End If
                        If ServiciosAtenSimultaneaMovAgregar(lnUltimoCorrelativo, mo_Atencion1.idAtencion, oConexion) = True Then
                        End If
                    End If
                    oRsAtencionSimultanea.MoveNext
                Loop
            Else
                lbSeEliminaAtencion = False
                lnUltimoCorrelativo = ServiciosAtenSimultaneaMovXidatencion(mo_Atenciones.idAtencion, oConexion)
                Set oRsAtencionSimultanea = ServiciosAtenSimultaneaMovXcorrelativo(lnUltimoCorrelativo, False)
                oRsAtencionSimultanea.Filter = "idatencion<>" & mo_Atenciones.idAtencion
                If oRsAtencionSimultanea.RecordCount > 0 Then
                    oRsAtencionSimultanea.MoveFirst
                    Do While Not oRsAtencionSimultanea.EOF
                        Set oRsTmp1 = AtencionesSeleccionarPorIdAtencion(oRsAtencionSimultanea.Fields("idatencion").Value)
                        If oRsTmp1.RecordCount > 0 Then
                             mo_Atencion1.idAtencion = oRsTmp1!idAtencion
                             mo_Atencion1.IdCuentaAtencion = oRsTmp1!IdCuentaAtencion
                             mo_Atencion1.idServicioIngreso = oRsTmp1!idServicioIngreso
                             mo_Atencion1.IdEstadoAtencion = oRsTmp1!IdEstadoAtencion
                             oDOCuentaAtencion1.IdCuentaAtencion = oRsTmp1!IdCuentaAtencion
                             oDOCuentaAtencion1.IdEstado = 1
                             mi_opcion1 = mi_opcion
                        End If
                        oRsTmp1.Close
                        '*** agrega Dx que corresponden
                        If mo_lnIdTablaLISTBARITEMS = sghOpcionGalenHos.sghRegistroAtencionCE Then
                            If mo_Diagnostico1.Count > 0 Then
                                For lnFor = mo_Diagnostico1.Count To 1
                                    mo_Diagnostico1.Remove (lnFor)
                                Next
                            End If
                            oRsDx.Filter = "idcuentaatencion=" & mo_Atencion1.IdCuentaAtencion
                            If oRsDx.RecordCount > 0 Then
                               oRsDx.MoveFirst
                               Do While Not oRsDx.EOF
                                    Set oDOAtencionDiagnostico = New DOAtencionDiagnostico
                                    oDOAtencionDiagnostico.IdAtencionDiagnostico = 0
                                    oDOAtencionDiagnostico.idAtencion = mo_Atencion1.idAtencion
                                    oDOAtencionDiagnostico.IdDiagnostico = oRsDx!IdDiagnostico
                                    oDOAtencionDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
                                    oDOAtencionDiagnostico.IdSubclasificacionDx = oRsDx!IdTipoDiagnostico
                                    oDOAtencionDiagnostico.IdUsuarioAuditoria = mo_Atencion1.IdUsuarioAuditoria
                                    oDOAtencionDiagnostico.labConfHIS = IIf(IsNull(oRsDx!labConfHIS), "", oRsDx!labConfHIS)
                                    mo_Diagnostico1.Add oDOAtencionDiagnostico
                                    oRsDx.MoveNext
                               Loop
                            Else
                               lbSeEliminaAtencion = True
                            End If
                         End If
                         '
                         If oRsCPT.RecordCount > 0 Then
                               oRsCPT.MoveFirst
                               Do While Not oRsCPT.EOF
                                  If oRsCPT.Fields!IdCuentaAtencion = mo_Atencion1.IdCuentaAtencion Then
                                     lbSeEliminaAtencion = False
                                     Exit Do
                                  End If
                                  oRsCPT.MoveNext
                               Loop
                         End If
                         '
                         If lbSeEliminaAtencion = True Then
                            mi_opcion1 = sghEliminar
                         End If
                         If lbSePulsoBOTON_CANCELAR = True Then
                            If mi_opcion1 = sghEliminar Then
                                If AdmisionCEatenderAlaVezEnVariosCE(mo_Atencion1, mo_Diagnostico1, mo_DoAtencionDatosAdicional1, _
                                                                                     mo_Paciente1, oDOCuentaAtencion1, mi_opcion1) = False Then
                                    MsgBox ms_MensajeError: GoTo ErrImpCWEB
                                End If
                            End If
                         Else
                            If AdmisionCEatenderAlaVezEnVariosCE(mo_Atencion1, mo_Diagnostico1, mo_DoAtencionDatosAdicional1, _
                                                                                 mo_Paciente1, oDOCuentaAtencion1, mi_opcion1) = False Then
                                MsgBox ms_MensajeError: GoTo ErrImpCWEB
                            End If
                            If mo_lnIdTablaLISTBARITEMS = sghOpcionGalenHos.sghRegistroAtencionCE And lbSeEliminaAtencion = False Then
                              
                               '***Jamo
                               lnIdAtencionNueva = mo_Atencion1.idAtencion
                               Set oRsTmpBuscaAtencion = AtencionCESeleccionarPorIdAtencion(lnIdAtencionNueva)
                               mo_DOAtencionCE1.idAtencion = lnIdAtencionNueva
                               With mo_DOAtencionCE1
                                    .CitaIdServicio = mo_Atencion1.idServicioIngreso
                                    .CitaServicioJamo = mo_ReglasFacturacion.BuscaServicioActualDelPaciente(mo_Atencion1.idServicioIngreso)
                               End With
                               If oRsTmpBuscaAtencion.RecordCount = 0 Then
                                   lbGrabaAtencionJamo = AtencionCEAgregar(mo_DOAtencionCE1, mo_lnIdTablaLISTBARITEMS, _
                                                                mo_lcNombrePc, "IdAtencion: " & Trim(Str(lnIdAtencionNueva)) & "(desde Atenci�n)")
                               Else
                                   lbGrabaAtencionJamo = AtencionCEModificar(mo_DOAtencionCE1, mo_lnIdTablaLISTBARITEMS, _
                                                                mo_lcNombrePc, "IdAtencion: " & Trim(Str(lnIdAtencionNueva)) & "(desde Atenci�n)")
                               End If
                            End If
                         End If
                         If lbSeEliminaAtencion = True Then
                            If ServiciosAtenSimultaneaMovElimXatencion(lnUltimoCorrelativo, mo_Atencion1.idAtencion, oConexion) = True Then
                            End If
                         End If
                         oRsAtencionSimultanea.MoveNext
                    Loop
                    If mi_opcion = sghEliminar Then
                       If ServiciosAtenSimultaneaMovEliminar(lnUltimoCorrelativo, oConexion) Then
                          MsgBox ms_MensajeError: GoTo ErrImpCWEB
                       End If
                    End If
                End If
            End If
        End If
        oRsAtencionSimultanea.Close
    End If
    '
    If lbSePulsoBOTON_CANCELAR = False Then
        If Not (oRsCPT Is Nothing) Then
            If oRsCPT.RecordCount > 0 Then
               oRsCPT.MoveFirst
               Do While Not oRsCPT.EOF
                  lnIdOrden = oRsCPT!idorden
                  lnIdProducto = oRsCPT!idproducto
                  lcLabConfHIS = IIf(IsNull(oRsCPT!labConfHIS), "", oRsCPT!labConfHIS)
                  If mo_ReglasFacturacion.FacturacionServicioDespachoActualizaLAB(lnIdOrden, lnIdProducto, lcLabConfHIS, oConexion) = False Then
                     MsgBox ms_MensajeError: GoTo ErrImpCWEB
                  End If
                  oRsCPT.MoveNext
               Loop
            End If
        End If
    End If
    '
    oConexion.Close
    AtencionesEnOtrosConsultoriosAlMismoTiempo = True
ErrImpCWEB:
    If AtencionesEnOtrosConsultoriosAlMismoTiempo = False Then
       MsgBox "Atenciones en otros CONSULTORIOS:  " & Err.Description
'Resume
    End If
    Set oConexion = Nothing
    Set oRsAtencionSimultanea = Nothing
    Set oRsTmpBuscaAtencion = Nothing
    Set oRsTmp1 = Nothing
    Set mo_Paciente1 = Nothing
    Set mo_Atencion1 = Nothing
    Set mo_Diagnostico1 = Nothing
    Set mo_DoAtencionDatosAdicional1 = Nothing
    Set oDOCuentaAtencion1 = Nothing
    Set mo_DOAtencionCE1 = Nothing
    Set oDOAtencionDiagnostico = Nothing
    Set mo_Diagnostico1 = Nothing
    Set oRsAtencionesExistentes = Nothing
    'Resume
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaMovEliminar(lnIdCorrelativo As Long, oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaMovEliminar"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   ServiciosAtenSimultaneaMovEliminar = True
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaMovXcorrelativo(lnIdCorrelativo As Long, lbOrdenadoPorConsultorio As Boolean) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaMovXcorrelativo"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@OrdenadoPorConsultorio", adInteger, adParamInput, 0, IIf(lbOrdenadoPorConsultorio = True, 1, 0)): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaMovXcorrelativo = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaMovCpt(lnIdCorrelativo As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaMovCpt"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaMovCpt = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function


Function ActualizaVariosFUASdeVariosConsultorios(lnIdAtencion As Long, oRsDx As Recordset, oRsCPT As Recordset, _
                       oRsRayosX As Recordset, oRsEcografiaO As Recordset, oRsEcografiaG As Recordset, _
                       oRsTomografia As Recordset, oRsAnatomia As Recordset, oRsPatologia As Recordset, _
                       oRsBanco As Recordset, oRsFarmacia As Recordset, lnAScorrelativo As Long) As Boolean
    On Error GoTo ErrImpCWEB
    Dim oConexion As New Connection
    Dim rsConsultorios As New Recordset
    Dim rsFuas As New Recordset
    Dim lnIdAtencion1 As Long, lnIdFuaIdCuentaAtencion As Long, lcFuaCodigoPrestacion As String
    '
    Set rsFuas = ServiciosAtenSimultaneaFuaXcorrelativo(lnAScorrelativo)
    rsFuas.Filter = "idFuaIdCuentaAtencion>0"
    '
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.BeginTrans
    '
    If lnAScorrelativo = 0 Then
        If ServiciosAtenSimultaneaFuaElimXatencion(lnAScorrelativo, lnIdAtencion, oConexion) = False Then
           GoTo ErrImpCWEB
        End If
    Else
        If ServiciosAtenSimultaneaFuaEliminar(lnAScorrelativo, oConexion) = False Then
           GoTo ErrImpCWEB
        End If
    End If
    '
    Set rsConsultorios = ServiciosAtenSimultaneaMovXcorrelativo(lnAScorrelativo, False)
    '
    If oRsDx.RecordCount > 0 Then
       oRsDx.MoveFirst
       Do While Not oRsDx.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsDx!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If lnAScorrelativo = 0 Then
                lnIdAtencion1 = lnIdAtencion
          Else
                rsConsultorios.MoveFirst
                rsConsultorios.Find "idCuentaAtencion=" & oRsDx!IdCuentaAtencion
                lnIdAtencion1 = rsConsultorios!idAtencion
          End If
          '
          lcFuaCodigoPrestacion = IIf(IsNull(oRsDx!FuaCodigoPrestacion), "", oRsDx!FuaCodigoPrestacion)
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion1, oRsDx!IdDiagnostico, _
                                               3, oRsDx!fua, lnIdFuaIdCuentaAtencion, oConexion, _
                                               lcFuaCodigoPrestacion) = False Then
             GoTo ErrImpCWEB
          End If
          oRsDx.MoveNext
       Loop
    End If
    '
    If oRsCPT.RecordCount > 0 Then
       oRsCPT.MoveFirst
       Do While Not oRsCPT.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsCPT!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If lnAScorrelativo = 0 Then
                lnIdAtencion1 = lnIdAtencion
          Else
                rsConsultorios.MoveFirst
                rsConsultorios.Find "idCuentaAtencion=" & oRsCPT!IdCuentaAtencion
                lnIdAtencion1 = rsConsultorios!idAtencion
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion1, oRsCPT!idproducto, _
                                            1, oRsCPT!fua, lnIdFuaIdCuentaAtencion, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsCPT.MoveNext
       Loop
    End If
    '
    If oRsRayosX.RecordCount > 0 Then
       oRsRayosX.MoveFirst
       Do While Not oRsRayosX.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsRayosX!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion, oRsRayosX!id, _
                                               1, oRsRayosX!fua, lnIdFuaIdCuentaAtencion, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsRayosX.MoveNext
       Loop
    End If
    '
    If oRsEcografiaO.RecordCount > 0 Then
       oRsEcografiaO.MoveFirst
       Do While Not oRsEcografiaO.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsEcografiaO!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion, oRsEcografiaO!id, _
                                               1, oRsEcografiaO!fua, lnIdFuaIdCuentaAtencion, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsEcografiaO.MoveNext
       Loop
    End If
    '
    If oRsEcografiaG.RecordCount > 0 Then
       oRsEcografiaG.MoveFirst
       Do While Not oRsEcografiaG.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsEcografiaG!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion, oRsEcografiaG!id, _
                                               1, lnIdFuaIdCuentaAtencion, oRsEcografiaG!fua, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsEcografiaG.MoveNext
       Loop
    End If
    '
    If oRsTomografia.RecordCount > 0 Then
       oRsTomografia.MoveFirst
       Do While Not oRsTomografia.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsTomografia!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion, oRsTomografia!id, _
                                               1, oRsTomografia!fua, lnIdFuaIdCuentaAtencion, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsTomografia.MoveNext
       Loop
    End If
    '
    If oRsAnatomia.RecordCount > 0 Then
       oRsAnatomia.MoveFirst
       Do While Not oRsAnatomia.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsAnatomia!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion, oRsAnatomia!id, _
                                               1, oRsAnatomia!fua, lnIdFuaIdCuentaAtencion, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsAnatomia.MoveNext
       Loop
    End If
    '
    If oRsPatologia.RecordCount > 0 Then
       oRsPatologia.MoveFirst
       Do While Not oRsPatologia.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsPatologia!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion, oRsPatologia!id, _
                                               1, oRsPatologia!fua, lnIdFuaIdCuentaAtencion, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsPatologia.MoveNext
       Loop
    End If
    '
    If oRsBanco.RecordCount > 0 Then
       oRsBanco.MoveFirst
       Do While Not oRsBanco.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsBanco!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion, oRsBanco!id, _
                                                1, oRsBanco!fua, lnIdFuaIdCuentaAtencion, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsBanco.MoveNext
       Loop
    End If
    '
    If oRsFarmacia.RecordCount > 0 Then
       oRsFarmacia.MoveFirst
       Do While Not oRsFarmacia.EOF
          lnIdFuaIdCuentaAtencion = 0
          If rsFuas.RecordCount > 0 Then
             rsFuas.MoveFirst
             rsFuas.Find "idFuaCorrelativo=" & oRsFarmacia!fua
             If Not rsFuas.EOF Then
                lnIdFuaIdCuentaAtencion = rsFuas!idFuaIdCuentaAtencion
             End If
          End If
          '
          If ServiciosAtenSimultaneaFuaAgregar(lnAScorrelativo, lnIdAtencion, oRsFarmacia!id, _
                                                2, oRsFarmacia!fua, lnIdFuaIdCuentaAtencion, oConexion, "") = False Then
             GoTo ErrImpCWEB
          End If
          oRsFarmacia.MoveNext
       Loop
    End If
    '
    ActualizaVariosFUASdeVariosConsultorios = True
ErrImpCWEB:
    If ActualizaVariosFUASdeVariosConsultorios = False Then
       MsgBox "Al grabar tabla ServiciosAtenSimultaneaFUA " & Chr(13) & Err.Description
       oConexion.RollbackTrans
    Else
       oConexion.CommitTrans
    End If
    oConexion.Close
    Set oConexion = Nothing
    Exit Function
    Resume
End Function
Function ServiciosAtenSimultaneaFuaEliminar(lnIdCorrelativo As Long, oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaFuaEliminar"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   ServiciosAtenSimultaneaFuaEliminar = True
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
Function ServiciosAtenSimultaneaFuaAgregar(lnIdCorrelativo As Long, lnIdAtencion As Long, lnItem As Long, _
                                           lnIdTipo As Long, lnIdFuaCorrelativo As Long, lnIdFuaIdCuentaAtencion As Long, _
                                           oConexion As Connection, lcFuaCodigoPrestacion As String) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaFuaAgregar"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@item", adInteger, adParamInput, 0, lnItem): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idTipo", adInteger, adParamInput, 0, lnIdTipo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idFuaCorrelativo", adInteger, adParamInput, 0, lnIdFuaCorrelativo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idFuaIdCuentaAtencion", adInteger, adParamInput, 0, IIf(lnIdFuaIdCuentaAtencion = 0, Null, lnIdFuaIdCuentaAtencion)): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@FuaCodigoPrestacion", adVarChar, adParamInput, 3, lcFuaCodigoPrestacion): .Parameters.Append oParameter
        .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   ServiciosAtenSimultaneaFuaAgregar = True
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
Function ServiciosAtenSimultaneaFuaXcorrelativo(lnIdCorrelativo As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaFuaXcorrelativo"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaFuaXcorrelativo = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function


Function ServiciosAtenSimultaneaFuaSoloDx(lnIdCorrelativo As Long, lbConInstruccionDISTINCT As Boolean) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaFuaSoloDx"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@conDistinct", adInteger, adParamInput, 0, IIf(lbConInstruccionDISTINCT = True, 1, 0)): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaFuaSoloDx = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function


Function ServiciosAtenSimultaneaFuaModificar(lnAScorrelativo As Long, lnIdFuaCorrelativo As Long, _
                                             lnIdFuaIdCuentaAtencion As Long) As Boolean
On Error GoTo ManejadorDeError
If lnAScorrelativo > 0 And lnIdFuaCorrelativo > 0 Then
    Dim oRecordset As New Recordset
    Dim oCommand As New ADODB.Command
    Dim oParameter As ADODB.Parameter
    Dim ms_MensajeError  As String
    Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
        ms_MensajeError = ""
        With oCommand
            .CommandType = adCmdStoredProc
            Set .ActiveConnection = oConexion
            .CommandTimeout = 150
            .CommandText = "ServiciosAtenSimultaneaFuaModificar"
            Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnAScorrelativo): .Parameters.Append oParameter
            Set oParameter = .CreateParameter("@IdFuaCorrelativo", adInteger, adParamInput, 0, lnIdFuaCorrelativo): .Parameters.Append oParameter
            Set oParameter = .CreateParameter("@idFuaIdCuentaAtencion", adInteger, adParamInput, 0, lnIdFuaIdCuentaAtencion): .Parameters.Append oParameter
            .Execute
            
       End With
       ServiciosAtenSimultaneaFuaModificar = True
       oConexion.Close
       Set oRecordset = Nothing
       Set oConexion = Nothing
       Set oCommand = Nothing
    End If
    Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaAgregar(lnIdServicio As Long, lnIdServicioAtencionSimultanea As Long, _
                                         oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaAgregar"
        Set oParameter = .CreateParameter("@IdServicio", adInteger, adParamInput, 0, lnIdServicio): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idServicioAtencionSimultanea", adInteger, adParamInput, 0, lnIdServicioAtencionSimultanea): .Parameters.Append oParameter
        .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   ServiciosAtenSimultaneaAgregar = True
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
Function ServiciosAtenSimultaneaEliminar(lnIdServicio As Long, oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaEliminar"
        Set oParameter = .CreateParameter("@IdServicio", adInteger, adParamInput, 0, lnIdServicio): .Parameters.Append oParameter
        .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   ServiciosAtenSimultaneaEliminar = True
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaSeleccionarXServicioAtencionSimultanea(lnIdServicioAtencionSimultanea As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaSeleccionarXConsultorio"
        Set oParameter = .CreateParameter("@IdServicioAtencionSimultanea", adInteger, adParamInput, 0, lnIdServicioAtencionSimultanea): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaSeleccionarXServicioAtencionSimultanea = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaMovElimXatencion(lnIdCorrelativo As Long, lnIdAtencion As Long, oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaMovElimXatencion"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   ServiciosAtenSimultaneaMovElimXatencion = True
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function

'debb-27/05/2015
Function ServiciosAtenSimultaneaImpHISxUPS(lcUPS As String) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaImpHISxUPS"
        Set oParameter = .CreateParameter("@ups", adVarChar, adParamInput, 6, lcUPS): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaImpHISxUPS = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
'debb-27/05/2015
Function ServiciosAtenSimultaneaFUAequivXups(lcUPS As String) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaFUAequivXups"
        Set oParameter = .CreateParameter("@ups", adVarChar, adParamInput, 6, lcUPS): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaFUAequivXups = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Sub CreaTemporalYcargaDxYcptXgrupo(ByRef rsDx As Recordset, oRecordsetDx As Recordset, _
                                   ByRef oRecordsetCpt As Recordset, lnIdAtencion As Long, _
                                   lbDesdeReporte As Boolean, lcAd040 As String)
       Dim lnGrupo As Integer, lnSubGrupo As Integer, lnFilas As Integer, lnFor As Integer
       Dim lnPesoKg As Double, oEdad As Edad, lnEdad As Long, lcLabConfHIS As String, lbSigue As Boolean
       Dim oRsAtencionCE As New Recordset, lnIndiceDxCPT As Long, lcLab As String
       Dim rsDxCopia As New Recordset, lcCptDx As String, lbCambioGrupo As Boolean
       Dim lnGrupoAnt As Integer, lnSubGrupoAnt As Integer
       
       If rsDx.State = 1 Then Set rsDx = Nothing
       Set rsDx = New Recordset
       With rsDx
              .Fields.Append "dDiagnostico", adVarChar, 255, adFldIsNullable
              .Fields.Append "idSubClasificacionDx", adInteger, 4, adFldIsNullable
              .Fields.Append "labConfHIS", adVarChar, 3, adFldIsNullable
              .Fields.Append "codigoCie10", adVarChar, 20, adFldIsNullable
              .Fields.Append "grupo", adInteger
              .Fields.Append "subgrupo", adInteger
              .Fields.Append "IdDxCpt", adInteger
              .Fields.Append "Dx", adVarChar, 255, adFldIsNullable
              .Fields.Append "TDx", adVarChar, 255, adFldIsNullable
              .Fields.Append "CDx", adVarChar, 255, adFldIsNullable
              .Fields.Append "LDx", adVarChar, 255, adFldIsNullable
              .CursorType = adOpenKeyset
              .LockType = adLockOptimistic
              .Open
        End With
        lnIndiceDxCPT = 1
        '
        If oRecordsetDx.RecordCount > 0 Then
           oRecordsetDx.MoveFirst
           Do While Not oRecordsetDx.EOF

              rsDx.AddNew
              rsDx.Fields!dDiagnostico = Left(oRecordsetDx!dDiagnostico, 255)
              rsDx.Fields!IdSubclasificacionDx = oRecordsetDx!IdSubclasificacionDx
              rsDx.Fields!labConfHIS = IIf(IsNull(oRecordsetDx!labConfHIS), "", oRecordsetDx!labConfHIS)
              rsDx.Fields!CodigoCIE10 = oRecordsetDx!CodigoCIE10
              rsDx.Fields!Grupo = IIf(IsNull(oRecordsetDx!GrupoHIS), 0, oRecordsetDx!GrupoHIS)
              rsDx.Fields!subGrupo = IIf(IsNull(oRecordsetDx!SubGrupoHIS), 0, oRecordsetDx!SubGrupoHIS)
              If lbDesdeReporte = False Then
                    rsDx.Fields!IdDxCpt = lnIndiceDxCPT
                    rsDx.Fields!Dx = sighEntidades.DevuelveCodigoDxSinPUNTO(Left(oRecordsetDx!CodigoCIE10, 6))
                    rsDx.Fields!TDx = IIf(oRecordsetDx!IdSubclasificacionDx = 101, "P", IIf(oRecordsetDx!IdSubclasificacionDx = 102, "D", "R"))
                    rsDx.Fields!CDx = IIf(IsNull(oRecordsetDx.Fields!ClaseDxHIS), "1", Left(oRecordsetDx.Fields!ClaseDxHIS, 1))
                    rsDx.Fields!LDx = IIf(IsNull(oRecordsetDx!labConfHIS), "", oRecordsetDx!labConfHIS)
                    lnIndiceDxCPT = lnIndiceDxCPT + 1
              End If
              rsDx.Update
              oRecordsetDx.MoveNext
           Loop
        End If
        If oRecordsetCpt.RecordCount > 0 Then
           oRecordsetCpt.MoveFirst
           Do While Not oRecordsetCpt.EOF
              
              rsDx.AddNew
              rsDx.Fields!dDiagnostico = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, " ", Left(oRecordsetCpt!nombre, 255))
              rsDx.Fields!IdSubclasificacionDx = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, 0, 102)
              rsDx.Fields!labConfHIS = IIf(IsNull(oRecordsetCpt!labConfHIS), "", oRecordsetCpt!labConfHIS)
              rsDx.Fields!CodigoCIE10 = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, " ", oRecordsetCpt!Codigo)
              rsDx.Fields!Grupo = IIf(IsNull(oRecordsetCpt!GrupoHIS), 0, oRecordsetCpt!GrupoHIS)
              rsDx.Fields!subGrupo = IIf(IsNull(oRecordsetCpt!SubGrupoHIS), 0, oRecordsetCpt!SubGrupoHIS)
              If lbDesdeReporte = False Then
                    rsDx.Fields!IdDxCpt = lnIndiceDxCPT
                    rsDx.Fields!Dx = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, " ", oRecordsetCpt!Codigo)
                    rsDx.Fields!TDx = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, " ", "D")
                    rsDx.Fields!CDx = ""
                    rsDx.Fields!LDx = IIf(IsNull(oRecordsetCpt!labConfHIS), "", oRecordsetCpt!labConfHIS)
                    lnIndiceDxCPT = lnIndiceDxCPT + 1
              End If
              rsDx.Update
              oRecordsetCpt.MoveNext
           Loop
        End If
        If rsDx.RecordCount > 0 Then
              rsDx.Sort = "grupo,subgrupo"
              rsDx.MoveLast
              If rsDx!Grupo > 0 Then
                 'agrega lineas en blanco
                 Do While True
                    lnIndiceDxCPT = 1
                    lbSigue = False
                    rsDx.MoveFirst
                    Do While Not rsDx.EOF
                       lnGrupo = rsDx!Grupo
                       lnSubGrupo = 1
                       lnFilas = 0
                       Do While Not rsDx.EOF And lnGrupo = rsDx!Grupo
                          lnFilas = lnFilas + 1
                          If lbDesdeReporte = False Then
                             rsDx!subGrupo = lnSubGrupo                               '*********
                             rsDx.Fields!IdDxCpt = lnIndiceDxCPT
                             rsDx.Update
                             lnIndiceDxCPT = lnIndiceDxCPT + 1
                             lnSubGrupo = lnSubGrupo + 1                              '*********
                          Else
                             rsDx!subGrupo = lnSubGrupo
                             lnSubGrupo = lnSubGrupo + 1
                          End If
                          rsDx.MoveNext
                          If rsDx.EOF Then
                             Exit Do
                          End If
                       Loop
                       lnFor = lnFilas Mod 6
                       If lnFor <> 0 Then
                          lnFor = 6 - lnFor
                          Do While lnFor <> 0
                                lnFilas = lnFilas + 1
                                rsDx.AddNew
                                rsDx.Fields!dDiagnostico = " "
                                rsDx.Fields!IdSubclasificacionDx = 0
                                rsDx.Fields!labConfHIS = " "
                                rsDx.Fields!CodigoCIE10 = " "
                                rsDx.Fields!Grupo = lnGrupo
                                rsDx.Fields!subGrupo = lnFilas
                                If lbDesdeReporte = False Then
                                      rsDx.Fields!IdDxCpt = 1
                                      rsDx.Fields!Dx = " "
                                      rsDx.Fields!TDx = " "
                                      rsDx.Fields!CDx = ""
                                      rsDx.Fields!LDx = ""
                                End If
                                rsDx.Update
                                lnFor = lnFor - 1
                          Loop
                          lbSigue = True
                          Exit Do
                       End If
                    Loop
                    If lbSigue = False Then
                       Exit Do
                    End If
                 Loop
           End If

        End If
        Set oRecordsetCpt = BuscaOtrosCPTyExamenesparaFormatoHIS(-10)
        Set oRsAtencionCE = Nothing
        Set rsDxCopia = Nothing
End Sub



'Sub CreaTemporalYcargaDxYcpt(ByRef rsDx As Recordset, oRecordsetDx As Recordset, _
'                             ByRef oRecordsetCpt As Recordset, oRsImpHIStodos As Recordset, _
'                             lbAgregaLineasEnBlanco As Boolean, lnIdAtencion As Long, _
'                             ldFechaNacimiento As Date, ldFechaAtencion As Date, oConexionExterna As Connection, _
'                             lbDesdeReporte As Boolean)
'       Dim lnGrupo As Integer, lnSubGrupo As Integer, lnFilas As Integer, lnFor As Integer
'       Dim lnPesoKg As Double, oEdad As Edad, lnEdad As Long, lcLabConfHIS As String, lbSigue As Boolean
'       Dim oRsAtencionCE As New Recordset, lnIndiceDxCPT As Long, lcLab As String
'       Dim rsDxCopia As New Recordset, lcCptDx As String, lbCambioGrupo As Boolean
'       Dim lnGrupoAnt As Integer, lnSubGrupoAnt As Integer
'
'       Const lcAd040 As String = "AD040"
'       If rsDx.State = 1 Then Set rsDx = Nothing
'       Set rsDx = New Recordset
'       With rsDx
'              .Fields.Append "dDiagnostico", adVarChar, 255, adFldIsNullable
'              .Fields.Append "idSubClasificacionDx", adInteger, 4, adFldIsNullable
'              .Fields.Append "labConfHIS", adVarChar, 3, adFldIsNullable
'              .Fields.Append "codigoCie10", adVarChar, 20, adFldIsNullable
'              .Fields.Append "grupo", adInteger
'              .Fields.Append "subgrupo", adInteger
'              .Fields.Append "IdDxCpt", adInteger
'              .Fields.Append "Dx", adVarChar, 255, adFldIsNullable
'              .Fields.Append "TDx", adVarChar, 255, adFldIsNullable
'              .Fields.Append "CDx", adVarChar, 255, adFldIsNullable
'              .Fields.Append "LDx", adVarChar, 255, adFldIsNullable
'              .CursorType = adOpenKeyset
'              .LockType = adLockOptimistic
'              .Open
'        End With
'        lnIndiceDxCPT = 1
'        '
'        lnPesoKg = 0
'        Set oRsAtencionCE = AtencionCESeleccionarPorIdAtencion(lnIdAtencion, oConexionExterna)
'        If oRsAtencionCE.RecordCount > 0 Then
'           If Not IsNull(oRsAtencionCE!TriajePeso) Then
'              lnPesoKg = oRsAtencionCE!TriajePeso
'           End If
'        End If
'        oRsAtencionCE.Close
'        '
'        If oRecordsetDx.RecordCount > 0 Then
'           oRecordsetDx.MoveFirst
'           Do While Not oRecordsetDx.EOF
'
'              lnGrupo = 0
'              lnSubGrupo = 0
'              lcLabConfHIS = ""
'              If Not IsNull(oRecordsetDx!labConfHIS) Then
'                  lcLabConfHIS = oRecordsetDx!labConfHIS
'              End If
'              oRsImpHIStodos.MoveFirst
'              Do While Not oRsImpHIStodos.EOF
'
'                 lcLab = ""
'                 If Not IsNull(oRsImpHIStodos!lab) Then
'                    If Trim(oRsImpHIStodos!lab) <> "" Then
'                       If UCase(Trim(oRsImpHIStodos!lab)) = UCase(Trim(lcLabConfHIS)) Then
'                          lcLab = ""
'                       Else
'                          lcLab = "x"
'                       End If
'                    End If
'                 End If
'                 If lcLab = "" Then
'                    Select Case oRsImpHIStodos!IdTipoEdad
'                    Case 1
'                          lnEdad = DateDiff("yyyy", ldFechaNacimiento, ldFechaAtencion)
'                    Case 2
'                          lnEdad = DateDiff("m", ldFechaNacimiento, ldFechaAtencion)
'                    Case 3
'                          lnEdad = DateDiff("d", ldFechaNacimiento, ldFechaAtencion)
'                    End Select
'                    If UCase(Trim(oRsImpHIStodos!cpt_dx)) = UCase(Trim(oRecordsetDx!CodigoCIE10)) _
'                                      And (lnEdad >= oRsImpHIStodos!EdadInicio And lnEdad <= oRsImpHIStodos!EdadFinal) _
'                                      And (lnPesoKg >= oRsImpHIStodos!pesoKgMenor And lnPesoKg <= oRsImpHIStodos!pesoKgMayor) Then
'                        lnGrupo = oRsImpHIStodos!Grupo
'                        lnSubGrupo = oRsImpHIStodos!subgrupoorden
'                        '
'                        If rsDx.RecordCount > 0 Then
'                           lcLab = ""
'                           rsDx.MoveFirst
'                           Do While Not rsDx.EOF
'                                If rsDx!CodigoCIE10 = oRecordsetDx!CodigoCIE10 And rsDx!Grupo = lnGrupo And rsDx!SubGrupo = lnSubGrupo Then
'                                   lcLab = "x"
'                                   Exit Do
'                                End If
'                                rsDx.MoveNext
'                           Loop
'                           If lcLab = "" Then
'                              Exit Do
'                           End If
'                        Else
'                           Exit Do
'                        End If
''                       Exit Do
'                        '
'                    End If
'                 End If
'                 oRsImpHIStodos.MoveNext
'              Loop
'
'              rsDx.AddNew
'              rsDx.Fields!dDiagnostico = Left(oRecordsetDx!dDiagnostico, 255)
'              rsDx.Fields!IdSubclasificacionDx = oRecordsetDx!IdSubclasificacionDx
'              rsDx.Fields!labConfHIS = IIf(IsNull(oRecordsetDx!labConfHIS), "", oRecordsetDx!labConfHIS)
'              rsDx.Fields!CodigoCIE10 = oRecordsetDx!CodigoCIE10
'              rsDx.Fields!Grupo = lnGrupo
'              rsDx.Fields!SubGrupo = lnSubGrupo
'              If lbDesdeReporte = False Then
'                    rsDx.Fields!IdDxCpt = lnIndiceDxCPT
'                    rsDx.Fields!dx = sighentidades.DevuelveCodigoDxSinPUNTO(Left(oRecordsetDx!CodigoCIE10, 6))
'                    rsDx.Fields!TDx = IIf(oRecordsetDx!IdSubclasificacionDx = 101, "P", IIf(oRecordsetDx!IdSubclasificacionDx = 102, "D", "R"))
'                    rsDx.Fields!CDx = IIf(IsNull(oRecordsetDx.Fields!ClaseDxHIS), "1", Left(oRecordsetDx.Fields!ClaseDxHIS, 1))
'                    rsDx.Fields!LDx = IIf(IsNull(oRecordsetDx!labConfHIS), "", oRecordsetDx!labConfHIS)
'                    lnIndiceDxCPT = lnIndiceDxCPT + 1
'              End If
'              rsDx.Update
'              oRecordsetDx.MoveNext
'           Loop
'        End If
'        If oRecordsetCpt.RecordCount > 0 Then
'           oRecordsetCpt.MoveFirst
'           Do While Not oRecordsetCpt.EOF
'              lcLabConfHIS = ""
'              If Not IsNull(oRecordsetCpt!labConfHIS) Then
'                   lcLabConfHIS = oRecordsetCpt!labConfHIS
'              End If
'              lnGrupo = 0
'              lnSubGrupo = 0
'              oRsImpHIStodos.MoveFirst
'              Do While Not oRsImpHIStodos.EOF
'                 lcLab = ""
'                 If Not IsNull(oRsImpHIStodos!lab) Then
'                    If Trim(oRsImpHIStodos!lab) <> "" Then
'                       If UCase(Trim(oRsImpHIStodos!lab)) = UCase(Trim(lcLabConfHIS)) Then
'                          lcLab = ""
'                       Else
'                          lcLab = "x"
'                       End If
'                    End If
'                 ElseIf UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040 Then
'                     If lcLabConfHIS = "" Then
'                        lcLab = "x"
'                     End If
'                 End If
'                 If lcLab = "" Then
'                    Select Case oRsImpHIStodos!IdTipoEdad
'                    Case 1
'                          lnEdad = DateDiff("yyyy", ldFechaNacimiento, ldFechaAtencion)
'                    Case 2
'                          lnEdad = DateDiff("m", ldFechaNacimiento, ldFechaAtencion)
'                    Case 3
'                          lnEdad = DateDiff("d", ldFechaNacimiento, ldFechaAtencion)
'                    End Select
'                    If UCase(Trim(oRsImpHIStodos!cpt_dx)) = UCase(Trim(oRecordsetCpt!Codigo)) _
'                                And (lnEdad >= oRsImpHIStodos!EdadInicio And lnEdad <= oRsImpHIStodos!EdadFinal) _
'                                And (lnPesoKg >= oRsImpHIStodos!pesoKgMenor And lnPesoKg <= oRsImpHIStodos!pesoKgMayor) Then
'                       lnGrupo = oRsImpHIStodos!Grupo
'                       lnSubGrupo = oRsImpHIStodos!subgrupoorden
'                       Exit Do
'                    End If
'                 End If
'                 oRsImpHIStodos.MoveNext
'              Loop
'
'              rsDx.AddNew
'              rsDx.Fields!dDiagnostico = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, " ", Left(oRecordsetCpt!nombre, 255))
'              rsDx.Fields!IdSubclasificacionDx = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, 0, 102)
'              rsDx.Fields!labConfHIS = IIf(IsNull(oRecordsetCpt!labConfHIS), "", oRecordsetCpt!labConfHIS)
'              rsDx.Fields!CodigoCIE10 = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, " ", oRecordsetCpt!Codigo)
'              rsDx.Fields!Grupo = lnGrupo
'              rsDx.Fields!SubGrupo = lnSubGrupo
'              If lbDesdeReporte = False Then
'                    rsDx.Fields!IdDxCpt = lnIndiceDxCPT
'                    rsDx.Fields!dx = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, " ", oRecordsetCpt!Codigo)
'                    rsDx.Fields!TDx = IIf(UCase(Trim(oRecordsetCpt!Codigo)) = lcAd040, " ", "D")
'                    rsDx.Fields!CDx = ""
'                    rsDx.Fields!LDx = IIf(IsNull(oRecordsetCpt!labConfHIS), "", oRecordsetCpt!labConfHIS)
'                    lnIndiceDxCPT = lnIndiceDxCPT + 1
'              End If
'              rsDx.Update
'              oRecordsetCpt.MoveNext
'           Loop
'        End If
'        If rsDx.RecordCount > 0 Then
'           rsDx.Sort = "grupo,subgrupo"
'           If lbAgregaLineasEnBlanco = True Then
'              rsDx.MoveLast
'              If rsDx!Grupo > 0 Then
''                 'busca dx solo con 1 registro y lo mete en otro grupo existente
''                 Set rsDxCopia = rsDx.Clone
''                 lbSigue = True
''                 Do While True
''                    rsDx.MoveFirst
''                    Do While Not rsDx.EOF
''                       lnGrupo = rsDx!Grupo
''                       lnSubGrupo = rsDx!subGrupo
''                       lnFilas = 0
''                       lcCptDx = rsDx!CodigoCIE10
''                       Do While Not rsDx.EOF And lnGrupo = rsDx!Grupo
''                          lnFilas = lnFilas + 1
''                          rsDx.MoveNext
''                          If rsDx.EOF Then
''                             lbSigue = False
''                             Exit Do
''                          End If
''                       Loop
''                       lbCambioGrupo = False
''                       If lnFilas = 1 Then
''                          lnGrupoAnt = lnGrupo
''                          lnSubGrupoAnt = lnSubGrupo
''
''                          rsDxCopia.Filter = "grupo>" & lnGrupo
''                          Do While Not rsDxCopia
''                             oRsImpHIStodos.Filter = "grupo=" & rsDxCopia!Grupo & " and cpt_dx='" & lcCptDx & "'"
''                             If oRsImpHIStodos.RecordCount > 0 Then
''                                   oRsImpHIStodos.MoveFirst
''                                   Do While Not oRsImpHIStodos.EOF
''                                         lcLab = ""
''                                         If Not IsNull(oRsImpHIStodos!lab) Then
''                                            If Trim(oRsImpHIStodos!lab) <> "" Then
''                                               If UCase(Trim(oRsImpHIStodos!lab)) = UCase(Trim(lcLabConfHIS)) Then
''                                                  lcLab = ""
''                                               Else
''                                                  lcLab = "x"
''                                               End If
''                                            End If
''                                         End If
''                                         If lcLab = "" Then
''                                            If oRsImpHIStodos!IdTipoEdad = 1 Then
''
''                                                  lnEdad = DateDiff("yyyy", ldFechaNacimiento, ldFechaAtencion)
''                                            ElseIf oRsImpHIStodos!IdTipoEdad = 2 Then
''                                                  lnEdad = DateDiff("m", ldFechaNacimiento, ldFechaAtencion)
''                                            Else
''                                                  lnEdad = DateDiff("d", ldFechaNacimiento, ldFechaAtencion)
''                                            End If
''                                            If UCase(Trim(oRsImpHIStodos!cpt_dx)) = UCase(Trim(lcCptDx)) _
''                                                              And (lnEdad >= oRsImpHIStodos!EdadInicio And lnEdad <= oRsImpHIStodos!EdadFinal) _
''                                                              And (lnPesoKg >= oRsImpHIStodos!pesoKgMenor And lnPesoKg <= oRsImpHIStodos!pesoKgMayor) Then
''                                               lnGrupo = oRsImpHIStodos!Grupo
''                                               lnSubGrupo = oRsImpHIStodos!subgrupoorden
''                                               lbSigue = True
''                                               lbCambioGrupo = True
''                                               Exit Do
''                                            End If
''                                         End If
''                                         oRsImpHIStodos.MoveNext
''                                   Loop
''                                   If lbSigue = True Then
''                                      Exit Do
''                                   End If
''                             End If
''                             rsDxCopia.MoveNext
''                          Loop
''                       End If
''                       If lbSigue = True And lbCambioGrupo = True Then
''                           Exit Do
''                       End If
''
''                    Loop
''                    If lbSigue = False And lbCambioGrupo = False Then
''                       Exit Do
''                    End If
''                    If lbCambioGrupo = True Then
''                        rsDx.Sort = ""
''                        rsDx.MoveFirst
''                        Do While Not rsDx.EOF
''                           If lcCptDx = rsDx!CodigoCIE10 And lnGrupoAnt = rsDx!Grupo And lnSubGrupoAnt = rsDx!subGrupo Then
''                              rsDx!Grupo = lnGrupo
''                              rsDx!subGrupo = lnSubGrupo
''                              rsDx.Update
''                              Exit Do
''                           End If
''                           rsDx.MoveNext
''                        Loop
''                        rsDx.Sort = "grupo,subgrupo"
''                    End If
''                 Loop
''                 oRsImpHIStodos.Filter = ""
'                 'agrega lineas en blanco
'                 Do While True
'                    lnIndiceDxCPT = 1
'                    lbSigue = False
'                    rsDx.MoveFirst
'                    Do While Not rsDx.EOF
'                       lnGrupo = rsDx!Grupo
'                       lnSubGrupo = 1
'                       lnFilas = 0
'                       Do While Not rsDx.EOF And lnGrupo = rsDx!Grupo
'                          lnFilas = lnFilas + 1
'                          If lbDesdeReporte = False Then
'                             rsDx.Fields!IdDxCpt = lnIndiceDxCPT
'                             rsDx.Update
'                             lnIndiceDxCPT = lnIndiceDxCPT + 1
'                          Else
'                             rsDx!SubGrupo = lnSubGrupo
'                             lnSubGrupo = lnSubGrupo + 1
'                          End If
'                          rsDx.MoveNext
'                          If rsDx.EOF Then
'                             Exit Do
'                          End If
'                       Loop
'                       lnFor = lnFilas Mod 6
'                       If lnFor <> 0 Then
'                          lnFor = 6 - lnFor
'                          Do While lnFor <> 0
'                                lnFilas = lnFilas + 1
'                                rsDx.AddNew
'                                rsDx.Fields!dDiagnostico = " "
'                                rsDx.Fields!IdSubclasificacionDx = 0
'                                rsDx.Fields!labConfHIS = " "
'                                rsDx.Fields!CodigoCIE10 = " "
'                                rsDx.Fields!Grupo = lnGrupo
'                                rsDx.Fields!SubGrupo = lnFilas
'                                If lbDesdeReporte = False Then
'                                      rsDx.Fields!IdDxCpt = 1
'                                      rsDx.Fields!dx = " "
'                                      rsDx.Fields!TDx = " "
'                                      rsDx.Fields!CDx = ""
'                                      rsDx.Fields!LDx = ""
'                                End If
'                                rsDx.Update
'                                lnFor = lnFor - 1
'                          Loop
'                          lbSigue = True
'                          Exit Do
'                       End If
'                    Loop
'                    If lbSigue = False Then
'                       Exit Do
'                    End If
'                 Loop
'              End If
'           End If
'
'        End If
'        Set oRecordsetCpt = BuscaOtrosCPTyExamenesparaFormatoHIS(-10)
'        Set oRsAtencionCE = Nothing
'        Set rsDxCopia = Nothing
'End Sub

Function ServiciosAtenSimultaneaFuaElimXatencion(lnIdCorrelativo As Long, lnIdAtencion As Long, oConexion As Connection) As Boolean
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaFuaElimXatencion"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        .Execute
        'Set oRecordset.ActiveConnection = Nothing
   End With
   ServiciosAtenSimultaneaFuaElimXatencion = True
   'oConexion.Close
   Set oRecordset = Nothing
   'Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function
Function ServiciosAtenSimultaneaFuaXidatencion(lnIdCorrelativo As Long, lnIdAtencion As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaFuaXidatencion"
        Set oParameter = .CreateParameter("@IdCorrelativo", adInteger, adParamInput, 0, lnIdCorrelativo): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@IdAtencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaFuaXidatencion = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function


Function BuscaUPSactualDelPaciente(ml_IdServicioPaciente As Long) As String
    Dim oBuscaNombreServicioPaciente As New SIGHNegocios.ReglasServiciosHosp
    Dim DOServicio As New DOServicio
    Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    Set DOServicio = oBuscaNombreServicioPaciente.ServiciosSeleccionarPorId(ml_IdServicioPaciente, oConexion)
    BuscaUPSactualDelPaciente = DOServicio.codigoServicioHIS
    oConexion.Close
    Set oConexion = Nothing
    Set DOServicio = Nothing
    Set oBuscaNombreServicioPaciente = Nothing
End Function

'debb-06/08/2015
Function ServiciosAtenSimultaneaMovXcuenta(lnIdCuentaAtencion As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim ms_MensajeError  As String
Dim oConexion As New Connection
    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion
    ms_MensajeError = ""
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ServiciosAtenSimultaneaMovXcuenta"
        Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, lnIdCuentaAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ServiciosAtenSimultaneaMovXcuenta = oRecordset
   oConexion.Close
   Set oRecordset = Nothing
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    'MsgBox Err.Description
End Function


Function PacientesSeleccionarPorIdMQ(idPaciente As Long, oConexion As Connection) As DOPacienteMQ
    Dim oPaciente As New Pacientes
    Dim oDOPaciente As New DOPacienteMQ
    Set PacientesSeleccionarPorIdMQ = Nothing
    Set oPaciente.Conexion = oConexion
    oDOPaciente.idPaciente = idPaciente
    If oPaciente.SeleccionarPorIdMQ(oDOPaciente) Then
        Set PacientesSeleccionarPorIdMQ = oDOPaciente
    End If
    ms_MensajeError = oPaciente.MensajeError
    Set oPaciente = Nothing
    Set oDOPaciente = Nothing
End Function

Function ProcedimientosMQPorId(idPaciente As Long, oConexion As Connection) As DOFactCatalogoServicios
    Dim oPaciente As New FactCatalogoServicios
    Dim oDOPaciente As New DOFactCatalogoServicios
    Set ProcedimientosMQPorId = Nothing
    Set oPaciente.Conexion = oConexion
    oDOPaciente.idproducto = idPaciente
    If oPaciente.SeleccionarPorIdx(oDOPaciente) Then
        Set ProcedimientosMQPorId = oDOPaciente
    End If
    ms_MensajeError = oPaciente.MensajeError
    Set oPaciente = Nothing
    Set oDOPaciente = Nothing
End Function



Function CQx_PacientesSeleccionarPorId(idPaciente As Long) As doPaciente

    Dim oPaciente As New Pacientes
    Dim oDOPaciente As New doPaciente
    
    Set CQx_PacientesSeleccionarPorId = Nothing
    oDOPaciente.idPaciente = idPaciente
    If oPaciente.CQx_SeleccionarPorId(oDOPaciente) Then
        Set CQx_PacientesSeleccionarPorId = oDOPaciente
    End If
    ms_MensajeError = oPaciente.MensajeError
    Set oPaciente = Nothing
    Set oDOPaciente = Nothing
  
     
End Function


Function MotivoAtencionEmergenciaPorId(idPaciente As Long, oConexion As Connection) As DOMotivoAtencionE
    Dim oPaciente As New TiposMotivoAtencionEmergencia
    Dim oDOPaciente As New DOMotivoAtencionE
    Set MotivoAtencionEmergenciaPorId = Nothing
    Set oPaciente.Conexion = oConexion
    oDOPaciente.IdMotivoAtencionEmergencia = idPaciente
    If oPaciente.SeleccionarPorIdx(oDOPaciente) Then
        Set MotivoAtencionEmergenciaPorId = oDOPaciente
    End If
    ms_MensajeError = oPaciente.MensajeError
    Set oPaciente = Nothing
    Set oDOPaciente = Nothing
End Function

Function MotivoAtencionEmergenciaPorIdTriaje(idPaciente As Long, oConexion As Connection) As DOTriajeEmergencia
    Dim oPaciente As New TiposMotivoAtencionEmergencia
    Dim oDOPaciente As New DOTriajeEmergencia
    Set MotivoAtencionEmergenciaPorIdTriaje = Nothing
    Set oPaciente.Conexion = oConexion
    oDOPaciente.IdTriajeEmergencia = idPaciente
    If oPaciente.SeleccionarPorIdTriaje(oDOPaciente) Then
        Set MotivoAtencionEmergenciaPorIdTriaje = oDOPaciente
    End If
    ms_MensajeError = oPaciente.MensajeError
    Set oPaciente = Nothing
    Set oDOPaciente = Nothing
End Function


' JR CEhisCitados
Function BuscaAtencionesDxCEparaFormatoHISCitados(idAtencion As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "AtencionesDiagnosticosCEparaFormatoHIS"
        Set oParameter = .CreateParameter("@idAtencion", adInteger, adParamInput, 0, idAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set BuscaAtencionesDxCEparaFormatoHISCitados = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicioMAR(lnHistoriaClinica As Long, lnIdCuentaAtencion As Long, lcApellidoPaterno As String, ldFechaIngreso As String, lnIdServicio As Long, lcDni As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New MARJustificacion
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicioMAR = oTabla.AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicioMAR(lnHistoriaClinica, lnIdCuentaAtencion, lcApellidoPaterno, ldFechaIngreso, lnIdServicio, lcDni)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function


Function AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicioMAR(lnHistoriaClinica As Long, lnIdCuentaAtencion As Long, lcApellidoPaterno As String, ldFechaIngreso As String, lnIdServicio As Long, lcDni As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New MARJustificacion
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicioMAR = oTabla.AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicioMAR(lnHistoriaClinica, lnIdCuentaAtencion, lcApellidoPaterno, ldFechaIngreso, lnIdServicio, lcDni)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function


Function AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicioMAR(lnHistoriaClinica As Long, lnIdCuentaAtencion As Long, lcApellidoPaterno As String, ldFechaIngreso As String, lnIdServicio As Long, lcDni As String) As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New MARJustificacion
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    Set oTabla.Conexion = oConexion
    Set AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicioMAR = oTabla.AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicioMAR(lnHistoriaClinica, lnIdCuentaAtencion, lcApellidoPaterno, ldFechaIngreso, lnIdServicio, lcDni)
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function
'hecho por john nicolas
Function AltaMedicaDatosAdicionalesAgregar(ml_idAtencion As Long, ms_pronostico As String, ms_tratamiento As String, ms_enfermedadActual As String, ms_nroactadef As String) As Boolean
Dim oConexion As New ADODB.Connection
Dim oAtencionAlta As New SIGHDatos.Atenciones
Dim oDOAltaMedica As New DOAtencion


   AltaMedicaDatosAdicionalesAgregar = False

  oConexion.CursorLocation = adUseClient
  oConexion.CommandTimeout = 300
  oConexion.Open sighEntidades.CadenaConexion

    Set oAtencionAlta.Conexion = oConexion
    oDOAltaMedica.idAtencion = ml_idAtencion
    oDOAltaMedica.Pronostico = ms_pronostico
    oDOAltaMedica.RecomendacionesyTratamiento = ms_tratamiento
    oDOAltaMedica.enfermedadActual = ms_enfermedadActual
    oDOAltaMedica.NroActaDef = ms_nroactadef

    If oAtencionAlta.InsertarDatosAdicionalesAltaMedica(oDOAltaMedica) Then
         AltaMedicaDatosAdicionalesAgregar = True
    Else
        ms_MensajeError = oAtencionAlta.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oAtencionAlta = Nothing

End Function
Function ListarDatosAdicionalesAltaMedica(lnIdAtencion As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oConexion As New ADODB.Connection
Dim mo_idatencion As New SIGHDatos.Atenciones

oConexion.CommandTimeout = 300
oConexion.CursorLocation = adUseClient
oConexion.Open sighEntidades.CadenaConexion


Set mo_idatencion.Conexion = oConexion
Set ListarDatosAdicionalesAltaMedica = mo_idatencion.ListarDatosAltaMedica(lnIdAtencion)
Exit Function
ManejadorDeError:
ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de negocios"
End Function
Function ListarMedicoEgresoAltaMedica(lnIdAtencion As Long) As Recordset
On Error GoTo ManejadorDeError
Dim oConexion As New ADODB.Connection
Dim mo_idatencion As New SIGHDatos.Atenciones

oConexion.CommandTimeout = 300
oConexion.CursorLocation = adUseClient
oConexion.Open sighEntidades.CadenaConexion


Set mo_idatencion.Conexion = oConexion
Set ListarMedicoEgresoAltaMedica = mo_idatencion.ListarMedicoEgreso(lnIdAtencion)
Exit Function
ManejadorDeError:
ms_MensajeError = Err.Number & " " + Err.Description: MsgBox ms_MensajeError + Chr(13) + "Por favor contacte al personal de soporte t�cnico", vbInformation, "Error en la interface de negocios"
End Function
Function AgregarDiagnosticoTransferencia(ml_idAtencion As Long, ml_idClasificacion As Long, ml_iddiagnostico As Long, ml_IdSubClasificacion As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oAgregarDiagnostico As New SIGHDatos.AtencionesDiagnosticos
Dim oDiagnostico As New DOAtencionDiagnostico


    AgregarDiagnosticoTransferencia = False

  oConexion.CursorLocation = adUseClient
  oConexion.CommandTimeout = 300
  oConexion.Open sighEntidades.CadenaConexion

    Set oAgregarDiagnostico.Conexion = oConexion
 
    oDiagnostico.idAtencion = ml_idAtencion
    oDiagnostico.IdClasificacionDx = ml_idClasificacion
    oDiagnostico.IdDiagnostico = ml_idClasificacion
    oDiagnostico.IdSubclasificacionDx = ml_IdSubClasificacion

    If oAgregarDiagnostico.Insertar(oDiagnostico) Then
         AgregarDiagnosticoTransferencia = True
    Else
        ms_MensajeError = oAgregarDiagnostico.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oAgregarDiagnostico = Nothing
End Function
Function InsertarProcedimientos(odoSolicitud As DOSolicitudProcedimientos) As Boolean
Dim oConexion As New ADODB.Connection
Dim oDatos As New RecetaCabecera

   InsertarProcedimientos = False

    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion

    Set oDatos.Conexion = oConexion
    
    If oDatos.InsertarSolProc(odoSolicitud) Then
         InsertarProcedimientos = True
    Else
        ms_MensajeError = oDatos.MensajeError
    End If
End Function
Function ModificarProcedimientos(odoSolicitud As DOSolicitudProcedimientos) As Boolean
Dim oConexion As New ADODB.Connection
Dim oDatos As New RecetaCabecera

   ModificarProcedimientos = False

    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion

    Set oDatos.Conexion = oConexion
    
    If oDatos.ModificarSolProc(odoSolicitud) Then
         ModificarProcedimientos = True
    Else
        ms_MensajeError = oDatos.MensajeError
    End If
End Function
Function CargarProcedimientosCE(ByVal id As Long) As ADODB.Recordset
    Dim oConexion As New ADODB.Connection
    Dim oTabla As New RecetaCabecera

    Dim oProc As New DOSolicitudProcedimientos
    
    oProc.IdCuenta = id

  
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set CargarProcedimientosCE = oTabla.CargarProcedimientosCE(oProc)
    oConexion.Close

    Set oConexion = Nothing
    Set oTabla = Nothing
End Function
Function ExamenesEliminarCpt(ml_IdSolicitud As Long) As Boolean
    Dim oConexion As New ADODB.Connection
    Dim odoSolicitud As New DOSolicitudProcedimientos
    Dim oSolicitud As New SIGHDatos.RecetaCabecera
    
        ExamenesEliminarCpt = False
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 300
        oConexion.Open sighEntidades.CadenaConexion
        
    Set oSolicitud.Conexion = oConexion
    
        odoSolicitud.IdSolicitudProc = ml_IdSolicitud
        
        If oSolicitud.EliminarExamenCPT(odoSolicitud) Then
            ExamenesEliminarCpt = True
        Else
            ms_MensajeError = oSolicitud.MensajeError
        End If
    
    oConexion.Close
    Set oConexion = Nothing
    Set oSolicitud = Nothing
End Function

Function ObtenerEstadoCuenta(idAtencion As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ObtenerEstadoCuenta"
        Set oParameter = .CreateParameter("@idAtencion", adInteger, adParamInput, 0, idAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ObtenerEstadoCuenta = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function ObtenerCodPrestacion(lnIdServicio As Long, lnIdAtencion As Long) As ADODB.Recordset


On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ObtenerCodPrestacion"
        Set oParameter = .CreateParameter("@idServicio", adInteger, adParamInput, 0, lnIdServicio): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idatencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ObtenerCodPrestacion = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function


Function ObtenerCodPrestacionCE(lnIdServicio As Long) As ADODB.Recordset


On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ObtenerCodPrestacionCE"
        Set oParameter = .CreateParameter("@idServicio", adInteger, adParamInput, 0, lnIdServicio): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ObtenerCodPrestacionCE = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function VisitasHospitalariasAgregarUsuario(ml_idUsuario As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oUsuario As New SIGHDatos.Atenciones
Dim oDOUsuario As New class1


   VisitasHospitalariasAgregarUsuario = False

  oConexion.CursorLocation = adUseClient
  oConexion.CommandTimeout = 300
  oConexion.Open sighEntidades.CadenaConexion

    Set oUsuario.Conexion = oConexion
    oDOUsuario.IdUsuarioAuditoria = ml_idUsuario


    If oUsuario.InsertarUsuarioVH(oDOUsuario) Then
         VisitasHospitalariasAgregarUsuario = True
    Else
        ms_MensajeError = oUsuario.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oUsuario = Nothing

End Function
Function ConcurrenciaAgregarUsuario(ml_idUsuario As Long) As Boolean
Dim oConexion As New ADODB.Connection
Dim oUsuario As New SIGHDatos.Atenciones
Dim oDOUsuario As New class1


   ConcurrenciaAgregarUsuario = False

  oConexion.CursorLocation = adUseClient
  oConexion.CommandTimeout = 300
  oConexion.Open sighEntidades.CadenaConexion

    Set oUsuario.Conexion = oConexion
    oDOUsuario.IdUsuarioAuditoria = ml_idUsuario


    If oUsuario.InsertarUsuarioConcurrencia(oDOUsuario) Then
         ConcurrenciaAgregarUsuario = True
    Else
        ms_MensajeError = oUsuario.MensajeError
    End If
    oConexion.Close
    Set oConexion = Nothing
    Set oUsuario = Nothing

End Function

Function ModificarIndicadoresF(odoIndicador As DOAtencion) As Boolean
Dim oConexion As New ADODB.Connection
Dim oDatos As New Atenciones

   ModificarIndicadoresF = False

    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion

    Set oDatos.Conexion = oConexion
    
    If oDatos.ModificarIndicadores(odoIndicador) Then
         ModificarIndicadoresF = True
    Else
        ms_MensajeError = oDatos.MensajeError
    End If
End Function
Function ValidarCondicionPaciente(lnIdPaciente As Long, lnIdEspecialidad) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CondicionPaciente"
        Set oParameter = .CreateParameter("@idpaciente", adInteger, adParamInput, 0, lnIdPaciente): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idespecialidad", adInteger, adParamInput, 0, lnIdEspecialidad): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ValidarCondicionPaciente = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function
Function ValidarFechaAlta(lnIdAtencion As Long) As ADODB.Recordset
On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "ValidarFechaAlta"
        Set oParameter = .CreateParameter("@idatencion", adInteger, adParamInput, 0, lnIdAtencion): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ValidarFechaAlta = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function CargarPacienteSIS(ByVal idUsuario As Long) As ADODB.Recordset
On Error GoTo Gestionaerror
    Dim oConexion As New ADODB.Connection
    Dim oTabla As New Atenciones
    Dim oUsuario As New doPaciente
    
    oUsuario.IdUsuarioAuditoria = idUsuario
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set CargarPacienteSIS = oTabla.ListarPacienteSIS(oUsuario)
    oConexion.Close

    Set oConexion = Nothing
    Set oTabla = Nothing
Gestionaerror:
End Function
Function CambiarEstadoSIS(oUsuario As doPaciente) As Boolean
    Dim oConexion As New ADODB.Connection
    Dim oTabla As New Atenciones

        CambiarEstadoSIS = False
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 300
        oConexion.Open sighEntidades.CadenaConexion
        
        Set oTabla.Conexion = oConexion
        
        
        If oTabla.CambiarEstadoPacienteSIS(oUsuario) Then
            CambiarEstadoSIS = True
        Else
            ms_MensajeError = oTabla.MensajeError
        End If
End Function

Function ListarTipoDiagMortalidad() As ADODB.Recordset
Dim oConexion As New ADODB.Connection
Dim oTabla As New Atenciones
    
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set ListarTipoDiagMortalidad = oTabla.TipoDiagnosticoMortalidad
    oConexion.Close
    ms_MensajeError = oTabla.MensajeError
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function
Function DiagnosticosMortalidad(odoDiagMortalidad As DOAtencionDiagnostico) As Boolean

Dim oConexion As New ADODB.Connection
Dim oDatos As New Atenciones

   DiagnosticosMortalidad = False

    oConexion.CursorLocation = adUseClient
    oConexion.CommandTimeout = 300
    oConexion.Open sighEntidades.CadenaConexion

    Set oDatos.Conexion = oConexion
    
    If oDatos.InsertarDiagMortalidad(odoDiagMortalidad) Then
         DiagnosticosMortalidad = True
    Else
        ms_MensajeError = oDatos.MensajeError
    End If
End Function
Function CargarDiagMortalidad(ByVal id As Long) As ADODB.Recordset
    Dim oConexion As New ADODB.Connection
    Dim oTabla As New Atenciones
    Dim oMo As New DOAtencionDiagnostico
    
    oMo.idAtencion = id
    oConexion.Open sighEntidades.CadenaConexion
    oConexion.CursorLocation = adUseClient
    
    Set oTabla.Conexion = oConexion
    Set CargarDiagMortalidad = oTabla.CargarDiagnosticosMortalidad(oMo)
    oConexion.Close

    Set oConexion = Nothing
    Set oTabla = Nothing
End Function
Function DiagEliminarMortalidad(ml_IdAtencionDiagnostico As Long, ml_idAtencion As Long) As Boolean
    Dim oConexion As New ADODB.Connection
    Dim oTabla As New Atenciones
    Dim oMo As New DOAtencionDiagnostico
    
        DiagEliminarMortalidad = False
        oConexion.CursorLocation = adUseClient
        oConexion.CommandTimeout = 300
        oConexion.Open sighEntidades.CadenaConexion
        Set oTabla.Conexion = oConexion
            oMo.IdAtencionDiagnostico = ml_IdAtencionDiagnostico
            oMo.idAtencion = ml_idAtencion
        
        If oTabla.EliminarDiagnosticoMortalidad(oMo) Then
            DiagEliminarMortalidad = True
        Else
            ms_MensajeError = oTabla.MensajeError
        End If
    
    oConexion.Close
    Set oConexion = Nothing
    Set oTabla = Nothing
End Function

Function ObtenerCantidadConcurrenciaPendientes(lnIdCuentaaatencion As Long, lnIdUsuario As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CantidadConcurrenciaPendientes"
        Set oParameter = .CreateParameter("@idCuentaatencion", adInteger, adParamInput, 0, lnIdCuentaaatencion): .Parameters.Append oParameter
        Set oParameter = .CreateParameter("@idusuario", adInteger, adParamInput, 0, lnIdUsuario): .Parameters.Append oParameter
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ObtenerCantidadConcurrenciaPendientes = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function

Function ObtenerCantidadConcurrenciaPendientesPorCuenta(lnIdCuentaaatencion As Long) As ADODB.Recordset

On Error GoTo ManejadorDeError
Dim oRecordset As New Recordset
Dim oCommand As New ADODB.Command
Dim oParameter As ADODB.Parameter
Dim oConexion As New ADODB.Connection
    oConexion.CommandTimeout = 300
    oConexion.CursorLocation = adUseClient
    oConexion.Open sighEntidades.CadenaConexion
    With oCommand
        .CommandType = adCmdStoredProc
        Set .ActiveConnection = oConexion
        .CommandTimeout = 150
        .CommandText = "CantidadConcurrenciaPendientesPorCuenta"
        Set oParameter = .CreateParameter("@idCuentaatencion", adInteger, adParamInput, 0, lnIdCuentaaatencion): .Parameters.Append oParameter
        
        Set oRecordset = .Execute
        Set oRecordset.ActiveConnection = Nothing
   End With
   Set ObtenerCantidadConcurrenciaPendientesPorCuenta = oRecordset
   oConexion.Close
   Set oConexion = Nothing
   Set oCommand = Nothing
   Exit Function
ManejadorDeError:
    MsgBox Err.Description
End Function



Function AtencionesBasiloscopiaSeleccionarPorId(lIdcuentaAtencion As Long, oConexion As Connection) As DOSExBasiloscopia
Dim oSExBasiloscopia As New SExBasiloscopia
Dim oDOSExBasiloscopia As New DOSExBasiloscopia
    
    Set AtencionesBasiloscopiaSeleccionarPorId = Nothing
    Set oSExBasiloscopia.Conexion = oConexion
    oDOSExBasiloscopia.IdCuentaAtencion = lIdcuentaAtencion
    If oSExBasiloscopia.SeleccionarPorId(oDOSExBasiloscopia) Then
        Set AtencionesBasiloscopiaSeleccionarPorId = oDOSExBasiloscopia
    End If
    ms_MensajeError = oSExBasiloscopia.MensajeError
   
End Function
