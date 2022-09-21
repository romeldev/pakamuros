<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Parametros;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\DOAtencion;
use App\SIGH\SIGHCommon\DoAtencionDatosAdicionales;
use App\SIGH\SIGHCommon\DOAtencionDiagnostico;
use App\SIGH\SIGHCommon\DOAtencionEmergencia;
use App\SIGH\SIGHCommon\DOCuentaAtencion;
use App\SIGH\SIGHCommon\DOHistoriaClinica;
use App\SIGH\SIGHCommon\DOPaciente;
use App\SIGH\SIGHCommon\DoPacienteDatosAdd;
use App\SIGH\SIGHGalen\AdmisionHospDetalle;
use App\SIGH\SIGHNegocios\ReglasAdmision;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoServicio;

class AdmisionController extends Controller
{
    public function metaData() {
        $data = [];
        return response()->json($data);
    }

    public function buscarPaciente(Request $request)
    {
        $request->validate([
            'tipo_busqueda' => 'required',
            'numero_dni' => 'required_if:tipo_busqueda,dni',
            'numero_historia' => 'required_if:tipo_busqueda,historia',

            'apellido_paterno' => 'required_if:tipo_busqueda,nombres_apellidos',

            'afiliacion_tipo' => 'required_if:tipo_busqueda,sis',
            'afiliacion_codigo' => 'required_if:tipo_busqueda,sis',
            'afiliacion_formato' => 'required_if:tipo_busqueda,sis',
            'afiliacion_contrato' => 'required_if:tipo_busqueda,sis',
        ]);

        $result = [];

        if($request->tipo_busqueda=='dni'){
            $result = Procedure::PacientesFiltraPorNroDocumentoYtipo($request->numero_dni, 1);
        }

        if($request->tipo_busqueda=='historia'){
            $result = Procedure::PacientesSeleccionarPorHistoriaClinicaDefinitiva($request->numero_historia);
        }

        if($request->tipo_busqueda=='nombres_apellidos'){

            $params = [
                0,
                $request->apellido_paterno?? '',
                $request->apellido_materno?? '',
                $request->primer_nombre?? '',
                $request->segundo_nombre?? '',
                '1',
                ''
            ];

            $result = Procedure::PacientesFiltrarTodosSoloHistoriasDefinit_rap(...$params);
        }

        if($request->tipo_busqueda=='sis'){
            // buscar api sis
        }

        return response()->json(['data' => $result]);
    }

    public function registrar(Request $request)
    {
        $mi_Opcion = sghOpciones::sghAgregar;
        $ml_TipoServicio = sghTipoServicio::sghEmergenciaConsultorios;

        $admisionHospDetalle = new AdmisionHospDetalle(
            $mi_Opcion,
            $ml_TipoServicio
        );

        $admisionHospDetalle->validarDatosObligatorios($request);
        // dd('validation ok!');
        $admisionHospDetalle->cargarDatosAlObjetosDeDatos($request);

        $data = $request->all();
        return response()->json($data);
    }

    

    public function CargaDatosAlObjetosDeDatos($new=true, $request)
    {
        // Limpia Dx
        $mo_Diagnosticos = [];
        // Limpia Nacimientos
        $mo_Nacimientos = [];
        // Limpia Transferencias
        $mo_OcupacionCamas = [];

        $ml_TipoAccionAdmision = null;

        $ml_TipoServicio = null;

        $wxParametro232 = null;

        $lcUltimoCodigoDeServicioTransferido = null;

        $mi_Opcion = '';

        $lnAfiliacionSIS4 = null;

        $lcSIScodigo = "";

        
        // CARGA DATOS DE LA CUENTA ATENCION (MIGRATED)
        $this->cargarDatosCuentaAtencion();

        // CARGA DATOS DE LA ATENCION (MIGRATED)
        $mo_Atenciones = new DOAtencion();
        $mo_Atenciones->IdAtencion = 'Me.IdAtencion';
        $mo_Atenciones->IdEspecialidadMedico = 'ml_IdEspecialidad';
        $mo_Atenciones->IdMedicoIngreso = 'Val(Me.txtIdMedicoIngreso.Tag)';
        $mo_Atenciones->IdMedicoEgreso = '0';
        $mo_Atenciones->IdServicioIngreso = 'Val(Me.txtIdServicioIngreso.Tag)';
        $mo_Atenciones->IdOrigenAtencion = 'Val(mo_cmbIdViasAdmision.BoundText)';
        $mo_Atenciones->IdPaciente = 'ln_IdPac';
        $mo_Atenciones->IdDestinoAtencion = 0;
        $mo_Atenciones->HoraIngreso = 'IIf(Me.txtHoraIngreso.Text = sighEntidades.HORA_VACIA_HM, "", Me.txtHoraIngreso.Text)';
        $mo_Atenciones->FechaIngreso = 'IIf(Me.txtHoraIngreso.Text = sighEntidades.HORA_VACIA_HM, "", Me.txtHoraIngreso.Text)';
        $mo_Atenciones->FechaEgreso = 0;
        $mo_Atenciones->HoraEgreso = "";
        $mo_Atenciones->IdTipoServicio = "mo_cmbIdTipoServicio.BoundText";
        $mo_Atenciones->Edad = "Me.txtEdadEnDias.Text";
        $mo_Atenciones->IdTipoEdad = "Val(mo_cmbIdTipoEdad.BoundText)";
        $mo_Atenciones->IdPaciente = "Me.IdPaciente";
        $mo_Atenciones->IdUsuarioAuditoria = auth()->id();

        // Estos datos llenaran  en el modulo de registro de atenciones
        if($request->chkPacienteNuevo){
            $mo_Atenciones->IdTipoCondicionALEstab = 1;
            $mo_Atenciones->IdTipoCondicionAlServicio = 1;
        }else {
            dd('IMPLEMENT');
            // mo_AdminServiciosComunes.TiposCondicionPacienteCondicionAlEstablecimientoYservicio .IdTipoCondicionALEstab, .IdTipoCondicionAlServicio, Me.IdPaciente, Format(Me.txtFechaIngreso, sighEntidades.DevuelveFechaSoloFormato_DMY), Me.IdAtencion, Me.txtIdServicioIngreso.Tag
        }

        
        //TODO no existe columna: $mo_Atenciones['idcondicionMAterna'] = 'CargaCondicionMaterna(chkGestante.Value, chkPuerpera.Value, chkNinguna.Value)';
        $mo_Atenciones->FechaEgresoAdministrativo = 0;
        $mo_Atenciones->HoraEgresoAdministrativo = "";
        $mo_Atenciones->IdCamaIngreso = 'Val(Me.txtNroCamaIngreso.Tag)';

        if($request->txtCamaTransfVisible){
            $mo_Atenciones->IdCamaEgreso = 'Val(Me.txtNroCamaIngreso.Tag)';
        }else {
            $mo_Atenciones->IdCamaEgreso = 'Val(Me.txtCamaTransf.Tag)';
        }

        $mo_Atenciones->IdCondicionAlta = 0;
        
        if($mi_Opcion=='sghModificar'){
            if($lcUltimoCodigoDeServicioTransferido != "") {
                // Dim oDOServicioH As New doServicio
                //     Set oDOServicioH = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
                //     .IdServicioEgreso = oDOServicioH.IdServicio
                //     .IdCamaEgreso = 0
                //     Set oDOServicioH = Nothing
            }else {
                // '$mo_Atenciones['IdServicioEgreso'] = 'Val(Me.txtIdServicioIngreso.Tag)';
            }
        } else if($mi_Opcion=='sghAgregar'){
            $mo_Atenciones->IdServicioEgreso = 'Val(Me.txtIdServicioIngreso.Tag)';
        }

        $mo_Atenciones->IdTipoAlta = 0;
        $validaPrioridad = true;
        if( 'Val(mo_cmbIdTipoGravedad.BoundText)' == $mo_Atenciones->IdTipoGravedad){
            $validaPrioridad = false;
        }
        
        $mo_Atenciones->IdTipoGravedad = 'Val(mo_cmbIdTipoGravedad.BoundText)';
        $mo_Atenciones->IdFormaPago = 'Val(cmbFormaPago.BoundText)';           //Tiposfinanciamiento-->Credito Hospitalario
        $mo_Atenciones->IdFuenteFinanciamiento = 'Val(cmbFuenteFinanciamiento.BoundText)'; //Fuentefinanciamiento-->Credito hospitalario
        $mo_Atenciones->IdEstadoAtencion = 1;
        
        if ($mi_Opcion == 'sghModificar' && 'Me.ucTransferenciasDetalleDiag1.getIdServicioUltimaTransferencia()' == 0) {
            $mo_Atenciones->IdServicioEgreso = $mo_Atenciones->IdServicioIngreso;
        }

        // CARGA DATOS DEL PACIENTE
        // Me.ucPacientesDetalle1.IdUsuario = ml_IdUsuario
        // Me.ucPacientesDetalle1.CargarDatosAlObjetoDatos mo_Pacientes, mo_Historia, mo_DoPacientesDatosAdd
        $mo_Pacientes = null;
        $mo_Historia = new DOHistoriaClinica();
        $mo_DoPacientesDatosAdd = new DoPacienteDatosAdd();
        $mo_Pacientes = new DOPaciente();
        $this->ucPacientesDetalle1CargarDatosAlObjetoDatos($mo_Pacientes, $mo_Historia, $mo_DoPacientesDatosAdd);

        // COMPLETA LOS DATOS DE LA ATENCION
        $mo_DoAtencionDatosAdicionales = new DoAtencionDatosAdicionales();
        $mo_DoAtencionDatosAdicionales->IdMedicoRespNacimiento = 'Val(Me.txtIdMedicoNacimiento.Tag)';
        $mo_DoAtencionDatosAdicionales->IdTipoReferenciaOrigen = 'Val(mo_cmbIdTipoReferenciaOrigen.BoundText)';
        
        if($mo_DoAtencionDatosAdicionales->IdTipoReferenciaOrigen == 1) {
            $mo_DoAtencionDatosAdicionales->idEstablecimientoOrigen = 'Val(Me.txtIdEstablecimientoOrigen.Tag)';
            $mo_DoAtencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = 0;
        } else {
            $mo_DoAtencionDatosAdicionales->idEstablecimientoOrigen = 0;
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
        $mo_DoAtencionDatosAdicionales->nroReferenciaOrigen = 'txtReferenciaO.Text';
        // '.NroReferenciaDestino = txtReferenciaD.Text
        
        $mo_DoAtencionDatosAdicionales->DireccionDomicilio = 'mo_Pacientes.DireccionDomicilio';

        $mo_DoAtencionDatosAdicionales->NombreAcompaniante = 'Me.txtNombreAcompanante.Text';

        if ($mi_Opcion == 'sghAgregar' || $mi_Opcion == 'sghModificar'){

            if( 'Val(cmbFuenteFinanciamiento.BoundText)' == 'sghFuenteFinanciamiento.sghFFSIS' ){
                if ($lnAfiliacionSIS4 == 0 || $lcCodigoEstablecimientoAdscripcionSIS = "") {
                    // mo_ReglasSISgalenhos.SisFiliacionesDevuelveKEY lnAfiliacionSIS4, lcSIScodigo, _
                    //                         mo_Pacientes.ApellidoPaterno, mo_Pacientes.ApellidoMaterno, _
                    //                         mo_Pacientes.PrimerNombre, mo_Pacientes.FechaNacimiento, _
                    //                         lcCodigoEstablecimientoAdscripcionSIS
                }
                $mo_DoAtencionDatosAdicionales->idSiasis = $lnAfiliacionSIS4;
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
                $mo_DoAtencionDatosAdicionales->idSiasis = 0;
                $mo_DoAtencionDatosAdicionales->FuaCodigoPrestacion = "";
                $mo_DoAtencionDatosAdicionales->SisCodigo = "";
            }
        }               
            // '.Observacion

        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO
        // Me.ucDiagnosticosIngreso.IdUsuario = ml_IdUsuario
        // $ucDiagnosticosIngreso->TipoDiagnostico = 'sghHospitalizacionIngreso';
        // Me.ucDiagnosticosIngreso.CargarDiagnosticosAlObjetoDatos mo_Diagnosticos
        $this->ucDiagnosticosIngresoCargarDiagnosticosAlObjetoDatos($mo_Diagnosticos);


        // CARGA DATOS DE NACIMIENTO
        $this->ucNacimientoDetalle1CargarNacimientosAlObjetoDatos($mo_Nacimientos);

        // CARGA DATOS DE DIAGNOSTICOS DE NACIMIENTO (FALTA)
        // Me.ucDiagnosticoNacimiento.IdUsuario = ml_IdUsuario
        // Me.ucDiagnosticoNacimiento.TipoDiagnostico = sghHospitalizacionNacimiento
        $this->ucDiagnosticoNacimientoCargarDiagnosticosAlObjetoDatos($mo_Diagnosticos);

        // CARGA DATOS DE DIAGNOSTICOS DE COMPLICACIONES (FALTA)
        $oDOOcupacion = New DOEstanciaHospitalaria();
        $oDOOcupacion->IdServicio = 'Val(Me.txtIdServicioIngreso.Tag)';
        $oDOOcupacion->IdMedicoOrdena = 'Val(Me.txtIdMedicoIngreso.Tag)';
        $oDOOcupacion->FechaOcupacion = 'Me.txtFechaIngreso';
        $oDOOcupacion->HoraOcupacion = 'Me.txtHoraIngreso';
        $oDOOcupacion->idCama = 'Val(Me.txtNroCamaIngreso.Tag)';
        $oDOOcupacion->IdUsuarioAuditoria = 'ml_IdUsuario';

        // CARGA DATOS DE TRANSFERENCIAS
        // $this->ucTransferenciasDetalleDiag1CargaTransferenciasAlObjetosDatos(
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
        $mo_AtencionesEmergencia = new DOAtencionEmergencia();
        if ($ml_TipoServicio == 'sghEmergenciaConsultorios' || $ml_TipoServicio == 'sghEmergenciaObservacion') {
            $mo_AtencionesEmergencia->IdAtencion = 'ml_IdAtencion';
            $mo_AtencionesEmergencia->IdAtencionEmergencia = 'ml_IdAtencionEmergencia';
            $mo_AtencionesEmergencia->IdCausaExternaMorbilidad = 'Val(mo_cmbIdCausaExternaMorbilidad.BoundText)';
            $mo_AtencionesEmergencia->IdClaseAccidente = 'Val(mo_cmbIdClaseAccidente.BoundText)';
            $mo_AtencionesEmergencia->IdGrupoOcupacionalALAB = 'Val(mo_cmbIdGrupoOcupacionalALAB.BoundText)';
            $mo_AtencionesEmergencia->IdLugarEvento = 'Val(mo_cmbIdLugarEvento.BoundText)';
            $mo_AtencionesEmergencia->IdPosicionLesionadoALAB = 'Val(mo_cmbIdPosicionLesionadoALAB.BoundText)';
            $mo_AtencionesEmergencia->IdRelacionAgresorVictima = 'Val(mo_cmbIdRelacionAgresorVictima.BoundText)';
            $mo_AtencionesEmergencia->IdSeguridad = 'Val(mo_cmbIdSeguridad.BoundText)';
            $mo_AtencionesEmergencia->IdTipoAgenteAGAN = 'Val(mo_cmbIdTipoAgenteAGAN.BoundText)';
            $mo_AtencionesEmergencia->IdTipoEvento = 'Val(mo_cmbIdTipoEvento.BoundText)';
            $mo_AtencionesEmergencia->IdTipoTransporte = 'Val(mo_cmbIdTipoTransporte.BoundText)';
            $mo_AtencionesEmergencia->IdTipoVehiculo = 'Val(mo_cmbIdTipoVehiculo.BoundText)';
            $mo_AtencionesEmergencia->IdUbicacionLesionado = 'Val(mo_cmbIdUbicacionLesionado.BoundText)';
            $mo_AtencionesEmergencia->IdUsuarioAuditoria = 'ml_IdUsuario';
            
            // 'PJLLE 20022017
            $mo_AtencionesEmergencia->TiempoEnfermedad = 'Me.txtTE.Text';
            $mo_AtencionesEmergencia->MotivoConsulta = 'Me.txtMC.Text';
            $mo_AtencionesEmergencia->Relato = 'Me.txtRE.Text';
            $mo_AtencionesEmergencia->Antecedentes = 'Me.txtAN.Text';
            $mo_AtencionesEmergencia->EFGeneral = 'Me.txtGE.Text';
            $mo_AtencionesEmergencia->EFRespiratorio = 'Me.txtRES.Text';
            $mo_AtencionesEmergencia->EFCardiovascular = 'Me.txtCA.Text';
            $mo_AtencionesEmergencia->EFAbdomen = 'Me.txtAB.Text';
            $mo_AtencionesEmergencia->EFNeurologico = 'Me.txtNE.Text';
            $mo_AtencionesEmergencia->EFGenitorurinario = 'Me.txtGEN.Text';
            $mo_AtencionesEmergencia->EFLocomotor = 'Me.txtLO.Text';
            $mo_AtencionesEmergencia->EFOtros = 'Me.txtOT.Text';
            $mo_AtencionesEmergencia->Evolucion = 'Me.txtEvolucion.Text';
        }

        $oDoSunasaPacientesHistoricos = new DoSunasaPacientesHistoricos();
        $this->UcPacientesSunasa1CargarDatosAlObjetoDatos($oDoSunasaPacientesHistoricos);
    }

    public function ucNacimientoDetalle1CargarNacimientosAlObjetoDatos(array &$oNacimientos)
    {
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
            $oNacimientos[] = $oNacimiento;
        }
    
    }

    public function ucTransferenciasDetalleDiag1CargaTransferenciasAlObjetosDatos(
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

    public function UcPacientesSunasa1CargarDatosAlObjetoDatos(DoSunasaPacientesHistoricos $oDoSunasaPacientesHistoricos)
    {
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
        // if($mi_Opcion == 'sghModificar') {
        //     if ($mb_YaNoTieneSeguroUltimoRegistroGrabado == false && $chkNoTieneSeguro == 1) {
        //         $oDoSunasaPacientesHistoricos->NuevoSeguro = True;
        //     }
        // }
    }


    public function ucDiagnosticoNacimientoCargarDiagnosticosAlObjetoDatos()
    {

    }
  

    public function ucDiagnosticosIngresoCargarDiagnosticosAlObjetoDatos(Array $oDiagnosticos)
    {
        //CARGA DATOS DE LOS DIAGNOSTICOS
        $oRow = null;
        $oDiagnostico = new DOAtencionDiagnostico();

        foreach($oDiagnosticos as $key =>  $oRow) {
            // If oDiagnosticos.Count < 1 Or (oDiagnosticos.Count > 0 And ml_TipoDiagnostico = 3) Then
            if($key==1) {
                //Para el primero
                $oDiagnostico = New DOAtencionDiagnostico();
                $oDiagnostico->IdAtencionDiagnostico = 0;
                $oDiagnostico->IdAtencion = 'ml_IdAtencion';
                $oDiagnostico->IdDiagnostico = 'oRow.Cells("IdDiagnostico").Value';
                $oDiagnostico->IdClasificacionDx = 'ml_TipoDiagnostico';
                $oDiagnostico->IdSubclasificacionDx = 'IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)';
                $oDiagnostico->IdUsuarioAuditoria = 'ml_IdUsuario';
                $oDiagnostico->labConfHIS = 'IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)';
                $oDiagnostico->idOrdenDx = 'IIf(IsNull(oRow.Cells("idordenDx").Value), 0, oRow.Cells("idordenDx").Value)';
                $oDiagnosticos[]  = $oDiagnostico;
            }else {
                // Para los siguientes
                foreach($oDiagnosticos as $diag) {
                    $oDiagnostico = New DOAtencionDiagnostico();
                    $valido = 1;
                    $nameList = $diag->IdDiagnostico;
                    if($oRow['IdDiagnostico'] == $nameList) {
                        $valido = 0;
                    }

                    if ($valido == 1) {
                        $oDiagnostico->IdAtencionDiagnostico = 0;
                        $oDiagnostico->IdAtencion = 'ml_IdAtencion';
                        $oDiagnostico->IdDiagnostico = 'oRow.Cells("IdDiagnostico").Value';
                        $oDiagnostico->IdClasificacionDx = 'ml_TipoDiagnostico';
                        $oDiagnostico->IdSubclasificacionDx = 'IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)';
                        $oDiagnostico->IdUsuarioAuditoria = 'ml_IdUsuario';
                        $oDiagnostico->labConfHIS = 'IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)';
                        $oDiagnostico->idOrdenDx = 'IIf(IsNull(oRow.Cells("idordenDx").Value), 3, oRow.Cells("idordenDx").Value)';
                        $oDiagnosticos[] = $oDiagnostico;
                    }
                }
     
            }
        }
    }

    public function ucPacientesDetalle1CargarDatosAlObjetoDatos(DOPaciente $oDOPaciente, DOHistoriaClinica $oDOHistoria, $mo_DoPacientesDatosAdd)
    {
        $miOpcion = "";

        $request = request();
        
        if(!$mo_DoPacientesDatosAdd) {
            $mo_DoPacientesDatosAdd = new DoPacienteDatosAdd();
        }

        $mo_DoPacientesDatosAdd->idPaciente = 'Me.IdPaciente';
        $mo_DoPacientesDatosAdd->idPaciente = 'IIf(chkSinFechaNacimiento.Value = 1, True, False)';
  
        //  CARGA DATOS DEL PACIENTE
        $oDOPaciente->IdPaciente = 'Me.IdPaciente';
        $oDOPaciente->ApellidoPaterno = 'txtApellidoPaterno.Text';
        $oDOPaciente->ApellidoMaterno = 'txtApellidoMaterno.Text';
        $oDOPaciente->PrimerNombre = 'txtPrimerNombre.Text';
        $oDOPaciente->SegundoNombre = 'txtSegundoNombre.Text';
        $oDOPaciente->TercerNombre = 'txtTercerNombre.Text';

        if ('txtFechaNacimiento.Text' == 'sighEntidades.FECHA_VACIA_DMY') {
            $oDOPaciente->FechaNacimiento = 0;
        } else {
            if ('txtHoraNacimiento.Text' == 'sighEntidades.HORA_VACIA_HM') {
                $txtHoraNacimientoText = "00:00";
            }
            $oDOPaciente->FechaNacimiento = 'CDate(txtFechaNacimiento.Text & " " & txtHoraNacimiento.Text)';
        }
        
        $oDOPaciente->nrodocumento = 'txtNroDocumento.Text';
        $oDOPaciente->TELEFONO = 'txtTelefono.Text';
        $oDOPaciente->NroHistoriaClinica = 'Me.NroHistoriaClinica';
        $oDOPaciente->DireccionDomicilio = 'txtDireccionDomicilio.Text';
        $oDOPaciente->idTipoSexo = 'Val(mo_CmbIdTipoSexo.BoundText)';

        $oDOPaciente->IdProcedencia = $request->cmbIdProcedencia?? 0;
        $oDOPaciente->IdGradoInstruccion = $request->cmbIdGradoInstruccion?? 0;
        $oDOPaciente->IdEstadoCivil = $request->cmbIdEstadoCivil?? 0;
        $oDOPaciente->IdDocIdentidad = 'Val(mo_cmbIdDocIdentidad.BoundText)';
        $oDOPaciente->idTipoOcupacion = $request->cmbIdTipoOcupacion?? 0;

        $oDOPaciente->IdPaisNacimiento = 'Val(mo_cmbIdPaisNacimiento.BoundText)';
        $oDOPaciente->IdDistritoNacimiento = 'Val(mo_cmbIdDistritoNacimiento.BoundText)';
        $oDOPaciente->IdCentroPobladoNacimiento = 'Val(mo_cmbIdCentroPobladoNacimiento.BoundText)';
        
        $oDOPaciente->IdPaisDomicilio = 'Val(mo_cmbIdPaisDomicilio.BoundText)';
        $oDOPaciente->IdDistritoDomicilio = 'Val(mo_cmbIdDistritoDomicilio.BoundText)';
        $oDOPaciente->IdCentroPobladoDomicilio = 'Val(mo_cmbIdCentroPobladoDomicilio.BoundText)';
        
        $oDOPaciente->IdPaisProcedencia = 'Val(mo_cmbIdPaisProcedencia.BoundText)';
        $oDOPaciente->IdDistritoProcedencia = 'Val(mo_cmbIdDistritoProcedencia.BoundText)';
        $oDOPaciente->IdCentroPobladoProcedencia = 'Val(mo_cmbIdCentroPobladoProcedencia.BoundText)';

        $oDOPaciente->NombrePadre = 'txtNombrePadre.Text';
        $oDOPaciente->Nombremadre = 'txtNombreMadre.Text';
        $oDOPaciente->IdTipoNumeracion = 'mo_cmbIdTipoGenHistoriaClinica.BoundText';
        
        //TODO: aki se crea el autogenerado
        // $oDOPaciente->Autogenerado = 'mo_AdminAdmision.PacienteCrearNroAutogenerado(oDOPaciente)';
        $oDOPaciente->Autogenerado = ReglasAdmision::PacienteCrearNroAutogenerado($oDOPaciente);

        // Autogenerado = .Autogenerado
        $oDOPaciente->IdUsuarioAuditoria = 'Me.IdUsuario';
        // Observacion = txtObservacion

        if( (Len(Trim($request->txtFichaFamiliar1Text)) > 0) 
            && (Len(Trim($request->txtFichaFamiliar2Text)) > 0)
            && (Len(Trim($request->txtFichaFamiliar3Text)) > 0)) {
            $oDOPaciente->FichaFamiliar = 'txtFichaFamiliar1.Text' . "-" . 'txtFichaFamiliar2.Text' . "-" . 'txtFichaFamiliar3.Text';
        } else {
            $oDOPaciente->FichaFamiliar = "";
        }

        if($request->cmbEtnia < 0) {
            $oDOPaciente->IdEtnia = "";
        }else {
            // oCampos = Split(cmbEtnia.List(cmbEtnia.ListIndex), "|")
            // .IdEtnia = Right("0" & oCampos(0), 2)
            $oDOPaciente->IdEtnia = $request->cmbEtnia;
        }
        
        $oDOPaciente->IdIdioma = $request->cmbIdioma;
        
        $oDOPaciente->UsoWebReniec = 'mb_UsoWebReniec';
        $oDOPaciente->Email = 'UserControl.txtEmail.Text';
        $oDOPaciente->NroOrdenHijo = 'Val(txtNroHijo.Text)';
        $oDOPaciente->madreTipoDocumento = 'Val(mo_cmbMadreTipoDocumento.BoundText)';
        $oDOPaciente->madreDocumento = 'txtMadreDocumento.Text';
        $oDOPaciente->madreApellidoPaterno = 'txtMadreApellidoP.Text';
        $oDOPaciente->madreApellidoMaterno = 'txtMadreApellidoM.Text';
        $oDOPaciente->madrePrimerNombre = 'txtNombreMadre.Text';
        $oDOPaciente->madreSegundoNombre = 'txtMadreSnombre.Text';
        
        if( $miOpcion <> 'sghAgregar') {
            $oDOPaciente->UsoWebReniec = 'lbUsoWebReniec_SinMostrar';
            $oDOPaciente->FactorRh = 'lcFactorRh_SinMostrar';
            $oDOPaciente->GrupoSanguineo = 'lcGrupoSanguineo_SinMostrar';
        }
        if ('fraSector.Enabled' == true) {
            $oDOPaciente->sector = 'txtSector.Text';
            $oDOPaciente->sectorista = 'Val(txtSectorista.Text)';
        }

        // CARGA DATOS DE LA HISTORIA CLINICA
        $oDOHistoria->NroHistoriaClinica = 'Val(txtIdNroHistoria)';
        $oDOHistoria->FechaCreacion = 'IIf(txtFechaCreacion = sighEntidades.FECHA_VACIA_DMY Or txtFechaCreacion = "", 0, txtFechaCreacion)';
        $oDOHistoria->IdTipoNumeracion = 'Val(mo_cmbIdTipoGenHistoriaClinica.BoundText)';
        $oDOHistoria->FechaPasoAPasivo = 0;
        $oDOHistoria->IdEstadoHistoria = 1;
        $oDOHistoria->IdPaciente = 'Me.IdPaciente';
        $oDOHistoria->idTipoHistoria = 1;
    }

    
    
}