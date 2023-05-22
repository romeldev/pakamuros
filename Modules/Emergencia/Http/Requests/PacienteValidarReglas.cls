Public Function ValidarReglas(oDOPaciente As doPaciente) As Boolean
Dim rsPacientes As ADODB.Recordset

    ValidarReglas = False

    'Si el paciente aun no existe (IdPaciente = 0) se verifica que no haya duplicados
    If oDOPaciente.IdPaciente = 0 Then
         Set rsPacientes = mo_AdminAdmision.PacientesObtenerConElAutogenerado(oDOPaciente)
         If Not (rsPacientes.EOF And rsPacientes.BOF) Then
             rsPacientes.MoveFirst
             If UserControl.chkNN.Value = 0 Then
                MsgBox "Existe un paciente con el mismo n�mero autogenerado (HC: " & Trim(Str(rsPacientes.Fields!NroHistoriaClinica)) & ")", vbExclamation, "Datos de paciente"
                rsPacientes.Close




                Set rsPacientes = Nothing
                Exit Function
             Else
                If MsgBox("Existe un paciente con el mismo n�mero autogenerado: " + rsPacientes!ApellidoPaterno + " " + rsPacientes!ApellidoMaterno + " " + rsPacientes!PrimerNombre + "  HC: " + Trim(Str(rsPacientes.Fields!NroHistoriaClinica)) + Chr(13) + "Desea continuar?", vbQuestion + vbYesNo, "Datos de paciente") = vbNo Then
                    rsPacientes.Close
                    Set rsPacientes = Nothing
                    Exit Function
                End If
             End If
         End If
         rsPacientes.Close

         Select Case oDOPaciente.IdTipoNumeracion
         Case sghHistoriaDefinitivaManual, sghHistoriaDefinitivaAutomatica, sghHistoriaDefinitivaReciclada
             Set rsPacientes = mo_AdminAdmision.PacientesObtenerConElMismoNroHistoriaDefinitiva(oDOPaciente)
             If Not (rsPacientes.EOF And rsPacientes.BOF) Then
                 rsPacientes.MoveFirst
                 MsgBox "Existe un paciente con el mismo n�mero de historia cl�nica: " + rsPacientes!ApellidoPaterno + " " + rsPacientes!ApellidoMaterno + " " + rsPacientes!PrimerNombre, vbInformation, "Datos de paciente"
                 rsPacientes.Close
                 Set rsPacientes = Nothing
                 Exit Function
             End If
             rsPacientes.Close
         End Select
         '
         If mo_cmbIdDocIdentidad.BoundText <> "" And txtNroDocumento.Text <> "" Then
            Set rsPacientes = mo_AdminAdmision.PacientesFiltraPorNroDocumentoYtipo(txtNroDocumento.Text, Val(mo_cmbIdDocIdentidad.BoundText))
            If rsPacientes.RecordCount > 0 Then
                 rsPacientes.MoveFirst
                 'Actualizado 20092014
                 MsgBox "El nro de documento: " & txtNroDocumento.Text & ", ya existe para el Paciente: " + Trim(Str(rsPacientes!NroHistoriaClinica)) + " " + rsPacientes!ApellidoPaterno + " " + rsPacientes!ApellidoMaterno + " " + rsPacientes!PrimerNombre, vbInformation, "Datos de paciente"
                 rsPacientes.Close
                 Set rsPacientes = Nothing
                 On Error Resume Next
                 txtNroDocumento.Text = ""
                 Exit Function
            End If
            rsPacientes.Close
         End If
         '
         If mi_Opcion = sghAgregar And txtFichaFamiliar3.Visible = True And txtFichaFamiliar1.Text <> "" And txtFichaFamiliar2.Text <> "" And txtFichaFamiliar3.Text <> "" Then
            ms_MensajeError = mo_AdminAdmision.ExisteFichaFamiliar(DevuelveFichaFamiliarUnida, ml_IdPaciente)
            If ms_MensajeError <> "" Then
                MsgBox "Existe un paciente con la misma FICHA FAMILIAR: " + Chr(13) + ms_MensajeError
                'mgaray20141008
                On Error Resume Next
                txtFichaFamiliar3.Text = ""
                txtFichaFamiliar3.SetFocus
            End If
         End If
    Else
         If mo_cmbIdDocIdentidad.BoundText <> "" And txtNroDocumento.Text <> "" Then
            Set rsPacientes = mo_AdminAdmision.PacientesFiltraPorNroDocumentoYtipo(txtNroDocumento.Text, Val(mo_cmbIdDocIdentidad.BoundText))
            If rsPacientes.RecordCount > 0 Then
                 rsPacientes.MoveFirst
                 Do While Not rsPacientes.EOF
                    If rsPacientes.Fields!IdPaciente <> oDOPaciente.IdPaciente Then
                        'debb-hra-ya en version Polsalud
                        If (Not IsNull(rsPacientes!NroHistoriaClinica)) Then
                           MsgBox "Es N�DOCUMENTO ya existe para el Paciente: " + Trim(Str(rsPacientes!NroHistoriaClinica)) + " " + rsPacientes!ApellidoPaterno + " " + rsPacientes!ApellidoMaterno + " " + rsPacientes!PrimerNombre, vbInformation, "Datos de paciente"
                        Else
                           MsgBox "Es N�DOCUMENTO ya existe para el Paciente: " + rsPacientes!ApellidoPaterno + " " + rsPacientes!ApellidoMaterno + " " + rsPacientes!PrimerNombre, vbInformation, "Datos de paciente"
                        End If
                        rsPacientes.Close
                        Set rsPacientes = Nothing
                        Exit Function
                    End If
                    rsPacientes.MoveNext
                 Loop
            End If
            rsPacientes.Close
         End If
    End If
    '
    'mgaray20141008
    On Error Resume Next
    If txtFechaNacimiento.Text <> sighEntidades.FECHA_VACIA_DMY And mi_Opcion <> sghEliminar Then
        If CDate(txtFechaNacimiento.Text) > CDate(txtFechaCreacion) Then
            MsgBox "La fecha de nacimiento no puede ser mayor que la fecha de creaci�n de la historia", vbExclamation, "Registro de pacientes"
            Exit Function
        End If
    End If
    '
    If lbExigeIngresoDelDNI = True And mi_Opcion <> sghEliminar Then
       If cmbIdDocIdentidad.Text = "" Or txtNroDocumento.Text = "" Then
            MsgBox "Es obligatorio ingresar el DNI", vbExclamation, "Registro de pacientes"
            Exit Function
       End If
    End If
    '
    If cmbIdDocIdentidad.Locked = False And mo_cmbIdDocIdentidad.BoundText = "1" And Len(txtNroDocumento.Text) <> 8 And mi_Opcion <> sghEliminar Then
        MsgBox "DNI debe tener 8 d�gitos", vbExclamation, "Registro de pacientes"
        Exit Function
    End If
    '
    If lbExigeIngresoDeCentroPoblado = True And mi_Opcion <> sghEliminar Then
       If cmbIdCentroPobladoDomicilio.Text = "" Then
            MsgBox "Es obligatorio elegir el CENTRO POBLADO para CS", vbExclamation, "Registro de pacientes"
            Exit Function
       End If
    End If
    '
    If Val(txtEdad.Text) < 18 And mo_cmbIdDocIdentidad.BoundText <> "10" And (txtNroDocumento.Text = "" Or mo_cmbIdDocIdentidad.BoundText = "8" Or mo_cmbIdDocIdentidad.BoundText = "9") And mi_Opcion <> sghEliminar And mb_PacienteNoIdentificado = False Then
       If txtMadreDocumento.Text = "" Then

         If Val(txtNroHijo.Text) = 0 Then
             MsgBox "El Paciente es MENOR DE EDAD, por favor debe registrar el N�HIJO y el DNI DE LA MADRE" & _
                     Chr(13) & "Si no tiene MADRE o TUTOR elegir en TIPO DOCUMENTO del PACIENTE= 10(Sin registro madre/tutor)", vbInformation, "Registro de pacientes"
             txtNroHijo.SetFocus
             Exit Function
         End If

          If txtMadreApellidoP.Text = "" Or txtMadreApellidoM.Text = "" Or txtNombreMadre.Text = "" Then
             MsgBox "El Paciente es MENOR DE EDAD, por favor debe registrar El N� DNI de la MADRE o los APELLIDOS Y NOMBRES DE LA MADRE" & _
                     Chr(13) & "Si no tiene MADRE o TUTOR elegir en TIPO DOCUMENTO del PACIENTE= 10(Sin registro madre/tutor)", vbInformation, "Registro de pacientes"
             txtMadreApellidoP.SetFocus
             Exit Function
          End If
       ElseIf Len(txtMadreDocumento.Text) <> 8 And mo_cmbMadreTipoDocumento.BoundText = "1" Then
          MsgBox "El N� DNI de la MADRE tiene longitud diferente a OCHO", vbInformation, "Registro de pacientes"
          txtMadreDocumento.SetFocus
          Exit Function
       ElseIf Val(txtNroHijo.Text) = 0 Then
             MsgBox "El Paciente es MENOR DE EDAD, por favor debe registrar el N�HIJO" & _
                     Chr(13) & "Si no tiene MADRE o TUTOR elegir en TIPO DOCUMENTO del PACIENTE= 10(Sin registro madre/tutor)", vbInformation, "Registro de pacientes"
             txtNroHijo.SetFocus
             Exit Function
       End If
    End If
    '
    If txtApellidoMaterno.Text = wxSinApellido Or txtApellidoMaterno.Text = wxSinApellido Then
       If Not (Len(txtNroDocumento.Text) = 8 And mo_cmbIdDocIdentidad.BoundText = "1") Then
            MsgBox "Debe registrar el DNI para que el Paciente tenga un s�lo apellido", vbInformation, ""
            Exit Function
       End If
    End If
    'mgaray201503
    Dim sMessageError As String

    If ValidarNumeroDeHistoriaClinica(sMessageError) = False Then
        MsgBox sMessageError, vbInformation, ""
        Exit Function
    End If
    '
    Set rsPacientes = Nothing
    ValidarReglas = True

End Function
