<?php

namespace App\SIGH\SIGHGalen;

use App\Services\Parametros;
use App\SIGH\SIGHCommon\DOAtencion;
use App\SIGH\SIGHCommon\DoAtencionDatosAdicionales;
use App\SIGH\SIGHCommon\DOCuentaAtencion;
use App\SIGH\SIGHCommon\DOHistoriaClinica;
use App\SIGH\SIGHCommon\DOPaciente;
use App\SIGH\SIGHCommon\DoPacienteDatosAdd;
use App\SIGH\SIGHNegocios\ReglasAdmision;
use sghEstadoCuenta;
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoServicio;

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

    // OK
    public function validarDatosObligatorios($request)
    {
        $rules = [];
        
        //  VALIDA DATOS DE LA CUENTA DE ATENCION
        $rules['registro.medico_id'] = ['required'];
        $rules['financiamiento.fuente_id'] = ['required'];

        // VALIDA DATOS DE LA ATENCION
        $rules['registro.tipo_servicio_id'] = ['required'];
        $rules['registro.servicio_id'] = ['required']; //txtIdServicioIngreso
        $rules['registro.fecha'] = ['required', 'date'];
        $rules['registro.hora'] = ['required'];

        // propios
        $rules['registro.como_llego'] = ['required'];
        $rules['registro.estado_llego'] = ['required'];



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
       
        $rules['financiamiento.forma_pago_id'] = ['required'];
        
        $dxMorbilidadExterna342 = Parametros::SeleccionaFilaParametro('342');
        if( $dxMorbilidadExterna342 == "N") {
            $rules['causas.causa_externa_morbilidad'] = ['required'];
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

        $tipoGenHistoria = $request['paciente']['historia']['tipo']?? null;

        if(!$tipoGenHistoria){
            $rules['paciente.historia.tipo'] = ['required'];
        }else {
            if($tipoGenHistoria=='2') { // si es manual
                $rules['paciente.historia.numero'] = ['required'];
            }
        }

        $isNN = $tipoGenHistoria = $request['paciente']['historia']['nn']?? false;
        if(!$isNN){
            $rules['paciente.datos.apellido_paterno'] = ['required', 'alpha'];
            $rules['paciente.datos.apellido_materno'] = ['required', 'alpha'];
            $rules['paciente.datos.primer_nombre'] = ['required', 'alpha'];

            $rules['paciente.ubigeo.domicilio.direccion'] = ['required'];

            $fechaNacimiento = $request['paciente']['datos']['fecha_nacimiento']?? null;
            if($fechaNacimiento) {
                $rules['paciente.datos.fecha_nacimiento'] = ['date'];
            }else {
                //TODO si no tiene fecha de nacimiento validar que tenga edad y medida
            }

            $rules['paciente.datos.sexo'] = ['required'];
            $rules['paciente.datos.etnia'] = ['required'];
            $rules['paciente.datos.idioma_materno'] = ['required'];

            $email = $request['paciente']['datos']['email']?? null;
            $telefono = $request['paciente']['datos']['telefono']?? null;
            if($email) $rules['paciente.datos.email'] = ['required', 'email'];
            if($telefono) $rules['paciente.datos.telefono'] = ['required', 'digits_between:6,15'];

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
            $rules['paciente.datos.sexo'] = ['required'];
            $rules['paciente.datos.edad'] = ['required', 'integer', 'gte:0'];
            $rules['paciente.datos.edad_unidad'] = ['required', 'integer', 'gte:0'];
        }
        // '   If ml_TipoServicio = 1 Then
        // '     If cmbIdDistritoProcedencia.Text = "" And chkIgualQueDomicilio.Value = 0 Then
        // '        sMensajeLocal = sMensajeLocal + vbCrLf + "Debe ingresar la procedencia. Si es igual al domicilio seleccionar igual que el domicilio" '+ Chr(13)
        // '        UserControl.cmbIdDistritoProcedencia.SetFocus
        // '     End If
        // '   End If
        $rules['paciente.historia.fecha_creacion'] = ['required', 'date'];
        $rules['paciente.ubigeo.domicilio.distrito_id'] = ['required'];
        return $rules;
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



    }


    public function cargarDatosAtencionAdicionales()
    {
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
        
        $mo_DoAtencionDatosAdicionales->DireccionDomicilio = 'mo_Pacientes.DireccionDomicilio';

        $mo_DoAtencionDatosAdicionales->NombreAcompaniante = 'Me.txtNombreAcompanante.Text';

        if ($this->miOpcion == sghOpciones::sghAgregar || $this->miOpcion == sghOpciones::sghModificar){

            if( 'Val(cmbFuenteFinanciamiento.BoundText)' == 'sghFuenteFinanciamiento.sghFFSIS' ){
                if ($lnAfiliacionSIS4 == 0 || $lcCodigoEstablecimientoAdscripcionSIS = "") {
                    // mo_ReglasSISgalenhos.SisFiliacionesDevuelveKEY lnAfiliacionSIS4, lcSIScodigo, _
                    //                         mo_Pacientes.ApellidoPaterno, mo_Pacientes.ApellidoMaterno, _
                    //                         mo_Pacientes.PrimerNombre, mo_Pacientes.FechaNacimiento, _
                    //                         lcCodigoEstablecimientoAdscripcionSIS
                }
                $mo_DoAtencionDatosAdicionales->IdSiasis = $lnAfiliacionSIS4;
                // 'If wxParametro302 = "S" Then
                    $oRscodPrestacion = ['mo_AdminAdmision.ObtenerCodPrestacion(mo_Atenciones.IdServicioIngreso, mo_Atenciones.IdAtencion)'];
                    
                    if (count($oRscodPrestacion) > 0){
                        // '.FuaCodigoPrestacion = Me.ucSISfuaCodPrestacion1.CodigoPrestacion
                        $mo_DoAtencionDatosAdicionales->FuaCodigoPrestacion = 'IIf(IsNull(oRscodPrestacion.Fields!FuaCodigoPrestacion), " ", oRscodPrestacion.Fields!FuaCodigoPrestacion)';
                    }else {
                        $mo_DoAtencionDatosAdicionales->FuaCodigoPrestacion = "";
                    }
                // 'End If
                $mo_DoAtencionDatosAdicionales->SisCodigo = $lcSIScodigo;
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
        $this->oDOPaciente->ApellidoPaterno = $pDatos['apellido_paterno'];
        $this->oDOPaciente->ApellidoMaterno = $pDatos['apellido_materno'];
        $this->oDOPaciente->PrimerNombre = $pDatos['primer_nombre'];
        $this->oDOPaciente->SegundoNombre = $pDatos['segundo_nombre'];
        $this->oDOPaciente->TercerNombre = $pDatos['tercer_nombre'];

        $fechaNacimiento = $pDatos['fecha_nacimiento']?? null;
        if (!$fechaNacimiento) {
            $this->oDOPaciente->FechaNacimiento = 0;
        } else {
            $horaNacimiento = $pDatos['hora_nacimiento']?? "00:00";
            $this->oDOPaciente->FechaNacimiento = $fechaNacimiento.' '.$horaNacimiento;
        }


        // dd($pHistoria);

        $this->oDOPaciente->NroDocumento = $pHistoria['doc_numero'];
        $this->oDOPaciente->Telefono = $pDatos['telefono'];
        $this->oDOPaciente->NroHistoriaClinica = $pHistoria['numero'];
        $this->oDOPaciente->DireccionDomicilio = $pUbigeo['domicilio']['direccion'];
        $this->oDOPaciente->IdTipoSexo = $pDatos['sexo'];

        $this->oDOPaciente->IdProcedencia = $pDatos['procedencia']?? 0;
        $this->oDOPaciente->IdGradoInstruccion = $pDatos['grado_instruccion']?? 0;
        $this->oDOPaciente->IdEstadoCivil = $pDatos['estado_civil']?? 0;
        $this->oDOPaciente->IdDocIdentidad = $pHistoria['doc_tipo'];
        $this->oDOPaciente->IdTipoOcupacion = $pDatos['ocupacion']?? 0;

        $this->oDOPaciente->IdPaisNacimiento = $pUbigeo['nacimiento']['pais_id']?? null;
        $this->oDOPaciente->IdDistritoNacimiento = $pUbigeo['nacimiento']['distrito_id']?? null;
        $this->oDOPaciente->IdCentroPobladoNacimiento = $pUbigeo['nacimiento']['centro_poblado_id']?? null;
        
        $this->oDOPaciente->IdPaisDomicilio = $pUbigeo['domicilio']['pais_id']?? null;
        $this->oDOPaciente->IdDistritoDomicilio = $pUbigeo['domicilio']['distrito_id']?? null;
        $this->oDOPaciente->IdCentroPobladoDomicilio = $pUbigeo['domicilio']['centro_poblado_id']?? null;
        
        $this->oDOPaciente->IdPaisProcedencia = $pUbigeo['procedencia']['pais_id']?? null;
        $this->oDOPaciente->IdDistritoProcedencia = $pUbigeo['procedencia']['distrito_id']?? null;
        $this->oDOPaciente->IdCentroPobladoProcedencia = $pUbigeo['procedencia']['centro_poblado_id']?? null;

        $this->oDOPaciente->NombrePadre = $pDatos['nombre_padre'];
        $this->oDOPaciente->Nombremadre = $pDatos['nombre_madre']?? null;
        $this->oDOPaciente->IdTipoNumeracion = $pHistoria['tipo'];

        //TODO: aki se crea el autogenerado
        // $this->oDOPaciente->Autogenerado = 'mo_AdminAdmision.PacienteCrearNroAutogenerado(oDOPaciente)';
        $this->oDOPaciente->Autogenerado = ReglasAdmision::PacienteCrearNroAutogenerado($this->oDOPaciente);
        // Observacion = txtObservacion

        if( $request->FichaFamiliar1 && $request->FichaFamiliar2 && $request->FichaFamiliar3) {
            $this->oDOPaciente->FichaFamiliar = $request->FichaFamiliar1.'-'.$request->FichaFamiliar2.'-'.$request->FichaFamiliar3;
        } else {
            $this->oDOPaciente->FichaFamiliar = "";
        }

        $this->oDOPaciente->IdEtnia = $pDatos['etnia']?? "";
        $this->oDOPaciente->IdIdioma = $pDatos['idioma_materno'];

        $this->oDOPaciente->UsoWebReniec = 'mb_UsoWebReniec';
        $this->oDOPaciente->Email = $pDatos['email'];
        $this->oDOPaciente->NroOrdenHijo = $pDatos['numero_hijo'];
        $this->oDOPaciente->madreTipoDocumento = $pTutor['doc_tipo'];
        $this->oDOPaciente->madreDocumento = $pTutor['doc_numero'];
        $this->oDOPaciente->madreApellidoPaterno = $pTutor['apellido_paterno'];
        $this->oDOPaciente->madreApellidoMaterno = $pTutor['apellido_materno'];
        $this->oDOPaciente->madrePrimerNombre = $pTutor['primer_nombre'];
        $this->oDOPaciente->madreSegundoNombre = $pTutor['segundo_nombre'];

        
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
        $this->oDOHistoria->NroHistoriaClinica = $pHistoria['numero'];
        $this->oDOHistoria->FechaCreacion = $pHistoria['fecha_creacion']?? 0;
        $this->oDOHistoria->IdTipoNumeracion = $pHistoria['tipo'];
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
        $this->mo_Atenciones->IdMedicoIngreso = $request->registro['medico_id'];
        $this->mo_Atenciones->IdMedicoEgreso = '0';
        $this->mo_Atenciones->IdServicioIngreso = $request->registro['servicio_id'];
        $this->mo_Atenciones->IdOrigenAtencion = $request->registro['vias_adminsion_id'];
        $this->mo_Atenciones->IdPaciente = 'ln_IdPac';
        $this->mo_Atenciones->IdDestinoAtencion = 0;
        $this->mo_Atenciones->HoraIngreso = $request->registro['hora'];
        $this->mo_Atenciones->FechaIngreso = $request->registro['fecha'];
        $this->mo_Atenciones->FechaEgreso = 0;
        $this->mo_Atenciones->HoraEgreso = "";
        $this->mo_Atenciones->IdTipoServicio = $request->registro['tipo_servicio_id'];
        $this->mo_Atenciones->Edad = $request->registro['edad'];
        $this->mo_Atenciones->IdTipoEdad = $request->registro['edad_tipo_id'];
        $this->mo_Atenciones->IdPaciente = "Me.IdPaciente";

        // Estos datos llenaran  en el modulo de registro de atenciones
        if($request->paciente_nuevo){
            $this->mo_Atenciones->IdTipoCondicionALEstab = 1;
            $this->mo_Atenciones->IdTipoCondicionAlServicio = 1;
        }else {
            dd('Implementar cuando paciente no es nuevo');
            // mo_AdminServiciosComunes.TiposCondicionPacienteCondicionAlEstablecimientoYservicio .IdTipoCondicionALEstab, .IdTipoCondicionAlServicio, Me.IdPaciente, Format(Me.txtFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY), Me.IdAtencion, Me.txtIdServicioIngreso.Tag
        }

        
        //TODO no existe columna: $this->mo_Atenciones['idcondicionMAterna'] = 'CargaCondicionMaterna(chkGestante.Value, chkPuerpera.Value, chkNinguna.Value)';
        $this->mo_Atenciones->FechaEgresoAdministrativo = 0;
        $this->mo_Atenciones->HoraEgresoAdministrativo = "";
        $this->mo_Atenciones->IdCamaIngreso = $request->registro['ingreso_cama_id'];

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
            $this->mo_Atenciones->IdServicioEgreso = $request->registro['servicio_id'];
        }

        $this->mo_Atenciones->IdTipoAlta = 0;

        // TODO: analizar        
        $validaPrioridad = true;
        if( 'Val(mo_cmbIdTipoGravedad.BoundText)' == $this->mo_Atenciones->IdTipoGravedad){
            $validaPrioridad = false;
        }
        
        $this->mo_Atenciones->IdTipoGravedad = $request->registro['tipo_gravedad_id'];
        $this->mo_Atenciones->IdFormaPago = $request->financiamiento['forma_pago_id'];;           //Tiposfinanciamiento-->Credito Hospitalario
        $this->mo_Atenciones->IdFuenteFinanciamiento = $request->financiamiento['fuente_id'];     //Fuentefinanciamiento-->Credito hospitalario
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