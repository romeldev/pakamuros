<?php

namespace App\SIGH\Negocios;

use Carbon\Carbon;
use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Facturacion\OrdenServicio;
// use App\SIGH\Models\Facturacion\OrdenServicioPago;
// use App\SIGH\Models\Facturacion\ServicioDespacho;
// use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\TipoReferencia;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\SIGHSis\ReglasFacturacion;
use Modules\Common\Models\Consultorio;
use Modules\Common\Models\Parametro;
use Modules\Emergencia\Models\EmerHosp;
use Modules\Emergencia\Models\Triaje;
use Modules\Enfermeria\Models\SignoVital;
use Modules\Facturacion\Models\EstadoFacturacion;
use Modules\Facturacion\Models\OrdenServicioPago;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Facturacion\Models\ServicioDespacho;
use Modules\Facturacion\Models\ServicioFinanciamiento;
use Modules\Facturacion\Models\ServicioPago;

class AtencionAdmin extends Atencion {

    public $fechaHoraIngreso;

    public $isNew = false;

    private $beforeIdTipoFinanciamiento;

    public function ordenServicioAdmisionEm()
    {
        return $this->hasOne(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion')
            ->where('IdPuntoCarga', PuntoCarga::ADMISION_EMER)
            ->withDefault([
                'IdPuntoCarga' => PuntoCarga::ADMISION_EMER,
            ]);
    }


    public function saveData($request)
    {
        $this->isNew = $this->IdAtencion==null;
        $this->beforeIdTipoFinanciamiento = $this->IdTipoFinanciamiento;

        // 1.  guardar cuenta
        $this->saveCuenta($request);

        // 2.  guardar atencion
        $this->saveAtencion($request);

        // 2.1. enlazar cuenta de emergencia a hospitalizacion (new)
        $this->linkEmerHosp();

        $this->saveDiagnosticos($request->DiagnosticosIngreso);

        // 3.  guardar datos adicionales (FALTA REVISAR)
        $this->saveDatosAdicionales($request);

        // 3.1 guardar atencion de emergencia
        $this->saveAtencionEmergencia($request);

        // 4 guardar estancia inicial
        $this->saveEstanciaIngreso($request);

        // 5.  guardar solicitud historia
        $this->saveSolicitudHistoria2($request);

        // 6.  guardar facturacion
        if($this->isNew) {
            $this->saveOrdenServicio($request);
        }else {
            if($this->beforeIdTipoFinanciamiento!= $this->IdTipoFinanciamiento) {
                $this->deleteOrdenServicio($request);
                $this->saveOrdenServicio($request);
            }
        }

        // 7.  copiar datos del triaje
        $this->saveTriaje($request);

        return $this;
    }


    public function updateData($request)
    {
        $fechaHoraIngreso = Carbon::parse($request->FechaHoraIngreso);

        // DATOS DE LA ATENCION
        $this->IdOrigenAtencion = $request->IdOrigenAtencion;
        $this->IdServicioIngreso = $request->IdServicioIngreso;
        $this->FechaIngreso = $fechaHoraIngreso->format('Y-m-d');
        $this->HoraIngreso = $fechaHoraIngreso->format('H:i');
        $this->IdMedicoIngreso = $request->IdMedicoIngreso;
        $this->Edad = $request->Edad;
        $this->IdTipoEdad = $request->IdTipoEdad;
        $this->IdTipoGravedad = $request->IdTipoGravedad;
        $this->save();
        // dd('atencion', $this->toArray());

        // DATOS ADICIONALES DE LA ATENCION
        $this->DatosAdicionales->NombreAcompaniante = $request->NombreAcompaniante;
        if($request->IdTipoReferenciaOrigen) {
            $this->DatosAdicionales->IdTipoReferenciaOrigen = $request->IdTipoReferenciaOrigen;
            $this->DatosAdicionales->NroReferenciaOrigen = $request->NroReferenciaOrigen;
            if( $request->IdTipoReferenciaOrigen == 1){
                $this->DatosAdicionales->IdEstablecimientoOrigen = $request->IdEstablecimientoOrigen;
                $this->DatosAdicionales->IdEstablecimientoNoMinsaOrigen = null;
            }else{
                $this->DatosAdicionales->IdEstablecimientoOrigen = null;
                $this->DatosAdicionales->IdEstablecimientoNoMinsaOrigen = $request->IdEstablecimientoOrigen;
            }
        }else {
            $this->DatosAdicionales->IdTipoReferenciaOrigen = null;
            $this->DatosAdicionales->NroReferenciaOrigen = null;
            $this->DatosAdicionales->IdEstablecimientoOrigen = null;
            $this->DatosAdicionales->IdEstablecimientoNoMinsaOrigen = null;
        }
        $this->DatosAdicionales->save();
        // dd('datosAdicionales', $this->DatosAdicionales->toArray());

        // causasExternas
        $this->saveAtencionEmergencia($request);
        // dd('atencionEmergencia', $this->atencionEmergencia->toArray());

        return $this;
    }


    public function linkEmerHosp()
    {
        if($this->IdTipoServicio === TipoServicio::HOSPITALIZACION) {
            $IdCuentaHosp = $this->IdCuentaAtencion;
            $IdCuentaEmer = $this->AtencionOrigen->IdCuentaAtencion;

            $delete = EmerHosp::where([
                'IdcuentaatencionE' => $IdCuentaEmer,
            ])->delete();

            $create = EmerHosp::create([
                'IdcuentaatencionE' => $IdCuentaEmer,
                'IdcuentaatencionH' => $IdCuentaHosp,
            ]);
        }
    }

    public function saveDiagnosticos($data)
    {
        $detalles = collect($data)->map(function($row){
            $model = new AtencionDiagnostico();
            $model->IdDiagnostico = $row['IdDiagnostico'];
            $model->IdOrden = $row['IdOrden'];
            $model->IdTipo = $row['IdTipo'];
            $model->IdClasificacionDx = ClasificacionDx::INGRESO_EMER_HOSP;
            return $model;
        });
        // eliminar los dx de ingreso
        $this->diagnosticos()->where('IdClasificacionDx', ClasificacionDx::INGRESO_EMER_HOSP)->delete();
        // agregamos los dx de ingreso
        $this->diagnosticos()->saveMany($detalles);
    }

    // OK
    public function saveTriaje($request)
    {
        // if(!$request->IdTriaje) return;

        // $triaje = Triaje::find($request->IdTriaje);

        // if(!$triaje) return;

        // TODO: deprecated, ya no se usa porque se guarda en la tabla Atenciones.IdTriajeIngreso
        // $triaje->IdAtencion = $this->IdAtencion;
        // $triaje->save();

        
        $triaje = $this->TriajeIngreso;


        if(!$triaje->IdTriaje){
            return;
        }

        // 1. Copiar los signos vitales a los de enfermeria
        $this->copySvToEnfermeria($triaje->Ingreso->SignosVitales);

        // 2. Copiar los signos vitales en AtencionCe
        $this->copySvToTriajeCe($triaje->Ingreso->SignosVitales);

        // 3. Copiar el motivo de consulta en AtencionEmergencia
        $this->copyMotivoToAtencionEm($triaje);

        return true;
    }

    // OK
    public function deleteOrdenServicio()
    {
        $generaPago = $this->TipoFinanciamiento->GeneraPago == 1;

        $ordenServicio = OrdenServicio::where('IdCuentaAtencion', $this->IdCuenta)
            ->where('IdPuntoCarga', PuntoCarga::ADMISION_EMER)
            ->first();

        // todos
        $serviciosDespacho = ServicioDespacho::where('idOrden', $ordenServicio->IdOrden)->get();

        // pagantes
        $ordenesPago = OrdenServicioPago::where('idOrden', $ordenServicio->IdOrden)->get();
        $serviciosPago = ServicioPago::whereIn('idOrdenPago', $ordenesPago->pluck('idOrdenPago'))->get();

        // no pagantes
        $serviciosFinanciamiento = ServicioFinanciamiento::where('idOrden', $ordenServicio->IdOrden)->get();

        foreach($serviciosPago as $servicioPago) $servicioPago->delete();
        foreach($ordenesPago as $ordenPago) $ordenPago->delete();
        foreach($serviciosFinanciamiento as $servicioFinanciamiento) $servicioFinanciamiento->delete();
        foreach($serviciosDespacho as $servicioDespacho) $servicioDespacho->delete();
        foreach($serviciosDespacho as $servicioDespacho) $servicioDespacho->delete();
        
        $x = $ordenServicio->delete();
    }

    // OK
    public function saveOrdenServicio($request)
    {
        $generaPago = $this->TipoFinanciamiento->GeneraPago == 1;
        $esPacienteNuevo = Atencion::where('IdPaciente', $this->IdPaciente)->where('IdEstadoAtencion', '<>', 0)->where('IdAtencion', '<>', $this->IdAtencion)->count()===0;

        $IdProductoConsulta = Parametro::where('Tipo', 'FACTURACION')
            ->where('Codigo', 'CONSULTA_EMERGENCIA')->first()->ValorInt?? null;

        $PrecioConsulta = CatalogoServicioHosp::where('IdProducto', $IdProductoConsulta)
            ->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)
            ->first()->PrecioUnitario?? 0;

        $productos[] = [
            'IdProducto' => $IdProductoConsulta,
            'Precio' => $PrecioConsulta,
            'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
        ];

        if($esPacienteNuevo) {
            if(!$this->Paciente->Historia->FechaPago){ // verifica si tiene fecha de pago (migraciones) 
                $IdProductoFolder = Parametro::where('Tipo', 'FACTURACION')
                    ->where('Codigo', 'FOLDER')->first()->ValorInt?? null;

                $PrecioFolder = CatalogoServicioHosp::where('IdProducto', $IdProductoFolder)
                    ->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)
                    ->first()->PrecioUnitario?? 0;
                $productos[] = [
                    'IdProducto' => $IdProductoFolder,
                    'Precio' => $PrecioFolder,
                    'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
                    'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                ];
            }
        }


        $ordenServicio = $this->OrdenServicioAdmisionEm;
        if($ordenServicio->IdOrden===null) {
            $ordenServicio->IdUsuario = auth()->id();
            $ordenServicio->IdUsuarioDespacho = auth()->id();
            $ordenServicio->FechaCreacion = now();
            $ordenServicio->FechaDespacho = now();
            $ordenServicio->IdEstadoFacturacion = EstadoFacturacion::ATENDIDO;
        }
        $ordenServicio->IdServicioPaciente = $this->IdServicioIngreso;
        $ordenServicio->IdPaciente = $this->IdPaciente;
        $ordenServicio->idTipoFinanciamiento = $this->IdTipoFinanciamiento;
        $ordenServicio->idFuenteFinanciamiento = $this->idFuenteFinanciamiento;
        $ordenServicio->save();
        // dd('ordenServicio', $ordenServicio->toArray());

        if($generaPago) {
            // Se crea un solo despacho para todos los productos
            $servicioDespacho = ServicioDespacho::firstOrCreate([
                'idOrden' => $ordenServicio->IdOrden,
                'IdProducto' => $IdProductoConsulta,
            ], [
                'Cantidad' => 1,
                'Precio' => $PrecioConsulta,
                'Total' => $PrecioConsulta,
            ]);

            // Cabecera de la orden de pago
            $ordenPago = OrdenServicioPago::firstOrCreate([
                'idOrden' => $ordenServicio->IdOrden,
            ], [
                'FechaCreacion' => now(),
                'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
                'IdUsuario' => auth()->id(),
                'ImporteExonerado' => 0,
            ]);

            // Detalles de la orden de pago
            foreach($productos as $key => $producto)
            {
                $servicioPago = ServicioPago::firstOrCreate([
                    'idOrdenPago' => $ordenPago->idOrdenPago,
                    'idProducto' => $producto['IdProducto'],
                ], [
                    'Cantidad' => 1,
                    'Precio' => $producto['Precio'],
                    'Total' => $producto['Precio'],
                ]);
            }
        }else {
            foreach($productos as $key => $producto)
            {
                $servicioDespacho = ServicioDespacho::updateOrCreate([
                    'idOrden' => $ordenServicio->IdOrden,
                    'IdProducto' => $producto['IdProducto'],
                ], [
                    'Cantidad' => 1,
                    'Precio' => $producto['Precio'],
                    'Total' => $producto['Precio'],
                ]);

                $servicioFinanciamiento = ServicioFinanciamiento::updateOrCreate([
                    'idOrden' => $ordenServicio->IdOrden,
                    'idProducto' => $producto['IdProducto'],
                    'IdTipoFinanciamiento' => $producto['IdTipoFinanciamiento'],
                ], [
                    'idFuenteFinanciamiento' => $producto['IdFuenteFinanciamiento'],
                    'CantidadFinanciada' => 1,
                    'PrecioFinanciado' => $producto['Precio'],
                    'TotalFinanciado' => $producto['Precio'],
                    'FechaAutoriza' => now(),
                    'IdUsuarioAutoriza' => auth()->id(),
                    'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
                ]);
            }
        }
    }

    // OK
    public function saveCuenta($request)
    {
        $fechaHoraIngreso = Carbon::parse($request->FechaHoraIngreso);
        if($this->Cuenta->IdCuentaAtencion==null) {
            $this->Cuenta->IdPaciente = $request->IdPaciente;
            $this->Cuenta->FechaApertura = $fechaHoraIngreso->format('Y-m-d');
            $this->Cuenta->HoraApertura = $fechaHoraIngreso->format('H:i');
            $this->Cuenta->IdEstado = $request->IdEstadoCuenta;
            $this->Cuenta->IdUsuarioCrea = auth()->id();
            $this->Cuenta->FechaCreacion = now();
        }else {
            $this->Cuenta->IdUsuarioModifica = auth()->id();
            $this->Cuenta->FechaModificacion = now();
        }

        $this->Cuenta->save();
        // dd('cuenta', $this->Cuenta->toArray());
    }

    // OK
    public function saveAtencion($request)
    {
        $fechaHoraIngreso = Carbon::parse($request->FechaHoraIngreso);
        $this->IdTipoServicio = $request->IdTipoServicio;
        $this->IdCuenta = $this->Cuenta->IdCuenta;
        $this->IdPaciente = $request->IdPaciente;
        $this->Edad = $request->Edad;
        $this->FechaIngreso = $fechaHoraIngreso->format('Y-m-d');
        $this->HoraIngreso = $fechaHoraIngreso->format('H:i');
        $this->IdTipoCondicionALEstab = null;
        $this->IdTipoCondicionAlServicio = null;
        $this->IdServicioIngreso = $request->IdServicioIngreso;
        $this->IdMedicoIngreso = $request->IdMedicoIngreso;
        $this->IdEspecialidadMedico = $this->ServicioIngreso->IdEspecialidad;
        $this->IdOrigenAtencion = $request->IdOrigenAtencion;
        $this->IdTipoEdad = $request->IdTipoEdad;
        // $this->IdFormaPago = $request->IdTipoFinanciamiento;
        $this->IdTipoFinanciamiento = $request->IdTipoFinanciamiento;
        $this->idFuenteFinanciamiento = $request->IdFuenteFinanciamiento;
        $this->idEstadoAtencion = $request->IdEstadoAtencion;
        $this->IdTipoGravedad = $request->IdTipoGravedad;

        $this->IdServicioEgreso = $this->IdServicioIngreso;
        if($this->EstanciaFinal->IdEstancia) {
            $this->IdServicioEgreso = $this->EstanciaFinal->IdServicio;
        }

        $this->IdCuentaOrigen = $request->IdCuentaOrigen;
        $this->IdTriajeIngreso = $request->IdTriajeIngreso;

        $this->save();
    }

    // OK
    public function saveSolicitudHistoria2($request)
    {
        if ($this->SolicitudHistoria->IdHistoriaSolicitada == null) {
            $this->SolicitudHistoria->FechaHoraReg = now();
            $this->SolicitudHistoria->FechaSolicitud = now()->format('Y-m-d');
            $this->SolicitudHistoria->HoraSolicitud = now()->format('H:i');
        }
        $this->SolicitudHistoria->IdPaciente = $this->IdPaciente;
        $this->SolicitudHistoria->FechaRequerida = $this->FechaIngreso;
        $this->SolicitudHistoria->HoraRequerida = $this->HoraIngreso;
        $this->SolicitudHistoria->IdServicio = $this->IdServicioIngreso;
        $this->SolicitudHistoria->IdEmpleadoSolicita = auth()->id();
        $this->SolicitudHistoria->IdMotivo = 3;    // Atencion emergencia
        if($this->IdTipoServicio == TipoServicio::EMERGENCIA) {
            $this->SolicitudHistoria->Observacion = "ADMISION EMERGENCIA: Fecha Ingreso: ".$this->FechaIngreso->format('d/m/Y');
        }else if($this->IdTipoServicio == TipoServicio::HOSPITALIZACION) {
            $this->SolicitudHistoria->Observacion = "ADMISION HOSPITALIZACION: Fecha Ingreso: ".$this->FechaIngreso->format('d/m/Y');
        }
        $this->SolicitudHistoria->save();
        // dd('saveSolicitudHistoria', $this->SolicitudHistoria->toArray());
    }

    // OK
    public function saveAtencionEmergencia($request)
    {

        if($request->IdTipoServicio == TipoServicio::EMERGENCIA) {
            //$causas = (Object) $this->Causas;
            //dd($causas->IdCausaExternaMorbilidad);
            $this->AtencionEmergencia->IdCausaExternaMorbilidad = $request->Causas['IdCausaExternaMorbilidad'];
            $this->AtencionEmergencia->IdClaseAccidente = $request->Causas['IdClaseAccidente'];
            $this->AtencionEmergencia->IdGrupoOcupacionalALAB = $request->Causas['IdGrupoOcupacionalALAB'];
            $this->AtencionEmergencia->IdLugarEvento = $request->Causas['IdLugarEvento'];
            $this->AtencionEmergencia->IdPosicionLesionadoALAB = $request->Causas['IdPosicionLesionadoALAB'];
            $this->AtencionEmergencia->IdRelacionAgresorVictima = $request->Causas['IdRelacionAgresorVictima'];
            $this->AtencionEmergencia->IdSeguridad = $request->Causas['IdSeguridad'];
            $this->AtencionEmergencia->IdTipoAgenteAGAN = $request->Causas['IdTipoAgenteAGAN'];
            $this->AtencionEmergencia->IdTipoEvento = $request->Causas['IdTipoEvento'];
            $this->AtencionEmergencia->IdTipoTransporte = $request->Causas['IdTipoTransporte'];
            $this->AtencionEmergencia->IdTipoVehiculo = $request->Causas['IdTipoVehiculo'];
            $this->AtencionEmergencia->IdUbicacionLesionado = $request->Causas['IdUbicacionLesionado'];
        }else {
            $this->AtencionEmergencia->IdCausaExternaMorbilidad = null;
            $this->AtencionEmergencia->IdClaseAccidente = null;
            $this->AtencionEmergencia->IdGrupoOcupacionalALAB = null;
            $this->AtencionEmergencia->IdLugarEvento = null;
            $this->AtencionEmergencia->IdPosicionLesionadoALAB = null;
            $this->AtencionEmergencia->IdRelacionAgresorVictima = null;
            $this->AtencionEmergencia->IdSeguridad = null;
            $this->AtencionEmergencia->IdTipoAgenteAGAN = null;
            $this->AtencionEmergencia->IdTipoEvento = null;
            $this->AtencionEmergencia->IdTipoTransporte = null;
            $this->AtencionEmergencia->IdTipoVehiculo = null;
            $this->AtencionEmergencia->IdUbicacionLesionado = null;
        }

        $this->AtencionEmergencia->save();
        // dd('saveAtencionEmergencia', $this->AtencionEmergencia->toArray());
    }

    // OK
    public function saveDatosAdicionales($request)
    {
        // if($this->financiamientoGeneraPago()){
        //     $ordenServicio->InsertarPrioridadParticular($this->IdTipoGravedad);
        // }else{
        //     $ordenServicio->InsertarPrioridad($this->IdTipoGravedad);
        // }

        $this->DatosAdicionales->IdTipoReferenciaOrigen = $request->IdTipoReferenciaOrigen;
        if($request->IdTipoReferenciaOrigen) {
            $this->DatosAdicionales->IdEstablecimientoOrigen = $request->IdTipoReferenciaOrigen==TipoReferencia::MINSA? $request->IdEstablecimientoOrigen: null;
            $this->DatosAdicionales->IdEstablecimientoNoMinsaOrigen = $request->IdTipoReferenciaOrigen==TipoReferencia::NO_MINSA? $request->IdEstablecimientoOrigen: null;
            $this->DatosAdicionales->NroReferenciaOrigen = $request->NroReferenciaOrigen;
            $this->DatosAdicionales->IdReferenciaOrigen = $request->IdReferenciaOrigen;
        }
        $this->DatosAdicionales->NroExpediente = $request->NroExpediente;
        $this->DatosAdicionales->IdSiaSis = $request['Filiacion.IdSiaSis']?? null;
        $this->DatosAdicionales->SisCodigo = $this->DatosAdicionales->SisFiliacion->Codigo;
        $this->DatosAdicionales->FechaReferencia = $request->FechaReferencia;

        $this->DatosAdicionales->DireccionDomicilio = $this->paciente->DireccionDomicilio;
        
        // ACOMPAÑANTE
        $this->DatosAdicionales->NombreAcompaniante = $request->NombreAcompaniante;
        $this->DatosAdicionales->IdParentescoAcompaniante = $request->IdParentescoAcompaniante;
        $this->DatosAdicionales->TelefonoAcompaniante = $request->TelefonoAcompaniante;
        $this->DatosAdicionales->EmailAcompaniante = $request->EmailAcompaniante;

        $consultorio = Consultorio::find($this->IdServicioIngreso);
        if($consultorio) {
            $servicioSis = $consultorio->serviciosSis()->first();
            if($servicioSis) {
                $this->DatosAdicionales->FuaCodigoPrestacion = $servicioSis->IdServicio;
            }
        }

        $this->DatosAdicionales->save();
        // dd('saveDatosAdicionales', $this->DatosAdicionales->toArray());
        if( $this->datosAdicionales->IdSiaSis > 0){
            Auditoria::AgregarV(auth()->id(), "A", $this->IdCuenta, "FUA", 1345, deviceName(), "Cod.Prestacion FUA: ".$this->DatosAdicionales->FuaCodigoPrestacion." N° Cuenta: ".$this->IdCuentaAtencion);
        }
    }

    // OK
    public function saveEstanciaIngreso($request)
    {
        $esTriaje = $this->ServicioIngreso->EsTriaje=='1';

        $this->EstanciaInicial->IdServicio = $this->IdServicioIngreso;
        $this->EstanciaInicial->FechaRegistro = $this->FechaHoraIngreso;

        if($request->IdTriaje) {
            $triaje = Triaje::find($request->IdTriaje);
            $this->EstanciaInicial->IdMedicoEnvia = $triaje->Usuario->Medico->IdMedico;
        }else {
            $this->EstanciaInicial->IdMedicoEnvia = null;
        }

        if($esTriaje) {
            $this->EstanciaInicial->IdMedicoRecibe = $this->IdMedicoIngreso;
            $this->EstanciaInicial->Recibido = true;
            $this->EstanciaInicial->FechaOcupacion = $this->FechaIngreso;
            $this->EstanciaInicial->HoraOcupacion = $this->HoraIngreso;
        }else {
            $this->EstanciaInicial->IdMedicoRecibe = null;
            $this->EstanciaInicial->Recibido = false;
        }

        $esTopico = $this->ServicioIngreso->EsTopico;
        if($esTopico) {
            $this->EstanciaInicial->Recibido = true;
            $this->EstanciaInicial->FechaHoraOcupacion = now();
            $this->EstanciaInicial->IdMedicoRecibe = $this->IdMedicoIngreso;
        }

        // dd($this->EstanciaInicial->only([
        //     'Recibido',
        //     'IdMedicoRecibe',
        //     'FechaHoraOcupacion',
        // ]));

        $this->EstanciaInicial->save();


        if($this->EstanciaActual->Recibido===true) {
            $this->IdServicioEgreso = $this->EstanciaActual->IdServicio;
            $this->save();
        }
    }

    // OK
    public function copySvToEnfermeria($sv)
    {   
        if($this->PrimerSignosVitalesEnf) $signoVital = $this->PrimerSignosVitalesEnf;
        else $signoVital = new SignoVital();

        $signoVital->IdAtencion = $this->IdAtencion;
        $signoVital->FechaCreacion = $sv->FechaCreacion;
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
        $signoVital->Pab = $sv->Pab; //add
        $signoVital->IdEstanciaHospitalaria = $this->EstanciaInicial->IdEstanciaHospitalaria; //add
        $signoVital->save();
    }

    // OK (descontinuar en el futuro)
    public function copyMotivoToAtencionEm($triaje)
    {
        if($triaje->TipoAtencion == Triaje::TA_CONSULTA_RAPIDA){
            $this->AtencionEmergencia->IdMedico = $triaje->Usuario->Medico->IdMedico;
            $this->AtencionEmergencia->FechaRegistro = $triaje->FechaCreacion;
        }
        $this->AtencionEmergencia->Motivo = $triaje->MotivoConsulta;
        $this->AtencionEmergencia->save();
        // dd('atencionEmergencia', $this->AtencionEmergencia->toArray());
    }

    // OK (descontinuar en el futuro)
    public function copySvToTriajeCe($sv)
    {
        $this->AtencionCe->NroHistoriaClinica = $this->NroHistoria;
        $this->AtencionCe->TriajeEdad = $this->EdadAnios;
        $this->AtencionCe->NroHistoriaClinica = $this->Paciente->NroHistoriaClinica;
        $this->AtencionCe->TriajeFecha = $sv->FechaCreacion;
        $this->AtencionCe->TriajePresion = $sv->Presion;
        $this->AtencionCe->TriajeTalla = $sv->Talla;
        $this->AtencionCe->TriajeTemperatura = $sv->Temp;
        $this->AtencionCe->TriajePeso = $sv->Peso;
        $this->AtencionCe->TriajePulso = $sv->Pulso;
        $this->AtencionCe->TriajeFrecRespiratoria = $sv->Fr;
        $this->AtencionCe->TriajeFrecCardiaca = $sv->Fc;
        $this->AtencionCe->TriajeSaturacion = $sv->Sato2;
        $this->AtencionCe->TriajeIdUsuario = $sv->IdUsuario;
        $this->AtencionCe->save();
        // dd('AtencionCe', $this->AtencionCe->toArray());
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
