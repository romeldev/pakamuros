<?php

namespace App\SIGH\Negocios;

use App\Models\Diagnostico;
use App\SIGH\Models\Caja\ComprobantePago;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Episodio;
use App\SIGH\Models\Common\EpisodioDetalle;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\SIGHSis\ReglasFacturacion;
use Carbon\Carbon;
use sghComoSeTrabajaEnEstadoCuentaLosSeguros;
use sghEmergenciaConsultorios;
use sghEstadoCuenta;
use sghEstadoFacturacion;
use sghFuenteFinanciamiento;
use sghPuntosCargaBasicos;
use sghTipoFinanciamiento;
use sghTiposDiagnostico;
use sghTipoServicio;

class AltaAdmin {

    protected $atencion;

    public $request;

    function __construct($IdAtencion) {

        $this->atencion = Atencion::find($IdAtencion);

        $this->request = request();
    }

    public static function save($IdAtencion): Atencion
    {
        $alta = new AltaAdmin($IdAtencion);

        // CARGA DATOS DE LA CUENTA ATENCION
        $alta->saveCuenta();

        dd('aki');

        // CARGA DATOS DE LA CUENTA ATENCION
        $alta->saveAtencion();


        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO
        // $alta->saveAtencion();

        // CARGA DATOS DE DIAGNOSTICOS DE EGRESO

        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionEgreso, $alta->request->DiagnosticosEgreso);
        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionNacimiento, $alta->request->DiagnosticosNacimientos);
        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionComplicaciones, $alta->request->DiagnosticosComplicaciones);
        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionMortalidad, $alta->request->DiagnosticosMortalidad);

        // CARGA DATOS DE TRANSFERENCIAS
        $alta->updateEstanciaActual();

        // ACTUALIZAR DATOS
        $alta->modificarDatos();
        // $alta->saveEpisodio();

        return $alta->getAtencion();
    }

    public function ActualizarEstanciaHospitalaria($estancias)
    {
        $modificarEstancias = true;
        $registrarServicio = true;

        if(count($estancias)) {
            foreach($estancias as $estancia) {
                if( !!$estancia->IdFacturacionServicio) { // <>0
                    dd('no modifica');
                    $modificarEstancias = false;
                    break;
                }
                if( !$estancia->FechaOcupacion || !$estancia->FechaDesocupacion){
                    $registrarServicio = false;
                }
            }
        }else {
            return false;
        }

        // dd([
        //     'modificarEstancias' => $modificarEstancias,
        //     'registrarServicio' => $registrarServicio,
        // ]);

        if( $modificarEstancias ){
            // exec AtencionesEstanciaHospitalariaEliminaXidAtencion

            // NOTE: en el codigo original se elimina las estancias y luego se vuelve a crear
            // esta flujo no debe continuar asi ya que cambia los PK de la tabla estancias que
            // se usa para enlazar a las visitas medicas y recetas
            // $deletes = $this->atencion->estancias()->delete(); // NO USAR!!

            // 'Si es que ya se completaron todos las estancias, (el paciente ha sido dado de alta)
            if($registrarServicio) {
                // 'Crear orden de servicio
                $ordenServicio = new OrdenServicio();
                $ordenServicio->FechaCreacion = now();
                $ordenServicio->FechaModificacion = 0;
                $ordenServicio->FechaOrden = now();
                $ordenServicio->IdAtencion = $this->atencion->IdAtencion;
                $ordenServicio->IdOrden = 0;
                $ordenServicio->IdPuntoCarga = 8; //Servicios Hosp. y Emerg.
                $ordenServicio->IdUsuarioAuditoria = auth()->id();
                $ordenServicio->IdUsuarioCrea = auth()->id();

                // Inserta en la tabla de estancias y en FacturacionServicios
                // vb6: AgregarServicioyEstanciaHospitalaria()
                foreach($this->atencion->estancias as $estancia) {
                    if($servicio = $estancia->servicio) { //se verifica en base de datos la relacion
                        if($estancia->FechaHoraOcupacion && $estancia->FechaHoraDesocupacion) {
                            // $ordenServicio->IdOrden = oDoFactordenServicio.IdOrden
                            $ordenServicio->IdAtencion = $this->atencion->IdAtencion;
                            $ordenServicio->IdFacturacionServicio = 0;
                            $ordenServicio->idFuenteFinanciamiento = sghFuenteFinanciamiento::sghFFPaciente;
                            $ordenServicio->idTipoFinanciamiento = sghTipoFinanciamiento::sghPacienteNormal;
                            $ordenServicio->Cantidad = $estancia->DiasEstancia * 24;
                            $ordenServicio->idProducto = $servicio->IdProducto;
                            $ordenServicio->IdUsuarioAuditoria = auth()->id();
                            $ordenServicio->IdEstadoFacturacion = sghEstadoFacturacion::sghRegistrado;
                            $ordenServicio->FechaAutorizaPendiente = 0;
                            $ordenServicio->FechaAutorizaSeguro = 0;
                            $ordenServicio->IdCentroCosto = 0;
                            $ordenServicio->IdUsuarioAutorizaPendiente = 0;
                            $ordenServicio->IdUsuarioAutorizaSeguro = 0;
                            $ordenServicio->PrecioUnitario = 0;
                            $ordenServicio->TotalPorPagar = 0;
                            $ordenServicio->IdServicioInternamiento = $estancia->IdServicio;
                            $ordenServicio->IdPuntoCarga = 8;
                        }
                    }
                }

                dd('ordenServicio', $ordenServicio->toArray());
            }
        }

        dd('ActualizarEstanciaHospitalaria()', $estancias);
    }

    public function modificarDatos()
    {
        $this->saveEpisodio();

        // ModificarDatos = oDatosAltaMedica.AltaMedicaDatosAdicionalesAgregar(txtcuenta.Text, txtpronostico.Text, txtratamiento.Text, txtEnfermedadActual.Text, txtNroActaDef.Text)
        // ModificarDatos = mo_AdminAdmision.RegistrarCuentasEmerHosp(Me.idCuentaAtencion, Me.IdPaciente)


        // exec AtencionesDatosAdicionalesAltaInsertar
        $this->saveDatosAdicionalesAlta();

        // exec GenerarCuentasEmergHospi
        // $this->RegistrarCuentasEmerHosp(); //NOTE: no se ejecuta en emergencia


        // 'Chequea si hay Boleta  Activa, sino crear PAGO DE CONSULTA EMERGENCIA  (DEBB 27/04/2012)
        $IdServicio = Parametro::CodigoConsultaEmergencia();

        // CajaComprobantesPagoChequeaSiYaPago
        $boletaPagada = ComprobantePago::query()
            // ->where('IdCuentaAtencion', 362251)
            ->where('IdCuentaAtencion', $this->atencion->IdCuenta)
            ->where('IdEstadoComprobante', 4) //pagado
            ->whereHas('ordenServicioPago.servicioPagos', function($query) use($IdServicio) {
                return $query->where('idProducto', $IdServicio);
            })
            ->with(['ordenServicioPago.servicioPagos' => function($query) use($IdServicio) {
                return $query->where('idProducto', $IdServicio);
            }])
            ->get();

        if($boletaPagada->count() > 0) {
            $IdServicio = 0;
        }

        // 'Modificar atencion, cuenta (OK)

        // 'Eliminar Id paciente de las camas ocupadas (OK)

        // 'Agregar diagnosticos (OK)

        // 'Modificar estancias hospitalaria solo si la cuenta aun esta abierta (TODO: OK)
        if($this->atencion->cuenta->IdEstado==sghEstadoCuenta::sghAbierto || $this->atencion->cuenta->IdEstado==sghEstadoCuenta::sghConAltaMedica){
            // oEstanciaHospitalaria.ActualizarEstanciaHospitalaria(oOcupaciones, oDoAtencion)
            // TODO: Acualmete el codigo no causa efecto mas que regenerar las estancias (elimina y las vueve a crear)
            // las funciones relacionadas a la facturacion no estan persistiendo en db
            // $this->ActualizarEstanciaHospitalaria($this->atencion->estancias);
        }

        // 'Agregar nacimientos TODO: no diseñado aun



        // '***************Si el Paciente tiene ALTA MEDICA se genera
        // '***************un SERVICIO a su CUENTA por los 'DIAS DE ESTANCIA'

        if( $this->atencion->FechaEgreso) {
            // 'Desocupa cama
            $desocuparCama = $this->atencion->IdTipoServicio==sghTipoServicio::sghHospitalizacion? parametro(213): parametro(214);
            if($desocuparCama==1) {
                $camaDesocupada = Cama::desocupar($this->atencion->IdPaciente);
                // dd('camaDesocupada', $camaDesocupada->toArray());
            }

            // 'Genera Facturacion por ESTADIA
            $fechaEgresoMedicoAnterior = Carbon::parse('1900-01-01');

            if( $fechaEgresoMedicoAnterior != $this->atencion->FechaEgreso->format('Y-m-d')) {

                $lnDiasEstancia = 0;
                $lnHorasEstancia = 0;
                // Dim lcCodServicio As String
                $eliminaConsultaEmerg = false;
                $lnHorasEstancia = 16;
                $lcHoraEstanciaMax = 1; //TODO: buscar valor real (ejm: despues de la 1am se cuenta un dia mas)

                $lcHoraEstanciaMax = parametro(201);
                // 'Dias de Estancia

                // '19062017
                $lnDiasEstancia = $this->DiasDelPacienteEnHospitalizacionEmergencia1(
                    $this->atencion->FechaIngreso,
                    $this->atencion->HoraIngreso,
                    $this->atencion->FechaEgreso,
                    $this->atencion->HoraEgreso,
                    $lcHoraEstanciaMax
                );

                if($lnDiasEstancia==0) $lnDiasEstancia = 1;

                // 'Horas de Estancia
                $lnHorasEstancia = $this->HorasDelPacienteEnHospitalizacionEmergencia(
                    $this->atencion->FechaIngreso,
                    $this->atencion->HoraIngreso,
                    $this->atencion->FechaEgreso,
                    $this->atencion->HoraEgreso,
                );
                // dd($lnDiasEstancia, $lnHorasEstancia);

                // 'Codigo Servicio
                if( $this->atencion->IdTipoServicio == sghTipoServicio::sghHospitalizacion){
                    $lnIdServicio = parametro(202);
                }else if( $lnHorasEstancia < 12) { //'Emergencia Menor a 12 horas
                    $lnIdServicio = parametro(203);
                    // dd($lnIdServicio);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) { //'solo SOAT
                        $eliminaConsultaEmerg = true;
                    }
                 }else if( $lnHorasEstancia <= 24) {  //'Emergencia Entre 12 y 24 horas
                    $lnIdServicio = parametro(204);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) {  //'solo SOAT
                        $eliminaConsultaEmerg = true;
                    }
                }else {                               //'Emergencia >24 horas
                    $lnIdServicio = parametro(204);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) {  //'solo SOAT
                        $eliminaConsultaEmerg = true;
                    }
                }


                // if( $lnIdServicio > 0) {
                if( $lnIdServicio == 0) { // TODO: modev
                    // 'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion
                    // Set $ordenes = mo_ReglasFacturacion.FactOrdenServicioFiltraPorIdCuenta($this->atencion->IdCuentaAtencion);

                    $ordenes = $this->atencion->ordenesServicios()->whereHas('despacho')
                    ->with('despacho')
                    ->orderBy('IdOrden')
                    ->get();
                    // dd('ordenes', $ordenes->toArray());

                    if( $ordenes->count() > 0) {
                        foreach($ordenes as $orden) {
                            if($orden->IdPuntoCarga == 9){ //Tiempo de Internamiento
                                dd('implementar solo cuando es hospitalizacion');
                                // '**********solo Hospitalizacion
                                // oDoFactOrdenServ.idorden = $orden->idorden
                                // oDoFacturacionServicioFinanc.idorden = $orden->idorden
                                // oDoFacturacionServicioDesp.idorden = $orden->idorden
                                // Set oRsTmp1 = mo_ReglasFacturacion.FactOrdenServicioPagosSeleccionarPorIdOrden($orden->idorden, oConexion)
                                // If oRsTmp1.RecordCount > 0 Then
                                // If oRsTmp1.Fields!IdEstadoFacturacion = 1 Then
                                //         oDOFactOrdenServicioPagos.idorden = oRsTmp1.Fields!idorden
                                //         oDOFactOrdenServicioPagos.idOrdenPago = oRsTmp1.Fields!idOrdenPago
                                //         oDoFacturacionServicioPagos.idOrdenPago = oRsTmp1.Fields!idOrdenPago
                                //         If Not oFacturacionServicioPagos.Eliminar(oDoFacturacionServicioPagos) Then
                                //         bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                                //         End If
                                //         If Not oFactServicioPagos.Eliminar(oDOFactOrdenServicioPagos) Then
                                //         bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
                                //         End If
                                // End If
                                // End If
                                // oDoFacturacionServicioFinanc.IdUsuarioAuditoria = $this->atencion->IdUsuarioAuditoria
                                // If Not oFacturacionServicioFinan.Eliminar(oDoFacturacionServicioFinanc) Then
                                //     bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
                                // End If
                                // oDoFacturacionServicioDesp.IdUsuarioAuditoria = $this->atencion->IdUsuarioAuditoria
                                // If Not oFacturacionServicioDespacho.Eliminar(oDoFacturacionServicioDesp) Then
                                //     bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                                // End If
                                // oDoFactOrdenServ.IdUsuarioAuditoria = $this->atencion->IdUsuarioAuditoria
                                // If Not oFactOrdenesServicio.Eliminar(oDoFactOrdenServ) Then
                                //     bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
                                // End If
                            } else if ($orden->IdPuntoCarga == 10){ // Admisión Emergencia
                                // '*********solo Emergencia
                                dd('Testear: AltaAdmin.php > modificarDatos() > $orden->IdPuntoCarga == 10');
                                // if( $eliminaConsultaEmerg == true and $orden->despacho->IdProducto == parametro(202)) {
                                if( $eliminaConsultaEmerg != true and $orden->despacho->IdProducto != parametro(202)) { //modev
                                    // 'Consulta Emergencia/Solo SOAT
                                    $financiamiento = ServicioFinanciamiento::firstWhere('idOrden', $orden->IdOrden);
                                    $financiamiento->query()->delete();
                                    Auditoria::Agregar( auth()->id(),'E', $orden->IdOrden, 'FacturacionServicioFinanciamientos');

                                    $orden->update(['IdEstadoFacturacion' => 9]);
                                    Auditoria::Agregar( auth()->id(),'M', $orden->IdOrden, 'FacturacionServicioFinanciamientos');
                                }
                            }
                        }
                    }

                    $IdTipoFinanciamiento = $this->atencion->IdTipoFinanciamiento;
                    // 'Crear orden de servicio
                    $ordenServicio = new OrdenServicio();
                    $ordenServicio->FechaCreacion = now();
                    $ordenServicio->IdCuentaAtencion = $this->atencion->IdCuentaAtencion;
                    $ordenServicio->IdServicioPaciente = $this->atencion->IdServicioEgreso;
                    $ordenServicio->IdEstadoFacturacion = 1;               //'Registrado;
                    $ordenServicio->IdPaciente = $this->atencion->IdPaciente;
                    $ordenServicio->IdPuntoCarga = $this->atencion->IdTipoServicio==sghTipoServicio::sghHospitalizacion? 9: 10;
                    $ordenServicio->idTipoFinanciamiento = $IdTipoFinanciamiento;
                    $ordenServicio->idFuenteFinanciamiento = $this->atencion->idFuenteFinanciamiento;
                    $ordenServicio->IdUsuario = auth()->id();
                    $ordenServicio->FechaDespacho = $ordenServicio->FechaCreacion;
                    $ordenServicio->IdUsuarioDespacho = auth()->id();
                    $ordenServicio->save();
                    // dd('ordenServicio', $ordenServicio->toArray());
                    // dd(Auditoria::latest('IdAuditoria')->limit(10)->get()->toArray());


                    if($this->atencion->tipoFinanciamiento->generaReciboPago==false) {// modev: ==false
                        // '***********Contado ***********
                        $ordenServicioPago = new OrdenServicioPago();
                        $ordenServicioPago->FechaCreacion = now();
                        $ordenServicioPago->IdEstadoFacturacion = 1;   //'Registrado
                        $ordenServicioPago->idOrden = $ordenServicio->IdOrden;
                        $ordenServicioPago->idUsuario = auth()->id();
                        $ordenServicioPago->save();
                        // dd('ordenServicioPago', $ordenServicioPago->toArray());
                        // dd(Auditoria::latest('IdAuditoria')->limit(10)->get()->toArray());
                    }

                    foreach($this->atencion->estancias as $estancia) {
                        // 'Crear Detalle de servicio
                        dd($estancia->toArray());
                        $servicioDespacho = new ServicioDespacho();
                        $servicioDespacho->cantidad = $estancia->CantidadEstancia;
                        $servicioDespacho->idOrden = $ordenServicio->IdOrden;
                        $servicioDespacho->idproducto = $estancia->idProducto;
                        $servicioDespacho->Precio = $estancia->PrecioEstancia;
                        $servicioDespacho->Total = round($estancia->CantidadEstancia * $estancia->PrecioEstancia, 2);
                        $servicioDespacho->idReceta = 0;

                        dd('servicioDespacho', $servicioDespacho->toArray());

                        // If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
                        //     bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
                        // End If

                        // If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
                        // '***********Contado ***********
                        // With oDoFacturacionServicioPagos
                        //     .cantidad = oRsEstancia.Fields!CantidadEstancia
                        //     .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
                        //     .idproducto = oRsEstancia.Fields!idproducto
                        //     .IdUsuarioAuditoria = $this->atencion->IdUsuarioAuditoria
                        //     .Precio = oRsEstancia.Fields!PrecioEstancia
                        //     .total = Round(oRsEstancia.Fields!CantidadEstancia * oRsEstancia.Fields!PrecioEstancia, 2)
                        // End With
                        // If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
                        //     bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
                        // End If
                        // Else
                        // '***********Sis,Soat,exoneracion, convenio ***********
                        // With oDoFacturacionServicioFinanc
                        //     .CantidadFinanciada = oRsEstancia.Fields!CantidadEstancia
                        //     .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
                        //     .idorden = oDoFactOrdenServ.idorden
                        //     .idproducto = oRsEstancia.Fields!idproducto
                        //     .IdTipoFinanciamiento = lnIdtipoFinanciamiento
                        //     .IdUsuarioAuditoria = $this->atencion->IdUsuarioAuditoria
                        //     .IdUsuarioAutoriza = $this->atencion->IdUsuarioAuditoria
                        //     .PrecioFinanciado = oRsEstancia.Fields!PrecioEstancia
                        //     .TotalFinanciado = Round(oRsEstancia.Fields!CantidadEstancia * oRsEstancia.Fields!PrecioEstancia, 2)
                        //     .idFuenteFinanciamiento = $this->atencion->idFuenteFinanciamiento
                        // End With
                        // If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
                        //     bProcesoOK = False: GoTo Terminar
                        // End If
                        // End If
                        // oRsEstancia.MoveNext
                    }
                }

                dd('lnIdServicio', $lnIdServicio);
            }
        }

        dd('IdServicio', $IdServicio);


    }

    public function DiasDelPacienteEnHospitalizacionEmergencia1(
        $fechaIngreso,
        $horaIngreso,
        $fechaAlta,
        $horaAlta,
        $horaEstanciaMax
    ){
        // $horaAlta = "01:00";
        $fechaInicial = Carbon::create($fechaIngreso->format('Y-m-d').' '.$horaIngreso);
        $fechaFinal = Carbon::create($fechaAlta->format('Y-m-d').' '.$horaAlta);
        $horaAltaInt =  (int)$fechaFinal->format('h');

        $diasEstancia = $fechaFinal->diffInDays($fechaInicial);
        // dd( $horaAltaInt, $horaEstanciaMax, $diasEstancia );
        if($horaAltaInt > $horaEstanciaMax) {
            $diasEstancia++;
        }

        return $diasEstancia;
    }

    public function HorasDelPacienteEnHospitalizacionEmergencia(
        $fechaIngreso,
        $horaIngreso,
        $fechaAlta,
        $horaAlta
    ){
        $fechaInicial = Carbon::create($fechaIngreso->format('Y-m-d').' '.$horaIngreso);
        $fechaFinal = Carbon::create($fechaAlta->format('Y-m-d').' '.$horaAlta);
        $horasEstancia = $fechaFinal->diffInHours($fechaInicial);
        return $horasEstancia;
    }

    public function saveDatosAdicionalesAlta()
    {
        $this->atencion->datosAdicionalesAlta->Pronostico = $this->request->Pronostico;
        $this->atencion->datosAdicionalesAlta->RecomendacionesyTratamiento = $this->request->RecomendacionesyTratamiento;
        $this->atencion->datosAdicionalesAlta->EnfermedadActual = $this->request->EnfermedadActual;
        $this->atencion->datosAdicionalesAlta->NroActaDef = $this->request->NroActaDef;
        $this->atencion->datosAdicionalesAlta->save();
        // dd('datosAdicionalesAlta', $this->atencion->datosAdicionalesAlta->toArray());
    }

    public function RegistrarCuentasEmerHosp()
    {

        dd('no se ejecuta en emergencia');
        // exec GenerarCuentasEmergHospi idPaciente, idCuenta
        $IdTipoServicio = $this->atencion->IdTipoServicio;

        if($IdTipoServicio==3) {

        }else {

        }

        dd($IdTipoServicio);
    }

    public function saveEpisodio()
    {
        // Dim oEpisodioClinico As EpisodioClinico
        // oEpisodioClinico.idEpisodio = Me.UcEpisodioClinico1.idEpisodio
        // oEpisodioClinico.lbCierreEpisodio = Me.UcEpisodioClinico1.lbCierreEpisodio
        // oEpisodioClinico.lbNuevoEpisodio = Me.UcEpisodioClinico1.lbNuevoEpisodio
        // EpisodioClinicoDevuelveDatos = oEpisodioClinico
        if($this->request->IdEpisodio) {
            dd('cerrar episodio existente');
        }else {
            $ultimoEpisodio = $this->atencion->paciente->ultimoEpisodio;

            $episodioNuevo = new Episodio([
                'idEpisodio' => $ultimoEpisodio? $ultimoEpisodio->idEpisodio+1: 1,
                'FechaApertura' => now()->format('Y-m-d'),
                'FechaCierre' => null,
            ]);

            $this->atencion->paciente->episodios()->save($episodioNuevo);
            $episodioNuevo->detalles()->save(new EpisodioDetalle([
                'idAtencion' => $this->atencion->IdAtencion
            ]));
            // $episodioNuevo->load('detalles');
            // dd('episodioNuevo', $episodioNuevo->toArray());
        }
    }

    public function updateEstanciaActual()
    {
        //finalizar ultima ocupacion
        $estancia = $this->atencion->estanciaActual;

        $estancia->FechaDesocupacion = $this->atencion->FechaEgreso;
        $estancia->HoraDesocupacion = $this->atencion->HoraEgreso;
        $estancia->DiasEstancia = $estancia->calDiasEstancia();
        $estancia->IdUsuarioAuditoria = auth()->id();

        if($estancia->IdCama) {
            $x = Cama::ocupar($estancia->IdCama, $this->atencion->IdPaciente);
        }

        $estancia->save();
        // dd('estancia actual', $estancia->toArray());

        // Dim oDOOcupacion As New DOEstanciaHospitalaria
        // oDOOcupacion.IdServicio = mo_Atenciones.IdServicioIngreso
        // oDOOcupacion.IdMedicoOrdena = mo_Atenciones.IdMedicoIngreso
        // oDOOcupacion.FechaOcupacion = mo_Atenciones.FechaIngreso
        // oDOOcupacion.HoraOcupacion = mo_Atenciones.HoraIngreso
        // oDOOcupacion.idCama = mo_Atenciones.IdCamaIngreso
        // oDOOcupacion.IdUsuarioAuditoria = ml_IdUsuario

        // Me.ucTransferenciasDetalle1.IdUsuario = ml_IdUsuario
        // Me.ucTransferenciasDetalle1.CargaTransferenciasAlObjetosDatos
        //     mo_OcupacionCamas,
        //     oDOOcupacion,
        //     Me.txtFechaEgreso.Text,
        //     Me.txtHoraEgreso.Text,
        //     1,
        //     0,
        //     lnSecuenciaTransferencia,
        //     0,
        //     mo_Atenciones.IdCamaEgreso

    }

    public function saveCuenta()
    {
        $ultimaEstancia = $this->atencion->ultimaEstancia;
        // dd($ultimaEstancia->toArray(), $ultimaEstancia->servicio->toArray());
        if($ultimoServicio = $ultimaEstancia->servicio){
            if( $this->atencion->IdTipoServicio == sghTipoServicio_sghEmergenciaConsultorios ){
                if($ultimoServicio->EsObservacionEmergencia) {
                    $this->atencion->cuenta->IdEstado = sghEstadoCuenta_sghNoLlegaAlServicioHospitalizado;
                }else {
                    $this->atencion->cuenta->IdEstado = sghEstadoCuenta_sghAbierto;
                }
            }else {
                $this->atencion->cuenta->IdEstado = sghEstadoCuenta_sghNoLlegaAlServicioHospitalizado;
            }
        }
        // dd('cuenta', $this->atencion->cuenta->toArray());
    }

    public function saveAtencion()
    {
        $fechaHoraEgreso = Carbon::parse($this->request->FechaHoraEgreso);
        $fechaHoraEgresoAdm = Carbon::parse($this->request->FechaHoraEgresoAdm);

        $this->atencion->IdDestinoAtencion = $this->request->IdDestinoAtencion;
        $this->atencion->FechaEgreso = $fechaHoraEgreso;
        $this->atencion->HoraEgreso = $fechaHoraEgreso->format('H:i');
        $this->atencion->FechaEgresoAdministrativo = $fechaHoraEgresoAdm;
        $this->atencion->HoraEgresoAdministrativo = $fechaHoraEgresoAdm->format('H:i');
        $this->atencion->IdCamaEgreso = $this->request->IdCamaEgreso; //TODO: falta
        $this->atencion->IdCondicionAlta = $this->request->IdCondicionAlta;

        if($ultimaEstancia = $this->atencion->ultimaEstancia) {
            $this->atencion->IdServicioEgreso = $ultimaEstancia->IdServicio;
            $this->atencion->IdCamaEgreso = null;
        }else {
            // TODO: verificar de donde cargan el servicio de egreso a la vista
            $this->atencion->IdServicioEgreso = $this->request->IdServicioEgreso;
        }

        $this->atencion->IdTipoAlta = $this->request->IdTipoAlta;
        $this->atencion->IdMedicoEgreso = $this->request->IdMedicoEgreso;
        $this->atencion->save();

        Auditoria::AgregarV(auth()->id(), "M", $this->atencion->IdAtencion, "Atenciones", 0, deviceName(), "");
        // dd('atencion', $this->atencion->toArray());


        if($this->atencion->FechaEgreso) {
            $this->atencion->cuenta->IdEstado = sghEstadoCuenta::sghConAltaMedica;
        }
        $this->atencion->cuenta->IdUsuarioModifica = auth()->id();
        $this->atencion->cuenta->save();
        // dd('cuenta', $this->atencion->cuenta->toArray());



        // COMPLETA LOS DATOS DE LA ATENCION
        $this->atencion->datosAdicionales->IdMedicoRespNacimiento = $this->request->IdMedicoRespNacimiento;
        $this->atencion->datosAdicionales->IdTipoReferenciaDestino = $this->request->IdTipoReferenciaDestino;

        if($this->request->IdTipoReferenciaDestino==1){ // es minsa
            $this->atencion->datosAdicionales->IdEstablecimientoDestino = $this->request->IdEstablecimientoDestino;
            $this->atencion->datosAdicionales->IdEstablecimientoNoMinsaDestino = null;
        }else {
            $this->atencion->datosAdicionales->IdEstablecimientoDestino = null;
            $this->atencion->datosAdicionales->IdEstablecimientoNoMinsaDestino = $this->request->IdEstablecimientoDestino;
        }

        $this->atencion->datosAdicionales->TieneNecropsia = $this->request->TieneNecropsia? true: false;
        $this->atencion->datosAdicionales->HuboInfeccionIntraHospitalaria = false; //TODO: verificar como se genera
        $this->atencion->datosAdicionales->NroReferenciaDestino = $this->request->NroReferenciaDestino;

        if($this->atencion->servicioEgreso->UsaFUA) {
            if( ($this->atencion->datosAdicionales->IdSiaSis==0 || trim($this->atencion->datosAdicionales->SisCodigo)=='') && parametro(302) == 'S'){
                $paciente = $this->atencion->paciente;
                $filiacion = SisFiliacion::buscarPorPaciente(
                    $paciente->PrimerNombre,
                    $paciente->SegundoNombre,
                    $paciente->ApellidoPaterno,
                    $paciente->ApellidoMaterno,
                    $paciente->FechaNacimiento,
                );
                if($filiacion) {
                    $this->atencion->datosAdicionales->IdSiaSis = $filiacion->idSiasis;
                    $this->atencion->datosAdicionales->SisCodigo = $filiacion->Codigo;
                }
            }
        }
        // dd('datosAdicionales', $this->atencion->datosAdicionales->toArray());
    }

    public function saveDiagnosticos($IdClasificacion, $diagnosticos)
    {
        $diagnosticos = $diagnostico?? [];

        $diagnosticos = collect($diagnosticos)->map(function($row) use($IdClasificacion) {
            $body = [
                'IdClasificacionDx' => $IdClasificacion,
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                'idordenDx' => $row['IdOrdenDx'],
                'labConfHIS' => null,
                'GrupoHIS' => 0,
                'SubGrupoHIS' => 0,
            ];
            return new AtencionDiagnostico($body);
        });

        $dxDeletes = $this->atencion->diagnosticos()->where('IdClasificacionDx', $IdClasificacion)->delete();

        if($diagnosticos->count()){
            $this->atencion->diagnosticos()->saveMany($diagnosticos);
        }
        // dd("Diagnosticos tipo: $IdClasificacion", $diagnosticos->toArray());

        // '---------------------------------------------------------------------------------
        // '           CARGA DATOS DE LOS DIAGNOSTICOS
        // '---------------------------------------------------------------------------------
        // Dim oRow As SSRow
        // Dim oDiagnostico As DOAtencionDiagnostico
        // Set oRow = UserControl.grdDiagnosticos.GetRow(ssChildRowFirst)
        // 'Modificado por JR
        // If Not oRow Is Nothing Then
        //     'Para el primero
        //     If oDiagnosticos.Count < 1 Or (oDiagnosticos.Count > 0 And ml_TipoDiagnostico = 3) Then
        //     Set oDiagnostico = New DOAtencionDiagnostico
        //     oDiagnostico.IdAtencionDiagnostico = 0
        //     oDiagnostico.IdAtencion = ml_IdAtencion
        //     oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //     oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //     oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //     oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //     oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //     oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 0, oRow.Cells("idordenDx").Value)
        //     oDiagnosticos.Add oDiagnostico
        //     End If

        //     'Para los siguientes
        //     Dim diag As Object
        //     Dim nameList As String
        //     Dim valido As Integer

        //     Do While oRow.HasNextSibling
        //         Set oRow = oRow.GetSibling(ssSiblingRowNext)
        //         Set oDiagnostico = New DOAtencionDiagnostico
        //         valido = 1
        //         For Each diag In oDiagnosticos
        //         nameList = diag.IdDiagnostico
        //             If oRow.Cells("IdDiagnostico").Value = nameList Then
        //                 valido = 0
        //             End If
        //         Next diag

        //         If valido = 1 Then
        //         oDiagnostico.IdAtencionDiagnostico = 0
        //             oDiagnostico.IdAtencion = ml_IdAtencion
        //             oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //             oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //             oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //             oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //             oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //             oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 3, oRow.Cells("idordenDx").Value)
        //             oDiagnosticos.Add oDiagnostico
        //         End If
        //     Loop
        // End If

    }

    public function saveDiagnosticos2()
    {
        $diagnosticosEgreso = collect($this->request->diagnosticosEgreso);
        $diagnosticosComplicaciones = collect($this->request->diagnosticosComplicaciones);
        $diagnosticosNacimientos = collect($this->request->diagnosticosNacimientos);
        $diagnosticosMortalidad = collect($this->request->diagnosticosMortalidad);


        //cargar a memoria todos los diagnosticos que se van a utilizar (para optimizar la operacion en db)
        $dxIds = collect([])
        ->merge($diagnosticosEgreso->pluck('IdDiagnostico'))
        ->merge($diagnosticosComplicaciones->pluck('IdDiagnostico'))
        ->merge($diagnosticosNacimientos->pluck('IdDiagnostico'))
        ->merge($diagnosticosMortalidad->pluck('IdDiagnostico'));

        $diagnosticosDB = Diagnostico::whereIn('IdDiagnostico', $dxIds)->get();

        $diagnosticosEgreso = $diagnosticosEgreso->map(function($row) use($diagnosticosDB) {

            $diagnostico = $diagnosticosDB->firstWhere('IdDiagnostico', $row['IdDiagnostico']);

            dd($diagnostico->toArray());

            return new AtencionDiagnostico([
                'IdClasificacionDx' => $row['IdClasificacionDx'],
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                'labConfHIS' => $row['labConfHIS'],
                'GrupoHIS' => $row['GrupoHIS'],
                'SubGrupoHIS' => $row['SubGrupoHIS'],
                'idordenDx' => $row['IdOrdenDx'],
            ]);
        });

        dd($diagnosticosDB);
        // '---------------------------------------------------------------------------------
        // '           CARGA DATOS DE LOS DIAGNOSTICOS
        // '---------------------------------------------------------------------------------
        // Dim oRow As SSRow
        // Dim oDiagnostico As DOAtencionDiagnostico
        // Set oRow = UserControl.grdDiagnosticos.GetRow(ssChildRowFirst)
        // 'Modificado por JR
        // If Not oRow Is Nothing Then
        //     'Para el primero
        //     If oDiagnosticos.Count < 1 Or (oDiagnosticos.Count > 0 And ml_TipoDiagnostico = 3) Then
        //     Set oDiagnostico = New DOAtencionDiagnostico
        //     oDiagnostico.IdAtencionDiagnostico = 0
        //     oDiagnostico.IdAtencion = ml_IdAtencion
        //     oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //     oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //     oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //     oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //     oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //     oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 0, oRow.Cells("idordenDx").Value)
        //     oDiagnosticos.Add oDiagnostico
        //     End If

        //     'Para los siguientes
        //     Dim diag As Object
        //     Dim nameList As String
        //     Dim valido As Integer

        //     Do While oRow.HasNextSibling
        //         Set oRow = oRow.GetSibling(ssSiblingRowNext)
        //         Set oDiagnostico = New DOAtencionDiagnostico
        //         valido = 1
        //         For Each diag In oDiagnosticos
        //         nameList = diag.IdDiagnostico
        //             If oRow.Cells("IdDiagnostico").Value = nameList Then
        //                 valido = 0
        //             End If
        //         Next diag

        //         If valido = 1 Then
        //         oDiagnostico.IdAtencionDiagnostico = 0
        //             oDiagnostico.IdAtencion = ml_IdAtencion
        //             oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //             oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //             oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //             oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //             oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //             oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 3, oRow.Cells("idordenDx").Value)
        //             oDiagnosticos.Add oDiagnostico
        //         End If
        //     Loop
        // End If


    }

    public function getAtencion(): Atencion
    {
        return $this->atencion;
    }

    // ReglasAdmision.cls
    public function GeneraEstanciaPorCadaServicioHospitalizado(
        int $lnIdCuentaAtencion,
        $ldFechaAltaMedica,
        string $lcHoraAltaMedica,
        array &$mrs_FacturacionProductos,
        float &$lnTotalPagarEstancia,
        int &$lnDiasEstanciaTotal
    ){
        // $mo_ReglasCaja As New SIGHNegocios.ReglasCaja
        // $mo_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion
        // $oBuscaDiasPaciente As New SIGHDatos.Parametros
        $lnNroTransferenciaServicios = null;
        $lnHorasEstanciaTotal = null;
        $lnComoSeTrabajaEnEstadoCuenta = null;
        $lnIdtipoFinanciamiento = null;
        $lnIdFuenteFinanciamiento = null;
        $lnHorasAcumuladas = null;
        $lnTransferencia = null;
        $lnDiasAcumuladas = null;
        $lnPrecioDespacho = null;
        $lnCantidad = null;
        $lnCantidadSIS = null;
        $lnPrecioSIS = null;
        $lnImporteSIS = null;
        $lnCantidadSOAT = null;
        $lnPrecioSOAT = null;
        $lnImporteSOAT = null;
        $lnCantidadCONV = null;
        $lnPrecioCONV = null;
        $lnImporteCONV = null;
        $lcEsCONVENIO = null;
        $lnImporteEXO = null;
        $lnCantidadPagar = null;
        $lnPrecioPagar = null;
        $lnTotalPagar = null;
        $lnPrecioParticular = null;
        $lnCantidadEstancia = null;
        $lnPrecioEstancia = null;
        $lnidEstadoFacturacion = null;
        $lnImporteEnBoleta = null;
        $lbNuevoProducto = false;
        $lcHoraEstanciaMax = null;


        $facturacionProductos = [];



        // $oRsTmp = ReglasFacturacion::AtencionesEstanciaHospitalariaSeleccionarPorIdCuentaAtencion($lnIdCuentaAtencion);

        $atencion = Atencion::findCuenta($lnIdCuentaAtencion);

        $estancias = Estancia::with('servicio', 'atencion', 'producto')
        ->where('IdAtencion', $atencion->IdAtencion)
        ->orderBy('FechaOcupacion')
        ->orderBy('HoraOcupacion')
        ->get();
        // dd($atencion->toArray(), $estancias->toArray());

        $lnNroTransferenciaServicios = $estancias->count();

        if ($lnNroTransferenciaServicios > 0){
            $lcHoraEstanciaMax = parametro(201);

            // With oRsTmpProductos
            //     .Fields.Append "IdProducto", adInteger, 4, adFldIsNullable
            //     .LockType = adLockOptimistic
            //     .Open
            // End With
            // oRsTmp.MoveFirst

            $lnDiasEstanciaTotal = $this->DiasDelPacienteEnHospitalizacionEmergencia1(
                $atencion->FechaIngreso,
                $atencion->HoraIngreso,
                $ldFechaAltaMedica,
                $lcHoraAltaMedica,
                $lcHoraEstanciaMax
            );
            // dd('lnDiasEstanciaTotal', $lnDiasEstanciaTotal);

            $lnComoSeTrabajaEnEstadoCuenta = ReglasFacturacion::TiposFinanciamientoDevuelveComoSeTrabajaEnEstadoCuenta($atencion->IdTipoFinanciamiento);
            $lnIdtipoFinanciamiento = $atencion->IdTipoFinanciamiento;
            $lnIdFuenteFinanciamiento = $atencion->idFuenteFinanciamiento;
            $lnHorasAcumuladas = 0;
            $lnDiasAcumuladas = 0;
            $lnTransferencia = 1;
            $lnTotalPagarEstancia = 0;

            // dd($estancias->toArray());


            foreach($estancias as $key => $estancia)
            {
                // $lnPrecioParticular = ReglasCaja::FactCatalogoServicioDevuelvePrecioUnitario(oRsTmp.Fields!idproducto, 1)
                $lnPrecioParticular = $estancia->producto->precios()->firstWhere('IdTipoFinanciamiento', 1)->PrecioUnitario;
                // lnPrecioDespacho = mo_ReglasCaja.FactCatalogoServicioDevuelvePrecioUnitario(oRsTmp.Fields!idproducto, oRsTmp.Fields!IdTipoFinanciamiento)
                $lnPrecioDespacho = $estancia->producto->precios()->firstWhere('IdTipoFinanciamiento', $atencion->IdTipoFinanciamiento)->PrecioUnitario;

                if ($lnNroTransferenciaServicios == 1) {
                    // dd('uno');
                    $lnCantidad = $lnDiasEstanciaTotal;
                }else if($lnNroTransferenciaServicios == $lnTransferencia){
                    $lnCantidad = $lnDiasEstanciaTotal - $lnDiasAcumuladas;
                    $lnDiasAcumuladas = $lnDiasAcumuladas + $lnCantidad;
                }else {
                    // dd('tres');
                    if( $estancia->FechaDesocupacion==null) {
                        $lnCantidad = $this->DiasDelPacienteEnHospitalizacionEmergencia1(
                            $estancia->FechaOcupacion,
                            $estancia->HoraOcupacion,
                            $ldFechaAltaMedica,
                            $lcHoraAltaMedica,
                            $lcHoraEstanciaMax
                        );
                    }else{
                        $lnCantidad = $this->DiasDelPacienteEnHospitalizacionEmergencia1(
                            $estancia->FechaOcupacion,
                            $estancia->HoraOcupacion,
                            $estancia->FechaDesocupacion,
                            $estancia->HoraDesocupacion,
                            $lcHoraEstanciaMax
                        );
                    }
                    $lnDiasAcumuladas = $lnDiasAcumuladas + $lnCantidad;
                }

                $lnTransferencia = $lnTransferencia + 1;

                $lnidEstadoFacturacion = 1;
                $lnImporteEnBoleta = 0;
                $lbNuevoProducto = True;
                if( 'oRsTmpProductos.RecordCount' > 0) {
                    // oRsTmpProductos.MoveFirst
                    // oRsTmpProductos.Find "idProducto=" & oRsTmp!idproducto
                    // If oRsTmpProductos.EOF Then
                    //     lbNuevoProducto = False
                    // End If
                }
                if ($lbNuevoProducto==true){
                    // $oRs = ReglasFacturacion::FacturacionServicioPagosPorIdCuentaIdProducto($atencion->IdCuenta, $estancia->idProducto);

                    $oRs = ReglasFacturacion::FacturacionServicioPagosPorIdCuentaIdProducto(366219, 52119);

                    // dd('oRs', $oRs->toArray());

                    if( $oRs->count() > 0){
                        // oRs.MoveFirst
                        $lnPrecioDespacho = $oRs->first()->precio;
                        $lnidEstadoFacturacion = 4;
                        // Do While Not oRs.EOF
                        //     lnImporteEnBoleta = Round(oRs.Fields!cantidad * oRs.Fields!Precio, 2)
                        //     oRs.MoveNext
                        // Loop
                    }

                    dd([
                        'lnPrecioDespacho' => $lnPrecioDespacho,
                        'lnidEstadoFacturacion' => $lnidEstadoFacturacion,
                    ]);
                    // oRs.Close
                    // oRsTmpProductos.AddNew
                    // $oRsTmpProductos.Fields!idproducto = oRsTmp!idproducto
                    // oRsTmpProductos.Update
                }

                // dd($lnComoSeTrabajaEnEstadoCuenta);

                switch($lnComoSeTrabajaEnEstadoCuenta) {
                    case sghComoSeTrabajaEnEstadoCuentaLosSeguros::sghTrabajaSeguroSIS:
                        $lnCantidadSIS = $lnCantidad;
                        $lnPrecioSIS = $lnPrecioDespacho;
                        $lnImporteSIS = round($lnCantidad * $lnPrecioDespacho, 2);
                        $lnTotalPagarEstancia = $lnTotalPagarEstancia + $lnImporteSIS;
                        $lnCantidadEstancia = $lnCantidadSIS;
                        $lnPrecioEstancia = $lnPrecioSIS;
                    case sghComoSeTrabajaEnEstadoCuentaLosSeguros::sghTrabajaSeguroSOAT:
                        $lnCantidadSOAT = $lnCantidad;
                        $lnPrecioSOAT = $lnPrecioDespacho;
                        $lnImporteSOAT = round($lnCantidad * $lnPrecioDespacho, 2);
                        $lnTotalPagarEstancia = $lnTotalPagarEstancia + $lnImporteSOAT;
                        $lnCantidadEstancia = $lnCantidadSOAT;
                        $lnPrecioEstancia = $lnPrecioSOAT;
                    case sghComoSeTrabajaEnEstadoCuentaLosSeguros::sghTrabajaSeguroConvenios:
                        $lnPrecioCONV = $lnPrecioDespacho;
                        $lcEsCONVENIO = "Si";
                        $lnCantidadCONV = $lnCantidad;
                        $lnImporteCONV = round($lnCantidad * $lnPrecioDespacho, 2);
                        $lnTotalPagarEstancia = $lnTotalPagarEstancia + $lnImporteCONV;
                        $lnCantidadEstancia = $lnCantidadCONV;
                        $lnPrecioEstancia = $lnPrecioCONV;
                    default: //'exoneraciones/particular hospitalizado
                        $lnImporteEXO = 0;
                        $lnCantidadPagar = $lnCantidad;
                        $lnTotalPagar = round($lnCantidad * $lnPrecioDespacho, 2);
                        $lnTotalPagarEstancia = $lnTotalPagarEstancia + $lnTotalPagar;
                        $lnCantidadEstancia = $lnCantidadPagar;
                        $lnPrecioEstancia = $lnPrecioDespacho;
                }
                $item = (object)[];
                // mrs_FacturacionProductos.AddNew
                $item->idProducto = $estancia->idProducto;
                // $facturacionProductos->Codigo = Trim(Str(oRsTmp!codigoSIS));
                $item->Codigo = trim($estancia->producto->codigoSIS);
                $item->nombreProducto = trim($estancia->producto->nombreProducto);
                $item->CantidadPagar = $lnCantidad;  //'cantidad inicial (no varia) ' ver anterior codigo
                $item->PrecioUnitario = $lnPrecioParticular;    //'rs!precio  'precio de venta
                $item->TotalPagar = round($lnCantidad * $lnPrecioParticular, 2);    //'rs!Total
                $item->CantidadSIS = $lnCantidadSIS;
                $item->PrecioSIS = $lnPrecioSIS;
                $item->ImporteSIS = $lnImporteSIS;
                $item->CantidadSOAT = $lnCantidadSOAT;
                $item->PrecioSOAT = $lnPrecioSOAT;
                $item->ImporteSOAT = $lnImporteSOAT;
                $item->importeEXO = $lnImporteEXO;
                $item->IdPuntoCarga = sghPuntosCargaBasicos::sghPtoCargaAdmisionHospitalizacion;
                $item->IdEstadoFacturacion = $lnidEstadoFacturacion;
                $item->cantidad = $lnCantidadPagar; //'cantidad a pagar en caja (varia);
                $item->totalPorPagar = $lnTotalPagar;  //'(a pagar en caja);
                $item->idorden = 0;
                $item->IdUsuarioAutorizaSeguro = 738;
                $item->IdUsuarioAutorizaDevolucion = 738;
                $item->IdTipoFinanciamiento = $lnIdtipoFinanciamiento;
                $item->PrecioConv = $lnPrecioCONV;
                $item->esConvenio = $lcEsCONVENIO;
                $item->FechaOrden = now();
                $item->cantidadConv = $lnCantidadCONV;
                $item->ImporteConv = $lnImporteCONV;
                $item->idFuenteFinanciamiento = $lnIdFuenteFinanciamiento;
                $item->ImporteEnBoleta = $lnImporteEnBoleta;
                $item->ComoSeTrabajaEnEstadoCuenta = $lnComoSeTrabajaEnEstadoCuenta;
                $item->fechaDespacho = now();
                $item->CantidadEstancia = $lnCantidadEstancia;
                $item->PrecioEstancia = $lnPrecioEstancia;
                $facturacionProductos[] = $item;
            }

            dd('facturacionProductos', $facturacionProductos);
        }
        // oRsTmp.Close
        // If oRsTmpProductos.State = 1 Then oRsTmpProductos.Close
        // Set oRsTmpProductos = Nothing
        // Set oRsTmp = Nothing
        // Set mo_ReglasCaja = Nothing
        // Set oRs = Nothing

        dd('finish!');
    }
}
