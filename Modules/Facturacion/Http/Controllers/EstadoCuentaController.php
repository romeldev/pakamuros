<?php

namespace Modules\Facturacion\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Facturacion\Http\Resources\DatosCabeceraResource;
use Modules\Facturacion\Http\Resources\DatosFarmaciaResource;
use Modules\Facturacion\Http\Resources\DatosServiciosResource;
use Modules\Facturacion\Http\Resources\EstadoCuentaResource;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\FarmMovimientoVentaDetalle;

class EstadoCuentaController extends Controller
{

    public function index(Request $request)
    {   
        $tipoServicio   = $request->tipoServicio;
        $paciente       = $request->pacienteId;
        if ($tipoServicio == 'CE') $idTipoServicio = array(TipoServicio::CONSULTA_EXTERNA);
        if ($tipoServicio == 'H') $idTipoServicio = array(TipoServicio::HOSPITALIZACION);
        if ($tipoServicio == 'E') $idTipoServicio = array(TipoServicio::EMERGENCIA,TipoServicio::EMERGENCIA_OBS);

        $data = Atencion::with(['cuenta:IdCuentaAtencion,IdEstado',
                                'cuenta.estado:IdEstado,Descripcion',
                                'tipoFinanciamiento:IdTipoFinanciamiento,Descripcion',
                                'servicioIngreso:IdServicio,Nombre',
                                'fuenteFinanciamiento:IdFuenteFinanciamiento,Descripcion',
                                'paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,NroDocumento,NroHistoriaClinica,FechaNacimiento'])
                                ->whereIn('IdTipoServicio',$idTipoServicio)
                                ->when($paciente, function($q) use($paciente){
                                    $q->whereHas('paciente', function($q)use($paciente){
                                        $q->where('IdPaciente', $paciente);
                                    });
                                })
                                ->when(($request->fechaDesde || $request->fechaHasta), function($q) use ($request) {
                                    if ($request->fechaDesde && $request->fechaHasta) {
                                        $q->whereDate('FechaIngreso', '>=', $request->fechaDesde)
                                        ->whereDate('FechaIngreso', '<=', $request->fechaHasta);
                                    }else if($request->desde){
                                        $q->whereDate('FechaIngreso', '>=', $request->fechaDesde);
                                    }else $q->whereDate('FechaIngreso', '<=', $request->fechaHasta);
                                    
                                })
                                ->paginate($request->itemsPerPage);
        return EstadoCuentaResource::collection($data);
    }

    public function byAtencion(Request $request){
        
        $cabecera  = $this->cabeceraList($request->cuenta);
        //dd($cabecera[0]->IdPaciente);
        if (isset($cabecera[0])) {
            $data['cabecera'] = $cabecera;
            $tipoFinanciamiento = $cabecera[0]->IdTipoFinanciamiento;
    
            if ($cabecera[0]->IdTipoServicio == 1) {  // atencion CE o Consultorio de Emergencia
                $diagnostico = AtencionDiagnostico::with(['diagnostico:IdDiagnostico,CodigoCIE2004,Descripcion'])
                                                        ->where('IdAtencion',$cabecera[0]->IdAtencion)
                                                        ->where('IdClasificacionDx',$cabecera[0]->IdTipoServicio)
                                                        ->orderBy('IdAtencionDiagnostico')
                                                        ->first();
                $data['diagnostico'] = $diagnostico;
            } else $data['diagnostico'] = [];
    
            $data['servicio'] = $this->servicioList($request->cuenta, $tipoFinanciamiento);
            
            $data['farmacia'] = $this->farmaciaList($request->cuenta, $tipoFinanciamiento);

            $data['atenciones'] = $this->atencionesPaciente($cabecera[0]->IdPaciente);
    
            return response()->json($data);
        }
        

    }

    public function cabeceraList($cuenta){
        $data = Atencion::with(['paciente',
                                    'condicionAlta',
                                    'atencionDiagnosticosIngreso',
                                    'atencionDiagnosticosEgreso',
                                    'tipoFinanciamiento',
                                    'fuenteFinanciamiento',
                                    'cuenta'])
                    ->where('IdCuentaAtencion',$cuenta)
                    ->get();
        return  DatosCabeceraResource::collection($data);
    }

    public function atencionesPaciente($IdPaciente){
        $data = Atencion::with(['TipoServicio'])
                            ->where('IdPaciente',$IdPaciente)
                            //->where('idEstadoAtencion','<>',EstadoAtencion::ANULADO)
                            ->orderBy('FechaIngreso','desc')
                            ->get()
                            ->transform(function($item){
                                return [
                                    'value' => $item->IdCuentaAtencion,
                                    'text'  => $item->IdCuentaAtencion.' - '.$item->FechaHoraIngreso2.' - '.$item->TipoServicio->Descripcion,
                                ];
                            });
        
        return $data;

    }

    public function servicioList($cuenta, $tipoFinanciamiento){
        $financiamiento     = TipoFinanciamiento::find($tipoFinanciamiento);
        $data = ServicioDespacho::with([
                                'servicioDevoluciones',
                                'ordenServicio.tipoFinanciamiento',
                                'ordenServicio.puntoCarga',
                                'ordenServicio.estado',
                                'producto:IdProducto,Codigo,Nombre',
                                'ordenServicio.servicioPaciente:IdServicio,Nombre',
                                'ordenServicio.ordenServicioPago.comprobante:IdComprobantePago,NroDocumento,NroSerie',
                                'servicioFinanciamiento',
                                'catalogoServicioHosp'=> function($q) use($tipoFinanciamiento){
                                    $q->whereIn('IdTipoFinanciamiento',[$tipoFinanciamiento, TipoFinanciamiento::PARTICULAR]);
                                }
                ])
                ->whereHas('ordenServicio', function($q) use($cuenta){
                    $q->where('IdCuentaAtencion',$cuenta);
                })
                ->whereHas('producto', function($q){
                    $q->whereIn('NoCubreSIS',[0,1]);
                })
                ->whereHas('ordenServicio', function($q){
                    $q->where('IdEstadoFacturacion','<>',9);
                    $q->where('IdEstadoFacturacion','<>',12);
                })
                ->get();

            $data = $data->map(function ($data) use ($financiamiento) { // para agregarle a data el tipoFinanciamiento
                $data->tipoFinanciamiento = $financiamiento;
                return $data;
            });

        return DatosServiciosResource::collection($data);
    }

    public function farmaciaList($cuenta, $tipoFinanciamiento){
        $financiamiento = TipoFinanciamiento::find($tipoFinanciamiento);

        if($financiamiento->GeneraPao != 1){
            $bienesFinanciados = FacturacionBienFinanciamiento::with(['venta']) // Traigo por separado xq en la misma consulta consume más
                            ->whereHas('venta',function($q) use($cuenta){
                                $q->where('idCuentaAtencion',$cuenta);
                            })->get();
        }else   $bienesFinanciados = null;
        
        $data = FarmMovimientoVentaDetalle::with([
                                        'devoluciones',
                                        'ordenBien.estadoFacturacion',
                                        'venta',
                                        'movimiento',
                                        'movimiento.origen:idAlmacen,descripcion',
                                        'venta.servicioPaciente:IdServicio,Nombre',
                                        'venta.tipoFinanciamiento:IdTipoFinanciamiento,Descripcion,GeneraPago',
                                        'bien:IdProducto,Codigo,Nombre,Denominacion,Concentracion,Presentacion',
                                        'catalogoBienInsumoHosp'=> function($q) use($tipoFinanciamiento){
                                            //$q->where('IdTipoFinanciamiento',$tipoFinanciamiento);
                                            $q->whereIn('IdTipoFinanciamiento',[$tipoFinanciamiento, TipoFinanciamiento::PARTICULAR]);
                                        }
                                    ])
                                    ->whereHas('venta', function($q) use($cuenta){
                                        $q->where('idCuentaAtencion',$cuenta);
                                    })
                                    ->whereHas('movimiento', function($q){
                                        $q->where('idEstadoMovimiento',1);
                                    })->get();

        $data = $data->map(function ($data) use ($financiamiento, $bienesFinanciados ) {
            $data->tipoFinanciamiento = $financiamiento;
            $data->financiado = $bienesFinanciados->first(function($bien) use ($data){
                return $bien->MovNumero == $data->MovNumero &&
                        $bien->MovTipo  == $data->MovTipo &&
                        $bien->IdProducto == $data->idProducto;
            });
            return $data;
        });
        return DatosFarmaciaResource::collection($data);
    }

}
