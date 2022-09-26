Select Case oRsTmp.Fields!idTipoCondicionAlEstab
    Case sghTipoCondicion.sghTipoCondicionNuevo
        Select Case oRsTmp.Fields!idTipoCondicionAlServicio
        Case sghTipoCondicion.sghTipoCondicionNuevo          'N,N
            If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    oRsTmp.MoveFirst
                    If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                        lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                    Else
                        lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                    End If
                End If
            Else
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionReingresante
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                        lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                    Else
                        lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                    End If
                End If
            End If
        Case sghTipoCondicion.sghTipoCondicionReingresante   'N,R
            If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                End If
            Else
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionReingresante
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                End If
            End If
        Case sghTipoCondicion.sghTipoCondicionContinuador    'N,C
            If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    oRsTmp.MoveFirst
                    If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                    Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                    End If
                End If
            Else
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionReingresante
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                        lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                    Else
                        lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                    End If
                End If
            End If
        End Select
    Case sghTipoCondicion.sghTipoCondicionReingresante
        Select Case oRsTmp.Fields!idTipoCondicionAlServicio
        Case sghTipoCondicion.sghTipoCondicionNuevo          'R,N
            lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
            oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
            If oRsTmp.RecordCount = 0 Then
                lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
            Else
                oRsTmp.MoveFirst
                If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                End If
            End If
        Case sghTipoCondicion.sghTipoCondicionReingresante   'R,R
            lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
            oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
            If oRsTmp.RecordCount = 0 Then
                lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
            Else
                lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
            End If
        Case sghTipoCondicion.sghTipoCondicionContinuador    'R,C
            lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
            oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
            If oRsTmp.RecordCount = 0 Then
                lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
            Else
                oRsTmp.MoveFirst
                If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                End If
            End If
        End Select
    Case sghTipoCondicion.sghTipoCondicionContinuador
        Select Case oRsTmp.Fields!idTipoCondicionAlServicio
        Case sghTipoCondicion.sghTipoCondicionNuevo          'C,N
            If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    oRsTmp.MoveFirst
                    If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                    Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                    End If
                End If
            Else
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionReingresante
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    oRsTmp.MoveFirst
                    If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                    Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                    End If
                End If
            End If
        Case sghTipoCondicion.sghTipoCondicionReingresante   'C,R
            If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                End If
            Else
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionReingresante
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                End If
            End If
        Case sghTipoCondicion.sghTipoCondicionContinuador    'C,C
            If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionContinuador
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    oRsTmp.MoveFirst
                    If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                    Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                    End If
                End If
            Else
                lnIdCondicionEstablecimiento = sghTipoCondicion.sghTipoCondicionReingresante
                oRsTmp.Filter = "idServicioIngreso=" & lnIdServicio
                If oRsTmp.RecordCount = 0 Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionNuevo
                Else
                    oRsTmp.MoveFirst
                    If Year(oRsTmp.Fields!FechaIngreso) = Year(ldFechaIngreso) Then
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionContinuador
                    Else
                    lnIdCondicionServicio = sghTipoCondicion.sghTipoCondicionReingresante
                    End If
                End If
            End If
        End Select
End Select