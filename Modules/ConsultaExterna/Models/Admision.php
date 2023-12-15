<?php

namespace Modules\ConsultaExterna\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\TipoReferencia;
use Carbon\Carbon;
use Modules\ArchivoClinico\Models\SolicitudHistoria;
use Modules\Facturacion\Models\EstadoFacturacion;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Facturacion\Models\OrdenServicioPago;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Facturacion\Models\ServicioDespacho;
use Modules\Facturacion\Models\ServicioFinanciamiento;
use Modules\Facturacion\Models\ServicioPago;

class Admision extends Atencion
{
    protected $beforeIdProductoCita = null;

    protected $beforeIdTipoFinanciamiento = null;

    public function ordenServicioAdmisionCe()
    {
        return $this->hasOne(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion')
            ->where('IdPuntoCarga', PuntoCarga::ADMISION_CE)
            ->withDefault([
                'IdPuntoCarga' => PuntoCarga::ADMISION_CE,
            ]);
    }

    public function deleteAdmision()
    {
        $ordenesServicio = OrdenServicio::where('IdCuentaAtencion', $this->IdCuentaAtencion)->get();

        $serviciosFinanciadosDelete = null;
        $serviciosPagoDelete = null;
        $ordenesServicioPagoDelete = null;

        // FINANCIADO
        $serviciosFinanciadosDelete = ServicioFinanciamiento::whereIn('idOrden', $ordenesServicio->pluck('IdOrden'))->delete();

        // CONTADO
        $ordenServicioPago = OrdenServicioPago::whereIn('idOrden', $ordenesServicio->pluck('IdOrden'))->get();
        if($ordenServicioPago->count()){
            $serviciosPagoDelete = ServicioPago::whereIn('idOrdenPago', $ordenServicioPago->pluck('idOrdenPago'))->delete();
            $ordenesServicioPagoDelete = OrdenServicioPago::whereIn('idOrdenPago', $ordenServicioPago->pluck('idOrdenPago'))->delete();
        }

        $serviciosDespachoDelete = ServicioDespacho::whereIn('idOrden', $ordenesServicio->pluck('IdOrden'))->delete();

        $ordenesServicioDelete = OrdenServicio::whereIn('IdOrden', $ordenesServicio->pluck('IdOrden'))->delete();

        $solicitudHistoriaDelete = SolicitudHistoria::where('IdAtencion', $this->IdAtencion)->delete();

        $cuentaDelete = $this->Cuenta->delete();
        $atencionDatosAdicionalesDelete = $this->DatosAdicionales->delete();
        $atencionCeDelete = $this->AtencionCe->delete();
        $citaDelete = $this->Cita->delete();

        $atencionDelete = $this->delete();

        // dd(compact([
        //     'serviciosDespachoDelete',
        //     'serviciosFinanciadosDelete',
        //     'ordenesServicioPagoDelete',
        //     'serviciosPagoDelete',
        //     'ordenesServicioDelete',
        //     'cuentaDelete',
        //     'atencionDatosAdicionalesDelete',
        //     'atencionCeDelete',
        //     'solicitudHistoriaDelete',
        //     'citaDelete',
        //     'atencionDelete',
        // ]));
        return true;
    }

    public function saveAdmision($request)
    {
        // 1. GUARDAR CUENTA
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
        // dd('cuenta', $this->Cuenta->toArray());

        // 2. GUARDAR ATENCION
        $this->beforeIdTipoFinanciamiento = $this->IdTipoFinanciamiento;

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
        $this->save();
        // dd('atencion', $this->toArray());

        // 2.1 Datos adicionales
        $this->DatosAdicionales->IdTipoReferenciaOrigen = $request->IdTipoReferenciaOrigen;
        if($request->IdTipoReferenciaOrigen) {
            $this->DatosAdicionales->IdEstablecimientoOrigen = $request->IdTipoReferenciaOrigen==TipoReferencia::MINSA? $request->IdEstablecimientoOrigen: null;
            $this->DatosAdicionales->IdEstablecimientoNoMinsaOrigen = $request->IdTipoReferenciaOrigen==TipoReferencia::NO_MINSA? $request->IdEstablecimientoOrigen: null;
            $this->DatosAdicionales->NroReferenciaOrigen = $request->NroReferenciaOrigen;
        }
        $this->DatosAdicionales->NroExpediente = $request->NroExpediente;
        $this->DatosAdicionales->IdSiaSis = $request['Filiacion.IdSiaSis']?? null;
        $this->DatosAdicionales->SisCodigo = $this->DatosAdicionales->SisFiliacion->Codigo;
        $this->DatosAdicionales->save();
        // dd('datosAdicionales', $this->DatosAdicionales->toArray());

        // 3. GUARDAR CITA
        $this->beforeIdProductoCita = $this->Cita->IdProducto; // handle later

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
        $this->Cita->save();
        // dd('cita', $this->Cita->toArray());

        // 5. GUARDAR SOLICITUD DE HISTORIA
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
        // dd('SolicitudHistoria', $this->SolicitudHistoria->toArray());

        // 4. GUARDAR FACTURACION
        $this->saveFacturacion();
        
        return $this;
    }

    public function saveFacturacion()
    {
        // 4.1 GUARDAR ORDEN DE FACTURACION DE ADMISION DE CE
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
        // dd('orderServicio', $ordenServicio->toArray());

        // // 4.2. GUARDAR SERVICIO DESPACHO
        // $servicioDespacho = ServicioDespacho::find([$ordenServicio->IdOrden, $this->Cita->IdProducto])?? new ServicioDespacho([
        //     'idOrden' => $ordenServicio->IdOrden,
        //     'IdProducto' => $this->Cita->IdProducto,
        // ]);

        // $servicioDespacho->Cantidad = $Cantidad;
        // $servicioDespacho->Precio = $precio->PrecioUnitario;
        // $servicioDespacho->Total = $precio->PrecioUnitario * $Cantidad;
        // $servicioDespacho->idReceta = null;
        // $servicioDespacho->labConfHIS = '';
        // $servicioDespacho->GrupoHIS = 0;
        // $servicioDespacho->SubGrupoHIS = 0;
        // $servicioDespacho->save();

        // dd('servicioDespacho', $servicioDespacho->toArray());



        $servicioDespachoPaciente = null;
        $servicioDespacho = self::registrarDespacho($ordenServicio->IdOrden, $this->Cita->IdProducto);
        // dd('servicioDespacho', $servicioDespacho->toArray());

        $esPacienteNuevo = Atencion::where('IdPaciente', $this->IdPaciente)->where('IdEstadoAtencion', '<>', 0)->where('IdAtencion', '<>', $this->IdAtencion)->count()!==0;

        if($esPacienteNuevo) {
            $servicioDespachoPaciente = self::registrarDespacho($ordenServicio->IdOrden, Parametro::find(17)->ValorInt);
            // dd('servicioDespachoPaciente', $servicioDespachoPaciente->toArray());
        }

        // dd($servicioDespacho->toArray(), $servicioDespachoPaciente? $servicioDespachoPaciente->toArray(): null);

        if($this->beforeIdTipoFinanciamiento!==null && $this->beforeIdTipoFinanciamiento!==$this->IdTipoFinanciamiento) {
            
            $d1 = ServicioPago::whereHas('OrdenServicioPago', function($query) use($ordenServicio) {
                $query->where('idOrden', $ordenServicio->IdOrden);
            })->delete();
            $d2 = OrdenServicioPago::where('idOrden', $ordenServicio->IdOrden)->delete();
            $d3 = ServicioFinanciamiento::where('idOrden', $ordenServicio->IdOrden)->delete();
            // dd('cambio el financiamiento', $d1, $d2, $d3);
        }


        $generaPago = $this->TipoFinanciamiento->GeneraPago == 1;
        if($generaPago===true) {
            $servicioPago = self::registrarPago($ordenServicio->IdOrden, $this->Cita->IdProducto);
            if($esPacienteNuevo) {
                $servicioPagoPaciente = self::registrarPago($ordenServicio->IdOrden, Parametro::find(17)->ValorInt);
            }
            // dd('pagos contado:', $servicioPago->toArray(), $servicioPagoPaciente? $servicioPagoPaciente->toArray(): null);
        }else {
            $servicioFinanciamiento = self::registrarFinanciamiento($ordenServicio->IdOrden, $this->Cita->IdProducto);
            if($esPacienteNuevo) {
                $servicioFinanciamientoPaciente = self::registrarFinanciamiento($ordenServicio->IdOrden, Parametro::find(17)->ValorInt);
                // dd('servicioDespachoPaciente', $servicioDespachoPaciente->toArray());
            }
            // dd('pagos financiados', $servicioFinanciamiento->toArray(), $servicioFinanciamientoPaciente? $servicioFinanciamientoPaciente->toArray(): null);
        }
    }

    public static function registrarPago($IdOrden, $IdProducto, $Cantidad=1): ServicioPago
    {
        $orden = OrdenServicio::find($IdOrden);

        $producto = CatalogoServicio::find($IdProducto);

        $precio = $producto->Precios()->where('IdTipoFinanciamiento', $orden->idTipoFinanciamiento)->first();

        $ordenServicioPago = OrdenServicioPago::firstWhere([
            'idOrden' => $orden->IdOrden
        ])?? new OrdenServicioPago([
            'idOrden' => $orden->IdOrden,
            'FechaCreacion' => $orden->FechaCreacion,
        ]);

        $ordenServicioPago->IdEstadoFacturacion = EstadoFacturacion::ATENDIDO;   //'Registrado
        $ordenServicioPago->IdUsuario = auth()->id();
        $ordenServicioPago->ImporteExonerado = 0;
        $ordenServicioPago->save();
        // dd('ordenServicioPago', $ordenServicioPago->toArray());

        // '***********Contado ***********
        $servicioPago = ServicioPago::updateOrCreate([
            'idOrdenPago' => $ordenServicioPago->idOrdenPago,
            'idProducto' => $producto->IdProducto,
        ], [
            'Cantidad' => $Cantidad,
            'Precio' => $precio->PrecioUnitario,
            'Total' => $precio->PrecioUnitario * $Cantidad,
        ]);

        return $servicioPago;
    }

    public static function registrarFinanciamiento($IdOrden, $IdProducto, $Cantidad=1) :ServicioFinanciamiento
    {
        $orden = OrdenServicio::find($IdOrden);

        $producto = CatalogoServicio::find($IdProducto);

        $precio = $producto->Precios()->where('IdTipoFinanciamiento', $orden->idTipoFinanciamiento)->first();

        $servicioFinanciamiento = ServicioFinanciamiento::firstWhere([
            'idOrden' => $orden->IdOrden,
            'idProducto' => $producto->IdProducto,
        ])?? new ServicioFinanciamiento([
            'idOrden' => $orden->IdOrden,
            'idProducto' => $producto->IdProducto,
        ]);

        $servicioFinanciamiento->idFuenteFinanciamiento = $orden->idFuenteFinanciamiento;
        $servicioFinanciamiento->IdTipoFinanciamiento = $orden->idTipoFinanciamiento;
        $servicioFinanciamiento->CantidadFinanciada = $Cantidad;
        $servicioFinanciamiento->FechaAutoriza = now();
        $servicioFinanciamiento->IdUsuarioAutoriza = auth()->id();
        $servicioFinanciamiento->PrecioFinanciado = $precio->PrecioUnitario;
        $servicioFinanciamiento->TotalFinanciado = $precio->PrecioUnitario * $Cantidad;
        $servicioFinanciamiento->idEstadoFacturacion = EstadoFacturacion::ATENDIDO;
        $servicioFinanciamiento->save();

        return $servicioFinanciamiento;
    }

    public static function registrarDespacho($IdOrden, $IdProducto, $Cantidad=1) :ServicioDespacho
    {
        $orden = OrdenServicio::find($IdOrden);

        $producto = CatalogoServicio::find($IdProducto);
        
        $precio = $producto->Precios()->where('IdTipoFinanciamiento', $orden->idTipoFinanciamiento)->first();

        // $despacho = ServicioDespacho::find(['idOrden' => $IdOrden, 'IdProducto' => $IdProducto]);
        $despacho = ServicioDespacho::find([$IdOrden, $IdProducto])?? new ServicioDespacho([
            'idOrden' => $orden->IdOrden,
            'IdProducto' => $producto->IdProducto,
        ]);

        $despacho->Cantidad = $Cantidad;
        $despacho->Precio = $precio->PrecioUnitario;
        $despacho->Total = $precio->PrecioUnitario * $Cantidad;
        $despacho->idReceta = null;
        $despacho->labConfHIS = '';
        $despacho->GrupoHIS = 0;
        $despacho->SubGrupoHIS = 0;
        $despacho->save();

        return $despacho;
    }

}
