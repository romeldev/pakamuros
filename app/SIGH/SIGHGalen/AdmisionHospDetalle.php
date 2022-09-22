<?php

namespace App\SIGH\SIGHGalen;

use App\Services\Parametros;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\DOAtencion;
use App\SIGH\SIGHCommon\DoAtencionDatosAdicionales;
use App\SIGH\SIGHCommon\DOAtencionDiagnostico;
use App\SIGH\SIGHCommon\DOAtencionEmergencia;
use App\SIGH\SIGHCommon\DOCuentaAtencion;
use App\SIGH\SIGHCommon\DOEstanciaHospitalaria;
use App\SIGH\SIGHCommon\DOHistoriaClinica;
use App\SIGH\SIGHCommon\DOPaciente;
use App\SIGH\SIGHCommon\DoPacienteDatosAdd;
use App\SIGH\SIGHCommon\DoSunasaPacientesHistoricos;
use App\SIGH\SIGHNegocios\ReglasAdmision;
use App\SIGH\SIGHSis\ReglasSISgalenhos;
use Carbon\Carbon;
use sghEstadoCuenta;
use sghFuenteFinanciamiento;
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoNumeracionDeNroHistoria;
use sghTiposDiagnostico;
use sghTipoServicio;
use Illuminate\Validation\Rule;

class AdmisionHospDetalle {

    public $ml_TipoAccionAdmision = sghTipoAccionEmergenciaYHospitalizacion::sghAdmisionNormal; 
    public $ml_TipoServicio = sghTipoServicio::sghEmergenciaConsultorios;

    public DOCuentaAtencion $mo_CuentasAtencion;

    public DOAtencion $mo_Atenciones;

    public DOPaciente $oDOPaciente;
    
    public DOHistoriaClinica $oDOHistoria;

    public DoPacienteDatosAdd $mo_DoPacientesDatosAdd;


    public $miOpcion;

    public function __construct($miOpcion, $ml_TipoServicio)
    {
        $this->miOpcion = $miOpcion;
        $this->ml_TipoServicio = $ml_TipoServicio;
    }

    public function agregarDatos()
    {
        dd('aki');

    //     Dim esPacienteNuevo As Boolean
    //     Dim oRecordset As Recordset
        
    //     esPacienteNuevo = False
    //     If mo_Pacientes.IdPaciente = 0 Then
    //         esPacienteNuevo = True
    //     End If
    //     AgregarDatos = mo_AdminAdmision.AdmisionHospAgregar(mo_CuentasAtencion, mo_Atenciones, mo_Pacientes, mo_Historia, _
    //                                                         Me.ucPacientesDetalle1.TipoNumeracionAnterior, mo_OcupacionCamas, _
    //                                                         mo_Diagnosticos, mo_Procedimientos, mo_Examenes, mo_Nacimientos, _
    //                                                         Me.ucPacientesDetalle1.IdHistoriaClinicaAnterior, _
    //                                                         mo_AtencionesEmergencia, mo_AtencionPadre, lbPacienteNN, _
    //                                                         mo_lnIdTablaLISTBARITEMS, mo_lcNombrePc, _
    //                                                         Trim(tabAdmision.Caption) & "/" & Trim(lcCaptionTab2), _
    //                                                         lnIdNacimientoSeleccionado, oDoSunasaPacientesHistoricos, _
    //                                                         mo_DoAtencionDatosAdicionales, mb_EsObservacionEmergencia, _
    //                                                         mo_DoPacientesDatosAdd)
    //     ms_MensajeError = mo_AdminAdmision.MensajeError
    //     If ms_MensajeError = "" Then
    //         If esPacienteNuevo = True Then
    //             Dim o_ReglasIntegracion As New ReglasIntegracion
    //             Call o_ReglasIntegracion.EnviarDatosPacienteRisPacs(mo_Pacientes)
    //         End If
    //         GrabaImagenesEnRutaDelServidor
    //         mo_AdminArchivoClinico.ActualizaIdRecienNacidoEnTablaAtenciones mo_Atenciones.IdAtencion
    // '        If wxParametro302 = "S" And mo_Atenciones.IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS And _
    // '                                                                             lbEncontroAfiliadoEnWebSIS = True Then
    //         If lcBuscaParametro.SeleccionaFilaParametro(302) = "S" And mo_Atenciones.IdFuenteFinanciamiento = sghFuenteFinanciamiento.sghFFSIS And _
    //                                                                              lbEncontroAfiliadoEnWebSIS = True Then
    //            lcTipoFormatoSIS = IIf(Trim(lcTipoFormatoSIS) = "", Trim(Str(sghSIScodigo.sghAfiliacionAUXgratis)), lcTipoFormatoSIS)
    // '           mo_ReglasSISgalenhos.SisFiliacionesActualizarAfiliadoDesdeWEB lcDniSIS, lnAfiliacionSIS1, lnAfiliacionSIS2, _
    // '                                            lnAfiliacionSIS3, lnAfiliacionSIS5, lcTipoFormatoSIS, _
    // '                                            wxParametro323
                  
    // '           Set oRecordset = grdPacientesEncontrados.DataSource
    //             Set oRecordset = mo_AdminAdmision.CargarPacienteSIS(ml_IdUsuario)
    //            If oRecordset.RecordCount > 0 Then
               
                
    // '           mo_ReglasSISgalenhos.SisFiliacionesActualizarAfiliadoDesdeWEB lcDniSIS, lnAfiliacionSIS1, lnAfiliacionSIS2, _
    // '                                           lnAfiliacionSIS3, lnAfiliacionSIS5, lcTipoFormatoSIS, _
    // '                                            wxParametro323
    
    //             mo_ReglasSISgalenhos.SisFiliacionesActualizarAfiliadoDesdeWEB1 oRecordset, wxParametro323
    
    //             End If
                
                  
                  
    //         End If
    //     End If
    }

    // OK
    public function validarDatosObligatorios($request)
    {
        $rules = [];
        
        //  VALIDA DATOS DE LA CUENTA DE ATENCION
        $rules['registro.IdMedicoIngreso'] = ['required'];
        $rules['financiamiento.IdFuenteFinanciamiento'] = ['required'];

        // VALIDA DATOS DE LA ATENCION
        $rules['registro.IdTipoServicio'] = ['required'];
        $rules['registro.IdServicioIngreso'] = ['required']; //txtIdServicioIngreso
        $rules['registro.FechaIngreso'] = ['required', 'date'];
        $rules['registro.HoraIngreso'] = ['required'];

        // propios
        $rules['registro.ComoLLego'] = ['required'];
        $rules['registro.EstadoLLego'] = ['required'];



        //TODO: revisar
        // CambioFechaNacimiento Me.ucPacientesDetalle1.DevuelveFechaNacimiento, Me.ucPacientesDetalle1.DevuelveHoraNacimiento
        // '   If Val(Me.txtEdadEnDias.Text) = 0 Then
        // '       sMensaje = sMensaje + "Ingrese el valor de la edad" + Chr(13)
        // '   End If
        // If Val(Me.txtEdadEnDias.Text) < 0 Then 'JR 15042016
        //     smensaje = smensaje + "Ingrese el valor de la edad" + Chr(13)
        // End If
        // $rules['txtEdadEnDias'] = ['required'];
        // '   If Me.ucDiagnosticosIngreso.rsDiagnosticos.RecordCount = 0 Then
        // '   sMensaje = sMensaje + "Ingrese el Diagnostico de Ingreso" + Chr(13)
        // '   End If
        if(isset($request->diagnosticos[0]) ) {
            $rules['txtEdadEnDias'] = ['required'];
        }

        //TODO
        // If this->miOpcion = sghModificar Then
            //         If chkLlegoSI.Visible = True And txtNroCamaIngreso.Text = "" Then
            //         smensaje = smensaje + "Por favor asigne la Cama (Ficha 2.1)" + Chr(13)
            //         End If
            //         If txtCamaTransf.Visible = True And txtCamaTransf.Text = "" Then
            //         smensaje = smensaje + "Por favor asigne la Cama que fu� transferido (Ficha 2.2)" + Chr(13)
            //         End If
            // End If
        if($this->miOpcion == sghOpciones::sghModificar) {
            
        }
       
        $rules['financiamiento.IdFormaPago'] = ['required'];
        
        $dxMorbilidadExterna342 = Parametros::SeleccionaFilaParametro('342');
        if( $dxMorbilidadExterna342 == "N") {
            $rules['causas.IdCausaExternaMorbilidad'] = ['required'];
        }

        // VALIDA DATOS DE PACIENTES
        $wxParametro282 = Parametros::SeleccionaFilaParametro('282');
        $wxParametro333 = Parametros::SeleccionaFilaParametro('333');
        $pacienteRules = $this->pacienteValidarDatosObligatorios($wxParametro282, $wxParametro333);
        $rules = array_merge($rules, $pacienteRules);
        $request->validate($rules);
    }

    // OK
    public function pacienteValidarDatosObligatorios(string $wxParametro282=null, string $wxParametro333=null)
    {
        $request = request();
        $rules = [];

        $tipoGenHistoria = $request['paciente']['historia']['IdTipoNumeracion']?? null;

        if(!$tipoGenHistoria){
            $rules['paciente.historia.IdTipoNumeracion'] = ['required'];
        }else {
            if($tipoGenHistoria=='2') { // si es manual
                $rules['paciente.historia.NroHistoriaClinica'] = ['required'];
            }
        }

        $isNN = $tipoGenHistoria = $request['paciente']['historia']['nn']?? false;
        if(!$isNN){
            $rules['paciente.datos.ApellidoPaterno'] = ['required', 'alpha'];
            $rules['paciente.datos.ApellidoMaterno'] = ['required', 'alpha'];
            $rules['paciente.datos.PrimerNombre'] = ['required', 'alpha'];

            $rules['paciente.ubigeo.DireccionDomicilio'] = ['required'];

            $fechaNacimiento = $request['paciente']['datos']['FechaNacimiento']?? null;
            if($fechaNacimiento) {
                $rules['paciente.datos.FechaNacimiento'] = ['date'];
            }else {
                //TODO si no tiene fecha de nacimiento validar que tenga edad y medida
            }

            $rules['paciente.datos.IdTipoSexo'] = ['required'];
            $rules['paciente.datos.IdEtnia'] = ['required'];
            $rules['paciente.datos.IdIdioma'] = ['required'];

            $email = $request['paciente']['datos']['Email']?? null;
            $telefono = $request['paciente']['datos']['Telefono']?? null;
            if($email) $rules['paciente.datos.Email'] = ['required', 'email'];
            if($telefono) $rules['paciente.datos.Telefono'] = ['required', 'digits_between:6,15'];

            //  If wxParametro282 = "S" And wxParametro333 = "S" Then  'solo para CS y que se exija el ingreso
            //                 If Trim(txtSector.Text) = "" Then
            //                 sMensajeLocal = sMensajeLocal + vbCrLf + "Debe registrar el SECTOR (por ser un CS/PS)" '+ Chr(13)
            //                 End If
            //                 If Trim(lblSectorista.Caption) = "" Then
            //                 sMensajeLocal = sMensajeLocal + vbCrLf + "Elija el SECTORISTA (por ser un CS/PS)" '+ Chr(13)
            //                 End If
            //         End If
            if($wxParametro282=='S' && $wxParametro333=='S'){ //solo para CS y que se exija el ingreso
                dd('implementar validacion sector');
            }
        }else { // es NN
            $rules['paciente.datos.IdTipoSexo'] = ['required'];
            $rules['paciente.datos.Edad'] = ['required', 'integer', 'gte:0'];
            $rules['paciente.datos.IdTipoEdad'] = ['required', 'integer', 'gte:0'];
        }
        // '   If ml_TipoServicio = 1 Then
        // '     If cmbIdDistritoProcedencia.Text = "" And chkIgualQueDomicilio.Value = 0 Then
        // '        sMensajeLocal = sMensajeLocal + vbCrLf + "Debe ingresar la procedencia. Si es igual al domicilio seleccionar igual que el domicilio" '+ Chr(13)
        // '        UserControl.cmbIdDistritoProcedencia.SetFocus
        // '     End If
        // '   End If
        $rules['paciente.historia.FechaCreacion'] = ['required', 'date'];
        $rules['paciente.ubigeo.IdDistritoDomicilio'] = ['required'];
        return $rules;
    }


    public function PacienteValidarReglas($request)
    {
        $rules = [];
        $messages = [];

        // agregar Autogenerado al request
        $paciente = $request->paciente;
        $paciente['datos']['Autogenerado'] = $this->oDOPaciente->Autogenerado;
        request()->merge(['paciente' => $paciente]);

        // dd($this->oDOPaciente->Autogenerado);
        // dd($request['paciente.datos']);
        // 'Si el paciente aun no existe (IdPaciente = 0) se verifica que no haya duplicados
        if(!$request['paciente.datos.IdPaciente']) {
            //NN: MsgBox "Existe un paciente con el mismo numero autogenerado (HC: " & Trim(Str(rsPacientes.Fields!NroHistoriaClinica)) & ")", vbExclamation, "Datos de paciente"
            //MsgBox "Existe un paciente con el mismo numero autogenerado: " + rsPacientes!ApellidoPaterno + " " + rsPacientes!ApellidoMaterno + " " + rsPacientes!PrimerNombre + "  HC: " + Trim(Str(rsPacientes.Fields!NroHistoriaClinica)) + Chr(13) + "Desea continuar?", vbQuestion + vbYesNo, "Datos de paciente") = vbNo Then
            $rules['paciente.datos.Autogenerado'] = [ Rule::unique('sqlsrv_sigh.Pacientes', 'Autogenerado')->where(function($query) {
                return $query->where('Autogenerado', "98507202FNGVDANM300:00");
            }) ];

            if( in_array($request['paciente.historia.IdTipoNumeracion'], [
                sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual,
                sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica,
                sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])
            ){
                $rsPacientes = Procedure::PacientesObtenerConLaMismaHistoriaDefinitiva(
                    $request['paciente.historia.NroHistoriaClinica'],
                    $request['paciente.historia.IdPaciente']
                )[0]?? null;
    
                if($rsPacientes) {
                    $messages['paciente.historia.NroHistoriaClinica.unique'] = "Existe un paciente con el mismo numero de historia clinica: " . $rsPacientes->ApellidoPaterno." ".$rsPacientes->ApellidoMaterno." ".$rsPacientes->PrimerNombre;
                }
            }
    
            if($request['paciente.historia.IdDocIdentidad'] && $request['paciente.historia.NroDocumento'] ){
                // dd( $request['paciente.historia.IdDocIdentidad'], $request['paciente.historia.NroDocumento'] );
                $rsPacientes = Procedure::PacientesFiltraPorNroDocumentoYtipo(
                    $request['paciente.historia.NroDocumento'],
                    $request['paciente.historia.IdDocIdentidad']
                )[0]?? null;
    
                if($rsPacientes) {
                    $messages['paciente.historia.NroDocumento.unique'] = "El nro de documento: " . $request['paciente.historia.NroDocumento'] . ", ya existe para el Paciente: " . $rsPacientes->NroHistoriaClinica . " " . $rsPacientes->ApellidoPaterno . " " . $rsPacientes->ApellidoMaterno . " " . $rsPacientes->PrimerNombre;
                }
            }

            //TODO: no incluye la version
            //     If mi_Opcion = sghAgregar And txtFichaFamiliar3.Visible = True And txtFichaFamiliar1.Text <> "" And txtFichaFamiliar2.Text <> "" And txtFichaFamiliar3.Text <> "" Then
            //         ms_MensajeError = mo_AdminAdmision.ExisteFichaFamiliar(DevuelveFichaFamiliarUnida, ml_IdPaciente)
            //         If ms_MensajeError <> "" Then
            //             MsgBox "Existe un paciente con la misma FICHA FAMILIAR: " + Chr(13) + ms_MensajeError
            //             'mgaray20141008
            //             On Error Resume Next
            //             txtFichaFamiliar3.Text = ""
            //             txtFichaFamiliar3.SetFocus
            //         End If
            //     End If

        }else {
            if($request['paciente.historia.IdDocIdentidad'] && $request['paciente.historia.NroDocumento'] ){
                // dd( $request['paciente.historia.IdDocIdentidad'], $request['paciente.historia.NroDocumento'] );
                $rsPacientes = Procedure::PacientesFiltraPorNroDocumentoYtipo(
                    $request['paciente.historia.NroDocumento'],
                    $request['paciente.historia.IdDocIdentidad']
                )[0]?? null;

                dd('test rule paciente with id');
                if($rsPacientes && $rsPacientes->IdPaciente != $request['paciente.historia.IdPaciente'] ) {
                    $messages['paciente.historia.NroDocumento.unique'] = "El nro de documento: " . $request['paciente.historia.NroDocumento'] . ", ya existe para el Paciente: " . $rsPacientes->NroHistoriaClinica . " " . $rsPacientes->ApellidoPaterno . " " . $rsPacientes->ApellidoMaterno . " " . $rsPacientes->PrimerNombre;
                }
            }
        }

        if( $this->miOpcion!=sghOpciones::sghEliminar  )
        {
            if($request['paciente.datos.FechaNacimiento']) {
                $rules['paciente.datos.FechaNacimiento'] = [ 'before:paciente.historia.FechaCreacion' ];
                $messages['paciente.datos.FechaNacimiento.before'] = [ 'La fecha de nacimiento no puede ser mayor que la fecha de creaciòn de la historia' ];
            }
    
            if($request['paciente.datos.FechaNacimiento']) {
                $rules['paciente.datos.FechaNacimiento'] = [ 'before:paciente.historia.FechaCreacion' ];
            }
    
            //TODO: analizar "lbExigeIngresoDelDNI"
            if($request['lbExigeIngresoDelDNI']) {
                $rules['paciente.historia.IdDocIdentidad'] = [ 'required' ];
                $rules['paciente.historia.NroDocumento'] = [ 'required' ];
            }
    
            if($request['paciente.historia.IdDocIdentidad']==1) {
                $rules['paciente.historia.NroDocumento'] = [ 'digits:8' ];
            }
    
            //TODO: analizar "lbExigeIngresoDeCentroPoblado"
            if($request['lbExigeIngresoDeCentroPoblado']) {
                $rules['paciente.ubigeo.IdCentroPobladoDomicilio'] = [ 'required' ];
            }
    
            if($request['paciente.datos.Edad'] < 18 
                && $request['paciente.historia.IdDocIdentidad'] != "10"
                && ( !$request['paciente.historia.NroDocumento'] || $request['paciente.historia.IdDocIdentidad'] == "8" || $request['paciente.historia.IdDocIdentidad'] == "9")
                && $request['paciente.historia.nn'] == false
            ){
                $rules['paciente.datos.NroOrdenHijo'] = ['required', 'integer', 'gt:0'];
                $rules['paciente.tutor.TutorTipoDocumento'] = ['required'];
                $rules['paciente.tutor.TutorDocumento'] = ['required'];
                $rules['paciente.tutor.TutorApellidoPaterno'] = ['required'];
                $rules['paciente.tutor.TutorApellidoMaterno'] = ['required'];
                $rules['paciente.tutor.TutorPrimerNombre'] = ['required'];
            }
    
            // If txtApellidoMaterno.Text = wxSinApellido Or txtApellidoMaterno.Text = wxSinApellido Then
                // If Not (Len(txtNroDocumento.Text) = 8 And mo_cmbIdDocIdentidad.BoundText = "1") Then
                //         MsgBox "Debe registrar el DNI para que el Paciente tenga un solo apellido", vbInformation, ""
                //         Exit Function
                // End If
            // End If


            // ValidarNumeroDeHistoriaClinica
            if(  in_array($request['paciente.historia.IdTipoNumeracion'], [sghTipoNumeracionDeNroHistoria::sghHistoriaTemporalCOnsultaExterna, sghTipoNumeracionDeNroHistoria::sghHistoriaTemporalEmergencia, sghTipoNumeracionDeNroHistoria::sghSinHistoria]) ){
                
            }else if($request['paciente.historia.IdTipoNumeracion']==sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual) {

                if($request['paciente.historia.NroHistoriaClinica']){
                    $lUltimoNumeroHistoria = Procedure::HistoriasClinicasUltimoGenerado()[0]?? null;
                    $nextLastNroHistoria = $lUltimoNumeroHistoria? $lUltimoNumeroHistoria->nroHistoriaClinica+1: null;

                    // TODO: analizar: consultar como funciona la historia manual en pacientes nuevos
                    // if( $request['paciente.historia.NroHistoriaClinica'] > $nextLastNroHistoria){
                    //     $rules['paciente.historia.NroHistoriaClinicaInvalid'] = 'required';
                    //     $messages['paciente.historia.NroHistoriaClinicaInvalid.required'] = "Número de Historia Ingresado no puede ser mayor que $nextLastNroHistoria";
                    // }
                }

            }
        }

        // $request->validate($rules);
        return [
            'rules' => $rules,
            'messages' => $messages,
        ];
    }

    public function validarReglas($request)
    {

        $rules = [];
        $messages = [];

        $pacienteRules = $this->PacienteValidarReglas($request);

        //     Dim lcMensaje As String
        //     Dim rsCitas As New Recordset
        //     ValidarReglas = False
            
        //     If Not Me.ucPacientesDetalle1.ValidarReglas(mo_Pacientes) Then
        //         Me.tabAdmision.Tab = 0
        //         Exit Function
        //     End If
            
        //     If Not mo_AdminAdmision.ValidaEdadMaximaYSexoSegunServicioHosp(Val(txtEdadEnDias.Text), Val(mo_cmbIdTipoEdad.BoundText), mo_Pacientes.idTipoSexo, mo_Atenciones.IdServicioEgreso) Then
        //         Exit Function
        //     End If
        
        //     If Val(Me.txtEdadEnDias) > 130 Then
        //         If MsgBox("La edad es de mas de 130 a�os, �es correcto?", vbQuestion + vbYesNo, Me.Caption) = vbNo Then
        //             Exit Function
        //         End If
        //     End If
            
        //     'debb-16/03/2016 (inicio)
        //     If CDate(Me.txtFechaIngreso.Text) > ldFechaActualServidor Then
        //        MsgBox "La FECHA DE INGRESO, no puede ser mayor a HOY", vbInformation, Me.Caption
        //        Exit Function
        //     End If
        //     'debb-16/03/2016 (fin)
        
        //     Dim lIdCausaBasica As Long
        //     Dim lIdCausaIntermedia As Long
        //     Dim lIdCausaFinal As Long
        //     Dim lIdDxPrincipal As Long
        //     Dim lIdDxIngreso As Long
            
        //     ObtenerDiagnosticos lIdDxPrincipal, lIdCausaBasica, lIdCausaIntermedia, lIdCausaFinal, lIdDxIngreso
            
        //     '
        //     If ml_TipoServicio = sghHospitalizacion Then
        //        If mi_Opcion = sghModificar And chkLlegoSI.Visible = True And lIdDxIngreso = 0 Then
        //           MsgBox "Por favor asigne el Diagn�stico de INGRESO", vbInformation, Me.Caption
        //           Me.tabAdmision.Tab = 1
        //           Me.TabIngreso.Tab = 0
        //           Exit Function
        //        End If
        //     Else
        //     End If
            
        //     'Verifica si algunos de los servicios es de cirugia, ginecologia u obstetricia
        //     Dim bServPerteneceACirugiaOGinecologia As Boolean
        //     Dim bServicioPerteneceAPediatria As Boolean
        //     bServPerteneceACirugiaOGinecologia = False
        //     bServicioPerteneceAPediatria = False
        //     Dim oDOOcupacion As New DOEstanciaHospitalaria
        //     Dim oDOServicio As New doServicio
        //     Dim lIdDepartamento As Long
            
        //     For Each oDOOcupacion In mo_OcupacionCamas
        //         lIdDepartamento = mo_AdminSErviciosHosp.ServiciosSeleccionarIdDepartamento(oDOOcupacion.IdServicio)
        //         If lIdDepartamento = 3 Or lIdDepartamento = 4 Then  'Cirugia y (Ginecologia y Obstetricia)
        //             bServPerteneceACirugiaOGinecologia = True
        //         End If
        //         If lIdDepartamento = 2 Then  'Pediatria
        //             bServicioPerteneceAPediatria = True
        //         End If
                
        //     Next
        //     If mi_Opcion = sghModificar Then
        //         If mo_NroServiciosQuePasoElPaciente < mo_OcupacionCamas.Count And _
        //                           lcUltimoCodigoDeServicioTransferido = ml_lcServicioEgreso Then
        //            MsgBox "No puede transferir al mismo SERVICIO", vbInformation, Me.Caption
        //            Exit Function
        //         End If
        //     End If
            
        //     'Validar que la cama no este ocupada
        //     Dim rsCamas As New Recordset
        //     If mi_Opcion = sghModificar And mo_NroServiciosQuePasoElPaciente = 1 Then
        //         If Me.txtNroCamaIngreso.Tag <> "" Then
        //             Set rsCamas = mo_AdminReglasHoteleria.CamasSeleccionarDisponibilidadPorServicioUbicacionActual(CLng(Val(Me.txtIdServicioIngreso.Tag)))
        //             If rsCamas.RecordCount > 0 Then
        //                 rsCamas.MoveFirst
        //                 Do While Not rsCamas.EOF
        //                     If Val(Me.txtNroCamaIngreso.Tag) = rsCamas.Fields!idCama Then
        //                         If mo_Pacientes.NroHistoriaClinica <> rsCamas.Fields!NroHistoriaClinica Then
        //                             MsgBox "La cama " + Trim(rsCamas.Fields!Codigo) + " se encuentra ocupada por (HC: " + CStr(rsCamas.Fields!NroHistoriaClinica) + " " + rsCamas.Fields!ApellidoPaterno + " " + rsCamas.Fields!ApellidoMaterno + " " + _
        //                                     rsCamas.Fields!PrimerNombre + " " + IIf(IsNull(rsCamas.Fields!SegundoNombre), "", rsCamas.Fields!SegundoNombre) + ")", vbInformation, Me.Caption
        //                             Set rsCamas = Nothing
        //                             Exit Function
        //                         End If
        //                     End If
        //                     rsCamas.MoveNext
        //                 Loop
        //             End If
        //         End If
        //     '        Me.idPaciente
        //     End If
            
        //     'Si tiene algun servicio del dpto de cirugia , ginecologia y obstetricia
        //     If bServPerteneceACirugiaOGinecologia Then
        //         If mo_Procedimientos.Count = 0 Then
                    
        
        //         End If
        //     End If
            
        //     'Valida la infeccion intrahospitalaria
        //     If Not HuboDiagnosticoInfeccionAlIngreso() Then
        //         If HayDiagnosticosInfeccionAlEgreso() Then
        //             If MsgBox("Los diagnosticos muestran la existencia de infecci�n intrahospitalaria, �Es correcto?", vbQuestion + vbYesNo, Me.Caption) = vbNo Then
        //                 mo_DoAtencionDatosAdicionales.HuboInfeccionIntraHospitalaria = False
        //             Else
        //                 mo_DoAtencionDatosAdicionales.HuboInfeccionIntraHospitalaria = True
        //             End If
        //         End If
        //     End If
            
        //     If bServicioPerteneceAPediatria Then
        //         If Val(mo_cmbIdTipoEdad.BoundText) = 1 Then
        //             If Val(Me.txtEdadEnDias) >= 18 Then
        //                 If MsgBox("El paciente es mayor de 18 a�os, y esta en el servicio de Pediatr�a, �es correcto?", vbQuestion + vbYesNo, Me.Caption) = vbNo Then
        //                     Exit Function
        //                 End If
        //             End If
        //         End If
        //     End If
        //     'refencia INGRESO


        $C = 21; $R = 22; $J=35; $N=55;

        if($idOrigenAtencion = $request->registro['IdOrigenAtencion']){
            if( $idOrigenAtencion == $R || $idOrigenAtencion == $C) {
                $rules['referencia.IdTipoReferencia'] = ['required'];
                $rules['referencia.NroReferencia'] = ['required'];

                $messages['referencia.IdTipoReferencia.required'] = ['Debe elejir el ESTABLEC.REFERIDO (Origen)(ficha 2.1)'];
                $messages['referencia.NroReferencia.required'] = ['Debe registrar el NroREFERENCIA (Origen)(ficha 2.1)'];
            }

            $fechaIngreso = $this->mo_Atenciones->FechaIngreso? Carbon::parse($this->mo_Atenciones->FechaIngreso): null;
            $anioIngreso = $fechaIngreso? $fechaIngreso->format('Y'): 0;
            
            if($this->ml_TipoServicio == sghTipoServicio::sghHospitalizacion && ($idOrigenAtencion == $J || $idOrigenAtencion == $N) && $anioIngreso > 2010 ) {
                dd('TODO: analizar en hospitalizacion');
                // '**ojo***eliminar esta validacion 2010 cuando sea necesaria
                // if($lnIdNacimientoSeleccionado = 0 && ($lblMadreText = "" && $this->mo_Pacientes->Nombremadre == "") {       //'debb-05/03/12
                //     $rules['paciente.tutor.TutorPrimerNombre'] = ['required'];
                //     $messages['paciente.tutor.TutorPrimerNombre.required'] = ['Por favor ingrese el Nombre de la Madre'];
                // }
            }
        }

        //TODO: analizar "mb_EsObservacionEmergencia"
        $mb_EsObservacionEmergencia = true; //test
        if ( $this->miOpcion == sghOpciones::sghAgregar &&
            $mb_EsObservacionEmergencia == true &&
            $this->ml_TipoServicio == sghTipoServicio::sghEmergenciaConsultorios &&
            !$request->registro['IdCamaIngreso']){ //'09/08/2011
            // MsgBox "Por favor seleccione la CAMA de Observaci�n de Emergencia", vbInformation, Me.Caption

            $rules['registro.IdCamaIngreso'] = ['required'];
            $messages['registro.IdCamaIngreso.required'] = ['Por favor seleccione la CAMA de Observacion de Emergencia'];
        }

        if( $this->ml_TipoServicio == sghTipoServicio::sghEmergenciaConsultorios) {
            $rules['registro.IdTipoGravedad'] = ['required'];
            $messages['registro.IdTipoGravedad.required'] = ['Debe elegir la GRAVEDAD (2.1-Ingreso)'];
        }

        if( $this->ml_TipoServicio == sghTipoServicio::sghEmergenciaConsultorios) {
            $rules['registro.IdOrigenAtencion'] = ['required'];
            $messages['registro.IdOrigenAtencion.required'] = ['Debe elegir el ORIGEN (2.1-Ingreso)'];
        }

        if( $this->miOpcion == sghOpciones::sghModificar && $this->ml_TipoServicio == sghTipoServicio::sghEmergenciaConsultorios){   //'09/08/2011
            $rules['causas.IdCausaExternaMorbilidad'] = ['required'];
            $messages['causas.IdCausaExternaMorbilidad.required'] = ['Debe elegir CAUSA EXTERNA DE MORBILIDAD (Ficha 2.3-Causas Externas morbilidad)'];
        }


        // $lcCodigoEstablecimientoAdscripcionSIS = ""; //dev
        // $lbProcedeDeEmergencia = ""; //dev

        // if ($this->miOpcion == sghOpciones::sghAgregar
        //     && $lcCodigoEstablecimientoAdscripcionSIS != ""
        //     && $request->financiamiento['IdFuenteFinanciamiento'] == sghFuenteFinanciamiento::sghFFSIS
        //     && $this->ml_TipoServicio != sghTipoServicio::sghHospitalizacion)
        // {
        //     dd('TODO: cuando es agreagar con financiamiento sis');

        //     if ($lbProcedeDeEmergencia != true) {
        //         $lcMensaje = ReglasSISgalenhos::ChequeaCodigoEstablecimientoAdscripcion(
        //             $lcCodigoEstablecimientoAdscripcionSIS,
        //             $request->registro['IdTipoServicio'],
        //             'mo_AdminAdmision.TiposOrigenAtencionDevuelveIdSis(Val(mo_cmbIdViasAdmision.BoundText))',
        //             ""
        //         );

        //         if($lcMensaje != "") {
        //             // MsgBox lcMensaje, vbInformation, Me.Caption
        //             // CargarAutomaticamenteEstablecimientoReferenciaSIS
        //             // Exit Function
        //         }
        //     }
        // }



        if($this->miOpcion == sghOpciones::sghEliminar && Parametros::SeleccionaFilaParametro('302') == "S" && $request->financiamiento['IdFuenteFinanciamiento'] == sghFuenteFinanciamiento::sghFFSIS)
        {
            dd('TODO: verifica fua al eliminar');
            $results = ReglasSISgalenhos::SisFuaAtencionSeleccionarPorCuenta($request->txtNroCuenta); // ejm: nuroCuenta = 5
            if( count($results) > 0 ) {
                $fuaCodigo = $results[0]->FuaDisa."-".$results[0]->FuaLote."-".$results[0]->FuaNumero;
                $rules['ctrl.FuaYaGenerado'] = ['required'];
                $messages['ctrl.IdCausaExternaMorbilidad.required'] = ["El formato FUA ya fue generado: $fuaCodigo . Debe eliminar el formato FUA (modulo: SIS, opcion: Formato FUA)"];
            }
        
        }

        $wxParametro322 = Parametros::SeleccionaFilaParametro('322');
        $idFuenteFinanciamiento = $request->financiamiento['IdFuenteFinanciamiento'];
        // TODO:: analizar recuperar parametro $ml_sis
        $ml_sis = -1; // dev
        $SIS = 3;

        if( $wxParametro322 == "S" && $ml_sis == 1 && $idFuenteFinanciamiento != $SIS) {
            $rules['financiamiento.FinanciamientoNoElegible'] = ['required'];
            $messages['financiamiento.FinanciamientoNoElegible.required'] = "No puede elegir ese Tipo de Financiamiento";
        }else if ($wxParametro322 == "S" && $ml_sis == 0 && $idFuenteFinanciamiento == $SIS) {
            $rules['FinanciamientoNoElegible'] = ['required'];
            $messages['FinanciamientoNoElegible.required'] = "No puede elegir ese Tipo de Financiamiento";
        }

        $request->validate($rules, $messages);
    }

    public function cargarDatosAlObjetosDeDatos($request)
    {
        // Limpia Dx
        $mo_Diagnosticos = [];
        // Limpia Nacimientos
        $mo_Nacimientos = [];
        // Limpia Transferencias
        $mo_OcupacionCamas = [];

        $ml_TipoAccionAdmision = null;

        $wxParametro232 = null;

        $lcUltimoCodigoDeServicioTransferido = null;

        $lnAfiliacionSIS4 = null;

        $lcSIScodigo = "";

        // CARGA DATOS DE LA CUENTA ATENCION
        $this->cargarDatosCuentaAtencion();

        // CARGA DATOS DE LA ATENCION
        $this->cargarDatosAtencion();

        // CARGA DATOS DEL PACIENTE
        $this->cargarDatosPaciente();

        // COMPLETA LOS DATOS DE LA ATENCION
        $this->cargarDatosAtencionAdicionales();

        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO
        $ml_TipoDiagnostico = sghTiposDiagnostico::sghHospitalizacionIngreso;
        $rows = request()->tblDiagnosticos;
        $this->mo_DiagnosticosIngreso = $this->cargarDatosDiagnosticos($ml_TipoDiagnostico, $rows);

        // CARGA DATOS DE NACIMIENTO
        $this->cargarDatosNacimientos();

        // CARGA DATOS DE DIAGNOSTICOS DE NACIMIENTO
        $ml_TipoDiagnostico = sghTiposDiagnostico::sghHospitalizacionNacimiento;
        $rows = request()->tblNacimientoDiagnosticos;
        $this->mo_DiagnosticosIngreso = $this->cargarDatosDiagnosticos($ml_TipoDiagnostico, $rows);

        // CARGA DATOS DE TRANSFERENCIAS
        // $this->cargarDatosTransferencias(
        //     $mo_OcupacionCamas, 
        //     $oDOOcupacion,
        //     Format($ml_ldFechaEgreso, 'd-m-Y'),
        //     $ml_lcHoraEgreso,
        //     $chkLlegoSI.Value,
        //     $chkLlegoSS.Value,
        //     $lnSecuenciaTransferencia,
        //     'Val(txtCamaTransf.Tag)',
        //     0
        // );

        // CARGA DATOS DE ATENCIONES DE EMERGENCIA
        $this->cargarDatosAtencionEmergencia();

        // CARGAR PACIENTE SUNASA
        $this->cargarDatosPacienteSunasa();
    }

    public DoSunasaPacientesHistoricos $oDoSunasaPacientesHistoricos;
    public function cargarDatosPacienteSunasa()
    {
        $oDoSunasaPacientesHistoricos = new DoSunasaPacientesHistoricos();
        $request = request();

        $oDoSunasaPacientesHistoricos->AnteriorIdTipoDocumentoAsegurado = 'Val(mo_cmbDocumentoAnterior.BoundText)';
        $oDoSunasaPacientesHistoricos->AnteriorNroDocumentoAsegurado = 'txtNroDocumentoAnterior.Text';
        $oDoSunasaPacientesHistoricos->ApellidoCasada = 'txtApellidoCasada.Text';
        $oDoSunasaPacientesHistoricos->CodigoEstablecimientoIAFA = 'txtCodEstablecIAFA.Text';
        $oDoSunasaPacientesHistoricos->CodigoEstablecimientoRENAES = 'txtCodEstablecRENAES.Text';
        $oDoSunasaPacientesHistoricos->CodigoIAFA = 'txtCodigoIAFA.Text';
        $oDoSunasaPacientesHistoricos->DNIusarioOperacion = 'txtDNIusuario.Text';
        $oDoSunasaPacientesHistoricos->EstadoDelSeguro = 'IIf(cmbEstadoSeguro.Text = "", 0, cmbEstadoSeguro.ListIndex + 1)';

        if($request->txtFechaEnvio && $request->txtHoraEnvio) {
            $oDoSunasaPacientesHistoricos->FechaEnvio = 'CDate(txtFechaEnvio.Text & " " & txtHoraEnvio.Text)';
        } else {
            $oDoSunasaPacientesHistoricos->FechaEnvio = 0;
        }

        if( $request->txtFechaFinalAfiliacion ) {
            $oDoSunasaPacientesHistoricos->FechaFinalAfiliacion = 'CDate(txtFechaFinalAfiliacion.Text)';
        }else {
            $oDoSunasaPacientesHistoricos->FechaFinalAfiliacion = 0;
        }

        if( $request->txtFechaInicioAfiliacion ){
            $oDoSunasaPacientesHistoricos->FechaInicioAfiliacion = 'CDate(txtFechaInicioAfiliacion.Text)';
        }else {
           $oDoSunasaPacientesHistoricos->FechaInicioAfiliacion = 0;
        }

        $oDoSunasaPacientesHistoricos->IdAfiliacion = 'Val(mo_cmbTipoAfiliacion.BoundText)';
        $oDoSunasaPacientesHistoricos->idOperacion = 'Val(mo_cmbTipoOperacion.BoundText)';
        $oDoSunasaPacientesHistoricos->idPaciente = 'ml_idPaciente';
        $oDoSunasaPacientesHistoricos->idPaisTitular = 'Val(mo_cmbPaisTitular.BoundText)';
        $oDoSunasaPacientesHistoricos->idParentesco = 'Val(mo_cmbParentescoTitular.BoundText)';
        $oDoSunasaPacientesHistoricos->idRegimen = 'Val(mo_cmbRegimen.BoundText)';
        $oDoSunasaPacientesHistoricos->idSunasaPacienteHistorico = 'ml_idSunasaPacienteHistorico';
        $oDoSunasaPacientesHistoricos->idTipoDocumentoTitular = 'Val(mo_cmdDocumentoTitular.BoundText)';
        $oDoSunasaPacientesHistoricos->IdUsuarioAuditoria = 'ml_idUsuario';
        $oDoSunasaPacientesHistoricos->NroCarnetIdentidad = 'txtCarnetIdentidad.Text';
        $oDoSunasaPacientesHistoricos->NroDocumentoTitular = 'txtNdocumentoTitular.Text';

        if( $request->txtProductoPlan1Text && $request->txtProductoPlan2Text) {
            $oDoSunasaPacientesHistoricos->ProductoYplan = Right("     " . $request->txtProductoPlan1Text, 3) . $request->txtProductoPlan2Text;
        } else {
            $oDoSunasaPacientesHistoricos->ProductoYplan = "";
        }

        $oDoSunasaPacientesHistoricos->RUCempleador = 'txtRUCempleadorText';

        if($request->txtNroAfiliacion1 && $request->txtNroAfiliacion2 && $request->txtNroAfiliacion3) {
           $oDoSunasaPacientesHistoricos->SisNroAfiliacion = $request->txtNroAfiliacion1 . "-" . $request->txtNroAfiliacion2 . "-" . $request->txtNroAfiliacion3;
        }else{
            $oDoSunasaPacientesHistoricos->SisNroAfiliacion = "";
        }

        $oDoSunasaPacientesHistoricos->SisSepelioDni = 'txtSepelioDNI.Text';

        if( $request->txtSepelioFnacimiento) {
           $oDoSunasaPacientesHistoricos->SisSepelioFnacimiento = 'CDate(txtSepelioFnacimiento.Text)';
        }else {
            $oDoSunasaPacientesHistoricos->SisSepelioFnacimiento = 0;
        }

        $oDoSunasaPacientesHistoricos->SisSepelioParienteEncargado = 'txtSepelioApellidosYnombre.Text';

        $oDoSunasaPacientesHistoricos->SisSepelioSexo = $request->mo_cmbSepelioSexo?? 0;

        $oDoSunasaPacientesHistoricos->ValidacionRegIdentidad = $request->cmbValidacionRegIden?? 0;


        $oDoSunasaPacientesHistoricos->YaNoTieneSeguro = 'chkNoTieneSeguro.Value';
        $oDoSunasaPacientesHistoricos->NuevoSeguro = 'chkNuevoSeguro.Value';      // No se graba en la BD
        
        // TODO
        if($this->miOpcion == sghOpciones::sghModificar) {
            // if ($mb_YaNoTieneSeguroUltimoRegistroGrabado == false && $chkNoTieneSeguro == 1) {
            //     $oDoSunasaPacientesHistoricos->NuevoSeguro = True;
            // }
        }
    }

    public $mo_AtencionesEmergencia;
    public function cargarDatosAtencionEmergencia()
    {
        $causas = request()->causas;

        $this->mo_AtencionesEmergencia = new DOAtencionEmergencia();
        if ($this->ml_TipoServicio == sghTipoServicio::sghEmergenciaConsultorios || $this->ml_TipoServicio == sghTipoServicio::sghEmergenciaObservacion) {
            $this->mo_AtencionesEmergencia->IdAtencion = 'ml_IdAtencion';
            $this->mo_AtencionesEmergencia->IdAtencionEmergencia = 'ml_IdAtencionEmergencia';
            $this->mo_AtencionesEmergencia->IdCausaExternaMorbilidad = $causas['IdCausaExternaMorbilidad'];
            $this->mo_AtencionesEmergencia->IdClaseAccidente = $causas['IdClaseAccidente'];
            $this->mo_AtencionesEmergencia->IdGrupoOcupacionalALAB = $causas['IdGrupoOcupacionalALAB'];
            $this->mo_AtencionesEmergencia->IdLugarEvento = $causas['IdLugarEvento'];
            $this->mo_AtencionesEmergencia->IdPosicionLesionadoALAB = $causas['IdPosicionLesionadoALAB'];
            $this->mo_AtencionesEmergencia->IdRelacionAgresorVictima = $causas['IdRelacionAgresorVictima'];
            $this->mo_AtencionesEmergencia->IdSeguridad = $causas['IdSeguridad'];
            $this->mo_AtencionesEmergencia->IdTipoAgenteAGAN = $causas['IdTipoAgenteAGAN'];
            $this->mo_AtencionesEmergencia->IdTipoEvento = $causas['IdTipoEvento'];
            $this->mo_AtencionesEmergencia->IdTipoTransporte = $causas['IdTipoTransporte'];
            $this->mo_AtencionesEmergencia->IdTipoVehiculo = $causas['IdTipoVehiculo'];
            $this->mo_AtencionesEmergencia->IdUbicacionLesionado = $causas['IdUbicacionLesionado'];
            

            //TODO: no existe estos campos en la tabla AtencionesEmergencia
            // 'PJLLE 20022017
            // $this->mo_AtencionesEmergencia->TiempoEnfermedad = 'Me.txtTE.Text';
            // $this->mo_AtencionesEmergencia->MotivoConsulta = 'Me.txtMC.Text';
            // $this->mo_AtencionesEmergencia->Relato = 'Me.txtRE.Text';
            // $this->mo_AtencionesEmergencia->Antecedentes = 'Me.txtAN.Text';
            // $this->mo_AtencionesEmergencia->EFGeneral = 'Me.txtGE.Text';
            // $this->mo_AtencionesEmergencia->EFRespiratorio = 'Me.txtRES.Text';
            // $this->mo_AtencionesEmergencia->EFCardiovascular = 'Me.txtCA.Text';
            // $this->mo_AtencionesEmergencia->EFAbdomen = 'Me.txtAB.Text';
            // $this->mo_AtencionesEmergencia->EFNeurologico = 'Me.txtNE.Text';
            // $this->mo_AtencionesEmergencia->EFGenitorurinario = 'Me.txtGEN.Text';
            // $this->mo_AtencionesEmergencia->EFLocomotor = 'Me.txtLO.Text';
            // $this->mo_AtencionesEmergencia->EFOtros = 'Me.txtOT.Text';
            // $this->mo_AtencionesEmergencia->Evolucion = 'Me.txtEvolucion.Text';
        }
    }

    //TODO: analizar
    public function cargarDatosTransferencias(
        array $oOcupacionCamas,
        DOEstanciaHospitalaria $oDOOcupacionIngreso,
        $sFechaEgreso,
        $sHoraEgreso,
        $lnLlegoServicioIngreso,
        $lnLlegoAlServicioTransferido,
        $lnSecuenciaTransferido,
        $lnCamaAlServicioTransferido,
        $lnIdCamaEgreso
    ){
        $oDOOcupacion = new DOEstanciaHospitalaria();
        $oDOOcupacionAnterior = new DOEstanciaHospitalaria();
        $iSecuencia=null;
        $iFor = 0;

        // TODO
        // while oOcupacionCamas.Count > 0
        //     iFor = oOcupacionCamas.Count
        //         If iFor > 0 Then
        //         For iSecuencia = 0 To iFor + 1
        //             On Error Resume Next
        //             oOcupacionCamas.Remove (iSecuencia)
                    
        //         Next
        //     End If
        // Loop

        $iSecuencia = 1;
        
        $oDOOcupacion = New DOEstanciaHospitalaria();
        $oDOOcupacion = $oDOOcupacionIngreso;

        $oDOOcupacion->IdEstanciaHospitalaria = 0;
        $oDOOcupacion->Secuencia = $iSecuencia;
        $oDOOcupacion->FechaDesocupacion = 0;
        $oDOOcupacion->HoraDesocupacion = "";
        $oDOOcupacion->IdUsuarioAuditoria = auth()->id();
        $oDOOcupacion->DiasEstancia = 0;
        $oDOOcupacion->IdFacturacionServicio = 0;
        $oDOOcupacion->LlegoAlServicio = $lnLlegoServicioIngreso;
        
        $oOcupacionCamas[] = $oDOOcupacion;

        $oDOOcupacionAnterior = $oDOOcupacion;

        dd('TODO: cargar mrs_OcupacionCamas desde la vista');
        $mrs_OcupacionCamas = request()->ocupacionCamas;

        if( count($mrs_OcupacionCamas) > 0) {

            foreach($mrs_OcupacionCamas as $mrs_OcupacionCama){
                $iSecuencia = $iSecuencia + 1;
                
                $oDOOcupacionAnterior->FechaDesocupacion = 'mrs_OcupacionCama!FechaOcupacion';
                $oDOOcupacionAnterior->HoraDesocupacion = 'mrs_OcupacionCama!HoraOcupacion';
                $oDOOcupacionAnterior->DiasEstancia = 'Format(DateDiff("h", CDate(Format(oDOOcupacionAnterior.FechaOcupacion, sighEntidades.DevuelveFechaSoloFormato_DMY) + " " + Format(oDOOcupacionAnterior.HoraOcupacion, "hh:nn")), CDate(Format(oDOOcupacionAnterior.FechaDesocupacion, sighEntidades.DevuelveFechaSoloFormato_DMY) + " " + Format(oDOOcupacionAnterior.HoraDesocupacion, "hh:nn"))) / 24, "#0.000")';
            
                $oDOOcupacion = New DOEstanciaHospitalaria();
                $oDOOcupacion->IdEstanciaHospitalaria = 0;
                $oDOOcupacion->IdAtencion = 0; //'Me.IdAtencion
                $oDOOcupacion->IdServicio = 'mrs_OcupacionCama!IdServicio';
                $oDOOcupacion->IdMedicoOrdena = 'mrs_OcupacionCama!IdMedicoOrdena';
                $oDOOcupacion->idMedicoOrdenaOrigen = 'IIf(IsNull(mrs_OcupacionCama!idMedicoOrdenaOrigen), 0, mrs_OcupacionCama!idMedicoOrdenaOrigen)';
                // 'carlos ramirez 05092016
                $oDOOcupacion->IdDiagnosticoTrasferencia = 'IIf(IsNull(mrs_OcupacionCama!IdDiagnostico), 0, mrs_OcupacionCama!IdDiagnostico)';
                // 'fin carlos 05092016
                $oDOOcupacion->Secuencia = $iSecuencia;
                $oDOOcupacion->FechaOcupacion = 'mrs_OcupacionCama!FechaOcupacion';
                $oDOOcupacion->HoraOcupacion = 'mrs_OcupacionCama!HoraOcupacion';
                $oDOOcupacion->FechaDesocupacion = 0;
                $oDOOcupacion->HoraDesocupacion = "";
                $oDOOcupacion->idCama = 'IIf(IsNull(mrs_OcupacionCama!idCama), 0, mrs_OcupacionCama!idCama)';
                $oDOOcupacion->IdFacturacionServicio = 0;
                $oDOOcupacion->IdUsuarioAuditoria = 'Me.IdUsuario';
                $oDOOcupacion->DiasEstancia = 0;
                if( $lnSecuenciaTransferido == $iSecuencia) {
                    $oDOOcupacion->LlegoAlServicio = $lnLlegoAlServicioTransferido;
                    $oDOOcupacion->idCama = $lnCamaAlServicioTransferido;
                } else {
                    $oDOOcupacion->LlegoAlServicio = 'IIf(IsNull(mrs_OcupacionCama!LlegoAlServicio), 0, mrs_OcupacionCama!LlegoAlServicio)';
                }
                $oOcupacionCamas[] = $oDOOcupacion;
                
                $oDOOcupacionAnterior = $oDOOcupacion;
            }
        }

        if( $lnIdCamaEgreso > 0) {
            $oDOOcupacionAnterior->idCama = $lnIdCamaEgreso;
        }

        $oDOOcupacionAnterior->FechaDesocupacion = 'IIf(sFechaEgreso = sighEntidades.FECHA_VACIA_DMY, 0, Format(sFechaEgreso, sighEntidades.DevuelveFechaSoloFormato_DMY))';
        $oDOOcupacionAnterior->HoraDesocupacion = 'IIf(sHoraEgreso = sighEntidades.HORA_VACIA_HM, "", sHoraEgreso)';
        if($oDOOcupacionAnterior->FechaDesocupacion != 0) {
            $oDOOcupacionAnterior->DiasEstancia = 'Format(DateDiff("h", CDate(Format(oDOOcupacionAnterior.FechaOcupacion, sighEntidades.DevuelveFechaSoloFormato_DMY) + " " + Format(oDOOcupacionAnterior.HoraOcupacion, "hh:nn")), CDate(Format(oDOOcupacionAnterior.FechaDesocupacion, sighEntidades.DevuelveFechaSoloFormato_DMY) + " " + Format(oDOOcupacionAnterior.HoraDesocupacion, "hh:nn"))) / 24, "#0.000")';
        }

    }

    public array $mo_DiagnosticosIngreso;
    public array $mo_DiagnosticosNacimiento;
    public function cargarDatosDiagnosticos($ml_TipoDiagnostico, $rows)
    {
        $oDiagnosticos = [];
        if(isset($rows[0])) {
            foreach($rows as $key => $oRow)
            {
                if($key=0) {
                    // Para el primero
                    if ( count($this->oDiagnosticos) < 1 || (count($this->oDiagnosticos) > 0 && $ml_TipoDiagnostico == 3)){
                        $oDiagnostico = new DOAtencionDiagnostico();
                        $oDiagnostico->IdAtencionDiagnostico = 0;
                        $oDiagnostico->IdAtencion = 'ml_IdAtencion';
                        $oDiagnostico->IdDiagnostico = $oRow["IdDiagnostico"];
                        $oDiagnostico->IdClasificacionDx = $ml_TipoDiagnostico;
                        $oDiagnostico->IdSubclasificacionDx = $oRow['IdTipoDiagnostico']?? 0;
                        $oDiagnostico->labConfHIS = $oRow['labConfHIS']?? "";
                        $oDiagnostico->idOrdenDx = $oRow['idordenDx']?? 0;
                        $oDiagnosticos[] = $oDiagnostico;
                    }
                }else {
                    // Para los siguientes
                    $oDiagnostico = new DOAtencionDiagnostico();
                    $valido = 1;
    
                    foreach ($this->oDiagnosticos as $key => $diag) {
                        $nameList = $diag['IdDiagnostico'];
                        if( $oRow["IdDiagnostico"]== $nameList) {
                            $valido = 0;
                        }
                    }
                
                    if( $valido == 1){
                        $oDiagnostico->IdAtencionDiagnostico = 0;
                        $oDiagnostico->IdAtencion = 'ml_IdAtencion';
                        $oDiagnostico->IdDiagnostico = $oRow["IdDiagnostico"];
                        $oDiagnostico->IdClasificacionDx = $ml_TipoDiagnostico;
                        $oDiagnostico->IdSubclasificacionDx = $oRow['IdTipoDiagnostico']?? 0;
                        $oDiagnostico->labConfHIS = $oRow['labConfHIS']?? "";
                        $oDiagnostico->idOrdenDx = $oRow['idordenDx']?? "3";
                        $oDiagnosticos[] = $oDiagnostico;
                    }
                }
            }
        }

        return $oDiagnosticos;
    }

    //TODO: analizar (no se usa en el registro)
    public array $oNacimientos;
    public function cargarDatosNacimientos()
    {
        $mrs_Nacimientos = request()->nacimientos;

        if(isset($mrs_Nacimientos[0])) {
            foreach($mrs_Nacimientos as $mrs_Nacimiento){
                $oNacimiento = New DOAtencionNacimiento();
                $oNacimiento->idNacimiento = 0;
                $oNacimiento->EdadSemanas = $mrs_Nacimiento['EdadSemanas'];
                $oNacimiento->FechaNacimiento = $mrs_Nacimiento['FechaNacimiento'];
                $oNacimiento->idCondicionRN = $mrs_Nacimiento['idCondicionRN'];
                $oNacimiento->idTipoSexo = $mrs_Nacimiento['idTipoSexo'];
                $oNacimiento->Peso = $mrs_Nacimiento['Peso'];
                $oNacimiento->Talla = $mrs_Nacimiento['Talla'];
                $oNacimiento->apgar_1 = $mrs_Nacimiento['apgar_1'];
                $oNacimiento->apgar_5 = $mrs_Nacimiento['apgar_5'];
                $oNacimiento->clamplajeFecha = $mrs_Nacimiento['clamplajeFecha'];
                $oNacimiento->NroOrdenHijoEnParto = $mrs_Nacimiento['NroOrdenHijoEnParto'];
                $oNacimiento->NroOrdenHijo = $mrs_Nacimiento['NroOrdenHijo'];
                $oNacimiento->IdDocIdentidad = $mrs_Nacimiento['IdDocIdentidad'];
                $oNacimiento->DocIdentidad = $mrs_Nacimiento['DocIdentidad'];
                $this->oNacimientos[] = $oNacimiento;
            }
        }
    }

    public function cargarDatosAtencionAdicionales()
    {
        $request = request();

        $mo_DoAtencionDatosAdicionales = new DoAtencionDatosAdicionales();
        $mo_DoAtencionDatosAdicionales->IdMedicoRespNacimiento = 'Val(Me.txtIdMedicoNacimiento.Tag)';
        $mo_DoAtencionDatosAdicionales->IdTipoReferenciaOrigen = 'Val(mo_cmbIdTipoReferenciaOrigen.BoundText)';
        
        if($mo_DoAtencionDatosAdicionales->IdTipoReferenciaOrigen == 1) {
            $mo_DoAtencionDatosAdicionales->IdEstablecimientoOrigen = 'Val(Me.txtIdEstablecimientoOrigen.Tag)';
            $mo_DoAtencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = 0;
        } else {
            $mo_DoAtencionDatosAdicionales->IdEstablecimientoOrigen = 0;
            $mo_DoAtencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = 'Val(Me.txtIdEstablecimientoOrigen.Tag)';
        }

        // '.IdTipoReferenciaDestino = Val(mo_cmbIdTipoReferenciaDestino.BoundText)

        if ($mo_DoAtencionDatosAdicionales->IdTipoReferenciaDestino == 1){
            // '.IdEstablecimientoDestino = Val(Me.txtIdEstablecimientoDestino.Tag)
            // '.IdEstablecimientoNoMinsaDestino = 0
        } else {
            // '.IdEstablecimientoDestino = 0
            // '.IdEstablecimientoNoMinsaDestino = Val(Me.txtIdEstablecimientoDestino.Tag)
        }

        $mo_DoAtencionDatosAdicionales->RecienNacido = '(chkRecienNacido.Value = 1)';
        // '.TieneNecropsia = IIf(Me.chkSeRealizoNecropsia.Value, True, False)
        $mo_DoAtencionDatosAdicionales->HuboInfeccionIntraHospitalaria = false;
        $mo_DoAtencionDatosAdicionales->NroReferenciaOrigen = 'txtReferenciaO.Text';
        // '.NroReferenciaDestino = txtReferenciaD.Text

        
        $mo_DoAtencionDatosAdicionales->DireccionDomicilio = $this->oDOPaciente->DireccionDomicilio;

        // // NOTE: NombreAcompaniante columna no existe
        // $mo_DoAtencionDatosAdicionales->NombreAcompaniante = 'Me.txtNombreAcompanante.Text';

        if ($this->miOpcion == sghOpciones::sghAgregar || $this->miOpcion == sghOpciones::sghModificar){

            // TODO: analizar
            if( $request->financiamiento['IdFuenteFinanciamiento'] == sghFuenteFinanciamiento::sghFFSIS ){

                // dd('TODO: analiza cuando es financiamiento sis');
                // if ($lnAfiliacionSIS4 == 0 || $lcCodigoEstablecimientoAdscripcionSIS = "") {
                //     // mo_ReglasSISgalenhos.SisFiliacionesDevuelveKEY lnAfiliacionSIS4, lcSIScodigo, _
                //     //                         mo_Pacientes.ApellidoPaterno, mo_Pacientes.ApellidoMaterno, _
                //     //                         mo_Pacientes.PrimerNombre, mo_Pacientes.FechaNacimiento, _
                //     //                         lcCodigoEstablecimientoAdscripcionSIS
                // }
                // $mo_DoAtencionDatosAdicionales->IdSiasis = $lnAfiliacionSIS4;
                // // 'If wxParametro302 = "S" Then
                //     $oRscodPrestacion = ['mo_AdminAdmision.ObtenerCodPrestacion(mo_Atenciones.IdServicioIngreso, mo_Atenciones.IdAtencion)'];
                //     if (count($oRscodPrestacion) > 0){
                //         // '.FuaCodigoPrestacion = Me.ucSISfuaCodPrestacion1.CodigoPrestacion
                //         $mo_DoAtencionDatosAdicionales->FuaCodigoPrestacion = 'IIf(IsNull(oRscodPrestacion.Fields!FuaCodigoPrestacion), " ", oRscodPrestacion.Fields!FuaCodigoPrestacion)';
                //     }else {
                //         $mo_DoAtencionDatosAdicionales->FuaCodigoPrestacion = "";
                //     }
                // // 'End If
                // $mo_DoAtencionDatosAdicionales->SisCodigo = $lcSIScodigo;
                
            }else {
                $mo_DoAtencionDatosAdicionales->IdSiasis = 0;
                $mo_DoAtencionDatosAdicionales->FuaCodigoPrestacion = "";
                $mo_DoAtencionDatosAdicionales->SisCodigo = "";
            }
        }    
    }

    public function cargarDatosPaciente()
    {
        $request = request();
        $this->oDOPaciente = new DOPaciente();
        $this->mo_DoPacientesDatosAdd = new DoPacienteDatosAdd();
        $this->oDOHistoria = new DOHistoriaClinica();

        $pDatos = $request->paciente['datos']?? [];
        $pHistoria = $request->paciente['historia']?? [];
        $pUbigeo = $request->paciente['ubigeo']?? [];
        $pTutor = $request->paciente['tutor']?? [];

        $this->mo_DoPacientesDatosAdd->idPaciente = 'Me.IdPaciente';
        $this->mo_DoPacientesDatosAdd->idPaciente = 'IIf(chkSinFechaNacimiento.Value = 1, True, False)';
  
        //  CARGA DATOS DEL PACIENTE
        $this->oDOPaciente->IdPaciente = 'Me.IdPaciente';
        $this->oDOPaciente->ApellidoPaterno = $pDatos['ApellidoPaterno'];
        $this->oDOPaciente->ApellidoMaterno = $pDatos['ApellidoMaterno'];
        $this->oDOPaciente->PrimerNombre = $pDatos['PrimerNombre'];
        $this->oDOPaciente->SegundoNombre = $pDatos['SegundoNombre'];
        $this->oDOPaciente->TercerNombre = $pDatos['TercerNombre'];

        $fechaNacimiento = $pDatos['FechaNacimiento']?? null;
        if (!$fechaNacimiento) {
            $this->oDOPaciente->FechaNacimiento = 0;
        } else {
            $horaNacimiento = $pDatos['HoraNacimiento']?? "00:00";
            $this->oDOPaciente->FechaNacimiento = $fechaNacimiento.' '.$horaNacimiento;
        }


        // dd($pHistoria);

        $this->oDOPaciente->NroDocumento = $pHistoria['NroDocumento'];
        $this->oDOPaciente->Telefono = $pDatos['Telefono'];
        $this->oDOPaciente->NroHistoriaClinica = $pHistoria['NroHistoriaClinica'];
        $this->oDOPaciente->DireccionDomicilio = $pUbigeo['DireccionDomicilio'];
        $this->oDOPaciente->IdTipoSexo = $pDatos['IdTipoSexo'];

        $this->oDOPaciente->IdProcedencia = $pDatos['IdProcedencia']?? 0;
        $this->oDOPaciente->IdGradoInstruccion = $pDatos['IdGradoInstruccion']?? 0;
        $this->oDOPaciente->IdEstadoCivil = $pDatos['IdEstadoCivil']?? 0;
        $this->oDOPaciente->IdDocIdentidad = $pHistoria['IdDocIdentidad'];
        $this->oDOPaciente->IdTipoOcupacion = $pDatos['IdTipoOcupacion']?? 0;

        $this->oDOPaciente->IdPaisNacimiento = $pUbigeo['IdPaisNacimiento']?? null;
        $this->oDOPaciente->IdDistritoNacimiento = $pUbigeo['IdDistritoNacimiento']?? null;
        $this->oDOPaciente->IdCentroPobladoNacimiento = $pUbigeo['IdCentroPobladoNacimiento']?? null;
        
        $this->oDOPaciente->IdPaisDomicilio = $pUbigeo['IdPaisDomicilio']?? null;
        $this->oDOPaciente->IdDistritoDomicilio = $pUbigeo['IdDistritoDomicilio']?? null;
        $this->oDOPaciente->IdCentroPobladoDomicilio = $pUbigeo['IdCentroPobladoDomicilio']?? null;
        
        $this->oDOPaciente->IdPaisProcedencia = $pUbigeo['IdPaisProcedencia']?? null;
        $this->oDOPaciente->IdDistritoProcedencia = $pUbigeo['IdDistritoProcedencia']?? null;
        $this->oDOPaciente->IdCentroPobladoProcedencia = $pUbigeo['IdCentroPobladoProcedencia']?? null;

        $this->oDOPaciente->NombrePadre = $pDatos['NombrePadre'];
        $this->oDOPaciente->NombreMadre = $pDatos['NombreMadre']?? null;
        $this->oDOPaciente->IdTipoNumeracion = $pHistoria['IdTipoNumeracion'];

        //TODO: aki se crea el autogenerado
        // $this->oDOPaciente->Autogenerado = 'mo_AdminAdmision.PacienteCrearNroAutogenerado(oDOPaciente)';
        $this->oDOPaciente->Autogenerado = ReglasAdmision::PacienteCrearNroAutogenerado($this->oDOPaciente);
        // Observacion = txtObservacion

        if( $request->FichaFamiliar1 && $request->FichaFamiliar2 && $request->FichaFamiliar3) {
            $this->oDOPaciente->FichaFamiliar = $request->FichaFamiliar1.'-'.$request->FichaFamiliar2.'-'.$request->FichaFamiliar3;
        } else {
            $this->oDOPaciente->FichaFamiliar = "";
        }

        $this->oDOPaciente->IdEtnia = $pDatos['IdEtnia']?? "";
        $this->oDOPaciente->IdIdioma = $pDatos['IdIdioma'];

        $this->oDOPaciente->UsoWebReniec = 'mb_UsoWebReniec';
        $this->oDOPaciente->Email = $pDatos['Email'];
        $this->oDOPaciente->NroOrdenHijo = $pDatos['NroOrdenHijo'];

        $this->oDOPaciente->madreTipoDocumento = $pTutor['TutorTipoDocumento'];
        $this->oDOPaciente->madreDocumento = $pTutor['TutorTipoDocumento'];
        $this->oDOPaciente->madreApellidoPaterno = $pTutor['TutorDocumento'];
        $this->oDOPaciente->madreApellidoMaterno = $pTutor['TutorApellidoPaterno'];
        $this->oDOPaciente->madrePrimerNombre = $pTutor['TutorPrimerNombre'];
        $this->oDOPaciente->madreSegundoNombre = $pTutor['TutorSegundoNombre'];

        
        if( $this->miOpcion != sghOpciones::sghAgregar) {
            $this->oDOPaciente->UsoWebReniec = 'lbUsoWebReniec_SinMostrar';
            $this->oDOPaciente->FactorRh = 'lcFactorRh_SinMostrar';
            $this->oDOPaciente->GrupoSanguineo = 'lcGrupoSanguineo_SinMostrar';
        }

        //TODO: analizar
        if ('fraSector.Enabled' == true) {
            $this->oDOPaciente->sector = 'txtSector.Text';
            $this->oDOPaciente->sectorista = 'Val(txtSectorista.Text)';
        }

        // CARGA DATOS DE LA HISTORIA CLINICA
        $this->oDOHistoria->NroHistoriaClinica = $pHistoria['NroHistoriaClinica'];
        $this->oDOHistoria->FechaCreacion = $pHistoria['FechaCreacion']?? 0;
        $this->oDOHistoria->IdTipoNumeracion = $pHistoria['IdTipoNumeracion'];
        $this->oDOHistoria->FechaPasoAPasivo = 0;
        $this->oDOHistoria->IdEstadoHistoria = 1;
        $this->oDOHistoria->IdPaciente = 'Me.IdPaciente';
        $this->oDOHistoria->idTipoHistoria = 1;
    }

    public function cargarDatosAtencion()
    {
        $request = request();
        $this->mo_Atenciones = new DOAtencion();
        $this->mo_Atenciones->IdAtencion = 'Me.IdAtencion';
        $this->mo_Atenciones->IdEspecialidadMedico = 'ml_IdEspecialidad';
        $this->mo_Atenciones->IdMedicoIngreso = $request->registro['IdMedicoIngreso'];
        $this->mo_Atenciones->IdMedicoEgreso = '0';
        $this->mo_Atenciones->IdServicioIngreso = $request->registro['IdServicioIngreso'];
        $this->mo_Atenciones->IdOrigenAtencion = $request->registro['IdOrigenAtencion'];
        $this->mo_Atenciones->IdPaciente = 'ln_IdPac';
        $this->mo_Atenciones->IdDestinoAtencion = 0;
        $this->mo_Atenciones->HoraIngreso = $request->registro['HoraIngreso'];
        $this->mo_Atenciones->FechaIngreso = $request->registro['FechaIngreso'];
        $this->mo_Atenciones->FechaEgreso = 0;
        $this->mo_Atenciones->HoraEgreso = "";
        $this->mo_Atenciones->IdTipoServicio = $request->registro['IdTipoServicio'];
        $this->mo_Atenciones->Edad = $request->registro['Edad'];
        $this->mo_Atenciones->IdTipoEdad = $request->registro['IdTipoEdad'];
        $this->mo_Atenciones->IdPaciente = "Me.IdPaciente";

        // Estos datos llenaran  en el modulo de registro de atenciones
        if($request->PacienteNuevo){
            $this->mo_Atenciones->IdTipoCondicionALEstab = 1;
            $this->mo_Atenciones->IdTipoCondicionAlServicio = 1;
        }else {
            dd('Implementar cuando paciente no es nuevo');
            // mo_AdminServiciosComunes.TiposCondicionPacienteCondicionAlEstablecimientoYservicio .IdTipoCondicionALEstab, .IdTipoCondicionAlServicio, Me.IdPaciente, Format(Me.txtFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY), Me.IdAtencion, Me.txtIdServicioIngreso.Tag
        }

        
        //TODO no existe columna: $this->mo_Atenciones['idcondicionMAterna'] = 'CargaCondicionMaterna(chkGestante.Value, chkPuerpera.Value, chkNinguna.Value)';
        $this->mo_Atenciones->FechaEgresoAdministrativo = 0;
        $this->mo_Atenciones->HoraEgresoAdministrativo = "";
        $this->mo_Atenciones->IdCamaIngreso = $request->registro['IdCamaIngreso'];

        //TODO: analizar este condicional
        if($request->txtCamaTransfVisible){
            $this->mo_Atenciones->IdCamaEgreso = 'Val(Me.txtNroCamaIngreso.Tag)';
        }else {
            $this->mo_Atenciones->IdCamaEgreso = 'Val(Me.txtCamaTransf.Tag)';
        }

        $this->mo_Atenciones->IdCondicionAlta = 0;
        
        if($this->miOpcion == sghOpciones::sghModificar){
            dd('TODO: sghModificar cargarDatosAtencion()');

            // if($lcUltimoCodigoDeServicioTransferido != "") {
                // Dim oDOServicioH As New doServicio
                //     Set oDOServicioH = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
                //     .IdServicioEgreso = oDOServicioH.IdServicio
                //     .IdCamaEgreso = 0
                //     Set oDOServicioH = Nothing
            // }else {
                // '$this->mo_Atenciones['IdServicioEgreso'] = 'Val(Me.txtIdServicioIngreso.Tag)';
            // }
        } else if($this->miOpcion == sghOpciones::sghAgregar){
            $this->mo_Atenciones->IdServicioEgreso = $request->registro['IdServicioIngreso'];
        }

        $this->mo_Atenciones->IdTipoAlta = 0;

        // TODO: analizar        
        $validaPrioridad = true;
        if( 'Val(mo_cmbIdTipoGravedad.BoundText)' == $this->mo_Atenciones->IdTipoGravedad){
            $validaPrioridad = false;
        }
        
        $this->mo_Atenciones->IdTipoGravedad = $request->registro['IdTipoGravedad'];
        $this->mo_Atenciones->IdFormaPago = $request->financiamiento['IdFormaPago'];;           //Tiposfinanciamiento-->Credito Hospitalario
        $this->mo_Atenciones->IdFuenteFinanciamiento = $request->financiamiento['IdFuenteFinanciamiento'];     //Fuentefinanciamiento-->Credito hospitalario
        $this->mo_Atenciones->IdEstadoAtencion = 1;

        // TODO: analizar
        if ($this->miOpcion == sghOpciones::sghModificar) {
        // if ($this->miOpcion == 'sghModificar' && 'Me.ucTransferenciasDetalleDiag1.getIdServicioUltimaTransferencia()' == 0) {
            $this->mo_Atenciones->IdServicioEgreso = $this->mo_Atenciones->IdServicioIngreso;
        }
    }

    // FALTA VARIABLES
    public function cargarDatosCuentaAtencion()
    {
        $request = request();

        $this->mo_CuentasAtencion = new DOCuentaAtencion();

        if($this->ml_TipoAccionAdmision==sghTipoAccionEmergenciaYHospitalizacion::sghAdmisionNormal){
            if($this->miOpcion == sghOpciones::sghAgregar) {
                $this->mo_CuentasAtencion->IdCuentaAtencion = 'Me.idCuentaAtencion';
                $this->mo_CuentasAtencion->IdPaciente = 'Me.IdPaciente';
                $this->mo_CuentasAtencion->TotalAsegurado = 0;
                $this->mo_CuentasAtencion->TotalExonerado = 0;
                $this->mo_CuentasAtencion->TotalPagado = 0;
                $this->mo_CuentasAtencion->TotalPorPagar = 0;

                $wxParametro232 = Parametros::SeleccionaFilaParametro(232);

                if( $this->ml_TipoServicio == sghTipoServicio::sghHospitalizacion) {
                    $wxParametro232 = Parametros::SeleccionaFilaParametro(232);
                    if($wxParametro232=='S'){
                        $this->mo_CuentasAtencion->IdEstado = sghEstadoCuenta::sghNoLlegaAlServicioHospitalizado;
                    }else {
                        $this->mo_CuentasAtencion->IdEstado = sghEstadoCuenta::sghAbierto;
                    }
                }else {
                    $this->mo_CuentasAtencion->IdEstado = sghEstadoCuenta::sghAbierto;   //Estado de la cuenta = ABIERTO
                }
                
                $this->mo_CuentasAtencion->FechaApertura = $request['registro']['fecha']?? "";
                $this->mo_CuentasAtencion->HoraApertura = $request['registro']['hora']?? "";
                $this->mo_CuentasAtencion->fechaCierre = 0;
                $this->mo_CuentasAtencion->HoraCierre = "";
            }else {
                dd('TODO: no_sghAgregar - cargasDatosCuentaAtencion()');
                // confirmaron que llego al Servicio (desde Adm.Emerg)
                if( $request->chkLlegoSIVisible && $request->chkLlegoSI){
                    $this->mo_CuentasAtencion->IdEstado = sghEstadoCuenta::sghAbierto;
                }
    
                if( $request->chkLlegoSIVisible && $request->chkLlegoSI){
                    $this->mo_CuentasAtencion->IdEstado = sghEstadoCuenta::sghAbierto;
                }
    
                // Transferencias
                // TODO
                $lcUltimoCodigoDeServicioTransferido="";

                if( $lcUltimoCodigoDeServicioTransferido != ""){
                    // If ml_TipoServicio = sghEmergenciaConsultorios Then
                    // Dim oDOServicioH1 As New doServicio
                    // Set oDOServicioH1 = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
                    // If oDOServicioH1.esObservacionEmergencia = True Then
                    //     mo_CuentasAtencion.IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
                    // Else
                    //     mo_CuentasAtencion.IdEstado = 1
                    // End If
                    // Set oDOServicioH1 = Nothing
                    // Else
                    // mo_CuentasAtencion.IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
                    // End If
                 } else if( $request->chkLlegoSSVisible == true) {
                    // If chkLlegoSS.Value = 1 And txtCamaTransf.Text <> "" Then
                    // mo_CuentasAtencion.IdEstado = sghEstadoCuenta.sghAbierto
                    // End If
                }
            }
        }
    }
}