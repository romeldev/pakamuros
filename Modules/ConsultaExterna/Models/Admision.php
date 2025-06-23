<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\Configuracion\SubclasificacionDiagnostico;
use App\Models\HistoriaClinica\HistoriaClinica;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\TipoReferencia;
use Carbon\Carbon;
use Modules\Common\Models\Consultorio;
use Modules\Common\Models\Medico;
use Modules\Facturacion\Models\CatalogoServicioHosp;
use Modules\Facturacion\Models\EstadoFacturacion;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Facturacion\Models\OrdenServicioPago;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Facturacion\Models\ServicioDespacho;
use Modules\Facturacion\Models\ServicioFinanciamiento;
use Modules\Facturacion\Models\ServicioPago;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Models\RecibirCita;
use Modules\SISPRO\Models\Rc\Rc24;

class Admision extends Atencion
{
    protected $beforeIdTipoFinanciamiento = null;

    // protected $beforeIdProductoConsulta = null;

    protected $createAction = false;

    public function ordenServicioAdmisionCe()
    {
        return $this->hasOne(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion')
            ->where('IdPuntoCarga', PuntoCarga::ADMISION_CE)
            ->withDefault([
                'IdPuntoCarga' => PuntoCarga::ADMISION_CE,
            ]);
    }

    public function ordenesServicio()
    {
        return $this->hasMany(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function deleteAdmision()
    {

        $generaPago = $this->TipoFinanciamiento->GeneraPago == 1;

        $ordenServicio = $this->ordenServicioAdmisionCe;

        if($generaPago){
            // 1. eliminar despachos
            $x = $ordenServicio->serviciosDespacho()->delete();

            // 1.2. eliminar ordenes servicio pago
            foreach($ordenServicio->ordenesServicioPago as $ordenServicioPago)
            {
                $ordenServicioPago->serviciosPago()->delete();
                $ordenServicioPago->delete();
            }
        }else {
            // 1.  eliminar despachos
            foreach($ordenServicio->serviciosDespacho as $servicioDespacho)
            {
                $servicioDespacho->serviciosFinanciamiento()->delete();
                $servicioDespacho->delete();
            }
        }

        // 3. elimina la orden de servicio
        $x = $this->ordenesServicio()->delete();

        // 4. elmina la cuenta
        $this->cuenta()->delete();

        // 5. elimina atencion datos adicionales
        $this->datosAdicionales()->delete();

        // 6. eliminar atencion ce
        $this->atencionCe()->delete();

        // 7. eliminar solicitud de historia
        $this->solicitudesHistoria()->delete();

        // 8.0. reducir horario de programacion si es adicional
        if($this->Cita->EsCitaAdicional){
            $programacion = $this->Cita->Programacion;
            if ($this->Cita->HoraFin == $programacion->HoraFin) {// si es la ultima cita adicional
                $programacion->HoraFin = $programacion->FechaFin
                                        ->addMinutes(-$programacion->TiempoPromedioAtencion)
                                        ->format('H:i');
                $programacion->save();
            }
            
        }

        // 8. eliminar citas
        $this->cita()->delete();

        // elimina procedimientos y diagnosticos si tiene receta vinculada
        $this->deleteRecetaVinculada();

        // elimina si tiene orden externa
        $this->deleteOrdenExterna();

        // 9. eliminar atencion
        $this->delete();

        // 10. eliminar fua si es que lo tiene
        if($this->Fua->IdFua){
            $this->Fua->deleteData();
        }

        return true;
    }

    public function saveAdmision($request)
    {
        $this->createAction = $this->IdAtencion===null;
        $this->beforeIdTipoFinanciamiento = $this->IdTipoFinanciamiento;

        // 1. guardar cuenta
        $this->saveCuenta($request);

        // 2. guardar atencion
        $this->saveAtencion($request);

        // 3. guardar datos adicionales
        $this->saveDatosAdicionales($request);

        // 4. guardar cita
        $this->saveCita($request);

        // 5. guardar solicitud historia
        $this->saveSolicitudHistoria2($request);

        // 6. guardar facturacion
        $this->saveOrdenServicio();

        // 7. guardar programacion
        $this->saveProgramacion();

        // guarda dx y procedimientos de atencion vinculada
        $this->saveAtencionVinculada($request);

        // con orden externa
        $this->saveProcedimientosAdmision($request);

        // citar refcon
        $this->citarRefcon($request);

        return $this;
    }




    public function saveCuenta($request)
    {
        $this->Cuenta->IdPaciente = $request->Paciente['IdPaciente'];
        $this->Cuenta->FechaApertura = $request->FechaIngreso;
        $this->Cuenta->HoraApertura = $request->HoraInicio;
        $this->Cuenta->IdEstado = $request->IdEstadoCuenta;
        if($this->Cuenta->IdCuentaAtencion===null) {
            $this->Cuenta->IdUsuarioCrea = auth()->id();
            $this->Cuenta->FechaCreacion = now();
        }else {
            $this->Cuenta->IdUsuarioModifica = auth()->id();
            $this->Cuenta->FechaModificacion = now();
        }
        $this->Cuenta->save();
        // dd('cuenta', $this->toArray());
    }

    public function saveAtencion($request)
    {
        // $fechaHoraIngreso = Carbon::parse($request->FechaHoraIngreso);

        $this->IdCuentaAtencion = $this->Cuenta->IdCuentaAtencion;
        $this->IdPaciente = $request->Paciente['IdPaciente'];
        $this->Edad = $request->Edad;
        $this->FechaIngreso = $request->FechaIngreso;
        $this->HoraIngreso = $request->HoraInicio;
        $this->IdTipoCondicionAlServicio = null; //TODO: calcular
        $this->IdTipoCondicionALEstab = null; //TODO: calcular
        $this->IdServicioIngreso = $request->IdServicioIngreso;
        $this->IdMedicoIngreso = $request->IdMedicoIngreso;
        $this->IdEspecialidadMedico = $request->IdEspecialidad;
        $this->IdOrigenAtencion = $request->IdOrigenAtencion;
        $this->IdTipoEdad = $request->IdTipoEdad;
        $this->IdTipoServicio = $request->IdTipoServicio;
        $this->IdFormaPago = $request->IdTipoFinanciamiento;
        $this->idFuenteFinanciamiento = $request->IdFuenteFinanciamiento;
        $this->idEstadoAtencion = $request->IdEstadoAtencion;

        $this->IntraExtraMural = $request->IntraExtraMural;
        $this->Interconsulta = $request->Interconsulta ? ($request->IntraExtraMural == 'E' ? 0 : $request->Interconsulta ) : 0;
        $this->save();
        // dd('atencion', $this->toArray());
    }

    public function saveDatosAdicionales($request)
    {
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

        // TODO: agregar el codigo prestacional del fua aqui
        $consultorio = Consultorio::find($this->IdServicioIngreso);
        if($consultorio) {
            $servicioSis = $consultorio->serviciosSis()->first();
            if($servicioSis) {
                $this->DatosAdicionales->FuaCodigoPrestacion = $servicioSis->IdServicio;
            }
        }

        $this->DatosAdicionales->save();
        // dd('DatosAdicionales', $this->DatosAdicionales->toArray());
    }

    public function saveCita($request)
    {
        $this->Cita->Fecha = $request->FechaIngreso;
        $this->Cita->HoraInicio = $request->HoraInicio;
        $this->Cita->HoraFin = $request->HoraFin;
        $this->Cita->IdAtencion = $this->IdAtencion;
        $this->Cita->IdPaciente = $this->IdPaciente;
        $this->Cita->IdEstadoCita = $request->IdEstadoCita;
        $this->Cita->IdMedico = $this->IdMedicoIngreso;
        $this->Cita->IdEspecialidad = $this->IdEspecialidadMedico;
        $this->Cita->IdServicio = $this->IdServicioIngreso;
        $this->Cita->IdProgramacion = $request->IdProgramacion;
        $this->Cita->IdProducto = $request->IdProductoCita;
        $this->Cita->FechaSolicitud = now()->format('Y-m-d');
        $this->Cita->HoraSolicitud = now()->format('H:i');
        $this->Cita->EsCitaAdicional = $request->EsCitaAdicional?? false;
        $this->Cita->FechaReferencia = $request->FechaReferencia? Carbon::create($request->FechaReferencia)->format('d/m/Y'): null;
        $this->Cita->EsCitaAdicional = $request->EsCitaAdicional?? false;
        $this->Cita->NombreSolicitante = $request->NombreSolicitante;
        $this->Cita->Telefono = $request->Telefono;
        $this->Cita->save();
        // dd('cita', $this->Cita->toArray());
    }

    public function saveSolicitudHistoria2($request)
    {
        if ($this->SolicitudHistoria->IdHistoriaSolicitada == null) {
            $this->SolicitudHistoria->FechaHoraReg = now();
            $this->SolicitudHistoria->FechaSolicitud = now()->format('Y-m-d');
            $this->SolicitudHistoria->HoraSolicitud = now()->format('H:i');
        }
        $this->SolicitudHistoria->IdPaciente = $this->IdPaciente;
        $this->SolicitudHistoria->FechaRequerida = $this->FechaIngreso->format('d-m-Y');
        $this->SolicitudHistoria->HoraRequerida = $this->HoraIngreso;
        $this->SolicitudHistoria->IdServicio = $this->IdServicioIngreso;
        $this->SolicitudHistoria->IdEmpleadoSolicita = auth()->id();
        $this->SolicitudHistoria->IdMotivo = 1;    // Atencion consultorios CE
        $this->SolicitudHistoria->Observacion = "CITA CE: Ubicar historia clinica - Fecha: {$this->FechaIngreso->format('d/m/Y')} ({$this->Cita->HoraInicio} - {$this->Cita->HoraFin})";
        $this->SolicitudHistoria->save();
        // dd('solicitudHistoria', $this->SolicitudHistoria->toArray());
    }

    public function saveOrdenServicio()
    {
        $generaPago = $this->TipoFinanciamiento->GeneraPago == 1;

        $esPacienteNuevo = Atencion::where('IdPaciente', $this->IdPaciente)->where('IdEstadoAtencion', '<>', 0)->where('IdAtencion', '<>', $this->IdAtencion)->count()===0;
        // TODO: simular que siempre es un paciente nuevo
        // $esPacienteNuevo = true;

        // dd([
        //     'generaPago' => $generaPago,
        //     'esPacienteNuevo' => $esPacienteNuevo,
        // ]);

        $IdProductoConsulta = $this->Cita->IdProducto;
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
            $historia = HistoriaClinica::where('IdPaciente',$this->IdPaciente)->first();
            if(empty($historia->FechaPago)){ // verifica si tiene fecha de pago (migraciones)

                $IdProductoFolder = Parametro::find(17)->ValorInt; // Producto apertura de historia
                $PrecioFolder = CatalogoServicioHosp::where('IdProducto', $IdProductoFolder)->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)->first()->PrecioUnitario?? 0;
                $productos[] = [
                    'IdProducto' => $IdProductoFolder,
                    'Precio' => $PrecioFolder,
                    'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
                    'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                ];
            }
        }

        $ordenServicio = $this->OrdenServicioAdmisionCe;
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

        if($this->beforeIdTipoFinanciamiento!==null && $this->beforeIdTipoFinanciamiento!==$this->IdTipoFinanciamiento) {
            dd('ha cambiado de financiamiento');
        }

        if($generaPago) {

            // Se crea un solo despacho para todos los productos
            $servicioDespacho = ServicioDespacho::firstWhere([
                'idOrden' => $ordenServicio->IdOrden,
                'IdProducto' => $IdProductoConsulta,
            ])?? ServicioDespacho::create([
                'idOrden' => $ordenServicio->IdOrden,
                'IdProducto' => $IdProductoConsulta,
                'Cantidad' => 1,
                'Precio' => $PrecioConsulta,
                'Total' => $PrecioConsulta,
            ]);


            // Cabecera de la orden de pago
            $ordenPago = OrdenServicioPago::firstWhere([
                'idOrden' => $ordenServicio->IdOrden,
            ])?? OrdenServicioPago::create([
                'idOrden' => $ordenServicio->IdOrden,
                'FechaCreacion' => now(),
                'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,   //'Registrado
                'IdUsuario' => auth()->id(),
                'ImporteExonerado' => 0,
            ]);

            foreach($productos as $key => $producto)
            {
                ServicioPago::firstWhere([
                    'idOrdenPago' => $ordenPago->idOrdenPago,
                    'idProducto' => $producto['IdProducto'],
                ])?? ServicioPago::create([
                    'idOrdenPago' => $ordenPago->idOrdenPago,
                    'idProducto' => $producto['IdProducto'],
                    'Cantidad' => 1,
                    'Precio' => $producto['Precio'],
                    'Total' => $producto['Precio'],
                ]);
            }
            // dd('ordenPago', $ordenPago->serviciosPago->toArray());
        }else {
            // se crean despachos por cada producto
            foreach($productos as $key => $producto)
            {
                $despacho = ServicioDespacho::updateOrCreate([
                    'idOrden' => $ordenServicio->IdOrden,
                    'IdProducto' => $producto['IdProducto'],
                ], [
                    'Cantidad' => 1,
                    'Precio' => $producto['Precio'],
                    'Total' => $producto['Precio'],
                ]);

                ServicioFinanciamiento::firstWhere([
                    'idOrden' => $despacho->idOrden,
                    'idProducto' => $despacho->IdProducto,
                    'IdTipoFinanciamiento' => $producto['IdTipoFinanciamiento'],
                ])?? ServicioFinanciamiento::create([
                    'idOrden' => $despacho->idOrden,
                    'idProducto' => $despacho->IdProducto,
                    'IdTipoFinanciamiento' => $producto['IdTipoFinanciamiento'],
                    'idFuenteFinanciamiento' => $producto['IdFuenteFinanciamiento'],
                    'CantidadFinanciada' => $despacho->Cantidad,
                    'PrecioFinanciado' => $despacho->Precio,
                    'TotalFinanciado' => $despacho->Total,
                    'FechaAutoriza' => now(),
                    'IdUsuarioAutoriza' => auth()->id(),
                    'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
                ]);
            }
        }

        // $admision = $this->load([
        //     'cuenta',
        //     'datosAdicionales',
        //     'cita',
        //     'solicitudHistoria',
        //     'ordenesServicio.serviciosDespacho.serviciosFinanciamiento',
        //     'ordenesServicio.ordenesServicioPago.serviciosPago',
        // ]);
        // dd('admision', $admision->toArray());
    }

    public function saveDespachoFinanciado($IdOrden, $productos)
    {
        foreach($productos as $key => $producto)
        {
            $despacho = ServicioDespacho::updateOrCreate([
                'idOrden' => $IdOrden,
                'IdProducto' => $producto['IdProducto'],
            ], [
                'Cantidad' => 1,
                'Precio' => $producto['Precio'],
                'Total' => $producto['Precio'],
            ]);

            $financiamiento = ServicioFinanciamiento::firstWhere([
                'idOrden' => $despacho->idOrden,
                'idProducto' => $despacho->IdProducto,
                'IdTipoFinanciamiento' => $producto['IdTipoFinanciamiento'],
            ])?? ServicioFinanciamiento::create([
                'idOrden' => $despacho->idOrden,
                'idProducto' => $despacho->IdProducto,
                'IdTipoFinanciamiento' => $producto['IdTipoFinanciamiento'],
                'idFuenteFinanciamiento' => $producto['IdFuenteFinanciamiento'],
                'CantidadFinanciada' => $despacho->Cantidad,
                'PrecioFinanciado' => $despacho->Precio,
                'TotalFinanciado' => $despacho->Total,
                'FechaAutoriza' => now(),
                'IdUsuarioAutoriza' => auth()->id(),
                'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
            ]);
        }
    }

    public function saveProgramacion()
    {
        if($this->Cita->EsCitaAdicional) {
            $programacion = $this->Cita->Programacion;
            $fechaFin = $programacion->FechaFin->addMinutes($programacion->TiempoPromedioAtencion);
            $programacion->HoraFin = $fechaFin->format('H:i');
            $programacion->save();
            // dd('programacion', $programacion->toArray());
        }
    }

    public function saveAtencionVinculada($request){

        if (!empty($request->IdRecetaV) && !$request->OrdenExterna) {

            $medico = Medico::find($request->IdMedicoIngreso);
            $receta = Receta::find($request->IdRecetaV);
            $atencion = Atencion::firstWhere('IdCuentaAtencion',$receta->idCuentaAtencion);

            $atencionCodigosPrestacion = $atencion->ServicioIngreso->CodigosPrestacionales->pluck('FuaCodigoPrestacion')->toArray();
            $aplicaRC24 = count(array_intersect($atencionCodigosPrestacion, ['056', '906', '908'])) > 0;

            if ($aplicaRC24) {

                // Obtengo los productos que no esten en la tabla Rc24
                $detalle = RecetaDetalle::where('idReceta',$request->IdRecetaV)
                                            ->whereHas('producto', function($q){
                                                $q->whereNotIn('Codigo',Rc24::pluck('CodigoCpms')->toArray());
                                            });

                // obtengo solo los diagnosticos del detalle
                $diagnosticos = AtencionDiagnostico::where('IdAtencion',$atencion->IdAtencion)
                                ->whereIn('IdDiagnostico',$detalle->distinct()->pluck('idDiagnostico')->toArray())
                                ->get();

                $this->saveDiagnosticos($diagnosticos, $receta);

                $this->saveProcedimientos($detalle->get(), $diagnosticos, $medico);

                $this->IdAtencionV  = $atencion->IdAtencion;
                $this->IdRecetaV    = $request->IdRecetaV;
                $this->save();

                $this->Cita->IdEmpleadoPrueba = $request->IdEmpleadoPrueba;
                $this->Cita->EsPrograma = $request->EsPrograma;
                $this->Cita->save();

                // receta a estado despachado
                $receta->idEstado = Receta::ESTADO_DESPACHO;
                $receta->save();

            }

        }

    }

    public function saveDiagnosticos($diagnosticos,$receta){

        // si punto de carga es Patología Clínica ID=2 agrega diagnostico Z01.7
        if ($receta->IdPuntoCarga == 2) {
            AtencionDiagnostico::create([
                'IdAtencion'        =>$this->IdAtencion,
                'IdClasificacionDx' => 1,
                'IdDiagnostico'     => 15906, //DX Z01.7
                'IdSubclasificacionDx'=> 102,
            ]);

            AdmisionDiagnostico::create([
                'IdAtencion'        =>$this->IdAtencion,
                'IdClasificacionDx' => 1,
                'IdDiagnostico'     => 15906,
                'IdSubclasificacionDx'=> 102,
                'Tipo'              => 'D',
            ]);
        }

        foreach ($diagnosticos as $diagnostico) {

            $subClasificacionDx   = $diagnostico->subClasificacionDx;

            // si DX es Definitivo pasa a Repetitivo
            if(trim($subClasificacionDx->Codigo) == 'D'){
                $subClasificacion = SubclasificacionDiagnostico::where('IdClasificacionDx',$diagnostico->IdClasificacionDx)
                                                ->where('Codigo','R')
                                                ->first();
                if($subClasificacion) $subClasificacionDx = $subClasificacion;
            }

            AtencionDiagnostico::create([
                'IdAtencion'        =>$this->IdAtencion,
                'IdClasificacionDx' => $diagnostico->IdClasificacionDx,
                'IdDiagnostico'     => $diagnostico->IdDiagnostico,
                'IdSubclasificacionDx'=> $subClasificacionDx->IdSubclasificacionDx,
            ]);

            AdmisionDiagnostico::create([
                'IdAtencion'        => $this->IdAtencion,
                'IdClasificacionDx' => $diagnostico->IdClasificacionDx,
                'IdDiagnostico'     => $diagnostico->IdDiagnostico,
                'IdSubclasificacionDx'=> $subClasificacionDx->IdSubclasificacionDx,
                'Tipo'              => $subClasificacionDx->Codigo
            ]);
        }
    }

    public function saveProcedimientos($detalle, $diagnosticos, $medico){

        foreach ($detalle as $item) {

            $diagnostico = $diagnosticos->where('IdDiagnostico',$item->idDiagnostico)->first();

            AtencionProcedimiento::create([
                'IdAtencion'    => $this->IdAtencion,
                'IdProducto'    => $item->idItem,
                'IdDiagnostico' => $item->idDiagnostico,
                'CantidadSolicitada'=> $item->CantidadPedida,
                'IdSubclasificacionDx' => $diagnostico->IdSubclasificacionDx,
                'CantidadEjecutada' => 0,
                'Observacion'   => $item->observaciones,
                'IdResponsable' => $medico->IdEmpleado,
                'FechaRegistro' => now(),
            ]);

            AdmisionProcedimiento::create([
                'IdAtencion'    => $this->IdAtencion,
                'IdProducto'    => $item->idItem,
                'IdDiagnostico' => $item->idDiagnostico,
                'CantidadSolicitada'=> $item->CantidadPedida,
            ]);
        }
    }

    public function saveProcedimientosAdmision($request){

        $medico = Medico::find($request->IdMedicoIngreso);

        if(empty($request->IdRecetaV) && $request->OrdenExterna){

            // Diagnosticos que solo estan en los procedimientos
            $idDiagnosticos = array_column($request->Procedimientos, 'IdDiagnostico');
            $idDiagnosticos = array_unique($idDiagnosticos);

            $diagnosticosFiltrados = array_filter($request->Diagnosticos, function($diagnostico) use ($idDiagnosticos) {
                return in_array($diagnostico['IdDiagnostico'], $idDiagnosticos);
            });

            foreach ($diagnosticosFiltrados as $diagnostico) {
                AtencionDiagnostico::create([
                    'IdAtencion'        =>$this->IdAtencion,
                    'IdClasificacionDx' => $diagnostico['IdClasificacionDx'],
                    'IdDiagnostico'     => $diagnostico['IdDiagnostico'],
                    'IdSubclasificacionDx'=> $diagnostico['IdSubClasificacionDx'],
                ]);

                $subClasificacionDx = SubClasificacionDx::find($diagnostico['IdSubClasificacionDx']);

                AdmisionDiagnostico::create([
                    'IdAtencion'        => $this->IdAtencion,
                    'IdClasificacionDx' => $diagnostico['IdClasificacionDx'],
                    'IdDiagnostico'     => $diagnostico['IdDiagnostico'],
                    'IdSubclasificacionDx'=> $diagnostico['IdSubClasificacionDx'],
                    'Tipo'              => $subClasificacionDx->Codigo
                ]);
            }

            // Registro procedimientos
            $diagnosticos = collect($diagnosticosFiltrados);
            foreach ($request->Procedimientos as $procedimiento) {
                
                $idDiagnostico =  $procedimiento['IdDiagnostico'];
                $diagnostico = $diagnosticos->first(function($diagnostico) use ($idDiagnostico) {
                    return $diagnostico['IdDiagnostico'] == $idDiagnostico;
                });

                AtencionProcedimiento::create([
                    'IdAtencion'    => $this->IdAtencion,
                    'IdProducto'    => $procedimiento['IdProducto'],
                    'IdDiagnostico' => $idDiagnostico, //$procedimiento['IdDiagnostico'],
                    'CantidadSolicitada'=> $procedimiento['Cantidad'],
                    'CantidadEjecutada' => 0,
                    'IdSubclasificacionDx' => $diagnostico['IdSubClasificacionDx'],
                    'IdResponsable' => $medico->IdEmpleado,
                    'FechaRegistro' => now(),
                ]);

                AdmisionProcedimiento::create([
                    'IdAtencion'    => $this->IdAtencion,
                    'IdProducto'    => $procedimiento['IdProducto'],
                    'IdDiagnostico' => $procedimiento['IdDiagnostico'],
                    'CantidadSolicitada'=> $procedimiento['Cantidad'],
                ]);
            }

            $this->Cita->IdEmpleadoPrueba = $request->IdEmpleadoPrueba;
            $this->Cita->EsPrograma = $request->EsPrograma;
            $this->Cita->save();

            $this->OrdenExterna = true;
            $this->save();

        }
    }

    public function getRecetaAtencionVinculada($request){

        $receta = Receta::find($request->IdRecetaV);

        $atencion = Atencion::firstWhere('IdCuentaAtencion',$receta->idCuentaAtencion);
        $atencionCodigosPrestacion = $atencion->ServicioIngreso->CodigosPrestacionales->pluck('FuaCodigoPrestacion')->toArray();
        $aplicaRC24 = count(array_intersect($atencionCodigosPrestacion, ['056', '906', '908'])) > 0;
        $data = [];

        if ($aplicaRC24) {

            // Obtengo los productos que no esten en la tabla Rc24
            $detalle = RecetaDetalle::where('idReceta',$request->IdRecetaV)
                                        ->whereHas('producto', function($q){
                                            $q->whereNotIn('Codigo',Rc24::pluck('CodigoCpms')->toArray());
                                        });

            $data['Procedimientos'] = $detalle->get()->map(function($item){
                                        return [
                                            'IdProducto' => $item->idItem,
                                            'IdDiagnostico' => $item->idDiagnostico,
                                            'CantidadSolicitada' => $item->CantidadPedida,
                                            'Nombre' => $item->Producto->Codigo.' '.$item->Producto->Nombre
                                        ];
                                    });

            // obtengo solo los diagnosticos del detalle
            $diagnosticos = AtencionDiagnostico::where('IdAtencion',$atencion->IdAtencion)
                            ->whereIn('IdDiagnostico',$detalle->distinct()->pluck('idDiagnostico')->toArray())
                            ->get();

            $data['Diagnosticos'] = $diagnosticos->map(function($item){

                                        $subClasificacionDx   = $item->subClasificacionDx;
                                        // si DX es Definitivo pasa a Repetitivo
                                        if(trim($item->subClasificacionDx->Codigo) == 'D'){
                                            $subClasificacion = SubclasificacionDiagnostico::where('IdClasificacionDx',$item->IdClasificacionDx)
                                                                            ->where('Codigo','R')
                                                                            ->first();
                                            if($subClasificacion) $subClasificacionDx = $subClasificacion;
                                        }
                                            return [
                                                'IdDiagnostico' => $item->IdDiagnostico,
                                                'IdSubClasificacionDx' => $subClasificacionDx->IdSubclasificacionDx,
                                                'Nombre' => $item->Diagnostico->Codigo.' '.$item->Diagnostico->Descripcion
                                            ];
                                    });

        }
        
        return $data;
    }







    public function deleteRecetaVinculada(){
        if($this->IdRecetaV){
            $this->procedimientos()->delete();
            $this->admisionProcedimientos()->delete();
            $this->atencionDiagnosticos()->delete();
            $this->admisionDiagnosticos()->delete();
            Receta::find($this->IdRecetaV)->update(['idEstado'=>1]);
        }
       
    }

    public function deleteOrdenExterna(){
        if($this->OrdenExterna){ // si tiene orden externa
            $this->procedimientos()->delete();
            $this->admisionProcedimientos()->delete();
            $this->atencionDiagnosticos()->delete();
            $this->admisionDiagnosticos()->delete();
        }
    }

    public function citarRefcon($request){

        if(!$this->ServicioIngreso->GeneraCitaRefcon) return;

        if($request->IdOrigenAtencion == OrigenAtencion::CONSULTA_EXTERNA_REFERENCIA  && $request->IdTipoReferenciaOrigen == TipoReferencia::MINSA && $request->IdReferenciaOrigen){

            if($request->IdEstadoReferencia != Estado::ACEPTADO) return ;

            if(isset($this->DatosAdicionales->CitaRefcon->IdRecibirCita)) return;  // ya fue enviada
            
            try {
                $res = (new RecibirCita())->enviarByAtencion($this);
            } catch (\Exception $e) {}
              
        }        
        
    }
}
