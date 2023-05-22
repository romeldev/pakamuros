<?php

namespace App\SIGH\Negocios;

use App\Models\Diagnostico;
use App\Services\Procedure;
use App\SIGH\Models\Caja\ComprobantePago;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\AtencionEmergencia;
use App\SIGH\Models\Common\AtencionHijoMadre;
use App\SIGH\Models\Common\AtencionNacimiento;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\CamaMovimiento;
use App\SIGH\Models\Common\Episodio;
use App\SIGH\Models\Common\EpisodioDetalle;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\EstanciaFactProducto;
use App\SIGH\Models\Common\FinanciamientoCatalogoServicio;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\Models\Facturacion\ServicioPago;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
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

    public $oRsEstancia;

    public $lcHoraEstanciaMax;

    public $lnIdNacimientoSeleccionado;

    function __construct($IdAtencion) {

        $this->atencion = Atencion::find($IdAtencion);

        $this->request = request();

        $this->lcHoraEstanciaMax = parametro(201);

        $this->lnIdNacimientoSeleccionado = 0; //548
    }


    public function save()
    {
        // CARGA DATOS DE LA CUENTA ATENCION
        $this->saveCuenta();

        // CARGA DATOS DE LA ATENCION
        $this->saveAtencion();

        // CARGA DATOS DEL PACIENTE (nada)

        // COMPLETA LOS DATOS DE LA ATENCION
        $this->saveAtencionDatosAdicionales();

        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO
        // (ya no sobreescribir)

        // CARGA DATOS DE DIAGNOSTICOS DE EGRESO
        $dxEgreso = $this->saveDiagnosticos(sghTiposDiagnostico_sghHospitalizacionEgreso, $this->request->DiagnosticosEgreso);

        // CARGA DATOS DE DIAGNOSTICOS DE MORTALIDAD
        $this->saveDiagnosticos(sghTiposDiagnostico_sghHospitalizacionMortalidad, $this->request->DiagnosticosMortalidad);

        // CARGA DATOS DE NACIMIENTO
        $this->saveDatosNacimiento();

        // CARGA DATOS DE DIAGNOSTICOS DE NACIMIENTO
        $this->saveDiagnosticos(sghTiposDiagnostico_sghHospitalizacionNacimiento, $this->request->DiagnosticosNacimientos);

        // CARGA DATOS DE DIAGNOSTICOS DE COMPLICACIONES
        $this->saveDiagnosticos(sghTiposDiagnostico_sghHospitalizacionComplicaciones, $this->request->DiagnosticosComplicaciones);

        // CARGA DATOS DE TRANSFERENCIAS
        $this->updateEstanciaActual();

        // ACTUALIZAR DATOS
        $this->modificarDatos();

        return $this;
    }

    //TODO: TERMINAR AANALISIS
    public function saveCuentaPorDiasEstancia()
    {
        $lbEliminaConsultaEmerg = false;

        if( $this->atencion->FechaEgreso) {
            // 'Desocupa cama
            $desocuparCama = $this->atencion->IdTipoServicio==sghTipoServicio_sghHospitalizacion? parametro(213): parametro(214);

            if($desocuparCama==1) {
                $camaDesocupada = Cama::desocupar($this->atencion->IdPaciente);
                // dd('camaDesocupada', $camaDesocupada->toArray());
            }

            // 'Genera Facturacion por ESTADIA
            //TODO: evaluar como se inicializa
            $fechaEgresoMedicoAnterior = Carbon::parse('1900-01-01');
            if( $fechaEgresoMedicoAnterior != $this->atencion->FechaEgreso->format('Y-m-d')) {

                $lnDiasEstancia = 0;
                $lnHorasEstancia = 0;
                // Dim lcCodServicio As String
                $lbEliminaConsultaEmerg = false;
                // 'Dias de Estancia

                // '19062017
                $lnDiasEstancia = $this->DiasDelPacienteEnHospitalizacionEmergencia(
                    $this->atencion->FechaIngreso,
                    $this->atencion->HoraIngreso,
                    $this->atencion->FechaEgreso,
                    $this->atencion->HoraEgreso,
                    $this->lcHoraEstanciaMax
                );

                // 'Horas de Estancia
                $lnHorasEstancia = $this->HorasDelPacienteEnHospitalizacionEmergencia(
                    $this->atencion->FechaIngreso,
                    $this->atencion->HoraIngreso,
                    $this->atencion->FechaEgreso,
                    $this->atencion->HoraEgreso,
                );

                // dd([
                //     'lnDiasEstancia' => $lnDiasEstancia,
                //     'lnHorasEstancia' => $lnHorasEstancia,
                //     'lcHoraEstanciaMax' => $this->lcHoraEstanciaMax,
                // ]);

                // 'Codigo Servicio
                if( $this->atencion->IdTipoServicio == sghTipoServicio_sghHospitalizacion){
                    $lnIdServicio = parametro(202);
                }else if( $lnHorasEstancia < 12) { //'Emergencia Menor a 12 horas
                    $lnIdServicio = parametro(203);
                    // dd($lnIdServicio);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) { //'solo SOAT
                        $lbEliminaConsultaEmerg = true;
                    }
                 }else if( $lnHorasEstancia <= 24) {  //'Emergencia Entre 12 y 24 horas
                    $lnIdServicio = parametro(204);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) {  //'solo SOAT
                        $lbEliminaConsultaEmerg = true;
                    }
                }else {                               //'Emergencia >24 horas
                    $lnIdServicio = parametro(204);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) {  //'solo SOAT
                        $lbEliminaConsultaEmerg = true;
                    }
                }

                if( $lnIdServicio > 0) {
                // if( $lnIdServicio == 0) { // TODO: modev
                    // 'elimina Codigo Servicio (cabecera/detalle) por Estancia de la Cuenta de Atencion
                    $ordenes = Procedure::FactOrdenServicioFiltraPorIdCuenta($this->atencion->IdCuentaAtencion);

                    // dd('ordenes', $ordenes->toArray());

                    foreach($ordenes as $oRsTmp)
                    {
                        $oRsTmp->IdPuntoCarga = 10; //todo: dev

                        if( $oRsTmp->IdPuntoCarga == 9) {
                            dd('**********solo Hospitalizacion', $oRsTmp);
                            $orderServicioPagos = Procedure::FactOrdenServicioPagosSeleccionarPorIdOrden($oRsTmp->IdOrden);
                            // $orderServicioPagos = Procedure::FactOrdenServicioPagosSeleccionarPorIdOrden(287);
                            foreach($orderServicioPagos as $oRsTmp1){
                                if($oRsTmp1->IdEstadoFacturacion == 1) {
                                    ServicioPago::where('idOrdenPago', $oRsTmp1->idOrdenPago)->delete();
                                    Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $oRsTmp1->idOrdenPago, ServicioPago::tableName());

                                    OrdenServicioPago::where('idOrdenPago', $oRsTmp1->idOrdenPago)->delete();
                                    Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $oRsTmp1->idOrdenPago, OrdenServicioPago::tableName());
                                }
                            }

                            ServicioFinanciamiento::where('idOrden', $oRsTmp->IdOrden)->delete();
                            Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $oRsTmp->IdOrden, ServicioFinanciamiento::tableName());

                            ServicioDespacho::where('idOrden', $oRsTmp->IdOrden)->delete();
                            Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $oRsTmp->IdOrden, ServicioDespacho::tableName());

                            OrdenServicio::where('idOrden', $oRsTmp->IdOrden)->delete();
                            Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $oRsTmp->IdOrden, OrdenServicio::tableName());

                        }else if($oRsTmp->IdPuntoCarga == 10) {
                            // dd('*********solo Emergencia');
                            if($lbEliminaConsultaEmerg != true && $oRsTmp->IdProducto != parametro(202)) {
                                // dd('Consulta Emergencia/Solo SOAT');
                                ServicioFinanciamiento::where('idOrden', $oRsTmp->IdOrden)->delete();
                                Auditoria::Agregar(auth()->id(), Auditoria::ELIMINAR, $oRsTmp->IdOrden, ServicioFinanciamiento::tableName());

                                OrdenServicio::where('IdOrden', $oRsTmp->IdOrden)->update([
                                    'IdEstadoFacturacion' => 9
                                ]);
                                // NOTE: no se audita en el procedure "FactOrdenServicioModificar"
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
                    $ordenServicio->IdPuntoCarga = $this->atencion->IdTipoServicio==sghTipoServicio_sghHospitalizacion? 9: 10;
                    $ordenServicio->idTipoFinanciamiento = $this->atencion->IdTipoFinanciamiento;
                    $ordenServicio->idFuenteFinanciamiento = $this->atencion->idFuenteFinanciamiento;
                    $ordenServicio->IdUsuario = auth()->id();
                    $ordenServicio->FechaDespacho = $ordenServicio->FechaCreacion;
                    $ordenServicio->IdUsuarioDespacho = auth()->id();
                    $ordenServicio->save();
                    // NOTE: No se audita en el procedure "FactOrdenServicioAgregar"
                    // dd('ordenServicio', $ordenServicio->toArray());


                    if($this->atencion->tipoFinanciamiento->generaReciboPago==true) {// modev: ==false
                        // '***********Contado ***********
                        $ordenServicioPago = new OrdenServicioPago();
                        $ordenServicioPago->FechaCreacion = now();
                        $ordenServicioPago->IdEstadoFacturacion = 1;   //'Registrado
                        $ordenServicioPago->idOrden = $ordenServicio->IdOrden;
                        $ordenServicioPago->idUsuario = auth()->id();
                        $ordenServicioPago->save();
                        // NOTE: No se audita en el procedure "FactOrdenServicioAgregar"
                        // dd('ordenServicioPago', $ordenServicioPago->toArray());
                    }

                    dd('TODO: ANALIZAR COMO SE CALCULA LA CANTIDAD Y PRECIO DE LA ESTANCIA');

                    foreach($this->atencion->estancias as $estancia) {
                        // 'Crear Detalle de servicio
                        $servicioDespacho = new ServicioDespacho();
                        $servicioDespacho->cantidad = 1;
                        // $servicioDespacho->cantidad = $estancia->CantidadEstancia;// TODO: VER COMO CALCULA LA ESTANCIA
                        $servicioDespacho->idOrden = $ordenServicio->IdOrden;
                        $servicioDespacho->idproducto = $estancia->idProducto;
                        $servicioDespacho->Precio = $estancia->PrecioEstancia;
                        $servicioDespacho->Precio = 1; //TODO: VER COMO CALCULA LA ESTANCIA
                        // $servicioDespacho->Total = round($estancia->CantidadEstancia * $estancia->PrecioEstancia, 2);
                        $servicioDespacho->Total = 1;
                        $servicioDespacho->idReceta = 0;
                        $servicioDespacho->save();
                        // NOTE: No se audita en el procedure "FacturacionServicioDespachoAgregar"
                        dd('servicioDespacho', $servicioDespacho->toArray());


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
            }

            // 'PJLLE 01042017
            if( parametro(374) == "S"){ // S=(Genera el procedimiento de enfermeria igual a la cantidad de dias de estancia) N=(No se genera el procedimiento por defecto)

                $oDoFactOrdenServFUA = new OrdenServicio();
                $oDoFactOrdenServFUA->FechaCreacion = $this->atencion->FechaIngreso;
                $oDoFactOrdenServFUA->IdCuentaAtencion = $this->atencion->IdCuentaAtencion;
                $oDoFactOrdenServFUA->IdServicioPaciente = $this->atencion->IdServicioEgreso;
                $oDoFactOrdenServFUA->IdEstadoFacturacion = 1;               //'Registrado
                $oDoFactOrdenServFUA->IdPaciente = $this->atencion->IdPaciente;
                // $oDoFactOrdenServFUA->IdPuntoCarga = IIf($this->atencion->idTipoServicio == sghHospitalisghTipoServicio_sghHospitalizacionzacion, 1, 10);
                $oDoFactOrdenServFUA->idTipoFinanciamiento = $this->atencion->IdTipoFinanciamiento;
                $oDoFactOrdenServFUA->idFuenteFinanciamiento = $this->atencion->idFuenteFinanciamiento;
                $oDoFactOrdenServFUA->IdUsuario = auth()->id();
                $oDoFactOrdenServFUA->IdUsuarioAuditoria = auth()->id();
                $oDoFactOrdenServFUA->FechaDespacho = $oDoFactOrdenServFUA->FechaCreacion;
                $oDoFactOrdenServFUA->IdUsuarioDespacho = auth()->id();

                // dd('oDoFactOrdenServFUA', $oDoFactOrdenServFUA->toArray());

                if( $this->atencion->idFuenteFinanciamiento == 3){

                    if( $this->atencion->IdTipoServicio == sghTipoServicio_sghEmergenciaConsultorios && $this->atencion->idFuenteFinanciamiento == sghFuenteFinanciamiento_sghFFSIS){

                        $ValidarCodigoPrestacion = Procedure::ValidarCodigoPrestacion(
                            $oDoFactOrdenServFUA->FechaCreacion->format('d-m-Y'),
                            $oDoFactOrdenServFUA->IdPaciente,
                            $oDoFactOrdenServFUA->IdCuentaAtencion,
                            $oDoFactOrdenServFUA->IdServicioPaciente,
                            $oDoFactOrdenServFUA->idFuenteFinanciamiento,
                            auth()->id(),
                            auth()->id(),
                            auth()->id()
                        );

                        $CodPrestacion = $ValidarCodigoPrestacion->CodPrestacion;

                        if($CodPrestacion != ""){
                            //TODO: VERIFICAR GUARDADO
                            $this->atencion->datosAdicionales->FuaCodigoPrestacion = $CodPrestacion;
                        }else{
                            dd('CodPrestacion: no se pudo recuperar el codigo de prestacion');
                        }



                        if( $this->atencion->IdTipoServicio == sghTipoServicio_sghEmergenciaConsultorios && $this->atencion->datosAdicionales->FuaCodigoPrestacion  == "063"){
                            try {
                                $GeneraAtencionObservacion = Procedure::GeneraAtencionObservacion(
                                    $oDoFactOrdenServFUA->FechaCreacion->format('d-m-Y'),
                                    $oDoFactOrdenServFUA->IdPaciente,
                                    $oDoFactOrdenServFUA->IdCuentaAtencion,
                                    $oDoFactOrdenServFUA->IdServicioPaciente,
                                    $oDoFactOrdenServFUA->idFuenteFinanciamiento,
                                    auth()->id(),
                                    auth()->id(),
                                    auth()->id(),
                                );
                                $oDoFactOrdenServFUA->IdOrden = $GeneraAtencionObservacion->IdOrden;
                                // $oDoFactOrdenServFUA->fresh();
                            } catch (\Exception $e) {
                                if( $this->atencion->idFuenteFinanciamiento === sghFuenteFinanciamiento_sghFFSIS){
                                    dd('Web Excepcion', $e->getCode(), $e->getMessage());
                                }
                            }
                        }
                    }else if($this->atencion->IdTipoServicio == sghTipoServicio_sghHospitalizacion){
                        dd('solo hospitalizacion');

                        $ValidarCodPrestacionHosp = Procedure::ValidarCodigoPrestacionHosp(
                            $oDoFactOrdenServFUA->FechaCreacion->format('d-m-Y'),
                            $oDoFactOrdenServFUA->IdPaciente,
                            $oDoFactOrdenServFUA->IdCuentaAtencion,
                            $oDoFactOrdenServFUA->IdServicioPaciente,
                            $oDoFactOrdenServFUA->idFuenteFinanciamiento,
                            auth()->id(),
                            auth()->id(),
                            auth()->id()
                        );
                        // dd('ValidarCodPrestacionHosp', $ValidarCodPrestacionHosp);
                        $oDoFactOrdenServFUA->IdOrden = $ValidarCodPrestacionHosp->IdOrden;

                        $CodPrestacion = $ValidarCodPrestacionHosp->CodPrestacion;

                        if($CodPrestacion != ""){
                            //TODO: VERIFICAR GUARDADO
                            $this->atencion->datosAdicionales->FuaCodigoPrestacion = $CodPrestacion;
                        }

                        $lnDiasEstancia = $this->DiasDelPacienteEnHospitalizacionEmergencia1(
                            $this->atencion->FechaIngreso,
                            $this->atencion->HoraIngreso,
                            $this->atencion->FechaEgreso,
                            $this->atencion->HoraEgreso,
                            $this->lcHoraEstanciaMax
                        );

                        try {
                            $generaAtencionEnfermeria = Procedure::generaAtencionEnfermeria(
                                $oDoFactOrdenServFUA->FechaCreacion->format('d-m-Y'),
                                $oDoFactOrdenServFUA->IdPaciente,
                                $oDoFactOrdenServFUA->IdCuentaAtencion,
                                $oDoFactOrdenServFUA->IdServicioPaciente,
                                $oDoFactOrdenServFUA->idFuenteFinanciamiento,
                                auth()->id(),
                                auth()->id(),
                                auth()->id(),
                                $lnDiasEstancia
                            );

                            $oDoFactOrdenServFUA->IdOrden = $generaAtencionEnfermeria->IdOrden;
                            // $oDoFactOrdenServFUA->fresh();
                        } catch (\Exception $e) {
                            if( $this->atencion->idFuenteFinanciamiento === sghFuenteFinanciamiento_sghFFSIS){
                                dd('Web Excepcion', $e->getCode(), $e->getMessage());
                            }
                        }
                    }
                }else{
                    if($this->atencion->IdTipoServicio == sghTipoServicio_sghEmergenciaConsultorios){
                        $ValidarAdmisionEmergencia = Procedure::ValidarAdmisionEmergencia(
                            $oDoFactOrdenServFUA->FechaCreacion->format('d-m-Y'),
                            $oDoFactOrdenServFUA->IdPaciente,
                            $oDoFactOrdenServFUA->IdCuentaAtencion,
                            $oDoFactOrdenServFUA->IdServicioPaciente,
                            $oDoFactOrdenServFUA->idFuenteFinanciamiento,
                            auth()->id(),
                            auth()->id(),
                            auth()->id()
                        );
                    }
                }
            }
        }
    }

    public function saveDatosNacimiento()
    {
        //cargar
        // Me.ucNacimientoDetalle1.IdUsuario = ml_IdUsuario
        // Me.ucNacimientoDetalle1.CargarNacimientosAlObjetoDatos mo_Nacimientos

        // 'Agregar nacimientos
        // If Not oAtencionesNacimientos.ActualizarNacimientosAtencion(oNacimientos, $this->atencion->idAtencion) Then
        //     bProcesoOK = False: ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
        // End If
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
        $this->CalculaEstanciaParaPacienteConAltaMedica(); //OK

        // $this->saveEpisodio();

        // ModificarDatos = oDatosAltaMedica.AltaMedicaDatosAdicionalesAgregar(txtcuenta.Text, txtpronostico.Text, txtratamiento.Text, txtEnfermedadActual.Text, txtNroActaDef.Text)
        $this->saveDatosAdicionalesAlta();

        // ModificarDatos = mo_AdminAdmision.RegistrarCuentasEmerHosp(Me.idCuentaAtencion, Me.IdPaciente)
        $this->RegistrarCuentasEmerHosp(); //NOTE: no se ejecuta en emergencia


        $this->AdmisionHospModEGRESO();


        $this->FacturacionCuentasAtencionPtosActualizar($this->atencion->IdCuenta, false, 0);


        
        dd('success!');
    }

    public function FacturacionCuentasAtencionPtosActualizar($IdCuenta, $lbTodasLasCuentas, $lnNumeroMinutosDeProceso){
    //     On Error GoTo ErCtaCta
    //     Dim mrs_Tmp As New Recordset
    //     Dim lcBuscaParametro As New SIGHDatos.Parametros
    //     Dim oConexion As New Connection
    //     Dim rsReporte As New ADODB.Recordset
    //     Dim rsTmp As New Recordset
    //     Dim rsTmp10 As New Recordset
    //     Dim mrs_Tmp1 As New Recordset
    //     Dim mrs_Ctas As New Recordset
    //     Dim rsTmpReemb2 As New Recordset, oRsTmpReemb1 As New Recordset
    //     Dim oRsPuntosDeCarga As New Recordset
    //     Dim oDoImagMovimientoIngresos As New DoImagMovimientoIngresos
    //     Dim oDOImagMovimiento As New DoImagMovimiento
    //     Dim ml_idUsuario As Long
    //     Dim lnSaldoInicial As Long: Dim lnSaldofinal As Long
    //     Dim lnIngresos As Long: Dim lnSalidas As Long: Dim lnSalidasImg  As Long
    //     Dim ldFechaPrincipio As Date
    //     Dim lcCodigo As String: Dim lcNombre As String: Dim lnIdProducto As Long
    //     Dim lnPrecio As Double
            $lbPrimeraVez = false;
    //     Dim lcTexto1 As String: Dim lcTexto2 As String: Dim lcTexto3 As String
    //     Dim lnDebioPagar As Double, lnTotalPorCuenta As Double
    //     Dim lnIdTipoServicio As Long, lnIdDepartamento As Long, lnIdEspacialidad As Long, lnIdServicioPaciente As Long
    //     Dim lcDtipoServicio As String, lcDpto As String, lcDespecialidad As String, lcDServicio As String
    //     Dim lnSalieron As Integer, lnRetornaron As Integer, lnSalieronYnoRetornaron As Integer
    //     Dim lnTSalieron As Integer, lnTRetornaron As Integer, lnTSalieronYnoRetornaron As Integer
    //     Dim lcSql As String, $lbEsCuentaPagante As Boolean
    //     Dim lbProcesaEnServidor As Boolean, $lcHoraInicio As String, lcHoraFinal As String
    //     Dim $lcParametro245 As String, lcError As String
            $lnFarmacia = 0; $lnServicio = 0; $lnRx = 0; $lnLaboratorio = 0; $lnOtros = 0; $lnPucho = 0; $lnDctos = 0;
    //     Dim $lnTFarmacia As Double, $lnTRx As Double, $lnTLaboratorio As Double, $lnTOtros As Double, $lnTDctos As Double, $lnDctosXitem As Double
    //     Dim lnTtotalFacturadoCuenta As Double, LnTotalPagadoCuenta As Double, lnTotalDeudaCuenta As Double
    //     Dim lnTotalFacturadoCuenta As Double
    //     Dim lnTotalConsumos As Double, $lnTotalPagos As Double, $LnTodasLasCuentas As Long
    //     Dim $lnTotalConsumosCta As Double, $lnTotalPagadoCta As Double, $lnTotalExoneradoCta As Double, $lnTotalReembolsoCta As Double
    //     Dim $lcHoraActual As String, $lnCuentasProcesadas As Long, $lnIdPuntoCargaActual As Long
    //     Dim oCommand As New ADODB.Command
    //     Dim oParameter As ADODB.Parameter

        if(!$IdCuenta) return;

        $lcHoraInicio = now();
        $lcParametro245 = parametro(245); //Id en Tabla FactCatalogoServicios de 'F00001->PAGO A CUENTA'  ()
        $LnTodasLasCuentas = $lbTodasLasCuentas? 1 : 0;


        $mrs_Tmp1s = Procedure::FacturacionCuentasAtencionxIdCuentaAtencion($LnTodasLasCuentas, $IdCuenta);

        if( $mrs_Tmp1s->count()){
           $lnCuentasProcesadas = 0;

           foreach($mrs_Tmp1s as $mrs_Tmp1) {
                if($lbTodasLasCuentas=true){
                    $lcHoraActual = now();
                    $lcSql = $lcHoraActual->diffInMinutes($lcHoraInicio);

                    if($lcSql > $lnNumeroMinutosDeProceso){
                        break;
                    }
                    $lnCuentasProcesadas++;
                }

                $IdCuenta = $mrs_Tmp1->IdCuentaAtencion;
                $lbEsCuentaPagante = $mrs_Tmp1->GeneraPago==1;
                $lnTotalConsumosCta = 0; $lnTotalPagadoCta = 0; $lnTotalExoneradoCta = 0; $lnTotalReembolsoCta = 0;
                // 'Limpia tablas de cabecera y detalle
                $x = Procedure::FacturacionCuentasAtencionPtosEliminarXcuenta($IdCuenta);

                // 'servicios
                if($lbEsCuentaPagante==true) {
                    dd('TODO: SERVICIOS: ES CUENTA PAGANTE');
                    // Set rsTmps = FacturacionServicioPagosPorCuentaTodosConnection($IdCuenta, oConexion)
                    // $rsTmps = $rsTmps->whereIn('idEstadoFacturacion', [1, 4]);
                }else{
                    $rsTmps = Procedure::FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion($IdCuenta);
                    $rsTmps = $rsTmps->whereIn('idEstadoFacturacion', [1, 4]);
                }

                foreach($rsTmps as $rsTmp) {
                    if( $rsTmp->TotalPorPagar > 0 && $rsTmp->idProducto <> $lcParametro245){

                        $lbPrimeraVez = true;
                        $mrs_Tmps = Procedure::FacturacionCuentasAtencionPtosXIdCuenta($IdCuenta);

                        foreach($mrs_Tmps as $mrs_Tmp){
                            if( $mrs_Tmp->idCuentaAtencion == $IdCuenta && $mrs_Tmp->idPuntoCarga == $rsTmp->idPuntoCarga){
                                $lbPrimeraVez = false;
                                break;
                            }
                        }

                        if($lbPrimeraVez == true){
                            $lnTotalConsumos = $rsTmp->TotalPorPagar;
                            $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                true,
                                $IdCuenta,
                                $rsTmp->idPuntoCarga,
                                $rsTmp->TotalPorPagar,
                                0,
                                0
                            );
                        }else{
                            $lnTotalConsumos = $mrs_Tmp->TotalConsumos + $rsTmp->TotalPorPagar;
                            $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                false,
                                $IdCuenta,
                                $rsTmp->idPuntoCarga,
                                $lnTotalConsumos,
                                0,
                                0
                            );
                        }
                        $lnTotalConsumosCta = $lnTotalConsumosCta + $rsTmp->TotalPorPagar;
                    }
                }


                $rsTmps = [];
                $mrs_Tmps = [];

                // $IdCuenta = 423488; // example para farmacia
                // $lbEsCuentaPagante = true;

                // 'farmacia
                if( $lbEsCuentaPagante == true){
                    // dd('TODO: FARMACIA: ES CUENTA PAGANTE');
                    $rsTmps = Procedure::FacturacionBienesPagosSeleccionarPorCuentaTodosOconexion($IdCuenta);
                    $rsTmps = $rsTmps->whereIn('idEstadoFacturacion', [1, 4]);
                }else{
                    $rsTmps = Procedure::FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion($IdCuenta); // example 8 registros
                    $rsTmps = $rsTmps->where('TotalFinanciado', '>', 0)->where('IdTipoFinanciamiento', $mrs_Tmp1->IdFormaPago);
                }

                foreach($rsTmps as $rsTmp) {
                    if ($rsTmp->idEstadoMovimiento == 1){
                        $lbPrimeraVez = true;
                        $mrs_Tmps = Procedure::FacturacionCuentasAtencionPtosXIdCuenta($IdCuenta);

                        foreach($mrs_Tmps as $mrs_Tmp) {
                            if( $mrs_Tmp->idCuentaAtencion == $IdCuenta && $mrs_Tmp->idPuntoCarga == 5){
                                $lbPrimeraVez = false;
                                break;
                            }
                        }
               
                        if($lbPrimeraVez == true){
                            $lnTotalConsumos = $rsTmp->TotalFinanciado;
                            $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                true,
                                $IdCuenta,
                                sghPuntosCargaBasicos_sghPtoCargaFarmacia,
                                $lnTotalConsumos,
                                0,
                                0
                            );
                        }else{
                            $lnTotalConsumos = $mrs_Tmp->TotalConsumos + $rsTmp->TotalFinanciado;
                            $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                false,
                                $IdCuenta,
                                sghPuntosCargaBasicos_sghPtoCargaFarmacia,
                                $lnTotalConsumos,
                                0,
                                0
                            );
                        }
                        $lnTotalConsumosCta = $lnTotalConsumosCta + $rsTmp->TotalFinanciado;
                    }
                }

                // dd('lnTotalConsumosCta', $lnTotalConsumosCta);

                $rsTmps = [];
                $mrs_Tmps = [];

                // 'Pagos realizados de la Cuenta
                $IdCuenta = 424555; // TODO: ejemplo cuenta de emergencia con muchos comprabantes de pago
                $rsTmp10s = Procedure::FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion($IdCuenta);
                
                $rsTmp10s = $rsTmp10s->where('IdEstadoComprobante', 4);
                if( $rsTmp10s->count() ){
                    $lnTFarmacia = 0; $lnTRx = 0; $lnTLaboratorio = 0; $lnTOtros = 0; $lnTDctos = 0;
                    foreach($rsTmp10s as $rsTmp10) {
                        if( $rsTmp10->IdEstadoComprobante == 4) {   //'solo pagados
                            $lnTotalPagadoCta = $lnTotalPagadoCta + $rsTmp10->Total;
                            $lnTotalExoneradoCta = $lnTotalExoneradoCta + $rsTmp10->Exoneraciones + $rsTmp10->Dctos;

                            if( $lbEsCuentaPagante == true){
                                $lnFarmacia = 0; $lnServicio = 0; $lnRx = 0; $lnLaboratorio = 0; $lnOtros = 0;

                                if( $rsTmp10->IdTipoOrden != 1) {
                                    // '**** Cuenta de un Paciente PAGANTE - BOLETA DE FARMACIA
                                    $lnTFarmacia = $rsTmp10->Total;
                                    $lnServicio = 0;
                                    $lnTDctos = $lnTDctos + ($rsTmp10->Total - $rsTmp10->SubTotal);
                                    $mrs_Tmp = Procedure::FacturacionCuentasAtencionPtosXIdCuenta($IdCuenta);
                                    $mrs_Tmp = $mrs_Tmp->firstWhere('idPuntoCarga', sghPuntosCargaBasicos_sghPtoCargaFarmacia);

                                    if(!$mrs_Tmp) {
                                        $lnTotalPagos = $lnTFarmacia;
                                        $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                            true,
                                            $IdCuenta,
                                            sghPuntosCargaBasicos_sghPtoCargaFarmacia,
                                            0,
                                            $lnTotalPagos,
                                            0
                                        );
                                    }else{
                                        $lnTotalPagos = $mrs_Tmp->TotalPagos + $lnTFarmacia;
                                        $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                            false,
                                            $IdCuenta,
                                            sghPuntosCargaBasicos_sghPtoCargaFarmacia,
                                            0,
                                            $lnTotalPagos,
                                            0
                                        );
                                    }
                                }else{
                                    // '**** Cuenta de un Paciente PAGANTE - BOLETA DE SERVICIOS
                                    $lnServicio = $rsTmp10->Total;
                                    $lnDctos = $rsTmp10->Total - $rsTmp10->SubTotal;
                                    $lnTDctos = $lnTDctos + $lnDctos;
                                    $oRsTmpReemb1s = Procedure::FacturacionServiciosPagosSeleccionarPorIdComprobantePago($rsTmp10->IdComprobantePago);

                                    foreach($oRsTmpReemb1s as $oRsTmpReemb1){
                                        $lnDctosXitem = 0;

                                        if($lnDctos <> 0){
                                            $rsTmpReemb2s = Procedure::FacturacionServicioFinanciamientosConsultarXIdOrdenIdProducto($oRsTmpReemb1->idOrden, $oRsTmpReemb1->idProducto);
                                            foreach($rsTmpReemb2s as $rsTmpReemb2){
                                                $lnDctosXitem = $lnDctosXitem + $rsTmpReemb2->TotalFinanciado;
                                            }
                                            $rsTmpReemb2s = collect([]);
                                        }

                                        $lnIdPuntoCargaActual = $oRsTmpReemb1->IdPuntoCarga==null? 1: $oRsTmpReemb1->IdPuntoCarga;

                                        $mrs_Tmp = Procedure::FacturacionCuentasAtencionPtosXIdCuenta($IdCuenta);
                                        $mrs_Tmp = $mrs_Tmp->firstWhere('idPuntoCarga', $lnIdPuntoCargaActual);

                                        if(!$mrs_Tmp) {
                                            $lnTotalPagos = $oRsTmpReemb1->Total - $lnDctosXitem;
                                            $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                                true,
                                                $IdCuenta,
                                                $lnIdPuntoCargaActual,
                                                0,
                                                $lnTotalPagos,
                                                0
                                            );
                                        }else{
                                            $lnTotalPagos = $mrs_Tmp->TotalPagos + ($oRsTmpReemb1->Total - $lnDctosXitem);
                                            $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                                false,
                                                $IdCuenta,
                                                $lnIdPuntoCargaActual,
                                                0,
                                                $lnTotalPagos,
                                                0
                                            );
                                        }
                                    }
                                    $oRsTmpReemb1s = collect([]);
                                }
                            }else {
                                // 'Otros pagos que no cubre el SEGURO
                                $lnFarmacia = 0; $lnServicio = 0; $lnRx = 0; $lnLaboratorio = 0; $lnOtros = 0;

                                if ($rsTmp10->IdTipoOrden <> 1){
                                    // '**** Cuenta de un Paciente SEGUROS - BOLETA DE FARMACIA
                                    $lnTFarmacia = $rsTmp10->Total;
                                    $lnServicio = 0;
                                    $lnTDctos = $lnTDctos + ($rsTmp10->Total - $rsTmp10->SubTotal);
                                   
                                    $mrs_Tmp = Procedure::FacturacionCuentasAtencionPtosXIdCuenta($IdCuenta);
                                    $mrs_Tmp = $mrs_Tmp->firstWhere('idPuntoCarga', sghPuntosCargaBasicos_sghPtoCargaFarmacia);

                                    if(!$mrs_Tmp) {
                                        $lnTotalPagos = $lnTFarmacia;
                                        $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                            true,
                                            $IdCuenta,
                                            sghPuntosCargaBasicos_sghPtoCargaFarmacia,
                                            0,
                                            $lnTotalPagos,
                                            0
                                        );
                                    }else{
                                        $lnTotalPagos = $mrs_Tmp->TotalPagos + $lnTFarmacia;
                                        $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                            false,
                                            $IdCuenta,
                                            sghPuntosCargaBasicos_sghPtoCargaFarmacia,
                                            0,
                                            $lnTotalPagos,
                                            0
                                        );
                                    }
                                }else {
                                    // '**** Cuenta de un Paciente SEGUROS - BOLETA DE SERVICIOS
                                    $lnServicio = $rsTmp10->Total;
                                    $lnDctos = $rsTmp10->Total - $rsTmp10->SubTotal;
                                    $lnTDctos = $lnTDctos + $lnDctos;
                                    $oRsTmpReemb1s = Procedure::FacturacionServiciosPagosSeleccionarPorIdComprobantePago($rsTmp10->IdComprobantePago);

                                    foreach($oRsTmpReemb1s as $oRsTmpReemb1){
                                        $lnDctosXitem = 0;
                                        if($lnDctos <> 0){
                                            $rsTmpReemb2s = Procedure::FacturacionServicioFinanciamientosConsultarXIdOrdenIdProducto($oRsTmpReemb1->idOrden, $oRsTmpReemb1->idProducto);
                                            foreach($rsTmpReemb2s as $rsTmpReemb2){
                                                $lnDctosXitem = $lnDctosXitem + $rsTmpReemb2->TotalFinanciado;
                                            }
                                            $rsTmpReemb2s = collect([]);
                                        }

                                        $lnIdPuntoCargaActual = $oRsTmpReemb1->IdPuntoCarga==null? 1: $oRsTmpReemb1->IdPuntoCarga;

                                        $mrs_Tmp = Procedure::FacturacionCuentasAtencionPtosXIdCuenta($IdCuenta);
                                        $mrs_Tmp = $mrs_Tmp->firstWhere('idPuntoCarga', $lnIdPuntoCargaActual);

                                        if(!$mrs_Tmp) {
                                            $lnTotalPagos = $oRsTmpReemb1->Total - $lnDctosXitem;
                                            $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                                true,
                                                $IdCuenta,
                                                $lnIdPuntoCargaActual,
                                                0,
                                                $lnTotalPagos,
                                                0
                                            );
                                        }else{
                                            $lnTotalPagos = $mrs_Tmp->TotalPagos + ($oRsTmpReemb1->Total - $lnDctosXitem);
                                            $x = Procedure::FacturacionCuentasAtencionPtosActualizar(
                                                false,
                                                $IdCuenta,
                                                $lnIdPuntoCargaActual,
                                                0,
                                                $lnTotalPagos,
                                                0
                                            );
                                        }
                                    }
                                    $oRsTmpReemb1s = collect([]);
                                }
                            }
                        }
                    }
                }

                $rsTmp10s = collect([]);

                dd('solo para Reporte HRA- Si es un Reembolso');
    //             'solo para Reporte HRA- Si es un Reembolso
    //             If $lbEsCuentaPagante = False Then
    //                 With oCommand
    //                     .CommandType = adCmdStoredProc
    //                     Set .ActiveConnection = oConexion
    //                     .CommandTimeout = 150
    //                     .CommandText = "FacturacionReembolsosXcuentaAtencion"
    //                     Set oParameter = .CreateParameter("@$IdCuenta", adInteger, adParamInput, 0, $IdCuenta): .Parameters.Append oParameter
    //                     Set rsTmp10 = .Execute
    //                     Set rsTmp10.ActiveConnection = Nothing
    //                 End With
    //                 Set oCommand = Nothing
    //                 Set oParameter = Nothing
                    
    //                 If rsTmp10.RecordCount > 0 Then
    //                    rsTmp10.MoveFirst
    //                    Do While Not rsTmp10.EOF
    //                         $lnFarmacia = 0: $lnServicio = 0: $lnRx = 0: $lnLaboratorio = 0: $lnOtros = 0
    //                         If $rsTmp10->IdComprobantePago > 0 Then
    //                         Set rsTmpReemb2 = ReembolsoDetalleSeleccionaPorIdComprobantePagoIdCuenta($rsTmp10->IdComprobantePago, oConexion, $IdCuenta)
    //                         If rsTmpReemb2.RecordCount > 0 Then
    //                            $lnTotalReembolsoCta = $lnTotalReembolsoCta + $rsTmp10->Total
    //                             'Reembolsos
    //                             rsTmpReemb2.MoveFirst
    //                             Do While Not rsTmpReemb2.EOF
    //                                $lnFarmacia = $lnFarmacia + rsTmpReemb2.Fields!ReembolsoPagadoFarmacia
    //                                $lnServicio = $lnServicio + rsTmpReemb2.Fields!ReembolsoPagadoServicio
    //                                rsTmpReemb2.MoveNext
    //                             Loop
    //                             rsTmpReemb2.Close
    //                             $lnTFarmacia = $lnTFarmacia + $lnFarmacia
    //                             If $lnFarmacia > 0 Then
    //                                     Set mrs_Tmp = FacturacionCuentasAtencionPtosXIdCuenta($IdCuenta, oConexion)
    //                                     If mrs_Tmp.RecordCount > 0 Then
    //                                         mrs_Tmp.MoveFirst
    //                                         mrs_Tmp.Find "idPuntoCarga=" & sghPuntosCargaBasicos.sghPtoCargaFarmacia
    //                                     End If
    //                                     '
    //                                     With oCommand
    //                                       .CommandType = adCmdStoredProc
    //                                       Set .ActiveConnection = oConexion
    //                                       .CommandTimeout = 150
    //                                       .CommandText = "FacturacionCuentasAtencionPtosActualizar"
    //                                       If mrs_Tmp.EOF Then
    //                                             $lnTotalPagos = $lnFarmacia
    //                                             Set oParameter = .CreateParameter("@lbNueva", adBoolean, adParamInput, 0, True): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, $IdCuenta): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@idPuntoCarga", adInteger, adParamInput, 0, sghPuntosCargaBasicos.sghPtoCargaFarmacia): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@TotalConsumos", adCurrency, adParamInput, 0, 0): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@TotalPagos", adCurrency, adParamInput, 0, 0): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@TotalPagosReembolso", adCurrency, adParamInput, 0, $lnTotalPagos): .Parameters.Append oParameter
    //                                       Else
    //                                             $lnTotalPagos = mrs_Tmp.Fields!TotalPagosReembolso + $lnFarmacia
    //                                             Set oParameter = .CreateParameter("@lbNueva", adBoolean, adParamInput, 0, False): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, $IdCuenta): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@idPuntoCarga", adInteger, adParamInput, 0, sghPuntosCargaBasicos.sghPtoCargaFarmacia): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@TotalConsumos", adCurrency, adParamInput, 0, 0): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@TotalPagos", adCurrency, adParamInput, 0, 0): .Parameters.Append oParameter
    //                                             Set oParameter = .CreateParameter("@TotalPagosReembolso", adCurrency, adParamInput, 0, $lnTotalPagos): .Parameters.Append oParameter
    //                                       End If
    //                                       .Execute
    //                                     End With
    //                                     Set oParameter = Nothing
    //                                     Set oCommand = Nothing
                                        
    //                                     '
    //                             End If
    //                             If $lnServicio > 0 Then
    //                                Set oRsTmpReemb1 = ReembolsoDetalleItemSeleccionarPorIdCuenta($IdCuenta, oConexion)
    //                                If oRsTmpReemb1.RecordCount > 0 Then
    //                                   oRsTmpReemb1.MoveFirst
    //                                   Do While Not oRsTmpReemb1.EOF
    //                                         If $oRsTmpReemb1->IdPuntoCarga = sghPuntosCargaBasicos.sghPtoCargaPatologiaClinica Or $oRsTmpReemb1->IdPuntoCarga = sghPuntosCargaBasicos.sghPtoCargaAnatomiaPatologica1 Or $oRsTmpReemb1->IdPuntoCarga = sghPuntosCargaBasicos.sghPtoCargaBancoSangre1 Or $oRsTmpReemb1->IdPuntoCarga = sghPuntosCargaBasicos.sghPtoCargaBancoSangre2 Then
    //                                            'Laboratorio
    //                                            $lnLaboratorio = $lnLaboratorio + $oRsTmpReemb1->TotalFinanciado
    //                                         ElseIf $oRsTmpReemb1->IdPuntoCarga = sghPuntosCargaBasicos.sghPtoCargaRayosX Then
    //                                            'Rx
    //                                            $lnRx = $lnRx + $oRsTmpReemb1->TotalFinanciado
    //                                         Else
    //                                            $lnOtros = $lnOtros + $oRsTmpReemb1->TotalFinanciado
    //                                         End If
    //                                         $lnIdPuntoCargaActual = IIf(IsNull($oRsTmpReemb1->IdPuntoCarga), 1, $oRsTmpReemb1->IdPuntoCarga)
    //                                         Set mrs_Tmp = FacturacionCuentasAtencionPtosXIdCuenta($IdCuenta, oConexion)
    //                                         If mrs_Tmp.RecordCount > 0 Then
    //                                             mrs_Tmp.MoveFirst
    //                                             mrs_Tmp.Find "idPuntoCarga=" & $lnIdPuntoCargaActual
    //                                         End If
    //                                         '
    //                                         With oCommand
    //                                           .CommandType = adCmdStoredProc
    //                                           Set .ActiveConnection = oConexion
    //                                           .CommandTimeout = 150
    //                                           .CommandText = "FacturacionCuentasAtencionPtosActualizar"
    //                                           If mrs_Tmp.EOF Then
    //                                                 $lnTotalPagos = $oRsTmpReemb1->TotalFinanciado
    //                                                 Set oParameter = .CreateParameter("@lbNueva", adBoolean, adParamInput, 0, True): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, $IdCuenta): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@idPuntoCarga", adInteger, adParamInput, 0, $lnIdPuntoCargaActual): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@TotalConsumos", adCurrency, adParamInput, 0, 0): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@TotalPagos", adCurrency, adParamInput, 0, 0): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@TotalPagosReembolso", adCurrency, adParamInput, 0, $lnTotalPagos): .Parameters.Append oParameter
    //                                           Else
    //                                                 $lnTotalPagos = mrs_Tmp.Fields!TotalPagosReembolso + $oRsTmpReemb1->TotalFinanciado
    //                                                 Set oParameter = .CreateParameter("@lbNueva", adBoolean, adParamInput, 0, False): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, $IdCuenta): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@idPuntoCarga", adInteger, adParamInput, 0, $lnIdPuntoCargaActual): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@TotalConsumos", adCurrency, adParamInput, 0, 0): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@TotalPagos", adCurrency, adParamInput, 0, 0): .Parameters.Append oParameter
    //                                                 Set oParameter = .CreateParameter("@TotalPagosReembolso", adCurrency, adParamInput, 0, $lnTotalPagos): .Parameters.Append oParameter
    //                                           End If
    //                                           .Execute
    //                                         End With
    //                                         Set oParameter = Nothing
    //                                         Set oCommand = Nothing
                                            
    //                                         '
    //                                         oRsTmpReemb1.MoveNext
    //                                   Loop
    //                                End If
    //                                oRsTmpReemb1.Close
    //                             End If
    //                       End If
    //                       End If
    //                       rsTmp10.MoveNext
    //                    Loop
    //                 End If
    //                 rsTmp10.Close
                
    //             'Actualiza Totales en la cuenta
    //             With oCommand
    //               .CommandType = adCmdStoredProc
    //               Set .ActiveConnection = oConexion
    //               .CommandTimeout = 150
    //               .CommandText = "FacturacionCuentasAtencionActualizaImportes"
    //               Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, $IdCuenta): .Parameters.Append oParameter
    //               Set oParameter = .CreateParameter("@TotalExonerado", adCurrency, adParamInput, 0, $lnTotalExoneradoCta): .Parameters.Append oParameter
    //               Set oParameter = .CreateParameter("@TotalAsegurado", adCurrency, adParamInput, 0, IIf($lbEsCuentaPagante = True, 0, $lnTotalConsumosCta)): .Parameters.Append oParameter
    //               Set oParameter = .CreateParameter("@TotalPagado", adCurrency, adParamInput, 0, IIf($lbEsCuentaPagante = True, $lnTotalPagadoCta, $lnTotalReembolsoCta)): .Parameters.Append oParameter
    //               Set oParameter = .CreateParameter("@totalPorPagar", adCurrency, adParamInput, 0, IIf($lbEsCuentaPagante = True, $lnTotalConsumosCta, ($lnTotalConsumosCta - $lnTotalReembolsoCta))): .Parameters.Append oParameter
    //               .Execute
    //             End With
    //             Set oParameter = Nothing
    //             Set oCommand = Nothing
            }
        }
        // If lbTodasLasCuentas = True Then
        //    MsgBox "Nro cuentas procesadas: " & $lnCuentasProcesadas, vbInformation, "Resultado"
        // End If
    }

    public function AdmisionHospModEGRESO()
    {
        // 'Agregar diagnosticos

        // 'Modificar estancias hospitalaria solo si la cuenta aun esta abierta

        // '***************daniel barrantes**************
        // '***************Si el Paciente tiene ALTA MEDICA se genera
        // '***************un SERVICIO a su CUENTA por los 'DIAS DE ESTANCIA'
        $this->saveCuentaPorDiasEstancia();

        // '-----Chequea Si la "Cama de Egreso" no pertenece al "Servicio de Egreso"
        // '-----de ser asi la "cama" pasar�  al "servicio" como PRESTAMO en forma automatica
        if($this->atencion->IdCamaEgreso){
            $camaEgreso = $this->atencion->CamaEgreso;
            if($camaEgreso->IdServicioUbicacionActual != $this->atencion->IdServicioEgreso){
                $camaEgreso->IdServicioUbicacionActual = $this->atencion->IdServicioEgreso;
                $camaEgreso->save();
            }

            $camaMovimiento = CamaMovimiento::create([
                'idCama' => $camaEgreso->IdCama,
                'idServicio' => $this->atencion->IdServicioEgreso,
                'FechaIngreso' => now(),
                'IdUsuarioAuditoria' => now(),
            ]);
            Auditoria::Agregar(auth()->id(), Auditoria::AGREGAR, $camaMovimiento->idMovimiento, CamaMovimiento::tableName());
        }


        // '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento
        // '****Asocia la Cuenta de la madre con la cuenta con el hijo..................tabla: AtencionesHijoMadre
        // exec AtencionesNacimientosAsignaNULLidPacienteNacido
        $an = AtencionNacimiento::where('IdPacienteNacido', $this->atencion->IdPaciente)->update([
            'idPacienteNacido' => $this->atencion->IdPaciente
        ]);

        // exec AtencionesHijoMadre
        $ahm = AtencionHijoMadre::where('idAtencion', $this->atencion->IdAtencion)->delete();

        if( $this->lnIdNacimientoSeleccionado > 0) {
            dd('lnIdNacimientoSeleccionado', $this->lnIdNacimientoSeleccionado);

            $oDOAtencionNacimiento = AtencionNacimiento::find($this->lnIdNacimientoSeleccionado);

            if( $oDOAtencionNacimiento) {
                $lnIdAtencionMadre = $oDOAtencionNacimiento->IdNacimiento;

                // exec AtencionesNacimientosModificar
                $oDOAtencionNacimiento->IdPacienteNacido = $this->atencion->IdPaciente;
                $oDOAtencionNacimiento->save();

                // exec AtencionesHijoMadreAgregar
                // exec AtencionesHijoMadreModificar
                $oDoAtencionesHijoMadre = AtencionHijoMadre::updateOrCreate(
                    ['idAtencion' => $this->atencion->IdAtencion],
                    [
                        'idAtencion' => $this->atencion->IdAtencion,
                        'idAtencionMadre' => $lnIdAtencionMadre,
                    ]
                );
                dd('oDoAtencionesHijoMadre', $oDoAtencionesHijoMadre->toArray());
            }
        }

        $this->atencion->datosAdicionales->save();

        if($this->atencion->datosAdicionales->IdSiaSis){
            $a = Auditoria::AgregarV(
                auth()->id(),
                Auditoria::MODIFICAR,
                $this->atencion->IdCuentaAtencion,
                "FUA",
                1345,
                deviceName(),
                "Cod.Prestacion FUA: ".$this->atencion->datosAdicionales->FuaCodigoPrestacion." N° Cuenta: ".$this->atencion->IdCuentaAtencion
            );
        }

        if($this->atencion->FechaEgreso){
            $this->EpisodioClinicoActualizar();
        }
    }

    public function EpisodioClinicoActualizar()
    {
        if( $this->request->EpisodioNuevo == true) {
            $ultimoEpisodio = $this->atencion->paciente->ultimoEpisodio;

            $episodio = Episodio::create([
                'idEpisodio' => $ultimoEpisodio? $ultimoEpisodio->idEpisodio+1: 1,
                'FechaApertura' => now()->format('Y-m-d'),
                'FechaCierre' => $this->request->EpisodioCerrar==true? $this->atencion->FechaEgreso: null,
                'idPaciente' => $this->atencion->IdPaciente
            ]);

            $ed = EpisodioDetalle::updateOrCreate(
                [
                    'idEpisodio' => $episodio->idEpisodio,
                    'idPaciente' => $episodio->idPaciente,
                    'idAtencion' => $this->atencion->IdAtencion,
                ],
                [
                    'idEpisodio' => $episodio->idEpisodio,
                    'idPaciente' => $episodio->idPaciente,
                    'idAtencion' => $this->atencion->IdAtencion,
                ]
            );
        }else {
            $ed = EpisodioDetalle::firstWhere([
                'idEpisodio' => $this->request->IdEpisodio,
                'idPaciente' => $this->atencion->IdPaciente,
                'idAtencion' => $this->atencion->IdAtencion,
            ]);

            $ed->episodio->update([
                'FechaCierre' => $this->request->EpisodioCerrar==true? $this->atencion->FechaEgreso: now(),
            ]);
        }
    }

    public function CalculaEstanciaParaPacienteConAltaMedica()
    {
        // Dim lnDiasEstancia As Integer: Dim lnHorasEstancia As Integer
        // Dim lcCodServicio As String: Dim lcHoraEstanciaMax  As String
        // Dim lbEliminaConsultaEmerg As Boolean, lnIdServicio As Long
        // Dim lcCodigoNombre As String, lnPrecioUnitario As Double
        // Dim lnIdTipoFinanciamiento As Long, lnIdProducto As Long
        // Dim lnTotalDiasEstancia As Long, lnTotalPagarEstancia As Double
        // Dim oBuscaDiasPaciente As New SIGHDatos.Parametros
        // Dim oRsTmp As New Recordset
        // Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
        // Dim oGenerarRecordsetProductos As New SighFacturacion.dllFactUcEstadoCuenta
        // Dim oConexion As New Connection
        // oConexion.Open sighEntidades.CadenaConexion
        // oConexion.CursorLocation = adUseClient

        $lnIdServicio = 0;

        if( $this->atencion->FechaEgreso){
            // 'Dias de Estancia
            $lnDiasEstancia = $this->DiasDelPacienteEnHospitalizacionEmergencia(
                $this->atencion->FechaIngreso,
                $this->atencion->HoraIngreso,
                $this->atencion->FechaEgreso,
                $this->atencion->HoraEgreso,
                $this->lcHoraEstanciaMax
            );

            // 'Horas de Estancia
            $lnHorasEstancia = $this->HorasDelPacienteEnHospitalizacionEmergencia(
                $this->atencion->FechaIngreso,
                $this->atencion->HoraIngreso,
                $this->atencion->FechaEgreso,
                $this->atencion->HoraEgreso
            );

            // 'Codigo Servicio
            if( $this->atencion->IdTipoServicio == sghTipoServicio_sghHospitalizacion){
               $lnIdServicio = parametro(202);
            }else if( $lnHorasEstancia < 12) {   //'Emergencia Menor a 12 horas
               $lnIdServicio = parametro(203);
            }else if ($lnHorasEstancia <= 24) {  //'Emergencia Entre 12 y 24 horas
               $lnIdServicio = parametro(204);
            }else{                               //'Emergencia >24 horas
               $lnIdServicio = parametro(204);
            }

            $this->oRsEstancia = new EstanciaFactProducto();

            // IdParametro     IdProducto      Descripcion
            // 202             4590            CUIDADOS HOSPITALARIOS INICIALES  (**)
            // 203             4595            ATENCION EN SALA DE OBSERVACION (**)
            // 204             4596            ATENCION EN SALA DE OBSERVACION, DE 12 HORAS A 24 HORAS

            // dd([
            //     'lnIdServicio' => $lnIdServicio,
            //     'lnDiasEstancia' => $lnDiasEstancia,
            //     'lnHorasEstancia' => $lnHorasEstancia,
            // ]);

            // TODO: test cuando servicio id > 0 y si es 0 en donde se genera la facturacion?
            if($lnIdServicio > 0){
                if ($this->atencion->IdTipoServicio == sghTipoServicio_sghHospitalizacion){
                    dd('CalculaEstanciaParaPacienteConAltaMedica() > solo hospitalizacion');

                    // $this->GeneraEstanciaPorCadaServicioHospitalizado(
                    //     $this->atencion->idCuentaAtencion,
                    //     $this->atencion->FechaEgreso,
                    //     $this->atencion->HoraEgreso,
                    //     $oRsEstancia,
                    //     $lnTotalPagarEstancia,
                    //     $lnTotalDiasEstancia,
                    // );
                    // mo_AdminAdmision.GeneraEstanciaPorCadaServicioHospitalizado $this->atencion->idCuentaAtencion, $this->atencion->FechaEgreso, $this->atencion->HoraEgreso, oRsEstancia, lnTotalPagarEstancia, lnTotalDiasEstancia, oConexion
                    // With oRsTmp
                    // .Fields.Append "IdProducto", adInteger
                    // .Fields.Append "CantidadEstancia", adInteger
                    // .Fields.Append "PrecioEstancia", adCurrency
                    // .CursorType = adOpenDynamic
                    // .LockType = adLockOptimistic
                    // .Open
                    // End With
                    // If oRsEstancia.RecordCount > 0 Then
                    // oRsEstancia.Sort = "idProducto"
                    // oRsEstancia.MoveFirst
                    // Do While Not oRsEstancia.EOF
                    //     lnIdProducto = oRsEstancia.Fields!idProducto
                    //     lnPrecioUnitario = oRsEstancia.Fields!PrecioEstancia
                    //     lnDiasEstancia = 0
                    //     Do While Not oRsEstancia.EOF And lnIdProducto = oRsEstancia.Fields!idProducto
                    //         lnDiasEstancia = lnDiasEstancia + oRsEstancia.Fields!CantidadEstancia
                    //         oRsEstancia.MoveNext
                    //         If oRsEstancia.EOF Then
                    //             Exit Do
                    //         End If
                    //     Loop
                    //     oRsTmp.AddNew
                    //     oRsTmp.Fields!idProducto = lnIdProducto
                    //     oRsTmp.Fields!CantidadEstancia = lnDiasEstancia
                    //     oRsTmp.Fields!PrecioEstancia = lnPrecioUnitario
                    //     oRsTmp.Update
                    // Loop
                    // oRsEstancia.Close
                    // Set oRsEstancia = oRsTmp
                    // End If
                }else{
                    // '********cabecera/detalle
                    $lnPrecioUnitario = 0;

                    $oDoCatalogoServicioHosp = CatalogoServicioHosp::firstWhere([
                        'IdProducto' => $lnIdServicio,
                        'IdTipoFinanciamiento' => $this->atencion->IdTipoFinanciamiento,
                    ]);

                    $oDoCatalogoServicioHosp = $oDoCatalogoServicioHosp?? new CatalogoServicioHosp(['PrecioUnitario' => 0]);

                    // Set oDoCatalogoServicioHosp = mo_AdminFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdTipoFinanciamiento)
                    if ($oDoCatalogoServicioHosp->PrecioUnitario == 0 && $oDoCatalogoServicioHosp->SeUsaSinPrecio==false){
                        $catServicio = CatalogoServicio::find($lnIdServicio);
                        $lcCodigoNombre = $catServicio->Codigo.' '.$catServicio->Nombre;
                        $error = "Tiene problemas con el ID SERVICIO: ".$lcCodigoNombre."\npara el Producto/Plan: ".$this->atencion->IdTipoFinanciamiento."\n...consulte al ADMINISTRADOR DEL SISTEMA....";
                        dd($error);
                        // TODO: validar esta regla al inicio del controlador
                    }

                    $lnPrecioUnitario = $oDoCatalogoServicioHosp->PrecioUnitario;

                    $this->oRsEstancia->IdProducto = $lnIdServicio;
                    $this->oRsEstancia->CantidadEstancia = $lnDiasEstancia;
                    $this->oRsEstancia->PrecioEstancia = $lnPrecioUnitario;
                    // dd($this->oRsEstancia->toArray());
                }
            }

        }else{
            dd('CalculaEstanciaParaPacienteConAltaMedica no fecha egreso. No existe codigo');
        }

        return true;
    }

    public function DiasDelPacienteEnHospitalizacionEmergencia(
        $fechaIngreso,
        $horaIngreso,
        $fechaAlta,
        $horaAlta,
        $horaEstanciaMax
    ){
        $fechaInicial = Carbon::create($fechaIngreso->format('Y-m-d').' '.$horaIngreso);
        $fechaFinal = Carbon::create($fechaAlta->format('Y-m-d').' '.$horaAlta);
        $horaAltaInt =  (int)$fechaFinal->format('h');

        $diasEstancia = $fechaFinal->diffInDays($fechaInicial)+1;

        if($diasEstancia == 0) {
            $diasEstancia = 1;
        }else if($horaAltaInt > $horaEstanciaMax) {
            $diasEstancia++;
        }

        return $diasEstancia;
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


    //OK
    public function saveDatosAdicionalesAlta()
    {
        $this->atencion->datosAdicionalesAlta->Pronostico = $this->request->Pronostico;
        $this->atencion->datosAdicionalesAlta->RecomendacionesyTratamiento = $this->request->RecomendacionesyTratamiento;
        $this->atencion->datosAdicionalesAlta->EnfermedadActual = $this->request->EnfermedadActual;
        $this->atencion->datosAdicionalesAlta->NroActaDef = $this->request->NroActaDef;
        $this->atencion->datosAdicionalesAlta->save();
        // dd('datosAdicionalesAlta', $this->atencion->datosAdicionalesAlta->toArray());
    }

    //OK
    public function RegistrarCuentasEmerHosp()
    {
        $x = Procedure::GenerarCuentasEmergHospi($this->atencion->IdPaciente, $this->atencion->IdCuenta);
        return $x;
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
            $x = Cama::desocupar($estancia->IdCama);
        }

        $estancia->save();
        // dd('estancia actual', $estancia->toArray());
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
            dd('TODO: verificar de donde cargan el servicio de egreso a la vista');
            // TODO: verificar de donde cargan el servicio de egreso a la vista
            $this->atencion->IdServicioEgreso = $this->request->IdServicioEgreso;
        }

        $this->atencion->IdTipoAlta = $this->request->IdTipoAlta;
        $this->atencion->IdMedicoEgreso = $this->request->IdMedicoEgreso;
        $this->atencion->save();

        Auditoria::AgregarV(auth()->id(), "M", $this->atencion->IdAtencion, "Atenciones", 0, deviceName(), "");
        // dd('atencion', $this->atencion->toArray());


        if($this->atencion->FechaEgreso) {
            $this->atencion->cuenta->IdEstado = sghEstadoCuenta_sghConAltaMedica;
        }
        $this->atencion->cuenta->IdUsuarioModifica = auth()->id();
        $this->atencion->cuenta->save();
        // dd('cuenta', $this->atencion->cuenta->toArray());

    }

    public function saveAtencionDatosAdicionales()
    {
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
        $diagnosticos = $diagnosticos?? [];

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

        $this->atencion->diagnosticos()->where('IdClasificacionDx', $IdClasificacion)->delete();

        $this->atencion->diagnosticos()->saveMany($diagnosticos);

        return $diagnosticos;
        // dd("Diagnosticos tipo: $IdClasificacion", $diagnosticos->toArray());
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
                $atencion->FechaIngreso, $atencion->HoraIngreso,
                $ldFechaAltaMedica, $lcHoraAltaMedica,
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
                // $lnPrecioParticular = ReglasCaja::FactCatalogoServicioDevuelvePrecioUnitario($oRsTmp->idproducto, 1)
                $lnPrecioParticular = $estancia->producto->precios()->firstWhere('IdTipoFinanciamiento', 1)->PrecioUnitario;
                // lnPrecioDespacho = mo_ReglasCaja.FactCatalogoServicioDevuelvePrecioUnitario($oRsTmp->idproducto, $oRsTmp->IdTipoFinanciamiento)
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
