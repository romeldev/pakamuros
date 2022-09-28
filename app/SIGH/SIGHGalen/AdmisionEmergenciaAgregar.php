<?php

namespace App\SIGH\SIGHGalen;

use App\Services\Parametros;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\AtencionDatosAdicionales;
use App\SIGH\SIGHCommon\AtencionDiagnostico;
use App\SIGH\SIGHCommon\AtencionEmergencia;
use App\SIGH\SIGHCommon\Auditoria;
use App\SIGH\SIGHCommon\CuentaAtencion;
use App\SIGH\SIGHCommon\EstanciaHospitalaria;
use App\SIGH\SIGHCommon\HistoriaClinica;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\PacienteDatosAdd;
use App\SIGH\SIGHCommon\SunasaPacientesHistoricos;
use App\SIGH\SIGHCommon\FactOrdenServicio;
use App\SIGH\SIGHCommon\FactOrdenServicioPago;
use App\SIGH\SIGHCommon\FacturacionServicioDespacho;
use App\SIGH\SIGHCommon\FacturacionServicioFinanciamiento;
use App\SIGH\SIGHCommon\FacturacionServicioPago;
use App\SIGH\SIGHCommon\FinanciamientoCatalogoServicio;
use App\SIGH\SIGHCommon\HistoriaSolicitada;
use App\SIGH\SIGHCommon\SunasaPacienteHistorico;
use App\SIGH\SIGHNegocios\ReglasAdmision;
use App\SIGH\SIGHNegocios\ReglasComunes;
use App\SIGH\SIGHSis\ReglasFacturacion;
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
use sghTipoProducto;

use Illuminate\Database\Eloquent\Collection;


class AdmisionEmergenciaAgregar
{
    public CuentaAtencion $cuentaAtencion;

    public Atencion $atencion;

    public AtencionEmergencia $atencionEmergencia;

    public Paciente $paciente;

    public SunasaPacienteHistorico $sunasaPacienteHistorico;

    public HistoriaClinica $historia;

    public HistoriaSolicitada $historiaSolicitada;

    public PacienteDatosAdd $pacienteDatosAdd;

    public AtencionDatosAdicionales $atencionDatosAdicionales;

    public EstanciaHospitalaria $ocupacionIngreso; //cama de ingreso

    public array $ocupacionCamas; //lista de transferencias

    public Array $diagnosticosIngreso = [];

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

        // CARGA DATOS DEL PACIENTE - HISTORIA
        $this->cargarDatosPaciente();

        // COMPLETA LOS DATOS DE LA ATENCION
        $this->completarDatosAtencion();


        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO (TODO: falta implementar)
        $this->cargarDatosDiagnosticos(sghTiposDiagnostico::sghHospitalizacionIngreso, $this->diagnosticosIngreso);
        // dd($this->diagnosticosIngreso);

        // CARGA DATOS DE NACIMIENTO (no exite en version de jaen)
        // CARGA DATOS DE DIAGNOSTICOS DE NACIMIENTO (no existe en version jaen)

        // CARGA DATOS DE DIAGNOSTICOS DE COMPLICACIONES
        $this->cargarDatosDiagnosticoComplicaciones(); //es ocupacion cama

        // CARGA DATOS DE TRANSFERENCIAS (TODO: implementar cuando hace transferencias de camas)
        // $this->cargarDatosTransferencia(
        //     $this->ocupacionIngreso,
        //     $fechaEgreso,
        //     $horaEgreso,
        //     $llegoServicioIngreso,
        //     $llegoAlServicioTransferido,
        //     $secuenciaTransferido,
        //     $camaAlServicioTransferido,
        //     $idCamaEgreso
        // );

        // Me.ucTransferenciasDetalleDiag1.CargaTransferenciasAlObjetosDatos
        //     mo_OcupacionCamas,
        //     ocupacion,
        //     ml_ldFechaEgreso,
        //     ml_lcHoraEgreso,
        //     chkLlegoSI,
        //     chkLlegoSS,
        //     lnSecuenciaTransferencia,
        //     txtCamaTransf,
        //     0

        // CARGA DATOS DE ATENCIONES DE EMERGENCIA
        $this->cargarAtencionEmergencia();


        // CARGAR SUNASA PACIENTE (TODO: analizar)
        // Me.UcPacientesSunasa1.CargarDatosAlObjetoDatos oDoSunasaPacientesHistoricos

        // CARGAR ATENCION DATOS ADICIONALES (TODO: analizar)
        // With mo_DoAtencionDatosAdicionales
        //     .IdAtencion = ml_IdAtencion
        //     if( txtNroExpediente.Text = "" Then
        //         txtNroExpediente.Text = ""
        //         Me.chkNroExp.Value = 0
        //     End If
        //     .NroExpediente = txtNroExpediente.Text
        // End With

        // dd([
        //     'cuentaAtencion' => $this->cuentaAtencion->toArray(),
        //     'atencion' => $this->atencion->toArray(),
        //     'paciente' => $this->paciente->toArray(),
        //     'historia' => $this->historia->toArray(),
        //     'pacienteDatosAdd' => $this->pacienteDatosAdd->toArray(),
        //     'atencionDatosAdicionales' => $this->atencionDatosAdicionales->toArray(),
        //     'ocupacion' => $this->ocupacionIngreso->toArray(),
        // ]);
    }

    public function agregarDatos()
    {
        $this->agregarPaciente();
        $this->agregarPacienteSunasa(); //NOTE: no se incluye en el proceso de registro emergencia


        $this->agregarCuentaAtencion();
        // 'Agregar atencion
        $this->agregarAtencion();




        // 'Agregar solicitud de prestamo (historiaSolicitada)
        $this->agregarSolicitudPrestamo();

        // 'Modificar la atencion asociada si es que la tuviera (NOTE: no entra en el proceso el codigo esta comentado)
        // $this->modificarAtencionAsociada();

        // 'Agregar diagnosticos
        $this->agregarDiagnosticos();



        // '**************************Solo para el caso de CONSULTORIO DE EMERGENCIA*******************
        $this->agregarSoloParaEmergencia();


        // 'Agregar estancia en el servicio
        // $this->agregarEstancia(); //TODO: falta analizar

        // 'En el caso de consultorios de emrgencia no se registra nro de cama
        $lbElServicioEsObservacionDeEmergencia = false;

        if( $this->atencion->IdTipoServicio == sghTipoServicio::sghHospitalizacion || $lbElServicioEsObservacionDeEmergencia == true){
            dd('TODO: Actualizar cama en caso sghHospitalizacion y lbElServicioEsObservacionDeEmergencia=true');
            // 'Actualizar cama
            // if( Not oCama.ActualizarIdPaciente($paciente->idPaciente, ObtenerUltimaCamaOcupada(oDoAtencion.IdCamaIngreso, oOcupaciones, oDOCuentaAtencion.IdEstado)) Then
            //     bProcesoOK = False: ms_MensajeError = oCama.MensajeError: GoTo Terminar
            // End If
        }

        if( $this->atencion->IdTipoServicio == sghTipoServicio::sghHospitalizacion){
            dd('TODO: Agregar nacimientos en caso sghHospitalizacion');
            // 'Agregar nacimientos
            // if( Not $oAtencionesNacimientos->ActualizarNacimientosAtencion(oNacimientos, oDoAtencion.idAtencion) Then
            //     bProcesoOK = False: ms_MensajeError = $oAtencionesNacimientos->MensajeError: GoTo Terminar
            // End If
        }
        // dd($this->atencion->IdTipoServicio);

        // 'Agregar causa externa de morbilidad para paciente de emergencia
        $this->agregarCausaEM();


        // '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento
        // '****Asocia la Cuenta de la madre con la cuenta con el hijo..................tabla: AtencionesHijoMadre
        // $this->actualizarDatosRecienNacido();


        // 'datos adicionales
        if( $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios){

            $factOrdenServicio = new FactOrdenServicio();
            $factOrdenServicio->FechaCreacion = now();
            $factOrdenServicio->IdCuentaAtencion = $this->atencion->IdCuentaAtencion;
            $factOrdenServicio->IdServicioPaciente = $this->atencion->IdServicioIngreso;
            $factOrdenServicio->IdEstadoFacturacion = 1;               //'Registrado
            $factOrdenServicio->IdPaciente = $this->atencion->IdPaciente;
            $factOrdenServicio->IdPuntoCarga = 1;   //'Consumo Servicio
            $factOrdenServicio->idTipoFinanciamiento = $this->atencion->IdFormaPago;             //'(Contado,sis,soat,convenio,exonerado)
            $factOrdenServicio->idFuenteFinanciamiento = $this->atencion->idFuenteFinanciamiento;
            $factOrdenServicio->IdUsuario = auth()->id();
            $factOrdenServicio->IdUsuarioDespacho = auth()->id();
            $factOrdenServicio->FechaDespacho = now();
            $factOrdenServicio->FechaHoraRealizaCpt = now();

            // dd('aaa', $factOrdenServicio->toArray(), $this->atencionDatosAdicionales->toArray());
            // '            orden = oFactOrdenesServicio.InsertarPrioridad(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad)
            // '            If Not oFactOrdenesServicio.ValidarAdmisionEmergencia(oDoFactOrdenServEmer) Then
            // '                           bProcesoOK = False: GoTo Terminar
            // '                  End If
            // '             End If

            // NOTE: if no hace nada ya que los procedimientos almacenados no existen en version jaen
            if(ReglasFacturacion::TiposFinanciamientoGeneraReciboPago($this->atencion->IdFormaPago) == true){ //es particular
                $factOrdenServicio->InsertarPrioridadParticular($this->atencion->IdTipoGravedad);
            }else{
                // dd('insertar prioridad free');
                $factOrdenServicio->InsertarPrioridad($this->atencion->IdTipoGravedad);
            }

            $this->atencionDatosAdicionales->idAtencion = $this->atencion->IdAtencion;
            $this->atencionDatosAdicionales->save();

            // dd($this->atencionDatosAdicionales->FuaCodigoPrestacion);
            // dd('atencionDatosAdicionales', $this->atencionDatosAdicionales->toArray());

            if( $this->atencionDatosAdicionales->IdSiaSis > 0){
                $x = Auditoria::AgregarV(auth()->id(), "A", $this->atencion->IdCuentaAtencion, "FUA", 1345, deviceName(), "Cod.Prestacion FUA: ".$this->atencionDatosAdicionales->FuaCodigoPrestacion." N° Cuenta: ".$this->atencion->IdCuentaAtencion);
            }
        }

        // dd([
        //     'cuentaAtencion' => $this->cuentaAtencion->toArray(),
        // ]);
    }

    // GUARDAR DATOS FUNCIONES
    public function agregarSolicitudPrestamo()
    {
        if( in_array($this->historia->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])){
            if($this->atencion->IdTipoServicio == 3){
                $this->inicializarPrestamoAutomaticoHosp();
            }else{
                $this->inicializarPrestamoAutomaticoEmerg();
            }
            $this->historiaSolicitada->save();
            // dd('historiaSolicitada', $this->historiaSolicitada->toArray());
        }
    }

    public function actualizarDatosRecienNacido()
    {
        // if( $this->oDoAtencionesHijoMadre->AsignaNULLidPacienteNacido($this->Paciente->IdPaciente) == false){
        // }

        // $this->oAtencionesHijoMadre->idAtencion = $this->atencion->IdAtencion;

        // if( $this->oAtencionesHijoMadre->Eliminar($this->oDoAtencionesHijoMadre) == false){
        // }

        // if($lnIdNacimientoSeleccionado > 0) {
        //     $lnIdAtencionMadre = 0;
        //     $this->oDOAtencionNacimiento->IdNacimiento = $lnIdNacimientoSeleccionado;
        //     if( $this->oAtencionesNacimientos->SeleccionarPorId($this->oDOAtencionNacimiento) == True){
        //         $lnIdAtencionMadre = $this->oDOAtencionNacimiento->idAtencion;
        //         $this->oDOAtencionNacimiento->IdPacienteNacido = $this->paciente->IdPaciente;
        //         if( $this->oAtencionesNacimientos->Modificar($this->oDOAtencionNacimiento) == True){
        //         }
        //         $this->oAtencionesHijoMadre->idAtencion = $this->atencion->idAtencion;
        //         if( $oAtencionesHijoMadre->SeleccionarPorId($this->oDoAtencionesHijoMadre) == True){
        //             $this->oAtencionesHijoMadre->idAtencionMadre = $lnIdAtencionMadre;
        //             if( $oAtencionesHijoMadre->Modificar($this->oDoAtencionesHijoMadre) == True){
        //                 // ms_MensajeError = $oAtencionesHijoMadre->MensajeError: GoTo Terminar
        //             }
        //         }else{
        //             $this->oAtencionesHijoMadre->idAtencion = $this->atencion->IdAtencion;
        //             $this->oAtencionesHijoMadre->idAtencionMadre = $lnIdAtencionMadre;
        //             if( $oAtencionesHijoMadre->Insertar($this->oDoAtencionesHijoMadre) == True){
        //             }
        //         }
        //     }
        // }
    }

    public function agregarPaciente()
    {
        if(!$this->paciente->IdPaciente) {

            if( $this->historia->IdTipoNumeracion != sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual) {
                $this->historia->NroHistoriaClinica = HistoriaClinica::GenerarNroHistoria($this->historia->IdTipoNumeracion);
            }

            if(!$this->historia->NroHistoriaClinica){
                if( $this->historia->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada){
                    dd("No se pudo generar el nro de de historia clinica reciclada", "AdmisionHospAgregar");
                }
            }

            // 'Agregar paciente
            $this->paciente->IdTipoNumeracion = $this->historia->IdTipoNumeracion;
            $this->paciente->NroHistoriaClinica = $this->historia->NroHistoriaClinica;
            $this->paciente->save();

            // 'Agregar historia clinica (Si es historia definitiva)
            $this->historia->IdPaciente = $this->paciente->IdPaciente;
            $this->historia->NroHistoriaClinica = $this->paciente->NroHistoriaClinica;

            if( in_array($this->historia->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])){
                $this->historia->save();
                // dd($this->historia->toArray());
            }
        }else{
            // dd('agregarPaciente() > actualizar paciente');
            // 'Paciente antiguo
            // 'Agregar historia clinica (Si es tenia historia temporal y ahora tiene historia definitiva)
            $pacienteAnterior = Paciente::find($this->paciente->IdPaciente);
            $lIdTipoNumeracionAnterior = $pacienteAnterior->IdTipoNumeracion;
            $lIdHistoriaAnterior = $pacienteAnterior->NroHistoriaClinica;

            if( !in_array($lIdTipoNumeracionAnterior, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])){

                // 'Si era temporal y ahora es definitiva => Genera y agrega la historia
                if( in_array($this->historia->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])){
                    if($this->historia->IdTipoNumeracion != sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual){
                        $this->historia->NroHistoriaClinica = HistoriaClinica::GenerarNroHistoria($this->paciente->IdTipoNumeracion);
                    }

                    if(!$this->historia->NroHistoriaClinica){
                        if( $this->historia->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada){
                            dd("No se pudo generar el nro de de historia clinica reciclada", "AdmisionHospAgregar");
                        }
                    }

                    $this->paciente->NroHistoriaClinica = $this->historia->NroHistoriaClinica;

                    $this->historia->NroHistoriaClinicaAnterior = $lIdHistoriaAnterior;
                    $this->historia->IdTipoNumeracionAnterior = $lIdTipoNumeracionAnterior;
                    // if( Not oHistoria.Insertar(oDoHistoria) Then
                    //     bProcesoOK = False: ms_MensajeError = oHistoria.MensajeError: GoTo Terminar
                    // End If
                }
            }

            $error = $this->paciente->verificarRepetidos();
            if($error==null){
                $this->paciente->save();
                $this->historia->save();
            }else{
                throw new \Exception($error, 500);
            }
        }

    }

    public function agregarEstancia()
    {
        dd($this->ocupaciones);
        // $this->agregarEstanciaHospitalaria();
        // if( Not oEstanciaHospitalaria.ActualizarEstanciaHospitalaria(oOcupaciones, oDoAtencion) Then
        //     bProcesoOK = False: ms_MensajeError = oEstanciaHospitalaria.MensajeError: GoTo Terminar
        // End If
    }

    public function agregarCausaEM()
    {
        if( $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios || $this->IdTipoServicio == sghTipoServicio::sghEmergenciaObservacion){
            $this->atencionEmergencia->IdAtencion = $this->atencion->IdAtencion;
            $this->atencionEmergencia->save();
            // dd('atencionEmergencia', $this->atencionEmergencia->toArray());
        }
    }

    public function agregarSoloParaEmergencia()
    {
        if( $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios) {
            // Dim lnIdServicio As Long
            // Dim lnPrecioUnitario As Double
            $catalogoServicioHosp = new FinanciamientoCatalogoServicio();
            $lnIdtipoFinanciamiento = null;
            $lnIdFuenteFinanciamiento = null;

            $IdServicio = ReglasFacturacion::ObtenerCodigoDeConsultaDeEmergencia();

            if($IdServicio > 0) {

                $lnPrecioUnitario = 0;
                $catalogoServicioHosp->PrecioUnitario = 0;
                $lnIdtipoFinanciamiento = $this->atencion->IdFormaPago;
                $lnIdFuenteFinanciamiento = $this->atencion->idFuenteFinanciamiento;

                // dd($lnIdtipoFinanciamiento, $lnIdFuenteFinanciamiento);
                $catalogoServicioHosp = ReglasFacturacion::CatalogoServiciosHospSeleccionarPorId($IdServicio, $lnIdtipoFinanciamiento);


                if( $catalogoServicioHosp->PrecioUnitario == 0 && $catalogoServicioHosp->SeUsaSinPrecio == false){
                    $lcCodigoNombre = ReglasComunes::DevuelveNombreMedicamentoOServicioSegunId($IdServicio, sghTipoProducto::sghServicio);
                    throw new \Exception("Tiene problemas con el ID SERVICIO: " . $lcCodigoNombre . " para el PRODUCTO/PLAN: " . $this->atencion->IdFormaPago ."...consulte al ADMINISTRADOR DEL SISTEMA....");
                }else{
                    $lnPrecioUnitario = $catalogoServicioHosp->PrecioUnitario;
                }

                // 'if( lnPrecioUnitario > 0 Then
                // 'Crear orden de servicio
                $factOrdenServicio = new FactOrdenServicio();
                // Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos

                $now = nowDB();

                $factOrdenServicio->FechaCreacion = $now;
                $factOrdenServicio->IdCuentaAtencion = $this->atencion->IdCuentaAtencion;
                $factOrdenServicio->IdServicioPaciente = $this->atencion->idServicioIngreso;
                $factOrdenServicio->IdEstadoFacturacion = 1;               //'Registrado
                $factOrdenServicio->idPaciente = $this->atencion->IdPaciente;
                $factOrdenServicio->IdPuntoCarga = 10;                      //'Admision de emergencia
                $factOrdenServicio->idTipoFinanciamiento = $lnIdtipoFinanciamiento;
                $factOrdenServicio->idFuenteFinanciamiento = $lnIdFuenteFinanciamiento;
                $factOrdenServicio->IdUsuario = auth()->id();
                $factOrdenServicio->FechaDespacho = $now;
                $factOrdenServicio->IdUsuarioDespacho = auth()->id();
                // $factOrdenServicio = $factOrdenServicio->insertar();
                $factOrdenServicio->save();


                $financiamientoGeneraPago = ReglasFacturacion::TiposFinanciamientoGeneraReciboPago($lnIdtipoFinanciamiento);

                $factOrdenServicioPago = new FactOrdenServicioPago();
                if($financiamientoGeneraPago == true){
                    // '***********Contado ***********
                    $factOrdenServicioPago->FechaCreacion = $factOrdenServicio->FechaCreacion;
                    $factOrdenServicioPago->IdEstadoFacturacion = 1;   //'Registrado
                    $factOrdenServicioPago->idOrden = $factOrdenServicio->IdOrden;
                    $factOrdenServicioPago->IdUsuario = auth()->id();
                    $factOrdenServicioPago->ImporteExonerado = 0; //NOTE: propio ya que no permite nulos
                    $factOrdenServicioPago->save();
                    // dd('factOrdenServicioPago', $factOrdenServicioPago->toArray());
                }

                // 'Despachos
                $facturacionServicioDesp = new FacturacionServicioDespacho();
                if( $financiamientoGeneraPago == false){
                    $lnPrecioUnitario = 0;
                    $catalogoServicioHosp->PrecioUnitario = 0;
                    $catalogoServicioHosp = ReglasFacturacion::CatalogoServiciosHospSeleccionarPorId($IdServicio, $lnIdtipoFinanciamiento);
                    $lnPrecioUnitario = $catalogoServicioHosp->PrecioUnitario;
                }
                $facturacionServicioDesp->Cantidad = 1;
                $facturacionServicioDesp->idOrden = $factOrdenServicio->IdOrden;    //PK
                $facturacionServicioDesp->IdProducto = $IdServicio;                 //PK
                $facturacionServicioDesp->Precio = $lnPrecioUnitario;
                $facturacionServicioDesp->Total = $lnPrecioUnitario;
                // $facturacionServicioDesp->idReceta = 0; //NOTE: no tiene version db jaen
                $facturacionServicioDesp->save();
                // dd('saved', $facturacionServicioDesp->toArray());

                // 'Crear Detalle de servicio
                if( $financiamientoGeneraPago == true){
                    // '***********Contado ***********
                    $facturacionServicioPago = new FacturacionServicioPago();
                    $facturacionServicioPago->Cantidad = 1;
                    $facturacionServicioPago->idOrdenPago = $factOrdenServicioPago->idOrdenPago;    //PK
                    $facturacionServicioPago->idProducto = $IdServicio;                             //PK
                    $facturacionServicioPago->Precio = $lnPrecioUnitario;
                    $facturacionServicioPago->Total = $lnPrecioUnitario;
                    $facturacionServicioPago->save();
                    // dd('facturacionServicioPago', $facturacionServicioPago->toArray());
                }else{
                    // '***********Sis,Soat,exoneracion, convenio ***********
                    // FacturacionServicioFinanciamientos
                    $facturacionServicioFinanciamiento = new FacturacionServicioFinanciamiento();
                    $facturacionServicioFinanciamiento->CantidadFinanciada = 1;
                    $facturacionServicioFinanciamiento->FechaAutoriza = nowDB();
                    $facturacionServicioFinanciamiento->idOrden = $factOrdenServicio->IdOrden;          //PK
                    $facturacionServicioFinanciamiento->idProducto = $IdServicio;                       //PK
                    $facturacionServicioFinanciamiento->IdTipoFinanciamiento = $lnIdtipoFinanciamiento; //PK
                    $facturacionServicioFinanciamiento->IdUsuarioAutoriza = auth()->id();
                    $facturacionServicioFinanciamiento->PrecioFinanciado = $lnPrecioUnitario;
                    $facturacionServicioFinanciamiento->TotalFinanciado = $lnPrecioUnitario;
                    $facturacionServicioFinanciamiento->idFuenteFinanciamiento = $lnIdFuenteFinanciamiento;
                    $facturacionServicioFinanciamiento->save();
                    // dd('facturacionServicioFinanciamiento', $facturacionServicioFinanciamiento->toArray());
                }
            }
        }
    }

    public function agregarDiagnosticos()
    {
        // 'elimina todos los dx menos los de interconsultas
        AtencionDiagnostico::where('IdAtencion', $this->atencion->IdAtencion)->delete();
        foreach($this->diagnosticosIngreso as $key => $diagnostico)
        {
            $diagnostico->IdAtencion = $this->atencion->IdAtencion;
            $diagnostico->save();
            $this->diagnosticosIngreso[$key] = $diagnostico;
        }
    }

    public function agregarAtencion()
    {
        $this->atencion->idSunasaPacienteHistorico = $this->sunasaPacienteHistorico->idSunasaPacienteHistorico;
        $this->atencion->IdPaciente = $this->paciente->IdPaciente;
        $this->atencion->IdCuentaAtencion = $this->cuentaAtencion->IdCuentaAtencion;
        $this->atencion->save();
        Auditoria::AgregarV(auth()->id(), "A", $this->atencion->IdAtencion, "Atenciones", 0, 'browser', "");
        // dd('atencion', $this->atencion->toArray());
    }

    //TODO: Falta
    public function agregarPacienteSunasa()
    {
        $request = request();
        $this->sunasaPacienteHistorico =  $this->paciente->sunasaPacienteHistorico?? new SunasaPacienteHistorico();
        $this->sunasaPacienteHistorico->idPaciente = $this->paciente->IdPaciente;

        // dd($this->sunasaPacienteHistorico->toArray());

        // proviene del formulario sunasa que no existe todavia
        if($request['sunasa.NuevoSeguro']){

        }else {

        }
        // 'Sunasa
        // if( oDoSunasaPacientesHistoricos.NuevoSeguro = True Then
        //     oDoSunasaPacientesHistoricos.idPaciente = $paciente->idPaciente
        //     if( Not oSunasaPacientesHistoricos.Insertar(oDoSunasaPacientesHistoricos) Then
        //         bProcesoOK = False: ms_MensajeError = oSunasaPacientesHistoricos.MensajeError: GoTo Terminar
        //     End If
        // Else
        //     if( Not oSunasaPacientesHistoricos.Modificar(oDoSunasaPacientesHistoricos) Then
        //         bProcesoOK = False: ms_MensajeError = oSunasaPacientesHistoricos.MensajeError: GoTo Terminar
        //     End If
        // End If
    }

    public function agregarCuentaAtencion()
    {
        // 'Agregar cuenta atencion
        $this->cuentaAtencion->FechaCreacion = $this->atencion->FechaIngreso->format('d-m-Y') . " " . $this->atencion->HoraIngreso;
        $this->cuentaAtencion->IdPaciente = $this->paciente->IdPaciente;
        $this->cuentaAtencion->save();
    }


    // CARGAR DATOS FUNCIONES

    public function inicializarPrestamoAutomaticoEmerg()
    {
        $request = request();
        $pacienteNuevo = $request['PacienteNuevo']?? false;
        $this->historiaSolicitada = new HistoriaSolicitada();
        $this->historiaSolicitada->IdPaciente = $this->paciente->IdPaciente;
        $this->historiaSolicitada->FechaSolicitud = now()->format('d-m-Y');
        $this->historiaSolicitada->HoraSolicitud = now()->format('H:i');
        $this->historiaSolicitada->FechaRequerida = $this->atencion->FechaIngreso;
        $this->historiaSolicitada->HoraRequerida = $this->atencion->HoraIngreso;
        $this->historiaSolicitada->IdMotivo = 1;
        $this->historiaSolicitada->IdServicio = $this->atencion->IdServicioIngreso;
        $this->historiaSolicitada->Observacion = "ADMISION EMERGENCIA: " . ($pacienteNuevo? "PACIENTE NUEVO": "") . " Fecha Ingreso: ".$this->atencion->FechaIngreso;
        $this->historiaSolicitada->IdAtencion = $this->atencion->IdAtencion;
    }

    public function inicializarPrestamoAutomaticoHosp()
    {
        dd('implementar cuando es hospitalizacion');
        // oDOHistoriaSolicitada.idPaciente = oDOPaciente.idPaciente
        // oDOHistoriaSolicitada.fechaSolicitud = Format(Now, sighEntidades.DevuelveFechaSoloFormato_DMY)
        // oDOHistoriaSolicitada.horaSolicitud = Format(Now, "hh:mm")
        // oDOHistoriaSolicitada.fechaRequerida = oDoAtencion.FechaIngreso
        // oDOHistoriaSolicitada.horaRequerida = oDoAtencion.HoraIngreso
        // oDOHistoriaSolicitada.IdMotivo = 1
        // oDOHistoriaSolicitada.IdServicio = oDoAtencion.idServicioIngreso
        // oDOHistoriaSolicitada.IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
        // oDOHistoriaSolicitada.Observacion = "ADMISION HOSP: " + IIf(bPacienteNuevo, "PACIENTE NUEVO", "") + " Fecha Ingreso: " & oDoAtencion.FechaIngreso
        // oDOHistoriaSolicitada.idAtencion = oDoAtencion.idAtencion
        // Dim oBuscaHistoriaSolicitada As New SIGHNegocios.ReglasArchivoClinico
        // Dim oRsTmp As New ADODB.Recordset
        // Set oRsTmp = oBuscaHistoriaSolicitada.HistoriasSolicitadasSeleccionarPorIdAtencion(oDoAtencion.idAtencion)
        // If oRsTmp.RecordCount > 0 Then
        //     oDOHistoriaSolicitada.IdHistoriaSolicitada = oRsTmp.Fields!IdHistoriaSolicitada
        // End If
        // Set oRsTmp = Nothing
        // Set oBuscaHistoriaSolicitada = Nothing
    }

    public function cargarDatosDiagnosticos($tipoDiagnostico, &$diagnosticos)
    {
        $rows = request()->DiagnosticosIngreso;
        if(isset($rows[0])) {
            foreach($rows as $index => $row)
            {
                if($index==0) {
                    // Para el primero
                    if( count($diagnosticos) < 1 || (count($diagnosticos) > 0 && $tipoDiagnostico == sghTiposDiagnostico::sghHospitalizacionEgreso) ){
                        $diagnostico = new AtencionDiagnostico();
                        // $diagnostico->IdAtencionDiagnostico = 0; // manage eloquent
                        $diagnostico->IdAtencion = $this->atencion->IdAtencion;
                        $diagnostico->IdDiagnostico = $row["IdDiagnostico"];
                        $diagnostico->IdClasificacionDx = $tipoDiagnostico;
                        $diagnostico->IdSubclasificacionDx = $row['IdTipoDiagnostico']?? null; //NOTE: "cmbIdTipoDiagnosticoE" no exite en version jaen
                        $diagnostico->labConfHIS = $row['labConfHIS']?? null; //NOTE: "cmbLabHis" no existe en version jaen

                        // idOrdenDx no existe columna en db jaen
                        // $diagnostico->idOrdenDx = $row['idordenDx']?? 0;    //NOTE: "mo_cmbIdTipoDiagnostico" no existe en version jaen
                        $diagnosticos[] = $diagnostico;
                    }
                }else {
                    // Para los siguientes
                    $diagnostico = new AtencionDiagnostico();
                    $valido = 1;

                    foreach ($diagnosticos as $key => $diag) {
                        $nameList = $diag->IdDiagnostico;
                        if( $row["IdDiagnostico"]== $nameList) {
                            $valido = 0;
                        }
                    }

                    if( $valido == 1){
                        // $diagnostico->IdAtencionDiagnostico = 0; // manage eloquent
                        $diagnostico->IdAtencion = $this->atencion->IdAtencion;
                        $diagnostico->IdDiagnostico = $row["IdDiagnostico"];
                        $diagnostico->IdClasificacionDx = $tipoDiagnostico;
                        $diagnostico->IdSubclasificacionDx = $row['IdTipoDiagnostico']?? null;
                        $diagnostico->labConfHIS = $row['labConfHIS']?? "";
                        // $diagnostico->idOrdenDx = $row['idordenDx']?? "3";
                        $diagnosticos[] = $diagnostico;
                    }
                }
            }

        }
        return $diagnosticos;
    }

    public function cargarDatosTransferencia(
        EstanciaHospitalaria $ocupacionIngreso,
        $fechaEgreso = null,
        string $horaEgreso,
        int $llegoServicioIngreso,
        int $llegoAlServicioTransferido,
        int $secuenciaTransferido,
        int $camaAlServicioTransferido,
        int $idCamaEgreso
    )
    {
        // Me.ucTransferenciasDetalleDiag1.IdUsuario = ml_IdUsuario



        // CARGA DATOS DE LAS OCUPACIONES
        $this->ocupacionCamas = [];

        $secuencia = 1;

        dd('cargarDatosTransferencia');

        $ocupacion = new EstanciaHospitalaria();
        $ocupacion = $ocupacionIngreso;
        $ocupacion->IdEstanciaHospitalaria = 0;
        $ocupacion->Secuencia = $secuencia;
        $ocupacion->FechaDesocupacion = 0;
        $ocupacion->HoraDesocupacion = "";
        $ocupacion->IdUsuarioAuditoria = auth()->id();
        $ocupacion->DiasEstancia = 0;
        $ocupacion->IdFacturacionServicio = 0;
        $ocupacion->LlegoAlServicio = $llegoServicioIngreso;

        $this->ocupacionCamas[] = $ocupacion;

        $ocupacionAnterior = $ocupacion;

        $transferencias = request()->transferencias;

        if( isset($transferencias[0]) ){

            foreach( $transferencias as $row) {

                $secuencia = $secuencia + 1;

                $ocupacionAnterior->FechaDesocupacion = $row['FechaOcupacion'];
                $ocupacionAnterior->HoraDesocupacion = $row['HoraOcupacion'];

                // TODO: calcular tiempo de ocupacion
                // $ocupacionAnterior->DiasEstancia = Format(DateDiff("h", CDate(Format(ocupacionAnterior.FechaOcupacion, sighEntidades.DevuelveFechaSoloFormato_DMY) + " " + Format(ocupacionAnterior.HoraOcupacion, "hh:nn")), CDate(Format(ocupacionAnterior.FechaDesocupacion, sighEntidades.DevuelveFechaSoloFormato_DMY) + " " + Format(ocupacionAnterior.HoraDesocupacion, "hh:nn"))) / 24, "#0.000")

                $ocupacion = new EstanciaHospitalaria();
                $ocupacion->IdEstanciaHospitalaria = 0;
                $ocupacion->IdAtencion = 0; //'Me.IdAtencion
                $ocupacion->IdServicio = $row['IdServicio'];
                $ocupacion->IdMedicoOrdena = $row['IdMedicoOrdena'];
                $ocupacion->idMedicoOrdenaOrigen = $row['idMedicoOrdenaOrigen']?? 0;
                // 'carlos ramirez 05092016
                $ocupacion->IdDiagnosticoTrasferencia = $row['IdDiagnostico']?? 0;
                // 'fin carlos 05092016
                $ocupacion->Secuencia = $secuencia;
                $ocupacion->FechaOcupacion = $row['FechaOcupacion'];
                $ocupacion->HoraOcupacion = $row['HoraOcupacion'];
                $ocupacion->FechaDesocupacion = 0;
                $ocupacion->HoraDesocupacion = "";
                $ocupacion->idCama = $row['idCama']?? 0;
                $ocupacion->IdFacturacionServicio = 0;
                $ocupacion->IdUsuarioAuditoria = auth()->id();
                $ocupacion->DiasEstancia = 0;
                if( $secuenciaTransferido == $secuencia){
                    $ocupacion->LlegoAlServicio == $llegoAlServicioTransferido;
                    $ocupacion->idCama = $camaAlServicioTransferido;
                }else{
                    $ocupacion->LlegoAlServicio = $row['LlegoAlServicio']?? 0;
                }

                $ocupacionCamas[] = $ocupacion;
                $ocupacionAnterior = $ocupacion;
            }

        }

        if( $idCamaEgreso > 0){
            $ocupacionAnterior->idCama = $idCamaEgreso;
        }
        $ocupacionAnterior->FechaDesocupacion = $fechaEgreso;
        $ocupacionAnterior->HoraDesocupacion = $horaEgreso;
        if($ocupacionAnterior->FechaDesocupacion !=null) {
            $fechaHoraOcupacion = $ocupacionAnterior->FechaOcupacion->format('d-m-Y').' '.$ocupacionAnterior->HoraOcupacion;
            $fechaHoraDesocupacion = $ocupacionAnterior->FechaDesocupacion->format('d-m-Y').' '.$ocupacionAnterior->HoraDesocupacion;
            $ocupacionAnterior->DiasEstancia = $fechaHoraDesocupacion - $fechaHoraOcupacion;
            // $ocupacionAnterior->DiasEstancia = Format(
            //     DateDiff("h",
            //         CDate(Format(ocupacionAnterior.FechaOcupacion, sighEntidades.DevuelveFechaSoloFormato_DMY) + " " + Format(ocupacionAnterior.HoraOcupacion, "hh:nn")),
            //         CDate(Format(ocupacionAnterior.FechaDesocupacion, sighEntidades.DevuelveFechaSoloFormato_DMY) + " " + Format(ocupacionAnterior.HoraDesocupacion, "hh:nn"))) / 24,
            //         "#0.000"
            //         )
        }

    }

    public function cargarAtencionEmergencia()
    {
        $request = request();
        $this->atencionEmergencia = new AtencionEmergencia();
        $this->atencionEmergencia->IdAtencion = $request['IdAtencion'];
        // $this->atencionEmergencia->IdAtencionEmergencia = $request['IdAtencionEmergencia']; //NOTE: auto insert laravel
        $this->atencionEmergencia->IdCausaExternaMorbilidad = $request['causas.IdCausaExternaMorbilidad'];
        $this->atencionEmergencia->IdClaseAccidente = $request['causas.IdClaseAccidente'];
        $this->atencionEmergencia->IdGrupoOcupacionalALAB = $request['causas.IdGrupoOcupacionalALAB'];
        $this->atencionEmergencia->IdLugarEvento = $request['causas.IdLugarEvento'];
        $this->atencionEmergencia->IdPosicionLesionadoALAB = $request['causas.IdPosicionLesionadoALAB'];
        $this->atencionEmergencia->IdRelacionAgresorVictima = $request['causas.IdRelacionAgresorVictima'];
        $this->atencionEmergencia->IdSeguridad = $request['causas.IdSeguridad'];
        $this->atencionEmergencia->IdTipoAgenteAGAN = $request['causas.IdTipoAgenteAGAN'];
        $this->atencionEmergencia->IdTipoEvento = $request['causas.IdTipoEvento'];
        $this->atencionEmergencia->IdTipoTransporte = $request['causas.IdTipoTransporte'];
        $this->atencionEmergencia->IdTipoVehiculo = $request['causas.IdTipoVehiculo'];
        $this->atencionEmergencia->IdUbicacionLesionado = $request['causas.IdUbicacionLesionado'];

        $this->atencionEmergencia->idEstadoLlegada = $request['registro.idEstadoLlegada']; //NOTE: propio
        $this->atencionEmergencia->comoLlego = $request['registro.comoLlego']; //NOTE: propio
        $this->atencionEmergencia->tipoAtencion = $request['registro.tipoAtencion'];

        dd($this->atencionEmergencia->toArray());



        // 'PJLLE 20022017 (columnas no existe en version jaen: esto se usa en la anmnesis)
        // .TiempoEnfermedad = Me.txtTE.Text
        // .MotivoConsulta = Me.txtMC.Text
        // .Relato = Me.txtRE.Text
        // .Antecedentes = Me.txtAN.Text
        // .EFGeneral = Me.txtGE.Text
        // .EFRespiratorio = Me.txtRES.Text
        // .EFCardiovascular = Me.txtCA.Text
        // .EFAbdomen = Me.txtAB.Text
        // .EFNeurologico = Me.txtNE.Text
        // .EFGenitorurinario = Me.txtGEN.Text
        // .EFLocomotor = Me.txtLO.Text
        // .EFOtros = Me.txtOT.Text
        // .Evolucion = Me.txtEvolucion.Text
    }

    public function cargarDatosDiagnosticoComplicaciones()
    {
        $request = request();
        $this->ocupacionIngreso = new EstanciaHospitalaria();
        $this->ocupacionIngreso->IdServicio = $request['registro.IdServicioIngreso'];
        $this->ocupacionIngreso->IdMedicoOrdena = $request['registro.IdMedicoIngreso'];
        $this->ocupacionIngreso->FechaOcupacion = $request['registro.FechaIngreso'];
        $this->ocupacionIngreso->HoraOcupacion = $request['registro.HoraIngreso'];
        $this->ocupacionIngreso->IdCama = $request['registro.IdCamaIngreso'];
    }

    public function completarDatosAtencion()
    {
        $request = request();
        $this->atencionDatosAdicionales = new AtencionDatosAdicionales();

        // IdMedicoRespNacimiento solo en version actualizada tab: 2.5 Nacimientos
        $this->atencionDatosAdicionales->IdMedicoRespNacimiento = $request['txtIdMedicoNacimiento'];

        $this->atencionDatosAdicionales->IdTipoReferenciaOrigen = $request['referencia.IdTipoReferenciaOrigen'];

        if($this->atencionDatosAdicionales->IdTipoReferenciaOrigen==1){
            $this->atencionDatosAdicionales->IdEstablecimientoOrigen = $request['referencia.IdEstablecimientoOrigen'];
            $this->atencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = 0;
        }else{
            $this->atencionDatosAdicionales->IdEstablecimientoOrigen = 0;
            $this->atencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = $request['referencia.IdEstablecimientoOrigen'];
        }

        // '.IdTipoReferenciaDestino = Val(mo_cmbIdTipoReferenciaDestino.BoundText)
        if( $this->atencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen == 1){
            //  '.IdEstablecimientoDestino = Val(Me.txtIdEstablecimientoDestino.Tag)
            //  '.IdEstablecimientoNoMinsaDestino = 0
        }else{
            //  '.IdEstablecimientoDestino = 0
            //  '.IdEstablecimientoNoMinsaDestino = Val(Me.txtIdEstablecimientoDestino.Tag)
        }

        $this->atencionDatosAdicionales->RecienNacido = $request['registro.RecienNacido'];

        // '.TieneNecropsia = IIf(Me.chkSeRealizoNecropsia.Value, True, False)
        $this->atencionDatosAdicionales->HuboInfeccionIntraHospitalaria = false;
        $this->atencionDatosAdicionales->NroReferenciaOrigen = $request['referencia.NroReferenciaOrigen']; //propio
        $this->atencionDatosAdicionales->referenciaOservicio = $request['referencia.referenciaOservicio']; //propio

        // '.NroReferenciaDestino = txtReferenciaD.Text

        $this->atencionDatosAdicionales->DireccionDomicilio = $request['paciente.ubigeo.DireccionDomicilio'];
        $this->atencionDatosAdicionales->NombreAcompaniante = $request['registro.NombreAcompaniante'];

        if( $this->miOpcion == sghOpciones::sghAgregar || $this->miOpcion == sghOpciones::sghModificar){
           if( $request['financiamiento.IdFuenteFinanciamiento'] == sghFuenteFinanciamiento::sghFFSIS) {
                // dd('verificcar financiamiento sis');
                $lnAfiliacionSIS4 = null;
                $lcSIScodigo = null;
                $lcCodigoEstablecimientoAdscripcionSIS = null;



                $sisFiliacion = ReglasSISgalenhos::SisFiliacionesDevuelveKEY(
                    $this->paciente->ApellidoPaterno,
                    $this->paciente->ApellidoMaterno,
                    $this->paciente->PrimerNombre,
                    $this->paciente->FechaNacimiento);

                if($sisFiliacion){
                    // dd('sisFiliacion', $sisFiliacion->toArray());
                    $lnAfiliacionSIS4 = $sisFiliacion->idSiasis;
                    $lcSIScodigo = $sisFiliacion->Codigo;
                    $lcCodigoEstablecimientoAdscripcionSIS = substr('00000'.$sisFiliacion->CodigoEstablAdscripcion, -5);
                }

                // dd('AdmisionEmergenciaAgregar.php > completarDatosAtencion() analizar cuando financiamineto es SIS');
                if( 'lnAfiliacionSIS4' == 0 || 'lcCodigoEstablecimientoAdscripcionSIS' == ""){
                //    mo_ReglasSISgalenhos.SisFiliacionesDevuelveKEY lnAfiliacionSIS4, lcSIScodigo, _
                //                         mo_Pacientes.ApellidoPaterno, mo_Pacientes.ApellidoMaterno, _
                //                         mo_Pacientes.PrimerNombre, mo_Pacientes.FechaNacimiento, _
                //                         lcCodigoEstablecimientoAdscripcionSIS
                }

                $this->atencionDatosAdicionales->IdSiaSis = $lnAfiliacionSIS4;
                // 'if( wxParametro302 = "S" Then
                    //TODO: este procedimiento no existe en la version anterior
                    // $row = Procedure::ObtenerCodPrestacion($request['registroIdServicioIngreso'], $this->atencion->IdAtencion)[0]?? null;
                    $row = null; //dev
                    if( $row ){
                    //    '.FuaCodigoPrestacion = Me.ucSISfuaCodPrestacion1.CodigoPrestacion
                        $this->atencionDatosAdicionales->FuaCodigoPrestacion = $row->FuaCodigoPrestacion;
                    }else{
                        $this->atencionDatosAdicionales->FuaCodigoPrestacion = "";
                    }
                // 'End If

                //propio
                $this->atencionDatosAdicionales->FuaCodigoPrestacion = $request['financiamiento.CodigoPrestacion'];
                // dd($this->atencionDatosAdicionales->FuaCodigoPrestacion);
                $this->atencionDatosAdicionales->SisCodigo = $lcSIScodigo;
                // dd($this->atencionDatosAdicionales->toArray());
           }else{
                $this->atencionDatosAdicionales->IdSiaSis = 0;
                $this->atencionDatosAdicionales->FuaCodigoPrestacion = "";
                $this->atencionDatosAdicionales->SisCodigo = "";
           }
        }
        // '.Observacion
    }

    public function cargarDatosPaciente()
    {
        $request = request();

        $IdPaciente = $request['paciente.datos.IdPaciente'];

        $this->paciente = $IdPaciente? Paciente::find($IdPaciente): new Paciente();

        // $this->paciente->IdPaciente = $request['paciente.datos.IdPaciente']; // auto insert eloquent
        $this->paciente->ApellidoPaterno = $request['paciente.datos.ApellidoPaterno'];
        $this->paciente->ApellidoMaterno = $request['paciente.datos.ApellidoMaterno'];
        $this->paciente->PrimerNombre = $request['paciente.datos.PrimerNombre'];
        $this->paciente->SegundoNombre = $request['paciente.datos.SegundoNombre'];
        $this->paciente->TercerNombre = $request['paciente.datos.TercerNombre'];

        if($fechaNac = $request['paciente.datos.FechaNacimiento']){
            $horaNac = $request['paciente.datos.HoraNacimiento'];
            $this->paciente->FechaNacimiento = $horaNac? $fechaNac.' '.$horaNac: $fechaNac;
        }else{
            $this->paciente->FechaNacimiento = 0;
        }

        $this->paciente->NroDocumento = $request['paciente.historia.NroDocumento'];
        $this->paciente->Telefono = $request['paciente.datos.Telefono'];
        $this->paciente->NroHistoriaClinica = $request['paciente.historia.NroHistoriaClinica'];
        $this->paciente->DireccionDomicilio = $request['paciente.ubigeo.DireccionDomicilio'];
        $this->paciente->IdTipoSexo = $request['paciente.datos.IdTipoSexo'];

        $this->paciente->IdProcedencia = $request['paciente.datos.IdProcedencia'];
        $this->paciente->IdGradoInstruccion = $request['paciente.datos.IdGradoInstruccion'];
        $this->paciente->IdEstadoCivil = $request['paciente.datos.IdEstadoCivil'];

        $this->paciente->IdDocIdentidad = $request['paciente.historia.IdDocIdentidad'];
        $this->paciente->IdTipoOcupacion = $request['paciente.datos.IdTipoOcupacion'];

        $this->paciente->IdPaisNacimiento = $request['paciente.ubigeo.IdPaisNacimiento'];
        $this->paciente->IdDistritoNacimiento = $request['paciente.ubigeo.IdDistritoNacimiento'];
        $this->paciente->IdCentroPobladoNacimiento = $request['paciente.ubigeo.IdCentroPobladoNacimiento'];
        $this->paciente->IdPaisDomicilio = $request['paciente.ubigeo.IdPaisDomicilio'];
        $this->paciente->IdDistritoDomicilio = $request['paciente.ubigeo.IdDistritoDomicilio'];
        $this->paciente->IdCentroPobladoDomicilio = $request['paciente.ubigeo.IdCentroPobladoDomicilio'];
        $this->paciente->IdPaisProcedencia = $request['paciente.ubigeo.IdPaisProcedencia'];
        $this->paciente->IdDistritoProcedencia = $request['paciente.ubigeo.IdDistritoProcedencia'];
        $this->paciente->IdCentroPobladoProcedencia = $request['paciente.ubigeo.IdCentroPobladoProcedencia'];

        $this->paciente->NombrePadre = $request['paciente.datos.NombrePadre'];
        $this->paciente->NombreMadre = $request['paciente.datos.NombreMadre']; //TODO: no existe: poner el nombre del tutor
        $this->paciente->IdTipoNumeracion = $request['paciente.historia.IdTipoNumeracion'];

        $this->paciente->Autogenerado = $this->paciente->makeAutogenerado();

        $this->paciente->Observacion = $request['paciente.datos.Observacion'];

        if( $request['paciente.datos.FichaFamiliar1'] && $request['paciente.datos.FichaFamiliar2'] && $request['paciente.datos.FichaFamiliar3']){
            $this->paciente->FichaFamiliar = $request['paciente.datos.FichaFamiliar1'].'-'.$request['paciente.datos.FichaFamiliar2'].'-'.$request['paciente.datos.FichaFamiliar3'];
        }

        $this->paciente->IdEtnia = $request['paciente.datos.IdEtnia'];
        $this->paciente->IdIdioma = $request['paciente.datos.IdIdioma'];
        $this->paciente->IdEtnia = $request['paciente.datos.IdEtnia'];

        $this->paciente->UsoWebReniec = $request['paciente.datos.UsoWebReniec']; // TODO: no usuado
        $this->paciente->Email = $request['paciente.datos.Email'];
        $this->paciente->NroOrdenHijo = $request['paciente.datos.NroOrdenHijo'];
        $this->paciente->madreTipoDocumento = $request['paciente.tutor.TutorTipoDocumento'];
        $this->paciente->madreDocumento = $request['paciente.tutor.TutorDocumento'];
        $this->paciente->madreApellidoPaterno = $request['paciente.tutor.TutorApellidoPaterno'];
        $this->paciente->madreApellidoMaterno = $request['paciente.tutor.TutorApellidoMaterno'];
        $this->paciente->madrePrimerNombre = $request['paciente.tutor.TutorPrimerNombre'];
        $this->paciente->madreSegundoNombre = $request['paciente.tutor.TutorSegundoNombre'];

            // if( mi_Opcion <> sghAgregar Then
            //     .UsoWebReniec = lbUsoWebReniec_SinMostrar
            //     .FactorRh = lcFactorRh_SinMostrar
            //     .GrupoSanguineo = lcGrupoSanguineo_SinMostrar
            // End If
            // if( fraSector.Enabled = True Then
            //     .sector = txtSector.Text
            //     .sectorista = Val(txtSectorista.Text)
            // End If

            // ActualizaTipoYnroDocumentoDelPaciente oDOPaciente

        //  CARGA DATOS DE LA HISTORIA CLINICA
        $this->historia = $this->paciente->historia?? new HistoriaClinica();
        $this->historia->NroHistoriaClinica = $request['paciente.historia.NroHistoriaClinica'];
        $this->historia->FechaCreacion = $request['paciente.historia.FechaCreacion'];
        $this->historia->IdTipoNumeracion = $request['paciente.historia.IdTipoNumeracion'];
        $this->historia->FechaPasoAPasivo = 0;
        $this->historia->IdEstadoHistoria = 1;
        $this->historia->IdPaciente = $request['paciente.datos.IdPaciente'];
        $this->historia->IdTipoHistoria = 1;


        // CARGAR PACIENTE DATOS ADICIONALES
        $this->pacienteDatosAdd = $this->paciente->datosAdicionales?? new PacienteDatosAdd();
        $this->pacienteDatosAdd->idPaciente = $request['paciente.datos.IdPaciente'];
        $this->pacienteDatosAdd->FNacimientoCalculada = false; // TODO: 'IIf(chkSinFechaNacimiento.Value = 1, True, False)';
    }

    public function cargarDatosAtencion()
    {
        $request = request();
        $this->atencion = new Atencion();

        // $this->atencion->IdAtencion = $request['IdAtencion'];    // manage eloquent
        $this->atencion->IdEspecialidadMedico = $request['registro.IdEspecialidad'];
        $this->atencion->IdMedicoIngreso = $request['registro.IdMedicoIngreso'];
        $this->atencion->IdMedicoEgreso = 0;
        $this->atencion->IdServicioIngreso = $request['registro.IdServicioIngreso'];
        $this->atencion->IdOrigenAtencion = $request['registro.IdOrigenAtencion'];
        // $this->atencion->IdPaciente = ln_IdPac;
        $this->atencion->IdDestinoAtencion = 0;
        $this->atencion->HoraIngreso = $request['registro.HoraIngreso'];
        $this->atencion->FechaIngreso = $request['registro.FechaIngreso'];
        $this->atencion->fechaEgreso = null;
        $this->atencion->HoraEgreso = null;
        $this->atencion->IdTipoServicio = $request['registro.IdTipoServicio'];

        $this->atencion->Edad = $request['registro.Edad'];
        $this->atencion->IdTipoEdad = $request['registro.IdTipoEdad'];
        $this->atencion->IdPaciente = $request['paciente.datos.IdPaciente'];

        // 'Estos datos llenaran  en el modulo de registro de atenciones
        if( $request['PacienteNuevo'] ) {
            $this->atencion->IdTipoCondicionALEstab = sghTipoCondicion::sghTipoCondicionNuevo;
            $this->atencion->IdTipoCondicionAlServicio = sghTipoCondicion::sghTipoCondicionNuevo;
        }else{
            $_IdTipoCondicionALEstab = null;
            $_IdTipoCondicionAlServicio = null;


            $this->TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
                $_IdTipoCondicionALEstab,    //byRef
                $_IdTipoCondicionAlServicio, //byRef
                $this->atencion->FechaIngreso,
                $this->atencion->IdAtencion,
                $this->atencion->IdServicioIngreso,
                $this->atencion->IdPaciente
            );
            $this->atencion->IdTipoCondicionALEstab = $_IdTipoCondicionALEstab;
            $this->atencion->IdTipoCondicionAlServicio = $_IdTipoCondicionAlServicio;
        }

        //TODO: analizar
        // .idcondicionMAterna = CargaCondicionMaterna(chkGestante.Value, chkPuerpera.Value, chkNinguna.Value)

        $this->atencion->FechaEgresoAdministrativo = null;

        $this->atencion->HoraEgresoAdministrativo = null;
        $this->atencion->IdCamaIngreso = $request['registro.NroCamaIngreso'];

        //TODO: no usado aun
        if( $request['CamaTransfVisible'] == false){
            $this->atencion->IdCamaEgreso = $request['registro.NroCamaIngreso'];
        }else{
            $this->atencion->IdCamaEgreso = $request['registro.CamaTransf'];
        }

        $this->atencion->IdCondicionAlta = 0;
        if( $this->miOpcion == sghOpciones::sghModificar) {
            dd('AdmisionEmergenciaAgregar.php > cargarDatosAtencion() cuando es sghModificar');
            // if( lcUltimoCodigoDeServicioTransferido <> "" Then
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
        // if( Val(mo_cmbIdTipoGravedad.BoundText) = .IdTipoGravedad Then
        //     validaPrioridad = False
        // End If

        $this->atencion->IdTipoGravedad = $request['registro.IdTipoGravedad'];
        $this->atencion->IdFormaPago = $request['financiamiento.IdFormaPago'];            //'Tiposfinanciamiento-->Credito Hospitalario
        $this->atencion->idFuenteFinanciamiento = $request['financiamiento.IdFuenteFinanciamiento']; //'Fuentefinanciamiento-->Credito hospitalario;
        $this->atencion->IdEstadoAtencion = 1;

        if($this->miOpcion == sghOpciones::sghModificar){
            dd('AdmisionEmergenciaAgregar.php > cargarDatosAtencion() cuando es sghModificar --- getIdServicioUltimaTransferencia');
            if('Me.ucTransferenciasDetalleDiag1.getIdServicioUltimaTransferencia()' == 0){
                $this->atencion->IdServicioEgreso = $this->atencion->IdServicioIngreso;
            }
        }
    }

    public function cargarDatosCuentaAtencion()
    {

        $request = request();
        $this->cuentaAtencion = new CuentaAtencion();

        if($this->tipoAccionAdmision==sghTipoAccionEmergenciaYHospitalizacion::sghAdmisionNormal){

            if($this->miOpcion == sghOpciones::sghAgregar) {
                // $this->cuentaAtencion->IdCuentaAtencion = $request['IdCuentaAtencion']; //manage eloquent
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
                    // if( ml_TipoServicio = sghEmergenciaConsultorios Then
                    // Dim oDOServicioH1 As New doServicio
                    // Set oDOServicioH1 = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
                    // if( oDOServicioH1.esObservacionEmergencia = True Then
                    //     cuentaAtencion.IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
                    // Else
                    //     cuentaAtencion.IdEstado = 1
                    // End If
                    // Set oDOServicioH1 = Nothing
                    // Else
                    // cuentaAtencion.IdEstado = sghEstadoCuenta.sghNoLlegaAlServicioHospitalizado
                    // End If
                 } else if( $request->chkLlegoSSVisible == true) {
                    // if( chkLlegoSS.Value = 1 And txtCamaTransf.Text <> "" Then
                    // cuentaAtencion.IdEstado = sghEstadoCuenta.sghAbierto
                    // End If
                }
            }
        }
    }

    public function TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
        &$IdCondicionEstablecimiento,
        &$IdCondicionServicio,
        $FechaIngreso,
        $IdAtencion,
        $IdServicio,
        $IdPaciente
    )
    {

        // $atenciones = Procedure::TiposCondicionPacienteCondicionAlEstablecimientoYservicio('50439', '24-09-2022', '13');
        $atenciones = Procedure::TiposCondicionPacienteCondicionAlEstablecimientoYservicio($IdPaciente, Format($FechaIngreso, 'd-m-Y'), $IdAtencion);
        $atenciones = collect($atenciones);

        if($atenciones->count()==0){
            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionNuevo;
            $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
        }else{
            $atencionEstablecimiento = $atenciones->first();
            $atencionServicio = $atenciones->where('IdServicioIngreso', $IdServicio)->first();

            switch ($atencionEstablecimiento->IdTipoCondicionAlEstab) {
                case sghTipoCondicion::sghTipoCondicionNuevo:
                    switch ($atencionEstablecimiento->IdTipoCondicionAlServicio) {
                        case sghTipoCondicion::sghTipoCondicionNuevo:          //'N,N
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso) ) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionReingresante:   //'N,R
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }
                            } else {

                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;
                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionContinuador:    //'N,C
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                    }
                    break;
                case sghTipoCondicion::sghTipoCondicionReingresante:
                    switch ($atencionEstablecimiento->IdTipoCondicionAlServicio) {
                        case sghTipoCondicion::sghTipoCondicionNuevo:          //'R,N
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionReingresante:   //'R,R
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionContinuador:    //'R,C
                            $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                            if( $atencionServicio == null) {
                                $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                            } else {

                                if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                }
                            }
                            break;
                    }
                    break;
                case sghTipoCondicion::sghTipoCondicionContinuador:
                    switch ($atencionEstablecimiento->IdTipoCondicionAlServicio) {
                        case sghTipoCondicion::sghTipoCondicionNuevo:          //'C,N
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionReingresante:   //'C,R
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                }
                            }
                            break;
                        case sghTipoCondicion::sghTipoCondicionContinuador:    //'C,C
                            if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionContinuador;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            } else {
                                $IdCondicionEstablecimiento = sghTipoCondicion::sghTipoCondicionReingresante;

                                if( $atencionServicio == null) {
                                    $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionNuevo;
                                } else {

                                    if( Year($atencionEstablecimiento->FechaIngreso) == Year($FechaIngreso)) {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionContinuador;
                                    } else {
                                        $IdCondicionServicio = sghTipoCondicion::sghTipoCondicionReingresante;
                                    }
                                }
                            }
                            break;
                    }
                    break;
            }
        }
    }
}
