<?php

namespace App\SIGH\Negocios;

use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\Models\Facturacion\ServicioPago;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\SIGHSis\ReglasFacturacion;
use Carbon\Carbon;
use Modules\Emergencia\Models\Triaje;
use Modules\Enfermeria\Models\SignoVital;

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
        $this->saveSoloEmergencia(); //debe ir antes que saveDatosAdicionales
        // dd('atencion success', $this->toArray());

        // 'datos adicionales
        $this->saveDatosAdicionales();

        // 'Agregar estancia en el servicio (y cama si es requerido)
        $this->saveEstanciaIngreso();

        // Agregar Triaje (New)
        $this->saveTriaje();
        // dd('ok');
    }

    // 'Copiar datos del triaje a la Anamnesis de Galenhos y crear la primera evolucion
    public function copyToConsultaEmergencia($triaje)
    {
        if($triaje->TipoAtencion == Triaje::TA_CONSULTA_RAPIDA){
            $this->atencionEmergencia->IdMedico = $triaje->Usuario->Medico->IdMedico;
            $this->atencionEmergencia->FechaRegistro = $triaje->FechaCreacion;
        }
        $this->atencionEmergencia->Motivo = $triaje->MotivoConsulta;
        $this->atencionEmergencia->save();
        // dd('atencionEmergencia', $this->atencionEmergencia->toArray(), $triaje->FechaCreacion);


        // // Crear primera evolucion
        // $evolucion = new Evolucion();
        // $evolucion->Fecha = $triaje->FechaCreacion;
        // $evolucion->IdAtencion = $this->IdAtencion;
        // $evolucion->SecuenciaEstancia = 1;
        // $evolucion->IdServicio = $triaje->IdServicio;
        // $evolucion->IdMedico = $triaje->Usuario->Medico->IdMedico;
        // $evolucion->Subjetivo = null;
        // $evolucion->Apreciacion = null;
        // $evolucion->Plan = null;
        // $evolucion->EFGeneral = null;
        // $evolucion->EFRespiratorio = null;
        // $evolucion->EFCardiovascular = null;
        // $evolucion->EFAbdomen = null;
        // $evolucion->EFNeurologico = null;
        // $evolucion->EFGenitourinario = null;
        // $evolucion->EFLocomotor = null;
        // $evolucion->Otros = null;
        // $evolucion->Evolucion = null;
        // $evolucion->save();
        // $evolucion->copiarDiagnosticosPrevios();
        // dd('evolucion', $evolucion->load('evolucionDiagnosticos')->toArray());
    }

    public function copyToTriajeCe($sv)
    {
        // dd($sv->toArray());
        if($this->triajeCe->TriajeFecha==null){
            $this->triajeCe->NroHistoriaClinica = $this->NroHistoria;
            $this->triajeCe->TriajeFecha = now();
            $this->triajeCe->TriajeEdad = $this->EdadAnios;
            $this->triajeCe->NroHistoriaClinica = $this->Paciente->NroHistoriaClinica;
        }

        $this->triajeCe->TriajePresion = $sv->Presion;
        $this->triajeCe->TriajeTalla = $sv->Talla;
        $this->triajeCe->TriajeTemperatura = $sv->Temp;
        $this->triajeCe->TriajePeso = $sv->Peso;
        $this->triajeCe->TriajePulso = $sv->Pulso;
        $this->triajeCe->TriajeFrecRespiratoria = $sv->Fr;
        $this->triajeCe->TriajeFrecCardiaca = $sv->Fc;
        $this->triajeCe->TriajeSaturacion = $sv->Sato2;
        $this->triajeCe->TriajeIdUsuario = $sv->IdUsuario;
        $this->triajeCe->save();
        // dd('triajeCe', $this->triajeCe->toArray());
    }

    public function copyToSignosVitalesEnfermeria($sv)
    {
        $signoVital = new SignoVital();
        $signoVital->IdAtencion = $this->IdAtencion;
        $signoVital->Fecha = $sv->FechaCreacion;
        $signoVital->IdUsuario = $sv->IdUsuario;
        $signoVital->Presion = $sv->Presion;
        $signoVital->Temp = $sv->Temp;
        $signoVital->Peso = $sv->Peso;
        $signoVital->Talla = $sv->Talla;
        $signoVital->Pulso = $sv->Pulso;
        $signoVital->Sato2 = $sv->Sato2;
        $signoVital->Fc = $sv->Fc;
        $signoVital->Fr = $sv->Fr;
        $signoVital->save();
    }

    public function updateData($request)
    {
        $this->request = $request;
        $this->fechaHoraIngreso = Carbon::parse($this->request->FechaHoraIngreso);

        // DATOS DE LA ATENCION
        $this->IdOrigenAtencion = $this->request->IdOrigenAtencion;
        $this->IdServicioIngreso = $this->request->IdServicioIngreso;
        $this->FechaIngreso = $this->fechaHoraIngreso->format('Y-m-d');
        $this->HoraIngreso = $this->fechaHoraIngreso->format('H:i');
        $this->IdMedicoIngreso = $this->request->IdMedicoIngreso;
        $this->Edad = $this->request->Edad;
        $this->IdTipoEdad = $this->request->IdTipoEdad;
        $this->IdTipoGravedad = $this->request->IdTipoGravedad;
        $this->save();
        // dd('atencion', $this->toArray());

        // DATOS ADICIONALES DE LA ATENCION
        $this->datosAdicionales->NombreAcompaniante = $this->request->NombreAcompaniante;
        if($this->request->IdTipoReferenciaOrigen) {
            $this->datosAdicionales->IdTipoReferenciaOrigen = $this->request->IdTipoReferenciaOrigen;
            $this->datosAdicionales->NroReferenciaOrigen = $this->request->NroReferenciaOrigen;
            if( $this->request->IdTipoReferenciaOrigen == 1){
                $this->datosAdicionales->IdEstablecimientoOrigen = $this->request->IdEstablecimientoOrigen;
                $this->datosAdicionales->IdEstablecimientoNoMinsaOrigen = null;
            }else{
                $this->datosAdicionales->IdEstablecimientoOrigen = null;
                $this->datosAdicionales->IdEstablecimientoNoMinsaOrigen = $this->request->IdEstablecimientoOrigen;
            }
        }else {
            $this->datosAdicionales->IdTipoReferenciaOrigen = null;
            $this->datosAdicionales->NroReferenciaOrigen = null;
            $this->datosAdicionales->IdEstablecimientoOrigen = null;
            $this->datosAdicionales->IdEstablecimientoNoMinsaOrigen = null;
        }
        $this->datosAdicionales->save();
        // dd('datosAdicionales', $this->datosAdicionales->toArray());

        // causasExternas
        $this->saveAtencionEmergencia();
        // dd('atencionEmergencia', $this->atencionEmergencia->toArray());

        // dd('todo ok');

        return $this;
    }

    public function saveTriaje()
    {
        if( $this->request->IdTriaje ){
            $triaje = Triaje::with([
                'triajeDiagnosticos.diagnostico',
                'triajeDiagnosticos.subclasificacionDx',
            ])->find($this->request->IdTriaje);


            // Copiamos los diagnosticos de triaje a la atencion
            $atencionDiagnosticos = $triaje->triajeDiagnosticos->map(function($triajeDiagnostico){
                return new AtencionDiagnostico([
                    'IdDiagnostico' => $triajeDiagnostico->IdDiagnostico,
                    'IdSubclasificacionDx' => $triajeDiagnostico->subClasificacionDx->IdSubclasificacionDx,
                    'IdClasificacionDx' => $triajeDiagnostico->subClasificacionDx->IdClasificacionDx,
                    'idordenDx' => $triajeDiagnostico->IdOrdenDx,
                    'GrupoHIS' => 0,
                    'SubGrupoHIS' => 0,
                ]);
            });

            $this->atencionDiagnosticos()->saveMany($atencionDiagnosticos);

            // $triaje->IdAtencion = $this->IdAtencion;
            // $triaje->save();

            $triaje->update(['IdAtencion' => $this->IdAtencion]);

            $this->copyToTriajeCe($triaje->ingreso->signosVitales);
            $this->copyToSignosVitalesEnfermeria($triaje->ingreso->signosVitales);

            $this->copyToConsultaEmergencia($triaje);

            return $atencionDiagnosticos;
        }
    }

    public function saveSoloEmergencia()
    {
        // servicio de facturacion para emergencia
        $IdServicio = ReglasFacturacion::ObtenerCodigoDeConsultaDeEmergencia();
        $PrecioUnitario = $this->getPrecioServicioEmergencia($IdServicio);

        // dd([
        //     'IdServicio' => $IdServicio,
        //     'PrecioUnitario' => $PrecioUnitario,
        // ]);

        $IdTipoFinanciamiento = $this->IdTipoFinanciamiento;
        $IdFuenteFinanciamiento = $this->idFuenteFinanciamiento;


        // 'Crear orden de servicio
        $ordenServicio = OrdenServicio::firstWhere([
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdPuntoCarga' => 10,   //'Admision de emergencia
        ])?? new OrdenServicio([
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdPuntoCarga' => 10,
            'FechaCreacion' => now()
        ]);

        $ordenServicio->IdServicioPaciente = $this->IdServicioIngreso;
        $ordenServicio->IdEstadoFacturacion = 1;               //'Registrado
        $ordenServicio->IdPaciente = $this->IdPaciente;
        $ordenServicio->idTipoFinanciamiento = $IdTipoFinanciamiento;
        $ordenServicio->idFuenteFinanciamiento = $IdFuenteFinanciamiento;
        $ordenServicio->IdUsuario = auth()->id();
        $ordenServicio->FechaDespacho = $ordenServicio->FechaCreacion;
        $ordenServicio->IdUsuarioDespacho = auth()->id();
        $ordenServicio->FechaHoraRealizaCpt = now();
        $ordenServicio->save();
        // dd('ordenServicio', $ordenServicio->toArray());

        $servicioDespacho = ServicioDespacho::updateOrCreate([
            'idOrden' => $ordenServicio->IdOrden,
            'IdProducto' => $IdServicio,
        ], [
            'Cantidad' => 1,
            'Precio' => $PrecioUnitario,
            'Total' => $PrecioUnitario,
            'idReceta' => 0,
            'labConfHIS' => '',
            'GrupoHIS' => 0,
            'SubGrupoHIS' => 0,
        ]);
        // dd('servicioDespacho', $servicioDespacho->toArray());

        // TODO: si el financiamiento cambia eliminar las siguientes tablas y crear nuevamente
        if($this->isNew==false){ // modo edicion

            dd('modo edicion');

            // verificar si a cambiado el tipo financiamiento
            if($this->beforeIdTipoFinanciamiento != $this->IdTipoFinanciamiento) {


                $t1 = 0;
                $t2 = 0;
                $t3 = 0;

                if($factOrdenServicioPago = OrdenServicioPago::firstWhere('idOrden', $ordenServicio->IdOrden)){
                    $t2 = FacturacionServicioPago::where([
                        'idOrdenPago' => $factOrdenServicioPago->idOrdenPago,
                        'idProducto' => $IdServicio,
                    ])->delete();

                    $t1 = OrdenServicioPago::where('idOrden', $ordenServicio->IdOrden)->delete();
                }

                $t3 = ServicioFinanciamiento::where([
                    'idOrden' => $ordenServicio->IdOrden,
                    'idProducto' => $IdServicio,
                ])->delete();
                // dd($t1, $t2, $t3);
            }
        }


        if($this->financiamientoGeneraPago()){
            // '***********Contado ***********
            $ordenServicioPago = OrdenServicioPago::firstWhere([
                'idOrden' => $ordenServicio->IdOrden
            ])?? new OrdenServicioPago([
                'idOrden' => $ordenServicio->IdOrden,
                'FechaCreacion' => $ordenServicio->FechaCreacion,
            ]);

            $ordenServicioPago->IdEstadoFacturacion = 1;   //'Registrado
            $ordenServicioPago->IdUsuario = auth()->id();
            $ordenServicioPago->ImporteExonerado = 0;
            $ordenServicioPago->save();
            // dd('ordenServicioPago', $ordenServicioPago->toArray());

            // '***********Contado ***********
            $servicioPago = ServicioPago::updateOrCreate([
                'idOrdenPago' => $ordenServicioPago->idOrdenPago,
                'idProducto' => $IdServicio,
            ], [
                'Cantidad' => 1,
                'Precio' => $PrecioUnitario,
                'Total' => $PrecioUnitario,
            ]);
            // dd('servicioPago', $servicioPago->toArray());
        }else{
            // '***********Sis,Soat,exoneracion, convenio ***********
            $servicioFinanciamiento = ServicioFinanciamiento::firstWhere([
                'idOrden' => $ordenServicio->IdOrden,
                'idProducto' => $IdServicio,
            ])?? new ServicioFinanciamiento([
                'idOrden' => $ordenServicio->IdOrden,
                'idProducto' => $IdServicio,
            ]);

            $servicioFinanciamiento->idOrden = $ordenServicio->IdOrden;
            $servicioFinanciamiento->idProducto = $IdServicio;
            $servicioFinanciamiento->idFuenteFinanciamiento = $IdFuenteFinanciamiento;
            $servicioFinanciamiento->IdTipoFinanciamiento = $IdTipoFinanciamiento;
            $servicioFinanciamiento->CantidadFinanciada = 1;
            $servicioFinanciamiento->FechaAutoriza = now();
            $servicioFinanciamiento->IdUsuarioAutoriza = auth()->id();
            $servicioFinanciamiento->PrecioFinanciado = $PrecioUnitario;
            $servicioFinanciamiento->TotalFinanciado = $PrecioUnitario;
            $servicioFinanciamiento->idEstadoFacturacion = 1;
            $servicioFinanciamiento->save();
            // dd('servicioFinanciamiento', $servicioFinanciamiento->toArray());
        }
    }

    public function getPrecioServicioEmergencia($IdServicio)
    {
        $servicioHos = CatalogoServicioHosp::firstWhere([
            'IdProducto' => $IdServicio,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
        ]);

        if(!$servicioHos) return 0;

        if( $servicioHos->PrecioUnitario == 0 && $servicioHos->SeUsaSinPrecio == false){
            $item = CatalogoServicio::find($IdServicio);
            $codigoNombre = $item->Codigo . " " . $item->Nombre;

            $errorMessage = "Tiene problemas con el ID SERVICIO: ".$codigoNombre." para el PRODUCTO/PLAN: ".$this->IdTipoFinanciamiento." ...consulte al ADMINISTRADOR DEL SISTEMA....";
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
        $this->IdDestinoAtencion = null;
        $this->FechaIngreso = $this->fechaHoraIngreso->format('Y-m-d');
        $this->HoraIngreso = $this->fechaHoraIngreso->format('H:i');
        $this->FechaEgreso = null;
        $this->HoraEgreso = null;
        $this->IdTipoServicio = $this->request->IdTipoServicio;
        $this->Edad = $this->request->Edad;
        $this->IdTipoEdad = $this->request->IdTipoEdad;
        $this->IdPaciente = $this->request->IdPaciente;

        // 'Estos datos llenaran  en el modulo de registro de atenciones
        $condicion = ReglasComunes::TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
            $this->FechaIngreso,
            $this->IdAtencion,
            $this->IdServicioIngreso,
            $this->IdPaciente,
        );

        $IdTipoCondicionALEstab = $condicion['IdCondicionEstablecimiento'];
        $IdTipoCondicionAlServicio = $condicion['IdCondicionServicio'];

        // dd([
        //     '_IdTipoCondicionALEstab' => $IdTipoCondicionALEstab,
        //     '_IdTipoCondicionAlServicio' => $IdTipoCondicionAlServicio,
        // ]);

        $this->IdTipoCondicionALEstab = $IdTipoCondicionALEstab;
        $this->IdTipoCondicionAlServicio = $IdTipoCondicionAlServicio;
        $this->FechaEgresoAdministrativo = null;
        $this->IdCamaIngreso = $this->request->IdCamaIngreso;
        $this->HoraEgresoAdministrativo = null;
        $this->IdCamaEgreso = null;
        $this->IdCondicionAlta = null;
        $this->IdServicioEgreso = $this->request->IdServicioIngreso;

        $this->IdTipoAlta = null;
        $this->validaPrioridad = true;
        if( $this->request->IdTipoGravedad == $this->IdTipoGravedad){
            $this->validaPrioridad = false;
        }

        $this->IdTipoGravedad = $this->request->IdTipoGravedad;
        $this->IdTipoFinanciamiento = $this->request->IdTipoFinanciamiento;
        $this->idFuenteFinanciamiento = $this->request->IdFuenteFinanciamiento;
        $this->IdEstadoAtencion = 1;
        $this->idSunasaPacienteHistorico = $this->paciente->sunasa->idSunasaPacienteHistorico; // NOTE: propio
        $this->save();
        // dd('atencion check tipo fin', $this->toArray());
        return $this;
    }

    public function saveCuenta()
    {
        if($this->cuenta->IdCuentaAtencion==null) {
            $this->cuenta->IdPaciente = $this->request->IdPaciente;
            $this->cuenta->TotalAsegurado = null;
            $this->cuenta->TotalExonerado = null;
            $this->cuenta->TotalPagado = null;
            $this->cuenta->TotalPorPagar = null;
            $this->cuenta->IdEstado = sghEstadoCuenta_sghAbierto;
            $this->cuenta->FechaApertura = $this->fechaHoraIngreso->format('Y-m-d');
            $this->cuenta->HoraApertura = $this->fechaHoraIngreso->format('H:i');
            $this->cuenta->FechaCierre = null;
            $this->cuenta->HoraCierre = null;

            $this->cuenta->FechaCreacion = now();
            $this->cuenta->IdUsuarioCrea = auth()->id();
        }else {
            $this->cuenta->IdUsuarioModifica = auth()->id();
            $this->cuenta->FechaModificacion = now();
        }

        $this->cuenta->save();
        // dd('cuenta', $this->cuenta->toArray());
        return $this->cuenta;
    }

    public function saveSolicitudPrestamo()
    {
        if( in_array($this->paciente->IdTipoNumeracion, [
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaManual,
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaAutomatica,
            sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaReciclada
            ])
        ){
            // InicializarPrestamoAutomaticoEmerg()
            // $this->historiaSolicitada = new HistoriaSolicitada();
            $this->historiaSolicitada->IdPaciente = $this->paciente->IdPaciente;
            $this->historiaSolicitada->FechaSolicitud = now()->format('Y-m-d');
            $this->historiaSolicitada->HoraSolicitud = now()->format('H:i');
            $this->historiaSolicitada->FechaRequerida = $this->FechaIngreso;
            $this->historiaSolicitada->HoraRequerida = $this->HoraIngreso;
            $this->historiaSolicitada->IdMotivo = 1;
            $this->historiaSolicitada->IdServicio = $this->IdServicioIngreso;
            $this->historiaSolicitada->Observacion = "ADMISION EMERGENCIA: Fecha Ingreso: ".$this->FechaIngreso->format('d/m/Y');
            $this->historiaSolicitada->FechaHoraReg = now();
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
        if( $this->IdTipoServicio == sghTipoServicio_sghEmergenciaConsultorios){

            $now = now();
            $ordenServicio = new OrdenServicio();
            $ordenServicio->FechaCreacion = $now;
            $ordenServicio->IdCuentaAtencion = $this->IdCuentaAtencion;
            $ordenServicio->IdServicioPaciente = $this->IdServicioIngreso;
            $ordenServicio->IdEstadoFacturacion = 1;               //'Registrado
            $ordenServicio->IdPaciente = $this->IdPaciente;
            $ordenServicio->IdPuntoCarga = 1;   //'Consumo Servicio
            $ordenServicio->idTipoFinanciamiento = $this->IdTipoFinanciamiento;             //'(Contado,sis,soat,convenio,exonerado)
            $ordenServicio->idFuenteFinanciamiento = $this->idFuenteFinanciamiento;
            $ordenServicio->IdUsuario = auth()->id();
            $ordenServicio->FechaDespacho = $now;
            $ordenServicio->IdUsuarioDespacho = auth()->id();
            $ordenServicio->FechaHoraRealizaCpt = $now;
            //NOTE: no se guarda este modelo, solo se settea para ejecutar los procedimientos alamacenados acontinuacion
            // dd('factOrdenServicio', $factOrdenServicio->toArray());
            if($this->financiamientoGeneraPago()){
                $ordenServicio->InsertarPrioridadParticular($this->IdTipoGravedad);
            }else{
                // dd('no genera pago');
                $ordenServicio->InsertarPrioridad($this->IdTipoGravedad);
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

        if( $this->request->IdFuenteFinanciamiento == sghFuenteFinanciamiento_sghFFSIS){
            $filiacion = null;
            if( $this->request->IdSiaSis){
                $filiacion = SisFiliacion::find($this->request->IdSiaSis);
            }else {
                // si no viene el codigo intentar buscar por datos del paciente
                $filiacion = SisFiliacion::buscarPorPaciente(
                    $this->paciente->PrimerNombre,
                    $this->paciente->SegundoNombre,
                    $this->paciente->ApellidoPaterno,
                    $this->paciente->ApellidoMaterno,
                    $this->paciente->FechaNacimiento
                );
            }

            // dd($filiacion->toArray());

            if($filiacion){
                $this->datosAdicionales->IdSiaSis = $filiacion->idSiasis;
                $this->datosAdicionales->SisCodigo = $filiacion->Codigo;
                $codigoEstablecimientoAdscripcionSIS = substr('00000'.$filiacion->CodigoEstablAdscripcion, -5);
            }else{
                $this->datosAdicionales->IdSiaSis = 0;
                $this->datosAdicionales->SisCodigo = null;
            }

            // $this->datosAdicionales->FuaCodigoPrestacion = $this->servicioIngreso->CodigoPrestacional
            //     ?$this->servicioIngreso->CodigoPrestacional->FuaCodigoPrestacion
            //     :null;

            $this->datosAdicionales->FuaCodigoPrestacion = $this->request->CodigoPrestacion;

            // dd('FuaCodigoPrestacion', $this->datosAdicionales->FuaCodigoPrestacion);

            //TODO: este procedimiento no existe en la version anterior
            // $row = Procedure::ObtenerCodPrestacion($request['registroIdServicioIngreso'], $this->atencion->IdAtencion)[0]?? null;
        }else{
            $this->datosAdicionales->IdSiaSis = null;
            $this->datosAdicionales->SisCodigo = null;
            $this->datosAdicionales->FuaCodigoPrestacion = null;
        }

        // dd('sis ok');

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

        $estancia->IdServicio = $this->request->IdServicioIngreso;
        $estancia->IdMedicoOrdena = $this->request->IdMedicoIngreso;
        $estancia->FechaOcupacion = $this->fechaHoraIngreso;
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
                Cama::ocupar($estancia->IdCama, $this->IdPaciente);
            }
        }else { //modo edicion
            // verificamos si tenia cama antes
            // dd([
            //     'beforeIdCamaIngreso' => $this->beforeIdCamaIngreso,
            //     'beforeIdPaciente' => $this->beforeIdPaciente,
            //     'IdPaciente' => $this->IdPaciente,
            // ]);

            if($this->beforeIdCamaIngreso){
                Cama::desocupar($this->IdPaciente);
            }

            if($estancia->IdCama){
                Cama::ocupar($this->IdPaciente, $estancia->IdCama);
            }
        }
        $this->load('estancias');
        return $this->estancias;
    }

    public static function AtencionesSeleccionarPorIdPaciente($IdPaciente, $IdTipoServicio)
    {
        $query = Atencion::with(['cuenta', 'fuenteFinanciamiento'])
        ->where('IdPaciente', $IdPaciente);

        if( in_array($IdTipoServicio, [1, 3]) ){
            $query->where('IdTipoServicio', $IdTipoServicio)
            ->orderBy('FechaIngreso')
            ->orderBy('HoraIngreso');
        }else{
            $query->whereIn('IdTipoServicio', [2, 4])
            ->orderBy('IdCuentaAtencion', 'desc');
        }

        return $query->get();
    }

    public static function AtencionesSeleccionarPorIdPaciente2($IdPaciente, $IdTipoServicio)
    {
        return Procedure::AtencionesSeleccionarPorIdPaciente($IdPaciente, $IdTipoServicio);
    }

    public static function BuscaSiEstaHospitalizado($IdPaciente, $IdTipoServicioLlamante)
    {
        $errors = [];
        $data = null;

        $EstadosCta = null;
        $EstadoActual = null;
        $totalDeuda = null;

        $EstadosCta = [
            4,  //Pagado
            5,  //Cerrado
            9,  //Anulado
            11, //Pendiente pago seguros
            13, //Cerrado Automatico
            14  //Con Alta Adm,deuda y  Garante
        ];

        $buscaSiEstaHospitalizado = false;

        // 'Hospitalizacion
        $atenciones = self::AtencionesSeleccionarPorIdPaciente($IdPaciente, 3);
        // dd('atenciones_ho', $atenciones);
        if($atenciones->count()) {
            $atencion = $atenciones->last();
            $estadoActual = $atencion->cuenta->IdEstado;

            if( in_array($estadoActual, $EstadosCta)===false) {
                $message  = "El paciente tiene una atencion pendiente en Hospitalizacion";
                $message .= "\nFecha Ingreso: ".$atencion->FechaIngreso->format('d/m/Y')."  Cuenta: ".trim($atencion->IdCuentaAtencion)." ".$atencion->fuenteFinanciamiento->Descripcion;
                $message .= "\nDebe dar de alta al paciente antes de agregar otra atencion";
                $data = [
                    'code' => 'atencion_pendiente_ho',
                    'message' => $message,
                ];

                $errors[] = $data;
                $buscaSiEstaHospitalizado = true;
            }
        }

        // 'Emergencia -Consultorios
        $atenciones = self::AtencionesSeleccionarPorIdPaciente($IdPaciente, 2);
        // dd('atencion_em', $atenciones);
        if($atenciones->count()){
            $atencion = $atenciones->last();
            $estadoActual = $atencion->cuenta->IdEstado;

            if( $estadoActual == 10){ // 'con Alta Medica
                if($atencion->tipoFinanciamiento->generaReciboPago==false){
                    $totalDeuda = ReglasFacturacion::RetornaConsumoFarmaciaServiciosPorNroCuenta($atencion->IdCuentaAtencion);
                    $message  = "El paciente tiene ALTA MEDICA en Consultorio-Emergencia";
                    $message .= "\nFecha Ingreso: ". $atencion->FechaIngreso->format('d/m/Y')."  Cuenta: ".trim($atencion->IdCuentaAtencion)." - ".$atencion->fuenteFinanciamiento->Descripcion;
                    $message .= "\n¿Desea realizar otra Admision?";
                    $errors[] = [
                        'code' => 'alta_medica_pago',
                        'message' => $message,
                    ];
                    $buscaSiEstaHospitalizado = true;
                }else {
                    $totalDeuda = ReglasFacturacion::RetornaTotalPagosPendientesPorNroCuentaDEBB($atencion->IdCuentaAtencion);

                    if($totalDeuda>0){
                        $message  = "El paciente tiene ALTA MEDICA en Consultorio-Emergencia";
                        $message .= "\nFecha Ingreso: ". $atencion->FechaIngreso->format('d/m/Y')."  Cuenta: ".trim($atencion->IdCuentaAtencion)." - ".$atencion->fuenteFinanciamiento->Descripcion." - Debe: ".$totalDeuda;
                        $message .= "\n¿Desea realizar otra Admision?";

                        $data = [
                            'code' => 'alta_medica_nopago',
                            'message' => $message,
                            'deuda' => $totalDeuda,
                        ];
                        $errors[] = $data;
                        $buscaSiEstaHospitalizado = true;
                    }
                }
            }else {
                // If InStr($EstadosCta, $EstadoActual) = 0 Then
                if( in_array($estadoActual, $EstadosCta)===false) {
                    $message  = "El paciente tiene una atencion pendiente en Emergencia-Consultorios";
                    $message .= "\nFecha Ingreso: ".$atencion->FechaIngreso->format('d/m/Y')."  Cuenta: ".trim($atencion->IdCuentaAtencion)." ".$atencion->fuenteFinanciamiento->Descripcion;
                    $message .= "\nDebe dar de alta al paciente antes de agregar otra atencion";
                    $data = [
                        'code' => 'atencion_pendiente',
                        'message' => $message,
                    ];
                    $errors[] = $data;
                    $buscaSiEstaHospitalizado = true;
                }
            }
        }

        // 'CE
        // dd( $IdTipoServicioLlamante <> sghTipoServicio::sghConsultaExterna );
        if( $IdTipoServicioLlamante != sghTipoServicio_sghConsultaExterna){
            $atenciones = self::AtencionesSeleccionarPorIdPaciente($IdPaciente, 1);
            // $atenciones2 = self::AtencionesSeleccionarPorIdPaciente2($IdPaciente, 1);

            if($atenciones->count()){
                $atencion = $atenciones->last();
                $estadoActual = $atencion->cuenta->IdEstado;

                if( in_array($estadoActual, $EstadosCta)===false) {
                    $message  = "El paciente tiene una atencion pendiente en Consultorios Externo";
                    $message .= "\nFecha Ingreso: ".$atencion->FechaIngreso->format('d/m/Y')."  Cuenta: ".trim($atencion->IdCuentaAtencion)." ".$atencion->fuenteFinanciamiento->Descripcion;
                    $message .= "\n¿Desea Cerrar la Cuenta?";
                    $data = [
                        'code' => 'atencion_pendiente_ce',
                        'message' => $message,
                        'IdAtencion' => $atencion->IdAtencion,
                        'IdCuenta' => $atencion->IdCuentaAtencion,
                    ];

                    $errors[] = $data;
                    $buscaSiEstaHospitalizado = true;

                    // If MsgBox("El paciente tiene una atenci�n pendiente en Consultorios Externo" + Chr(13) + "Fecha Ingreso: " & oRsBuscaAtencPac.Fields!FechaIngreso & "  Cuenta: " & Trim(Str(oRsBuscaAtencPac.Fields!IdCuentaAtencion)) & " " & oRsBuscaAtencPac.Fields!dplan & Chr(13) & Chr(13) & "�Desea Cerrar la Cuenta?", vbQuestion + vbYesNo, "Admisi�n") = vbYes Then
                    //     If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(oRsBuscaAtencPac.Fields!IdFormaPago, oConexion) = False Then
                    //         CuentaAtencionPendientePagoSeguros oRsBuscaAtencPac.Fields!IdCuentaAtencion, oRsBuscaAtencPac.Fields!idPaciente, True
                    //     Else
                    //         CuentaAtencionCerradoAutomatico oRsBuscaAtencPac.Fields!IdCuentaAtencion, oRsBuscaAtencPac.Fields!idPaciente, True
                    //     End If
                    // Else
                    //     $buscaSiEstaHospitalizado = True
                    // End If
                }
            }
        }

        return [
            'data' => $data,
            'records' => $errors,
        ];
        // return $buscaSiEstaHospitalizado;
    }

    public static function CerrarCuenta($IdCuentaAtencion)
    {
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $IdCuentaAtencion);
        if( $atencion->tipoFinanciamiento->generaReciboPago==false ){
            self::CuentaAtencionPendientePagoSeguros($atencion->IdCuentaAtencion, $atencion->IdPaciente, true);
        }else {
            self::CuentaAtencionCerradoAutomatico($atencion->IdCuentaAtencion, $atencion->IdPaciente, true);
        }
    }

    public static function CuentaAtencionPendientePagoSeguros($IdCuentaAtencion, $IdPaciente, $esConsultaExterna)
    {
        // dd('CuentaAtencionPendientePagoSeguros');
        Procedure::CamasLimpiaIdPaciente($IdPaciente);
        $totalDeuda = ReglasFacturacion::RetornaConsumoFarmaciaServiciosPorNroCuenta($IdCuentaAtencion);
        $hora = now()->format('H:i');
        $cerrarCuenta = Procedure::FacturacionCuentasAtencionPendientePagoSeguro($IdCuentaAtencion, auth()->id(), $hora, $totalDeuda);
        // dd([
        //     'totalDeuda' => $totalDeuda,
        //     'hora' => $hora,
        //     'limpiarCamas' => $limpiarCamas,
        //     'cerrarCuenta' => $cerrarCuenta,
        // ]);
        return true;
    }

    public static function CuentaAtencionCerradoAutomatico($IdCuentaAtencion, $IdPaciente)
    {
        // dd('CuentaAtencionCerradoAutomatico');
        Procedure::CamasLimpiaIdPaciente($IdPaciente);
        $hora = now()->format('H:i');
        $cerrarCuenta = Procedure::FacturacionCuentasAtencionCerradoAutomatico($IdCuentaAtencion, auth()->id(), $hora);
        // dd($cerrarCuenta);
        return true;
    }
}
