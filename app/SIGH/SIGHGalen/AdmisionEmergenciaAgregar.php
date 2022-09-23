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
use Illuminate\Support\Facades\DB;
use sghEstadoCuenta;
use sghFuenteFinanciamiento;
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoNumeracionDeNroHistoria;
use sghTiposDiagnostico;
use sghTipoServicio;
use Illuminate\Validation\Rule;
use sghTipoCondicion;

class AdmisionEmergenciaAgregar
{
    public DOCuentaAtencion $cuentaAtencion;

    public DOAtencion $atencion;


    public $tipoAccionAdmision = sghTipoAccionEmergenciaYHospitalizacion::sghAdmisionNormal;

    public $miOpcion;

    public $IdTipoServicio;

    public function __construct($miOpcion, $IdTipoServicio)
    {
        $this->miOpcion = $miOpcion;
        $this->IdTipoServicio = $IdTipoServicio;
    }

    public function cargarDatos()
    {
        // CARGA DATOS DE LA CUENTA ATENCION
        $this->cargarDatosCuentaAtencion();


        // CARGA DATOS DE LA ATENCION
        $this->cargarDatosAtencion();



        dd([
            'cuentaAtencion' => $this->cuentaAtencion->toArray(),
            'atencion' => $this->atencion->toArray(),
        ]);
    }

    public function cargarDatosAtencion()
    {
        $request = request();
        $this->atencion = new DOAtencion();

        $this->atencion->IdAtencion = $request['IdAtencion'];
        $this->atencion->IdEspecialidadMedico = $request['registro.IdEspecialidad'];
        $this->atencion->IdMedicoIngreso = $request['registro.IdMedicoIngreso'];
        $this->atencion->IdMedicoEgreso = 0;
        $this->atencion->IdServicioIngreso = $request['registro.IdServicioIngreso'];
        $this->atencion->IdOrigenAtencion = $request['registro.IdOrigenAtencion'];
        // $this->atencion->IdPaciente = ln_IdPac;
        $this->atencion->IdDestinoAtencion = 0;
        $this->atencion->HoraIngreso = $request['registro.HoraIngreso'];
        $this->atencion->FechaIngreso = $request['registro.FechaIngreso'];
        $this->atencion->FechaEgreso = null;
        $this->atencion->HoraEgreso = null;
        $this->atencion->IdTipoServicio = $request['registro.IdTipoServicio'];
        $this->atencion->Edad = $request['registro.Edad'];
        $this->atencion->IdTipoEdad = $request['registro.IdTipoEdad'];
        $this->atencion->IdPaciente = $request['paciente.datos.IdTipoEdad'];

        // 'Estos datos llenaran  en el modulo de registro de atenciones
        if ($request['PacienteNuevo']) {
            $this->atencion->IdTipoCondicionALEstab = sghTipoCondicion::sghTipoCondicionNuevo;
            $this->atencion->IdTipoCondicionAlServicio = sghTipoCondicion::sghTipoCondicionNuevo;
        }else{
            $this->TiposCondicionPacienteCondicionAlEstablecimientoYservicio();
        }


        //TODO: analizar
        // .idcondicionMAterna = CargaCondicionMaterna(chkGestante.Value, chkPuerpera.Value, chkNinguna.Value)
        $this->atencion->FechaEgresoAdministrativo = null;
        $this->atencion->HoraEgresoAdministrativo = null;
        $this->atencion->IdCamaIngreso = $request['registro.NroCamaIngreso'];

        //TODO: no usado aun
        if ($request['CamaTransfVisible'] == false){
            $this->atencion->IdCamaEgreso = $request['registro.NroCamaIngreso'];
        }else{
            $this->atencion->IdCamaEgreso = $request['registro.CamaTransf'];
        }

        $this->atencion->IdCondicionAlta = 0;
        if( $this->miOpcion == sghOpciones::sghModificar) {
            dd('AdmisionEmergenciaAgregar.php > cargarDatosAtencion() cuando es sghModificar');
            // If lcUltimoCodigoDeServicioTransferido <> "" Then
            //     Dim oDOServicioH As New doServicio
            //     Set oDOServicioH = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
            //     .IdServicioEgreso = oDOServicioH.IdServicio
            //     .IdCamaEgreso = 0
            //     Set oDOServicioH = Nothing
            // Else
            //     '.IdServicioEgreso = Val(Me.txtIdServicioIngreso.Tag)
            // End If
        } if($this->miOpcion == sghOpciones::sghAgregar){
            $this->atencion->IdServicioEgreso = $request['registro.IdServicioIngreso'];
        }
            
        $this->atencion->IdTipoAlta = 0;
        
        
        // validaPrioridad = True
        // If Val(mo_cmbIdTipoGravedad.BoundText) = .IdTipoGravedad Then
        //     validaPrioridad = False
        // End If
        dd($request['financiamiento']);
        $this->atencion->IdTipoGravedad = $request['registro.IdTipoGravedad'];
        $this->atencion->IdFormaPago = $request['finaciamiento.IdFormaPago'];            //'Tiposfinanciamiento-->Credito Hospitalario
        $this->atencion->IdFuenteFinanciamiento = $request['finaciamiento.IdFuenteFinanciamiento']; //'Fuentefinanciamiento-->Credito hospitalario;
        $this->atencion->IdEstadoAtencion = 1;
        
        // If mi_Opcion = sghModificar And Me.ucTransferenciasDetalleDiag1.getIdServicioUltimaTransferencia() = 0 Then
        //     .IdServicioEgreso = .IdServicioIngreso
        // End If
        

        dd($this->atencion->toArray());
    }

    public function TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
        // &$IdTipoCondicionALEstab,
        // &$IdTipoCondicionAlServicio,
        // $IdPaciente,
        // $FechaIngreso,
        // $IdAtencion,
        // $IdServicioIngreso
    )
    {
        $request = request();
            // $rows = Procedure::TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
            //     $request['paciente.datos.IdPaciente'],
            //     Format($request['registro.FechaIngreso'], 'd/m/Y'),
            //     $request['IdAtencion'],
            // );

            // ultimas atenciones en el servicio
            $rows = DB::connection('sqlsrv_sigh')->select("
                SELECT
                    FechaIngreso,
                    IdTipoCondicionAlEstab,
                    IdTipoCondicionAlServicio,
                    IdServicioIngreso
                FROM dbo.Atenciones 
                WHERE idEstadoAtencion>=1
                AND IdPaciente = ?
                --AND FechaIngreso <= ?
                --AND IdAtencion <> ?
                AND NOT (dbo.Atenciones.IdTipoCondicionALEstab IS NULL)
                ORDER BY FechaIngreso DESC, HoraIngreso DESC
            ", [
                '77511',
                // Format($request['registro.FechaIngreso'], 'd/m/Y'),
                // $request['IdAtencion']??""
            ]);


            // $lastAtenciones = DOAtencion::where('IdEstadoAtencion', '>', 1)
            //     ->where('IdPaciente', '=', '71363') //dev
            //     ->where('IdAtencion', '<>', $request['IdAtencion'])
            //     ->whereDate('FechaIngreso', '<=', $request['registro.FechaIngreso'])
            //     ->whereNotNull('IdTipoCondicionALEstab')
            //     ->orderBy('FechaIngreso', 'desc')
            //     ->orderBy('HoraIngreso', 'desc')
            //     ->get();

            // dd($lastAtenciones->first());

            if( count($rows)==0 ){
                $this->atencion->IdTipoCondicionALEstab = sghTipoCondicion::sghTipoCondicionNuevo;
                $this->atencion->IdTipoCondicionAlServicio = sghTipoCondicion::sghTipoCondicionNuevo;
            }else{
                $rows = collect($rows);

                $ldFechaIngreso = $request['registro.FechaIngreso'];

                $lnIdCondicionEstablecimiento = null;
                $lnIdCondicionServicio = null;
                $lnIdServicio = $request['registro.IdServicioIngreso'];

                $row = $rows[0];

                $rowsTmp = $rows->where("IdServicioIngreso", $lnIdServicio);

                $atencionServicio = $rowsTmp[0]?? null;

                $mismoAnioServicio = Format($atencionServicio->FechaIngreso, 'Y') == Format($ldFechaIngreso, 'Y');

                $mismoAnioHospital = false;

                
                if($row->IdTipoCondicionAlEstab==sghTipoCondicion::sghTipoCondicionNuevo){

                    if( $row->IdTipoCondicionAlServicio == sghTipoCondicion::sghTipoCondicionNuevo){

                        if( $mismoAnioHospital ) {
                            $lnIdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;
                            $rowsTmp = $rows->where("IdServicioIngreso", $lnIdServicio);
                            if(!$atencionServicio) {
                                $lnIdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                if( $mismoAnioServicio){
                                    $lnIdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }else{
                                    $lnIdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                        }else{
                            $lnIdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                            if(!$atencionServicio) {
                                $lnIdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                if( $mismoAnioServicio ){
                                    $lnIdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }else{
                                    $lnIdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                        }
                    }

                }
            }
    }


    public function cargarDatosCuentaAtencion()
    {
        $request = request();
        $this->cuentaAtencion = new DOCuentaAtencion();

        if($this->tipoAccionAdmision==sghTipoAccionEmergenciaYHospitalizacion::sghAdmisionNormal){

            if($this->miOpcion == sghOpciones::sghAgregar) {
                $this->cuentaAtencion->IdCuentaAtencion = $request['IdCuentaAtencion'];
                $this->cuentaAtencion->IdPaciente = $request['paciente.datos.IdPaciente'];
                $this->cuentaAtencion->TotalAsegurado = 0;
                $this->cuentaAtencion->TotalExonerado = 0;
                $this->cuentaAtencion->TotalPagado = 0;
                $this->cuentaAtencion->TotalPorPagar = 0;

                $wxParametro232 = Parametros::SeleccionaFilaParametro(232);

                if( $this->IdTipoServicio == sghTipoServicio::sghHospitalizacion) {
                    dd('AdmisionEmergenciaAgregar > cargarDatosCuentaAtencion() cuando servicio es Hospitalizacion');
                    $wxParametro232 = Parametros::SeleccionaFilaParametro(232);
                    if($wxParametro232=='S'){
                        $this->cuentaAtencion->IdEstado = sghEstadoCuenta::sghNoLlegaAlServicioHospitalizado;
                    }else {
                        $this->cuentaAtencion->IdEstado = sghEstadoCuenta::sghAbierto;
                    }
                }else {
                    $this->cuentaAtencion->IdEstado = sghEstadoCuenta::sghAbierto;   //Estado de la cuenta = ABIERTO
                }
                
                $this->cuentaAtencion->FechaApertura = $request['registro.FechaIngreso']?? "";
                $this->cuentaAtencion->HoraApertura = $request['registro.HoraIngreso']?? "";
                $this->cuentaAtencion->fechaCierre = 0;
                $this->cuentaAtencion->HoraCierre = "";
            }else {
                dd('AdmisionEmergenciaAgregar > cargarDatosCuentaAtencion() cuando no es sghAgregar');
                // confirmaron que llego al Servicio (desde Adm.Emerg)
                if( $request->chkLlegoSIVisible && $request->chkLlegoSI){
                    $this->cuentaAtencion->IdEstado = sghEstadoCuenta::sghAbierto;
                }
    
                if( $request->chkLlegoSIVisible && $request->chkLlegoSI){
                    $this->cuentaAtencion->IdEstado = sghEstadoCuenta::sghAbierto;
                }
    
                // Transferencias
                // TODO
                $lcUltimoCodigoDeServicioTransferido="";

                if( $lcUltimoCodigoDeServicioTransferido != ""){
                    // If ml_TipoServicio = sghEmergenciaConsultorios Then
                    // Dim oDOServicioH1 As New doServicio
                    // Set oDOServicioH1 = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
                    // If oDOServicioH1.esObservacionEmergencia = True Then
                    //     cuentaAtencion.IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
                    // Else
                    //     cuentaAtencion.IdEstado = 1
                    // End If
                    // Set oDOServicioH1 = Nothing
                    // Else
                    // cuentaAtencion.IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
                    // End If
                 } else if( $request->chkLlegoSSVisible == true) {
                    // If chkLlegoSS.Value = 1 And txtCamaTransf.Text <> "" Then
                    // cuentaAtencion.IdEstado = sghEstadoCuenta.sghAbierto
                    // End If
                }
            }
        }
    }
    

}