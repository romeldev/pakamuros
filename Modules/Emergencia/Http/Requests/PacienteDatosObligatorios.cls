Public Function ValidarDatosObligatorios(wxParametro282 As String, wxParametro333 As String) As String
    Dim sMensajeLocal As String
    Dim ml_ColorError As Long
    ml_ColorError = CLng(lcBuscaParametro.SeleccionaFilaParametro(343))
    Dim mb_FaltaDato As Boolean

    'mgaray20141008
    On Error Resume Next

    'Yamill Palomino 2508 ini

   If mo_cmbIdTipoGenHistoriaClinica.BoundText = "" Then
       sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese el tipo de generacion de historia" '+ Chr(13)
   Else
       Select Case Val(mo_cmbIdTipoGenHistoriaClinica.BoundText)
           Case sghHistoriaTemporalCOnsultaExterna, sghHistoriaTemporalEmergencia, sghSinHistoria
           Case sghHistoriaDefinitivaManual
               If Trim(txtIdNroHistoria.Text) = "" Then
                    sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese el n�mero de historia cl�nica"    '+ Chr(13)
                    If mb_FaltaDato = False Then
                       UserControl.txtIdNroHistoria.SetFocus
                       mb_FaltaDato = True
                    End If
                    txtIdNroHistoria.BackColor = ml_ColorError
               End If
           Case Else
       End Select
   End If


   If Not mb_PacienteNoIdentificado Then
        If Trim(txtApellidoPaterno.Text) = "" Then
            sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese el Apellido Paterno" '+ Chr(13)
            If mb_FaltaDato = False Then
                UserControl.txtApellidoPaterno.SetFocus
                mb_FaltaDato = True
            End If
            txtApellidoPaterno.BackColor = ml_ColorError
        ElseIf mo_Teclado.TextoAlmenosExisteAlgunaLetra(txtApellidoPaterno.Text) = False And wxSinApellido <> txtApellidoPaterno.Text Then
            sMensajeLocal = sMensajeLocal + vbCrLf + "El Apellido Paterno NO TIENE LETRA" '+ Chr(13)
            UserControl.txtApellidoPaterno.SetFocus
        End If
        If Trim(txtApellidoMaterno.Text) = "" Then
            sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese el apellido materno" '+ Chr(13)
            If mb_FaltaDato = False Then
                UserControl.txtApellidoMaterno.SetFocus
                mb_FaltaDato = True
            End If
            txtApellidoMaterno.BackColor = ml_ColorError
        ElseIf mo_Teclado.TextoAlmenosExisteAlgunaLetra(txtApellidoMaterno.Text) = False And wxSinApellido <> txtApellidoMaterno.Text Then
            sMensajeLocal = sMensajeLocal + vbCrLf + "El Apellido Materno NO TIENE LETRA" '+ Chr(13)
            UserControl.txtApellidoMaterno.SetFocus
        End If
        If Trim(txtPrimerNombre.Text) = "" Then
            sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese el primer nombre" '+ Chr(13)
            If mb_FaltaDato = False Then
                UserControl.txtPrimerNombre.SetFocus
                mb_FaltaDato = True
            End If
            txtPrimerNombre.BackColor = ml_ColorError
        ElseIf mo_Teclado.TextoAlmenosExisteAlgunaLetra(txtPrimerNombre.Text) = False Then
            sMensajeLocal = sMensajeLocal + vbCrLf + "El Primer Nombre NO TIENE LETRA" '+ Chr(13)
            UserControl.txtPrimerNombre.SetFocus
        End If

'        If Trim(txtTelefono.Text) = "" Then
'            sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese el n�mero de tel�fono"
'            If mb_FaltaDato = False Then
'                UserControl.txtTelefono.SetFocus
'                mb_FaltaDato = True
'            End If
'            txtTelefono.BackColor = ml_ColorError
'
'        'ElseIf mo_Teclado.TextoAlmenosExisteAlgunaLetra(txtTelefono.Text) = False Then
'        '    sMensajeLocal = sMensajeLocal + vbCrLf + "El telefonos no tiene Numero" '+ Chr(13)
'         '   UserControl.txtTelefono.SetFocus
'        End If
'






'        If Trim(txtDireccionDomicilio.Text) = "" Then
'            sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese la direcci�n del paciente"
'            If mb_FaltaDato = False Then
'                UserControl.txtDireccionDomicilio.SetFocus
'                mb_FaltaDato = True
'             End If
'            txtDireccionDomicilio.BackColor = ml_ColorError
''        ElseIf mo_Teclado.TextoAlmenosExisteAlgunaLetra(txtDireccionDomicilio.Text) = False Then
''            sMensajeLocal = sMensajeLocal + vbCrLf + "La direccion NO TIENE LETRA" '+ Chr(13)
''            UserControl.txtTelefono.SetFocus
'        End If





        If chkSinFechaNacimiento.Value = 1 Then
            If txtEdad.Text = "" Or mo_cmbIdTipoEdad.BoundText = "" Then
                sMensajeLocal = sMensajeLocal + vbCrLf + "Debe Ingresar una edad y un Tipo de Edad(Edad Actual)" '+ Chr(13)

            Else
                If Val(txtEdad.Text) = 0 Then
                    sMensajeLocal = sMensajeLocal + vbCrLf + "Edad ingresada debe ser mayor a cero" '+ Chr(13)
                End If
            End If

        End If

        If txtFechaNacimiento.Text = sighEntidades.FECHA_VACIA_DMY Then
            sMensajeLocal = sMensajeLocal + vbCrLf + "Debe registrar la FECHA DE NACIMIENTO" '+ Chr(13)
            If mb_FaltaDato = False Then
                If UserControl.txtFechaNacimiento.Enabled = True Then 'Actualizado 16092014
                    UserControl.txtFechaNacimiento.SetFocus
                    mb_FaltaDato = True
                End If
            End If
            txtFechaNacimiento.BackColor = ml_ColorError
        End If
        If txtHoraNacimiento.Text = sighEntidades.HORA_VACIA_HM Then
           txtHoraNacimiento.Text = "00:00"
        End If
        '
        If Val(mo_CmbIdTipoSexo.BoundText) = 0 Then
            sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese el sexo" '+ Chr(13)
            If mb_FaltaDato = False Then
                UserControl.cmbIdTipoSexo.SetFocus
                mb_FaltaDato = True
            End If
            cmbIdTipoSexo.BackColor = ml_ColorError
        End If
        '
        If lnOpcionQueUsaEsteControl <> 1 Then
            If cmbEtnia.ListIndex < 0 Then
               cmbEtnia.Text = ""
            End If
            If cmbEtnia.Text = "" Then
                sMensajeLocal = sMensajeLocal + vbCrLf + "Elija la ETNIA" '+ Chr(13)
                If mb_FaltaDato = False Then
                   UserControl.cmbEtnia.SetFocus
                   mb_FaltaDato = True
                End If
                cmbEtnia.BackColor = ml_ColorError
            End If
        End If
        '
        If lnOpcionQueUsaEsteControl <> 1 Then
            If cmbIdioma.ListIndex < 0 Then
               cmbIdioma.Text = ""
            End If
            If cmbIdioma.Text = "" Then
                sMensajeLocal = sMensajeLocal + vbCrLf + "Elija la IDIOMA" '+ Chr(13)
                If mb_FaltaDato = False Then
                   UserControl.cmbIdioma.SetFocus
                   mb_FaltaDato = True
                End If
                cmbIdioma.BackColor = ml_ColorError
            End If
        End If
        '
        If txtEmail.Text <> "" Then
            If mo_Cadena.DevuelveARROBAS(txtEmail.Text) <> 1 Then
               sMensajeLocal = sMensajeLocal + "Debe haber un    @    en el EMAIL" + Chr(13)
            ElseIf Len(txtEmail.Text) < 3 Then
               sMensajeLocal = sMensajeLocal + vbCrLf + "La longitud del Email no es adecuado" '+ Chr(13)
            End If
        End If
        If wxParametro282 = "S" And wxParametro333 = "S" Then  'solo para CS y que se exija el ingreso
                If Trim(txtSector.Text) = "" Then
                   sMensajeLocal = sMensajeLocal + vbCrLf + "Debe registrar el SECTOR (por ser un CS/PS)" '+ Chr(13)
                End If
                If Trim(lblSectorista.Caption) = "" Then
                   sMensajeLocal = sMensajeLocal + vbCrLf + "Elija el SECTORISTA (por ser un CS/PS)" '+ Chr(13)
                End If
        End If
    Else
            If Val(mo_CmbIdTipoSexo.BoundText) = 0 Then
                    sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese el sexo" '+ Chr(13)
                If mb_FaltaDato = False Then
                    UserControl.cmbIdTipoSexo.SetFocus
                    mb_FaltaDato = True
                End If
                cmbIdTipoSexo.BackColor = ml_ColorError
            End If


        If (Trim(txtEdad.Text) = "" Or cboTipoEdadPaciente.Text = "") And chkNN.Value = 1 Then
               sMensajeLocal = sMensajeLocal + vbCrLf + "Ingrese una edad referencial del Paciente "
            If mb_FaltaDato = False Then
                UserControl.cmbIdTipoSexo.SetFocus
                mb_FaltaDato = True
            End If
            cmbIdTipoSexo.BackColor = ml_ColorError
        End If
    End If

'   If ml_TipoServicio = 1 Then
'     If cmbIdDistritoProcedencia.Text = "" And chkIgualQueDomicilio.Value = 0 Then
'        sMensajeLocal = sMensajeLocal + vbCrLf + "Debe ingresar la procedencia. Si es igual al domicilio seleccionar igual que el domicilio" '+ Chr(13)
'        UserControl.cmbIdDistritoProcedencia.SetFocus
'     End If
'   End If


   If txtFechaCreacion = sighEntidades.FECHA_VACIA_DMY Then
        sMensajeLocal = sMensajeLocal + vbCrLf + "Por favor ingrese la fecha de creaci�n" '+ Chr(13)
   End If

   ValidarDatosObligatorios = sMensajeLocal

End Function
