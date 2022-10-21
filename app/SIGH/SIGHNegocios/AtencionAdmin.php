<?php

namespace App\SIGH\SIGHNegocios;

use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\Auditoria;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\Estancia;
use App\SIGH\SIGHCommon\FactOrdenServicio;
use App\SIGH\SIGHCommon\FactOrdenServicioPago;
use App\SIGH\SIGHCommon\FacturacionServicioDespacho;
use App\SIGH\SIGHCommon\FacturacionServicioFinanciamiento;
use App\SIGH\SIGHCommon\FacturacionServicioPago;
use App\SIGH\SIGHCommon\TipoFinanciamiento;
use App\SIGH\SIGHMaster\CatalogoServicio;
use App\SIGH\SIGHMaster\CatalogoServicioHosp;
use App\SIGH\SIGHSis\ReglasFacturacion;
use App\SIGH\SIGHSis\ReglasSISgalenhos;
use Carbon\Carbon;
use sghEstadoCuenta;
use sghFuenteFinanciamiento;
use sghTipoNumeracionDeNroHistoria;
use sghTipoServicio;

class AtencionAdmin extends Atencion {

    public $fechaHoraIngreso;

    public $request;

    public $validaPrioridad;

    public $isNew = false;

    private $beforeIdPaciente;

    private $beforeIdCamaIngreso;

    private $beforeIdTipoFinanciamiento;

    public function saveData($request)
    {
        $this->request = $request;

        $this->isNew = !$this->IdAtencion;

        $this->beforeIdCamaIngreso = $this->IdCamaIngreso;

        $this->beforeIdPaciente = $this->IdPaciente;

        $this->beforeIdTipoFinanciamiento = $this->IdTipoFinanciamiento;


        // $this->changedPaciente = $this->isNew? false: ($this->beforeIdPaciente!=$this->request->IdPaciente);


        $this->fechaHoraIngreso = Carbon::parse($this->request->FechaHoraIngreso);

        // 'Agregar cuenta atencion
        $this->saveCuenta();

        // 'Agregar atencion
        $this->saveAtencion();


        // 'Agregar solicitud de prestamo
        $this->saveSolicitudPrestamo();

        // 'Agregar causa externa de morbilidad para paciente de emergencia
        $this->saveAtencionEmergencia();

        // '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento (ANALIZAR EN ESTE PROCESO)

        // 'datos adicionales
        $this->saveDatosAdicionales();

        // 'Agregar estancia en el servicio (y cama si es requerido)
        $this->saveEstanciaIngreso();



        $this->saveSoloEmergencia();
        // dd('atencion success', $this->toArray());
    }

    public function saveSoloEmergencia()
    {
        // servicio de facturacion para emergencia
        $IdServicio = ReglasFacturacion::ObtenerCodigoDeConsultaDeEmergencia();
        $PrecioUnitario = $this->getPrecioServicioEmergencia($IdServicio);
        $financiamientoGeneraPago = $this->tipoFinanciamiento->GeneraPago==1;
        // dd($this->tipoFinanciamiento);

        $IdTipoFinanciamiento = $this->IdFormaPago;
        $IdFuenteFinanciamiento = $this->idFuenteFinanciamiento;


        // 'Crear orden de servicio
        $factOrdenServicio = FactOrdenServicio::firstWhere([
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdPuntoCarga' => 10,   //'Admision de emergencia
        ])?? new FactOrdenServicio([
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdPuntoCarga' => 10,
            'FechaCreacion' => now()
        ]);

        $factOrdenServicio->IdServicioPaciente = $this->IdServicioIngreso;
        $factOrdenServicio->IdEstadoFacturacion = 1;               //'Registrado
        $factOrdenServicio->IdPaciente = $this->IdPaciente;
        $factOrdenServicio->idTipoFinanciamiento = $IdTipoFinanciamiento;
        $factOrdenServicio->idFuenteFinanciamiento = $IdFuenteFinanciamiento;
        $factOrdenServicio->IdUsuario = auth()->id();
        $factOrdenServicio->FechaDespacho = $factOrdenServicio->FechaCreacion;
        $factOrdenServicio->IdUsuarioDespacho = auth()->id();
        $factOrdenServicio->save();
        // dd('factOrdenServicio', $factOrdenServicio->toArray());

        // 'Despachos
        $facturacionServicioDespacho = FacturacionServicioDespacho::updateOrCreate([
            'idOrden' => $factOrdenServicio->IdOrden,
            'IdProducto' => $IdServicio,
        ], [
            'Cantidad' => 1,
            'Precio' => $PrecioUnitario,
            'Total' => $PrecioUnitario,
            'idReceta' => 0,
        ]);
        // dd('facturacionServicioDespacho', $facturacionServicioDespacho->toArray());

        // TODO: si el financiamiento cambia eliminar las siguientes tablas y crear nuevamente



        if($this->isNew==false){ // modo edicion
            // verificar si a cambiado el tipo financiamiento
            if($this->beforeIdTipoFinanciamiento != $this->IdTipoFinanciamiento) {


                $t1 = 0;
                $t2 = 0;
                $t3 = 0;

                if($factOrdenServicioPago = FactOrdenServicioPago::firstWhere('idOrden', $factOrdenServicio->IdOrden)){
                    $t2 = FacturacionServicioPago::where([
                        'idOrdenPago' => $factOrdenServicioPago->idOrdenPago,
                        'idProducto' => $IdServicio,
                    ])->delete();

                    $t1 = FactOrdenServicioPago::where('idOrden', $factOrdenServicio->IdOrden)->delete();
                }

                $t3 = FacturacionServicioFinanciamiento::where([
                    'idOrden' => $factOrdenServicio->IdOrden,
                    'idProducto' => $IdServicio,
                ])->delete();
                // dd($t1, $t2, $t3);
            }
        }

        if($financiamientoGeneraPago){
            // '***********Contado ***********
            $factOrdenServicioPago = FactOrdenServicioPago::firstWhere([
                'idOrden' => $factOrdenServicio->IdOrden
            ])?? new FactOrdenServicioPago([
                'idOrden' => $factOrdenServicio->IdOrden,
                'FechaCreacion' => $factOrdenServicio->FechaCreacion,
            ]);

            $factOrdenServicioPago->IdEstadoFacturacion = 1;   //'Registrado
            $factOrdenServicioPago->IdUsuario = auth()->id();
            $factOrdenServicioPago->ImporteExonerado = 0;
            $factOrdenServicioPago->save();
            // dd('factOrdenServicioPago', $factOrdenServicioPago->toArray());

            // '***********Contado ***********
            $facturacionServicioPago = FacturacionServicioPago::updateOrCreate([
                'idOrdenPago' => $factOrdenServicioPago->idOrdenPago,
                'idProducto' => $IdServicio,
            ], [
                'Cantidad' => 1,
                'Precio' => $PrecioUnitario,
                'Total' => $PrecioUnitario,
            ]);
            // dd('facturacionServicioPago', $facturacionServicioPago->toArray());
        }else{
            // '***********Sis,Soat,exoneracion, convenio ***********
            $facturacionServicioFinanciamiento = FacturacionServicioFinanciamiento::firstWhere([
                'idOrden' => $factOrdenServicio->IdOrden,
                'idProducto' => $IdServicio,
            ])?? new FacturacionServicioFinanciamiento([
                'idOrden' => $factOrdenServicio->IdOrden,
                'idProducto' => $IdServicio,
            ]);
            // $facturacionServicioFinanciamiento = new FacturacionServicioFinanciamiento();



            $facturacionServicioFinanciamiento->idOrden = $factOrdenServicio->IdOrden;
            $facturacionServicioFinanciamiento->idProducto = $IdServicio;
            $facturacionServicioFinanciamiento->idFuenteFinanciamiento = $IdFuenteFinanciamiento;
            $facturacionServicioFinanciamiento->IdTipoFinanciamiento = $IdTipoFinanciamiento;
            $facturacionServicioFinanciamiento->CantidadFinanciada = 1;
            $facturacionServicioFinanciamiento->FechaAutoriza = now()->format('d-m-Y');
            $facturacionServicioFinanciamiento->IdUsuarioAutoriza = auth()->id();
            $facturacionServicioFinanciamiento->PrecioFinanciado = $PrecioUnitario;
            $facturacionServicioFinanciamiento->TotalFinanciado = $PrecioUnitario;
            $facturacionServicioFinanciamiento->idEstadoFacturacion = 1;
            $facturacionServicioFinanciamiento->save();
            // dd('facturacionServicioFinanciamiento', $facturacionServicioFinanciamiento->toArray());
        }
    }

    public function getPrecioServicioEmergencia($IdServicio)
    {

        $servicioHos = CatalogoServicioHosp::firstWhere([
            'IdProducto' => $IdServicio,
            'IdTipoFinanciamiento' => $this->IdFormaPago,
        ]);

        if( $servicioHos->PrecioUnitario == 0 && $servicioHos->SeUsaSinPrecio == false){
            $item = CatalogoServicio::find($IdServicio);
            $codigoNombre = $item->Codigo . " " . $item->Nombre;

            $errorMessage = "Tiene problemas con el ID SERVICIO: ".$codigoNombre." para el PRODUCTO/PLAN: ".$this->IdFormaPago." ...consulte al ADMINISTRADOR DEL SISTEMA....";
            throw new \Exception($errorMessage);
        }else{
            return $servicioHos->PrecioUnitario;
        }

    }

    public function saveAtencion()
    {
        $this->IdCuentaAtencion = $this->cuenta->IdCuentaAtencion;
        $this->IdEspecialidadMedico = $this->request->IdEspecialidad;
        $this->IdMedicoIngreso = $this->request->IdMedicoIngreso;
        $this->IdMedicoEgreso = null;
        $this->IdServicioIngreso = $this->request->IdServicioIngreso;
        $this->IdOrigenAtencion = $this->request->IdOrigenAtencion;
        $this->IdPaciente = $this->request->IdPaciente;
        $this->IdDestinoAtencion = 0;
        $this->HoraIngreso = $this->fechaHoraIngreso->format('H:i');
        $this->FechaIngreso = $this->fechaHoraIngreso->format('d-m-Y');
        $this->FechaEgreso = null;
        $this->HoraEgreso = null;
        $this->IdTipoServicio = $this->request->IdTipoServicio;
        $this->Edad = $this->request->Edad;
        $this->IdTipoEdad = $this->request->IdTipoEdad;
        $this->IdPaciente = $this->request->IdPaciente;

        $IdTipoCondicionALEstab = null;
        $IdTipoCondicionAlServicio = null;

        // 'Estos datos llenaran  en el modulo de registro de atenciones
        ReglasComunes::TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
            $IdTipoCondicionALEstab,
            $IdTipoCondicionAlServicio,
            $this->FechaIngreso,
            $this->IdAtencion,
            $this->IdServicioIngreso,
            $this->IdPaciente,
        );
        // dd([
        //     'IdTipoCondicionALEstab' => $IdTipoCondicionALEstab,
        //     'IdTipoCondicionAlServicio' => $IdTipoCondicionAlServicio,
        // ]);

        $this->IdTipoCondicionALEstab = $IdTipoCondicionALEstab;
        $this->IdTipoCondicionAlServicio = $IdTipoCondicionAlServicio;
        $this->FechaEgresoAdministrativo = 0;
        $this->IdCamaIngreso = $this->request->IdCamaIngreso;
        $this->HoraEgresoAdministrativo = null;
        $this->IdCamaEgreso = $this->request->IdServicioIngreso;
        $this->IdCondicionAlta = 0;
        $this->IdServicioEgreso = $this->request->IdServicioIngreso;

        $this->IdTipoAlta = 0;
        $this->validaPrioridad = true;
        if( $this->request->IdTipoGravedad == $this->IdTipoGravedad){
            $this->validaPrioridad = false;
        }

        $this->IdTipoGravedad = $this->request->IdTipoGravedad;
        $this->IdFormaPago = $this->request->IdFormaPago;
        $this->idFuenteFinanciamiento = $this->request->IdFuenteFinanciamiento;
        $this->IdEstadoAtencion = 1;
        $this->save();
        // dd('atencion', $this->toArray());
        return $this;
    }

    public function saveCuenta()
    {
        $this->cuenta->IdPaciente = $this->request->IdPaciente;
        $this->cuenta->TotalAsegurado = 0;
        $this->cuenta->TotalExonerado = 0;
        $this->cuenta->TotalPagado = 0;
        $this->cuenta->TotalPorPagar = 0;
        $this->cuenta->IdEstado = sghEstadoCuenta::sghAbierto;
        $this->cuenta->FechaApertura = $this->fechaHoraIngreso->format('d-m-Y');
        $this->cuenta->HoraApertura = $this->fechaHoraIngreso->format('H:i');
        $this->cuenta->fechaCierre = null;
        $this->cuenta->HoraCierre = null;
        $this->cuenta->save();
        // dd('cuenta', $this->cuenta->toArray());
        return $this->cuenta;
    }

    public function saveSolicitudPrestamo()
    {
        if( in_array($this->paciente->IdTipoNumeracion, [
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual,
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica,
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada
            ])
        ){
            // InicializarPrestamoAutomaticoEmerg()
            // $this->historiaSolicitada = new HistoriaSolicitada();
            $this->historiaSolicitada->IdPaciente = $this->paciente->IdPaciente;
            $this->historiaSolicitada->fechaSolicitud = now()->format('d-m-Y');
            $this->historiaSolicitada->horaSolicitud = now()->format('H:i');
            $this->historiaSolicitada->fechaRequerida = $this->FechaIngreso->format('d-m-Y');
            $this->historiaSolicitada->horaRequerida = $this->HoraIngreso;
            $this->historiaSolicitada->IdMotivo = 1;
            $this->historiaSolicitada->IdServicio = $this->IdServicioIngreso;
            $this->historiaSolicitada->Observacion = "ADMISION EMERGENCIA: Fecha Ingreso: ".$this->FechaIngreso->format('d/m/Y');
            // $historiaSolicitada->IdAtencion = $this->IdAtencion;
            $this->historiaSolicitada->save();
            // dd('historiaSolicitada', $this->historiaSolicitada->toArray());
            return $this->historiaSolicitada;
        }
    }

    public function saveAtencionEmergencia()
    {
        // $this->atencionEmergencia->IdAtencion = $this->atencion->IdAtencion;
        $this->atencionEmergencia->IdCausaExternaMorbilidad = $this->request->IdCausaExternaMorbilidad;
        $this->atencionEmergencia->IdClaseAccidente = $this->request->IdClaseAccidente;
        $this->atencionEmergencia->IdGrupoOcupacionalALAB = $this->request->IdGrupoOcupacionalALAB;
        $this->atencionEmergencia->IdLugarEvento = $this->request->IdLugarEvento;
        $this->atencionEmergencia->IdPosicionLesionadoALAB = $this->request->IdPosicionLesionadoALAB;
        $this->atencionEmergencia->IdRelacionAgresorVictima = $this->request->IdRelacionAgresorVictima;
        $this->atencionEmergencia->IdSeguridad = $this->request->IdSeguridad;
        $this->atencionEmergencia->IdTipoAgenteAGAN = $this->request->IdTipoAgenteAGAN;
        $this->atencionEmergencia->IdTipoEvento = $this->request->IdTipoEvento;
        $this->atencionEmergencia->IdTipoTransporte = $this->request->IdTipoTransporte;
        $this->atencionEmergencia->IdTipoVehiculo = $this->request->IdTipoVehiculo;
        $this->atencionEmergencia->IdUbicacionLesionado = $this->request->IdUbicacionLesionado;
        $this->atencionEmergencia->save();
        // dd('atencionEmergencia', $this->atencionEmergencia->toArray());
        return $this->atencionEmergencia;
    }

    public function saveDatosAdicionales()
    {
        if( $this->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios){
            $factOrdenServicio = new FactOrdenServicio();
            $factOrdenServicio->FechaCreacion = now();
            $factOrdenServicio->IdCuentaAtencion = $this->IdCuentaAtencion;
            $factOrdenServicio->IdServicioPaciente = $this->IdServicioIngreso;
            $factOrdenServicio->IdEstadoFacturacion = 1;               //'Registrado
            $factOrdenServicio->IdPaciente = $this->IdPaciente;
            $factOrdenServicio->IdPuntoCarga = 1;   //'Consumo Servicio
            $factOrdenServicio->idTipoFinanciamiento = $this->IdFormaPago;             //'(Contado,sis,soat,convenio,exonerado)
            $factOrdenServicio->idFuenteFinanciamiento = $this->idFuenteFinanciamiento;
            $factOrdenServicio->IdUsuario = auth()->id();
            $factOrdenServicio->FechaDespacho = now();
            $factOrdenServicio->IdUsuarioDespacho = auth()->id();
            $factOrdenServicio->FechaHoraRealizaCpt = now();
            // $factOrdenServicio->save();
            //TODO: no se guarda este modelo, solo se settea para ejecutar los procedimientos alamacenados acontinuacion


            $financiamientoGeneraPago = $this->tipoFinanciamiento->GeneraPago==1;
            // dd('factOrdenServicio', $factOrdenServicio->toArray());
            if($financiamientoGeneraPago){
                // dd('exec GenerarEnfermeriaParticular');
                // TODO: no existe procedimiento en db jaen
                // oFactOrdenesServicio.InsertarPrioridadParticular(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad) Then
            }else{
                // dd('exec FactOrdenServicioAgregarPrioridad');
                // TODO: no existe procedimiento en db jaen
                // $Orden = oFactOrdenesServicio.InsertarPrioridad(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad)
            }
        }

        $this->datosAdicionales->IdMedicoRespNacimiento = $this->request->IdMedicoNacimiento;
        $this->datosAdicionales->IdTipoReferenciaOrigen = $this->request->IdTipoReferenciaOrigen;

        if( $this->request->IdTipoReferenciaOrigen == 1){
            $this->datosAdicionales->IdEstablecimientoOrigen = $this->request->IdEstablecimientoOrigen;
            $this->datosAdicionales->IdEstablecimientoNoMinsaOrigen = null;
        }else{
            $this->datosAdicionales->IdEstablecimientoOrigen = null;
            $this->datosAdicionales->IdEstablecimientoNoMinsaOrigen = $this->request->IdEstablecimientoOrigen;
        }

        $this->datosAdicionales->RecienNacido = $this->request->RecienNacido == 1;
        $this->datosAdicionales->HuboInfeccionIntraHospitalaria = false;
        $this->datosAdicionales->NroReferenciaOrigen = $this->request->NroReferenciaOrigen;
        $this->datosAdicionales->DireccionDomicilio = $this->paciente->DireccionDomicilio;
        $this->datosAdicionales->NombreAcompaniante = $this->request->NombreAcompaniante;

        if( $this->request->IdFuenteFinanciamiento == sghFuenteFinanciamiento::sghFFSIS){
            $lnAfiliacionSIS4 = null;
            $lcSIScodigo = null;
            $lcCodigoEstablecimientoAdscripcionSIS = null;

            $sisFiliacion = ReglasSISgalenhos::SisFiliacionesDevuelveKEY(
                $this->paciente->ApellidoPaterno,
                $this->paciente->ApellidoMaterno,
                $this->paciente->PrimerNombre,
                $this->paciente->FechaNacimiento
            );

            if($sisFiliacion){
                $lnAfiliacionSIS4 = $sisFiliacion->idSiasis;
                $lcSIScodigo = $sisFiliacion->Codigo;
                $lcCodigoEstablecimientoAdscripcionSIS = substr('00000'.$sisFiliacion->CodigoEstablAdscripcion, -5);
            }

            $this->datosAdicionales->IdSiaSis = $lnAfiliacionSIS4;
            $this->datosAdicionales->SisCodigo = $lcSIScodigo;
            $this->datosAdicionales->FuaCodigoPrestacion = $this->request->CodigoPrestacion;

            //TODO: este procedimiento no existe en la version anterior
            // $row = Procedure::ObtenerCodPrestacion($request['registroIdServicioIngreso'], $this->atencion->IdAtencion)[0]?? null;
        }else{
            $this->datosAdicionales->IdSiaSis = null;
            $this->datosAdicionales->SisCodigo = null;
            $this->datosAdicionales->FuaCodigoPrestacion = null;
        }

        // $this->datosAdicionales->idAtencion = $this->atencion->IdAtencion;
        // $this->datosAdicionales->NroExpediente = $this->request->NroExpediente; //NOTE: no implementado en la vista
        $this->datosAdicionales->save();

        if( $this->datosAdicionales->IdSiaSis > 0){
            Auditoria::AgregarV(auth()->id(), "A", $this->IdCuentaAtencion, "FUA", 1345, deviceName(), "Cod.Prestacion FUA: ".$this->datosAdicionales->FuaCodigoPrestacion." N° Cuenta: ".$this->IdCuentaAtencion);
        }
        // dd('atencionDatosAdicionales', $this->datosAdicionales->toArray());
        return $this->datosAdicionales;
    }

    public function saveEstanciaIngreso()
    {
        $llegoAlServicio = !$this->servicioEgreso->EsObservacionEmergencia;

        $estancia = $this->estancias()->where('Secuencia', 1)->first()
            ?? new Estancia(['IdAtencion' => $this->IdAtencion, 'Secuencia' => 1]);

        $beforeIdCama = $estancia->IdCama;

        $estancia->IdServicio = $this->request->IdServicioIngreso;
        $estancia->IdMedicoOrdena = $this->request->IdMedicoIngreso;
        $estancia->FechaOcupacion = $this->fechaHoraIngreso->format('d-m-Y');
        $estancia->HoraOcupacion = $this->fechaHoraIngreso->format('H:i');
        $estancia->IdCama = $this->request->IdCamaIngreso;
        $estancia->FechaDesocupacion = null;
        $estancia->HoraDesocupacion = null;
        $estancia->DiasEstancia = null;
        $estancia->IdFacturacionServicio = null;
        $estancia->LlegoAlServicio = $llegoAlServicio;
        $estancia->save();


        if($this->isNew){
            if($estancia->IdCama){
                EstanciaAdmin::ocuparCama($this->IdPaciente, $estancia->IdCama);
            }
        }else { //modo edicion
            // verificamos si tenia cama antes
            // dd([
            //     'beforeIdCamaIngreso' => $this->beforeIdCamaIngreso,
            //     'beforeIdPaciente' => $this->beforeIdPaciente,
            //     'IdPaciente' => $this->IdPaciente,
            // ]);

            if($this->beforeIdCamaIngreso){
                $x = Cama::where([
                    'IdCama' => $this->beforeIdCamaIngreso,
                    'IdPaciente' => $this->beforeIdPaciente,
                ])->update([
                    'IdPaciente' => null,
                    'IdEstadoCama' => 1,
                ]);
                // dd($x);
            }

            if($estancia->IdCama){
                EstanciaAdmin::ocuparCama($this->IdPaciente, $estancia->IdCama);
            }
        }
        $this->load('estancias');
        return $this->estancias;
    }
}
