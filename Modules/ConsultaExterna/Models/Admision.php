<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\Configuracion\SubclasificacionDiagnostico;
use App\Models\HistoriaClinica\HistoriaClinica;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\FactCatalogoServicio;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\TipoReferencia;
use Carbon\Carbon;
use Modules\Common\Models\Consultorio;
use Modules\Facturacion\Models\CatalogoServicioHosp;
use Modules\Facturacion\Models\EstadoFacturacion;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Facturacion\Models\OrdenServicioPago;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Facturacion\Models\ServicioDespacho;
use Modules\Facturacion\Models\ServicioFinanciamiento;
use Modules\Facturacion\Models\ServicioPago;
use Modules\Procedimiento\Models\Orden;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Models\RecibirCita;
use Modules\Rehabilitacion\Models\OrdenTerapia;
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

        // elimina atncion vinculada
        $this->deleteAtencionVinculada();

        //$this->deleteRecetaVinculada();

        // elimina si tiene orden externa
       // $this->deleteOrdenExterna();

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


        // 7. guardar programacion
        $this->saveProgramacion();

        // guarda dx y procedimientos de atencion vinculada
        //$this->saveAtencionVinculada($request);

        // orden interna y externa
        $this->saveAtencionVinculada($request);

        // 6. guardar facturacion
        $this->saveOrdenServicio();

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
        $servicioIngreso = Servicio::find($request->IdServicioIngreso);
        $esTerapia = $servicioIngreso && (bool)$servicioIngreso->EsTerapia;
        if ($esTerapia) {
            $this->IdOrdenTerapia = $request->IdRecetaV;
            // dd($esTerapia);
        }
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
        $generaOrden = $this->servicioIngreso->GeneraOrden == 1;
        $esPacienteNuevo = Atencion::where('IdPaciente', $this->IdPaciente)
            ->where('IdEstadoAtencion', '<>', 0)
            ->where('IdAtencion', '<>', $this->IdAtencion)
            ->count() == 0;

        // =================================================================
        // NUEVA LÓGICA PARA FINANCIAMIENTO PARTICULAR (IdTipoFinanciamiento=1)
        // =================================================================
        $productos = [];
        
        if ($this->IdTipoFinanciamiento == 1 && $generaOrden) {
            // 1. Obtener todos los procedimientos de la admisión
            $procedimientos = AdmisionProcedimiento::where('IdAtencion', $this->IdAtencion)->get();
            // dd($procedimientos);
            // 2. Calcular precios por cada procedimiento
            foreach ($procedimientos as $proc) {
                $precio = CatalogoServicioHosp::where('IdProducto', $proc->IdProducto)
                    ->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)
                    ->first()->PrecioUnitario ?? 0;

                $productos[] = [
                    'IdProducto' => $proc->IdProducto,
                    'Precio' => $precio,
                    'Cantidad' => $proc->CantidadSolicitada,
                    'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
                    'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                ];
            }

            // 3. Agregar apertura de historia si es paciente nuevo
            if ($esPacienteNuevo) {
                $historia = HistoriaClinica::where('IdPaciente', $this->IdPaciente)->first();
                if (empty($historia->FechaPago)) {
                    $IdProductoFolder = Parametro::find(17)->ValorInt;
                    $precioFolder = CatalogoServicioHosp::where('IdProducto', $IdProductoFolder)
                        ->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)
                        ->first()->PrecioUnitario ?? 0;
                    
                    $productos[] = [
                        'IdProducto' => $IdProductoFolder,
                        'Precio' => $precioFolder,
                        'Cantidad' => 1,
                        'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
                        'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                    ];
                }
            }
        } 
        // =================================================================
        // LÓGICA ORIGINAL PARA OTROS FINANCIAMIENTOS
        // =================================================================
        else {
            $IdProductoConsulta = $this->Cita->IdProducto;
            $PrecioConsulta = CatalogoServicioHosp::where('IdProducto', $IdProductoConsulta)
                ->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)
                ->first()->PrecioUnitario ?? 0;

            $productos = [
                [
                    'IdProducto' => $IdProductoConsulta,
                    'Precio' => $PrecioConsulta,
                    'Cantidad' => 1,
                    'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
                    'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                ]
            ];

            if ($esPacienteNuevo) {
                $historia = HistoriaClinica::where('IdPaciente', $this->IdPaciente)->first();
                if (empty($historia->FechaPago)) {
                    $IdProductoFolder = Parametro::find(17)->ValorInt;
                    $PrecioFolder = CatalogoServicioHosp::where('IdProducto', $IdProductoFolder)
                        ->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)
                        ->first()->PrecioUnitario ?? 0;
                    
                    $productos[] = [
                        'IdProducto' => $IdProductoFolder,
                        'Precio' => $PrecioFolder,
                        'Cantidad' => 1,
                        'IdTipoFinanciamiento' => $this->IdTipoFinanciamiento,
                        'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
                    ];
                }
            }
        }

        // =================================================================
        // CREACIÓN DE ORDEN DE SERVICIO (COMÚN PARA AMBOS CASOS)
        // =================================================================
        $ordenServicio = $this->OrdenServicioAdmisionCe;
        if ($ordenServicio->IdOrden === null) {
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

        if ($this->beforeIdTipoFinanciamiento !== null && 
            $this->beforeIdTipoFinanciamiento !== $this->IdTipoFinanciamiento) {
            dd('ha cambiado de financiamiento');
        }

        // =================================================================
        // LÓGICA DE PAGOS/FINANCIAMIENTO (ACTUALIZADA)
        // =================================================================
        if ($generaPago) {
            // Cabecera de la orden de pago
            $ordenPago = OrdenServicioPago::firstWhere([
                'idOrden' => $ordenServicio->IdOrden,
            ]) ?? OrdenServicioPago::create([
                'idOrden' => $ordenServicio->IdOrden,
                'FechaCreacion' => now(),
                'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
                'IdUsuario' => auth()->id(),
                'ImporteExonerado' => 0,
            ]);

            // Crear despachos y pagos para cada producto
            foreach ($productos as $producto) {
                $servicioDespacho = ServicioDespacho::updateOrCreate(
                    [
                        'idOrden' => $ordenServicio->IdOrden,
                        'IdProducto' => $producto['IdProducto'],
                    ],
                    [
                        'Cantidad' => $producto['Cantidad'],
                        'Precio' => $producto['Precio'],
                        'Total' => $producto['Precio'] * $producto['Cantidad'],
                    ]
                );

                ServicioPago::updateOrCreate(
                    [
                        'idOrdenPago' => $ordenPago->idOrdenPago,
                        'idProducto' => $producto['IdProducto'],
                    ],
                    [
                        'Cantidad' => $producto['Cantidad'],
                        'Precio' => $producto['Precio'],
                        'Total' => $producto['Precio'] * $producto['Cantidad'],
                    ]
                );
            }
        } else {
            // Lógica para financiamiento (no genera pago directo)
            foreach ($productos as $producto) {
                $despacho = ServicioDespacho::updateOrCreate(
                    [
                        'idOrden' => $ordenServicio->IdOrden,
                        'IdProducto' => $producto['IdProducto'],
                    ],
                    [
                        'Cantidad' => $producto['Cantidad'],
                        'Precio' => $producto['Precio'],
                        'Total' => $producto['Precio'] * $producto['Cantidad'],
                    ]
                );

                ServicioFinanciamiento::updateOrCreate(
                    [
                        'idOrden' => $despacho->idOrden,
                        'idProducto' => $despacho->IdProducto,
                        'IdTipoFinanciamiento' => $producto['IdTipoFinanciamiento'],
                    ],
                    [
                        'idFuenteFinanciamiento' => $producto['IdFuenteFinanciamiento'],
                        'CantidadFinanciada' => $despacho->Cantidad,
                        'PrecioFinanciado' => $despacho->Precio,
                        'TotalFinanciado' => $despacho->Total,
                        'FechaAutoriza' => now(),
                        'IdUsuarioAutoriza' => auth()->id(),
                        'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
                    ]
                );
            }
        }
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

    public function saveDiagnosticos($diagnosticos, $receta){

        $sincronizaLab = $this->servicioIngreso->SincronizaLab == 1;
        // si es receta si punto de carga es Patología Clínica ID=2 agrega diagnostico Z01.7
        if ($receta && $receta->IdPuntoCarga == 2 || $sincronizaLab) {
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
            
            $subClasificacionDx = SubClasificacionDx::find($diagnostico['IdSubClasificacionDx']);

            // si viene de una receta DX es Definitivo pasa a Repetitivo
            if($receta && trim($subClasificacionDx->Codigo) == 'D'){
                $subClasificacion = SubclasificacionDiagnostico::where('IdClasificacionDx',$subClasificacionDx->IdClasificacionDx)
                                                ->where('Codigo','R')
                                                ->first();
                if($subClasificacion) $subClasificacionDx = $subClasificacion;
            }

            AtencionDiagnostico::create([
                'IdAtencion'        => $this->IdAtencion,
                'IdClasificacionDx' => $subClasificacionDx->IdClasificacionDx,
                'IdDiagnostico'     => $diagnostico['IdDiagnostico'],
                'IdSubclasificacionDx'=> $subClasificacionDx->IdSubclasificacionDx,
            ]);

            AdmisionDiagnostico::create([
                'IdAtencion'        => $this->IdAtencion,
                'IdClasificacionDx' => $subClasificacionDx->IdClasificacionDx,
                'IdDiagnostico'     => $diagnostico['IdDiagnostico'],
                'IdSubclasificacionDx'=> $subClasificacionDx->IdSubclasificacionDx,
                'Tipo'              => $subClasificacionDx->Codigo
            ]);
        }
    }

    public function saveProcedimientos($procedimientos, $diagnosticos){
        
        foreach ($procedimientos as $item) {

            $diagnostico = $diagnosticos->where('IdDiagnostico',$item['IdDiagnostico'])->first();

            // VALIDACIÓN: Forzar 102 si es terapia
            $subclasificacionDx = ($this->ServicioIngreso->EsTerapia == 1) ? 102
                : ($diagnostico['IdSubClasificacionDx'] ?? null);

            AtencionProcedimiento::create([
                'IdAtencion'    => $this->IdAtencion,
                'IdProducto'    => $item['IdProducto'],
                'IdDiagnostico' => $item['IdDiagnostico'],
                'CantidadSolicitada'=> $item['Cantidad'],
                'IdSubclasificacionDx' => $subclasificacionDx, // Aplicado aquí
                'CantidadEjecutada' => 0,
                'IdResponsable' => $this->MedicoIngreso->Empleado->IdEmpleado,
                'FechaRegistro' => now(),
            ]);

            AdmisionProcedimiento::create([
                'IdAtencion'    => $this->IdAtencion,
                'IdProducto'    => $item['IdProducto'],
                'IdDiagnostico' => $item['IdDiagnostico'],
                'CantidadSolicitada'=> $item['Cantidad'],
                'Precio'=> $item['Precio'],
            ]);
        }
    }

    public function saveAtencionVinculada($request){

        if($this->ServicioIngreso->GeneraOrden){

            // proteger si no vienen campos
            $diagnosticosRequest = $request->Diagnosticos ?? [];
            $procedimientosRequest = $request->Procedimientos ?? [];

            // Si es terapia: tomar TODOS los diagnósticos enviados.
            // Si NO es terapia: tomar solo los IdDiagnostico que aparecen en los procedimientos.
            if ($this->ServicioIngreso->EsTerapia == 1) {
                $idDiagnosticos = array_column($diagnosticosRequest, 'IdDiagnostico');
                $idDiagnosticos = array_unique(array_filter($idDiagnosticos));
                $diagnosticosFiltrados = $diagnosticosRequest;
            } else {
                $idDiagnosticos = array_column($procedimientosRequest, 'IdDiagnostico');
                $idDiagnosticos = array_unique(array_filter($idDiagnosticos));

                $diagnosticosFiltrados = array_filter($diagnosticosRequest, function ($diagnostico) use ($idDiagnosticos) {
                    return in_array($diagnostico['IdDiagnostico'], $idDiagnosticos);
                });
            }

            $receta = null;

            if($request->IdRecetaV && $this->ServicioIngreso->EsTerapia != 1){
                $receta = Receta::find($request->IdRecetaV);
                $atencion = Atencion::firstWhere('IdCuentaAtencion',$receta->idCuentaAtencion);

                $this->IdAtencionV  = $atencion->IdAtencion;
                $this->IdRecetaV    = $request->IdRecetaV;


                // receta a estado despachado
                $receta->idEstado = Receta::ESTADO_DESPACHO;
                $receta->save();
            }
            if($request->IdRecetaV && $this->ServicioIngreso->EsTerapia == 1){
                $receta = OrdenTerapia::find($request->IdRecetaV);
                $atencion = Atencion::firstWhere('IdCuentaAtencion',$receta->IdAtencion);

                $this->IdAtencionV  = $atencion->IdAtencion;

                // $receta->save();
            }

            $diagnosticos = collect($diagnosticosFiltrados);

            $this->saveDiagnosticos($diagnosticos, $receta);
            $this->saveProcedimientos($request->Procedimientos, $diagnosticos);

            if($this->ServicioIngreso->SincronizaLab == '1'){
                $this->Cita->IdEmpleadoPrueba = $request->IdEmpleadoPrueba;
                $this->Cita->EsPrograma = $request->EsPrograma;
                $this->Cita->save();
            }
            
            $this->OrdenExterna = $request->OrdenExterna;
            $this->save();

            $this->generaOrdenProcedimiento();


        }
    }

    public function getRecetaAtencionVinculada($request)
    {
        $servicioIngreso = Servicio::find($request->IdServicioIngreso);
        $esTerapia = $servicioIngreso && (bool)$servicioIngreso->EsTerapia;

        if ($esTerapia) {
            return $this->getTerapiaVinculada($request);
        }
        
        return $this->getRecetaNormalVinculada($request);
    }

    private function getRecetaNormalVinculada($request)
    {
        $receta = Receta::find($request->IdRecetaV);
        $atencion = Atencion::firstWhere('IdCuentaAtencion', $receta->idCuentaAtencion);
        
        if ($atencion->idFuenteFinanciamiento == 1) {
            return $this->recetaParticular($request, $atencion);
        }
        
        $codigosPrestacion = $atencion->servicioIngreso->codigosPrestacionales
            ->pluck('FuaCodigoPrestacion')
            ->toArray();
        
        $aplicaRC24 = count(array_intersect($codigosPrestacion, ['056', '906', '908'])) > 0;
        $data = [];

        if ($aplicaRC24) {
            $detalle = RecetaDetalle::where('idReceta', $request->IdRecetaV)
                ->whereHas('producto', function($q) {
                    $q->whereNotIn('Codigo', Rc24::pluck('CodigoCpms')->toArray());
                });

            $data['Procedimientos'] = $detalle->get()->map(function($item) {
                return [
                    'IdProducto' => $item->idItem,
                    'IdDiagnostico' => $item->idDiagnostico,
                    'Cantidad' => $item->CantidadPedida,
                    'Nombre' => $item->producto->Codigo.' '.$item->producto->Nombre,
                    'Precio' => $item->Precio,
                ];
            });

            $diagnosticos = AtencionDiagnostico::where('IdAtencion', $atencion->IdAtencion)
                ->whereIn('IdDiagnostico', $detalle->distinct()->pluck('idDiagnostico')->toArray())
                ->get();

            $data['Diagnosticos'] = $diagnosticos->map(function($item) {
                $subClasificacionDx = $item->subClasificacionDx;
                
                if (trim($item->subClasificacionDx->Codigo) == 'D') {
                    $subClasificacion = SubclasificacionDiagnostico::where('IdClasificacionDx', $item->IdClasificacionDx)
                        ->where('Codigo', 'R')
                        ->first();
                    if ($subClasificacion) {
                        $subClasificacionDx = $subClasificacion;
                    }
                }
                
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'IdSubClasificacionDx' => $subClasificacionDx->IdSubclasificacionDx,
                    'Nombre' => $item->diagnostico->Codigo.' '.$item->diagnostico->Descripcion
                ];
            });
        }
        
        return $data;
    }

    private function getTerapiaVinculada($request)
    {
        $ordenTerapia = OrdenTerapia::with([
                'procedimientos',
                'atencion.servicioIngreso.codigosPrestacionales',
                'atencion.atencionDiagnosticos.subClasificacionDx',
                'atencion.atencionDiagnosticos.diagnostico',
                'atencion.procedimientos' // AÑADIR ESTA RELACIÓN CRUCIAL
            ])->find($request->IdRecetaV);

        if (!$ordenTerapia) {
            return [];
        }

        $atencion = $ordenTerapia->atencion;

        // Obtener procedimientos de la atención indexados por IdProducto
        $procedimientosAtencion = $atencion->procedimientos->keyBy('IdProducto');

        if ($atencion->idFuenteFinanciamiento == 1) {
            return $this->terapiaParticular($ordenTerapia, $atencion, $procedimientosAtencion);
        }

        $codigosPrestacion = $atencion->servicioIngreso->codigosPrestacionales
            ->pluck('FuaCodigoPrestacion')
            ->toArray();
        
        $aplicaRC24 = count(array_intersect($codigosPrestacion, ['056', '906', '908'])) > 0;
        $data = [];

        if ($aplicaRC24) {
            $codigosRc24 = Rc24::pluck('CodigoCpms')->toArray();
            $idsProductosFiltrados = FactCatalogoServicio::whereNotIn('Codigo', $codigosRc24)
                ->pluck('IdProducto')
                ->toArray();

            $procedimientosFiltrados = $ordenTerapia->procedimientos
                ->filter(function ($proc) use ($idsProductosFiltrados) {
                    return in_array($proc->pivot->IdProducto, $idsProductosFiltrados);
                });

            $data['Procedimientos'] = $procedimientosFiltrados->map(function ($proc) use ($procedimientosAtencion) {
                $primerDiagnostico = $procedimientosAtencion->pluck('IdProducto', 'IdDiagnostico')->keys()->first();
                
                return [
                    'IdProducto' => $proc->pivot->IdProducto,
                    'IdDiagnostico' => $primerDiagnostico ?? null,
                    'Cantidad' => 1,
                    'Nombre' => $proc->Codigo.' '.$proc->Descripcion,
                    'Precio' => $proc->pivot->Precio,
                ];
            });

            $data['Diagnosticos'] = $atencion->atencionDiagnosticos->map(function ($item) {
                $subClasificacionDx = $item->subClasificacionDx;
                
                if (trim($item->subClasificacionDx->Codigo) == 'D' || trim($item->subClasificacionDx->Codigo) == 'P') {
                    $subClasificacion = SubclasificacionDiagnostico::where('IdClasificacionDx', $item->IdClasificacionDx)
                        ->where('Codigo', 'R')
                        ->first();
                    if ($subClasificacion) {
                        $subClasificacionDx = $subClasificacion;
                    }
                }
                
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'IdSubClasificacionDx' => $subClasificacionDx->IdSubclasificacionDx,
                    'Nombre' => $item->diagnostico->Codigo.' '.$item->diagnostico->Descripcion
                ];
            });
        }
        
        return $data;
    }

    private function terapiaParticular($ordenTerapia, $atencion, $procedimientosAtencion)
    {   
        // dd($procedimientosAtencion);
        return [
            
            'Procedimientos' => $ordenTerapia->procedimientos->map(function ($proc) use ($procedimientosAtencion) {
                $primerDiagnostico = $procedimientosAtencion->pluck('IdProducto', 'IdDiagnostico')->keys()->first();

                return [
                    'IdProducto' => $proc->pivot->IdProducto,
                    'IdDiagnostico' => $primerDiagnostico ?? null,
                    'Cantidad' => 1,
                    'Nombre' => $proc->Codigo.' '.$proc->Descripcion,
                    'Precio' => $proc->pivot->Precio,
                ];
            }),
            'Diagnosticos' => $atencion->atencionDiagnosticos->map(function ($item) {
                $subClasificacionDx = $item->subClasificacionDx;
                
                if (trim($item->subClasificacionDx->Codigo) == 'D' || trim($item->subClasificacionDx->Codigo) == 'P') {
                    $subClasificacion = SubclasificacionDiagnostico::where('IdClasificacionDx', $item->IdClasificacionDx)
                        ->where('Codigo', 'R')
                        ->first();
                    if ($subClasificacion) {
                        $subClasificacionDx = $subClasificacion;
                    }
                }
                
                return [
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'IdSubClasificacionDx' => $subClasificacionDx->IdSubclasificacionDx,
                    'Nombre' => $item->diagnostico->Codigo.' '.$item->diagnostico->Descripcion
                ];
            })
        ];
    }
    // Función auxiliar para fuente de financiamiento 1
    private function recetaParticular($request, $atencion)
    {
        $data = [];
        
        // Obtener TODOS los productos sin filtros
        $detalle = RecetaDetalle::where('idReceta', $request->IdRecetaV)->get();

        $data['Procedimientos'] = $detalle->map(function($item) {
            return [
                'IdProducto' => $item->idItem,
                'IdDiagnostico' => $item->idDiagnostico,
                'Cantidad' => $item->CantidadPedida,
                'Nombre' => $item->Producto->Codigo.' '.$item->Producto->Nombre,
                'Precio' => $item->Precio,
            ];
        });

        // Obtener todos los diagnosticos vinculados
        $diagnosticos = AtencionDiagnostico::where('IdAtencion', $atencion->IdAtencion)
            ->whereIn('IdDiagnostico', $detalle->pluck('idDiagnostico')->unique()->toArray())
            ->get();

        $data['Diagnosticos'] = $diagnosticos->map(function($item) {
            $subClasificacionDx = $item->subClasificacionDx;
            
            // Si DX es Definitivo pasa a Repetitivo
            if (trim($item->subClasificacionDx->Codigo) == 'D') {
                $subClasificacion = SubclasificacionDiagnostico::where('IdClasificacionDx', $item->IdClasificacionDx)
                    ->where('Codigo', 'R')
                    ->first();
                if ($subClasificacion) {
                    $subClasificacionDx = $subClasificacion;
                }
            }
            
            return [
                'IdDiagnostico' => $item->IdDiagnostico,
                'IdSubClasificacionDx' => $subClasificacionDx->IdSubclasificacionDx,
                'Nombre' => $item->Diagnostico->Codigo.' '.$item->Diagnostico->Descripcion
            ];
        });

        return $data;
    }
    public function deleteAtencionVinculada(){

        if($this->IdRecetaV || $this->OrdenExterna || $this->IdOrdenTerapia){
            $this->procedimientos()->delete();
            $this->admisionProcedimientos()->delete();
            $this->atencionDiagnosticos()->delete();
            $this->admisionDiagnosticos()->delete();
            if($this->IdRecetaV) Receta::find($this->IdRecetaV)->update(['idEstado'=>1]);
            if($this->ServicioIngreso->EsProcedimiento){
                $orden = Orden::where('IdAtencion', $this->IdAtencion)->first();
                if($orden){
                    $orden->SolicitudesAnato()->delete();
                    $orden->delete();
                }
            }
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

    public function generaOrdenProcedimiento(){
        
        if(!$this->ServicioIngreso->EsProcedimiento) return;

        $orden = new Orden();

        $orden->IdAtencion = $this->IdAtencion;
        $orden->IdTipoServicio = $this->IdTipoServicio;
        $orden->IdFuenteFinanciamiento = $this->idFuenteFinanciamiento;
        $orden->IdServicioSolicita = $this->AtencionV->IdServicioIngreso;
        $orden->IdMedicoSolicita = $this->AtencionV->IdMedicoIngreso;
        $orden->IdPaciente = $this->IdPaciente;
        $orden->ApellidoPaterno = $this->Paciente->ApellidoPaterno;
        $orden->ApellidoMaterno = $this->Paciente->ApellidoMaterno;
        $orden->Nombres = $this->Paciente->Nombres;
        $orden->NroDocumento = $this->Paciente->NroDocumento;
        $orden->IdReceta = $this->IdRecetaV;
        $orden->IdServicioAtiende = $this->IdServicioIngreso;
        $orden->IdMedicoAtiende = $this->IdMedicoIngreso;
        $orden->FechaIngreso = Carbon::parse($this->FechaIngreso->format('Y-m-d').' '.$this->HoraIngreso);
        $orden->FechaRegistro = now();
        $orden->IdUsuario = userId();
        $orden->save();

    }
}
