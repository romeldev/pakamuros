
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