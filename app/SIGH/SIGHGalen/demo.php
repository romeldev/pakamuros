$p
Public Function CargarDatosAlObjetoDatos(oDOPaciente As doPaciente, oDOHistoria As HistoriaClinica, _
        Optional mo_DoPacientesDatosAdd As PacienteDatosAdd = Nothing)
    If mo_DoPacientesDatosAdd Is Nothing Then
        Set mo_DoPacientesDatosAdd = New PacienteDatosAdd
    End If
    With mo_DoPacientesDatosAdd
        mo_DoPacientesDatosAdd.IdPaciente = Me.IdPaciente
        mo_DoPacientesDatosAdd.FNacimientoCalculada = IIf(chkSinFechaNacimiento.Value = 1, True, False)
    End With
    '---------------------------------------------------------------------------------
    '           CARGA DATOS DEL PACIENTE
    '---------------------------------------------------------------------------------
   With oDOPaciente
        .IdPaciente = Me.IdPaciente
        .ApellidoPaterno = txtApellidoPaterno.Text
        .ApellidoMaterno = txtApellidoMaterno.Text
        .PrimerNombre = txtPrimerNombre.Text
        .SegundoNombre = txtSegundoNombre.Text
        .TercerNombre = txtTercerNombre.Text
        If txtFechaNacimiento.Text = sighEntidades.FECHA_VACIA_DMY Then
           .FechaNacimiento = 0
        Else
           If txtHoraNacimiento.Text = sighEntidades.HORA_VACIA_HM Then
              txtHoraNacimiento.Text = "00:00"
           End If
           .FechaNacimiento = CDate(txtFechaNacimiento.Text & " " & txtHoraNacimiento.Text)
        End If
        .nrodocumento = txtNroDocumento.Text
        .TELEFONO = txtTelefono.Text
        .NroHistoriaClinica = Me.NroHistoriaClinica
        .DireccionDomicilio = txtDireccionDomicilio.Text
        .idTipoSexo = Val(mo_CmbIdTipoSexo.BoundText)
        '
        '.IdProcedencia = Val(mo_cmbIdProcedencia.BoundText)
        If cmbIdProcedencia.ListIndex < 0 Then
            .IdProcedencia = 0
        Else
            oCampos = Split(cmbIdProcedencia.List(cmbIdProcedencia.ListIndex), "|")
            .IdProcedencia = Val(oCampos(0))
        End If
        '
        '.IdGradoInstruccion = Val(mo_cmbIdGradoInstruccion.BoundText)
        If cmbIdGradoInstruccion.ListIndex < 0 Then
        
    
            .IdGradoInstruccion = 0
        Else
            oCampos = Split(cmbIdGradoInstruccion.List(cmbIdGradoInstruccion.ListIndex), "|")
            .IdGradoInstruccion = Val(oCampos(0))
        End If
        '
        '.IdEstadoCivil = Val(mo_cmbIdEstadoCivil.BoundText)
        If cmbIdEstadoCivil.ListIndex < 0 Then
            .IdEstadoCivil = 0
        Else
            oCampos = Split(cmbIdEstadoCivil.List(cmbIdEstadoCivil.ListIndex), "|")
            .IdEstadoCivil = Val(oCampos(0))
        End If
        '
        .IdDocIdentidad = Val(mo_cmbIdDocIdentidad.BoundText)
        '
        '.idTipoOcupacion = Val(mo_cmbIdTipoOcupacion.BoundText)
        If cmbIdTipoOcupacion.ListIndex < 0 Then
            .idTipoOcupacion = 0
        Else
            oCampos = Split(cmbIdTipoOcupacion.List(cmbIdTipoOcupacion.ListIndex), "|")
            .idTipoOcupacion = Val(oCampos(0))
        End If
        '
        .IdPaisNacimiento = Val(mo_cmbIdPaisNacimiento.BoundText)
        .IdDistritoNacimiento = Val(mo_cmbIdDistritoNacimiento.BoundText)
        .IdCentroPobladoNacimiento = Val(mo_cmbIdCentroPobladoNacimiento.BoundText)
        
         .IdPaisDomicilio = Val(mo_cmbIdPaisDomicilio.BoundText)
        .IdDistritoDomicilio = Val(mo_cmbIdDistritoDomicilio.BoundText)
        .IdCentroPobladoDomicilio = Val(mo_cmbIdCentroPobladoDomicilio.BoundText)
        
        .IdPaisProcedencia = Val(mo_cmbIdPaisProcedencia.BoundText)
'        .IdDepartamentoProcedencia = Val(mo_cmbIdDepartamentoProcedencia.BoundText)
'        .IdProvinciaProcedencia = Val(mo_cmbIdProvinciaProcedencia.BoundText)
        .IdDistritoProcedencia = Val(mo_cmbIdDistritoProcedencia.BoundText)
        .IdCentroPobladoProcedencia = Val(mo_cmbIdCentroPobladoProcedencia.BoundText)
        
'        .EtapaDomicilio = txtEtapaDomicilio.Text
'        .SectorDomicilio = txtSectorDomicilio.Text
'        .LoteDomicilio = txtLoteDomicilio.Text
'        .ManzanaDomicilio = txtManzanaDomicilio.Text
'        .PisoDomicilio = txtPisoDomicilio.Text
'        .NroDomicilio = txtNroDomicilio.Text
        
         .NombrePadre = txtNombrePadre.Text
         .Nombremadre = txtNombreMadre.Text
         .IdTipoNumeracion = mo_cmbIdTipoGenHistoriaClinica.BoundText
        
        .Autogenerado = mo_AdminAdmision.PacienteCrearNroAutogenerado(oDOPaciente)
         Autogenerado = .Autogenerado
         .IdUsuarioAuditoria = Me.IdUsuario
         .Observacion = txtObservacion
         If Len(Trim(txtFichaFamiliar1.Text)) > 0 And Len(Trim(txtFichaFamiliar2.Text)) > 0 And Len(Trim(txtFichaFamiliar3.Text)) > 0 Then
            .FichaFamiliar = txtFichaFamiliar1.Text & "-" & txtFichaFamiliar2.Text & "-" & txtFichaFamiliar3.Text
         Else
            .FichaFamiliar = ""
         End If
         '
         '.IdEtnia = Right("0" & mo_cmbEtnia.BoundText, 2)
         If cmbEtnia.ListIndex < 0 Then
            .IdEtnia = ""
         Else
            oCampos = Split(cmbEtnia.List(cmbEtnia.ListIndex), "|")
            .IdEtnia = Right("0" & oCampos(0), 2)
         End If
         '
         '.IdIdioma = Val(mo_cmbIdioma.BoundText)
         If cmbIdioma.ListIndex < 0 Then
            .IdIdioma = 0
         Else
            oCampos = Split(cmbIdioma.List(cmbIdioma.ListIndex), "|")
            .IdIdioma = Val(oCampos(0))
         End If
         '
         .UsoWebReniec = mb_UsoWebReniec
         .Email = UserControl.txtEmail.Text
         .NroOrdenHijo = Val(txtNroHijo.Text)
         .madreTipoDocumento = Val(mo_cmbMadreTipoDocumento.BoundText)
         .madreDocumento = txtMadreDocumento.Text
         .madreApellidoPaterno = txtMadreApellidoP.Text
         .madreApellidoMaterno = txtMadreApellidoM.Text
         .madrePrimerNombre = txtNombreMadre.Text
         .madreSegundoNombre = txtMadreSnombre.Text
         '
         If mi_Opcion <> sghAgregar Then
            .UsoWebReniec = lbUsoWebReniec_SinMostrar
            .FactorRh = lcFactorRh_SinMostrar
            .GrupoSanguineo = lcGrupoSanguineo_SinMostrar
         End If
         If fraSector.Enabled = True Then
            .sector = txtSector.Text
            .sectorista = Val(txtSectorista.Text)
         End If
   End With