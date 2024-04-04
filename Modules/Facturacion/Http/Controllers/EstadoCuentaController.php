<?php

namespace Modules\Facturacion\Http\Controllers;

use App\Models\Configuracion\TiposFinanciamiento;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Facturacion\Http\Resources\DatosCabeceraResource;
use Modules\Facturacion\Http\Resources\DatosFarmaciaResource;
use Modules\Facturacion\Http\Resources\DatosServiciosResource;
use Modules\Facturacion\Http\Resources\EstadoCuentaResource;
use Modules\Farmacia\Models\FarmMovimientoVentaDetalle;

class EstadoCuentaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {   

        $data = Atencion::with(['cuenta:IdCuentaAtencion,IdEstado',
                                'cuenta.estado:IdEstado,Descripcion',
                                'tipoFinanciamiento:IdTipoFinanciamiento,Descripcion',
                                'servicioIngreso:IdServicio,Nombre',
                                'fuenteFinanciamiento:IdFuenteFinanciamiento,Descripcion',
                                'paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,NroDocumento,NroHistoriaClinica,FechaNacimiento'])
                                ->where('IdTipoServicio',3)
                                ->when(($request->fechaDesde || $request->fechaHasta), function($q) use ($request) {
                                    if ($request->fechaDesde && $request->fechaHasta) {
                                        $q->whereDate('FechaIngreso', '>=', $request->fechaDesde)
                                        ->whereDate('FechaIngreso', '<=', $request->fechaHasta);
                                    }else if($request->desde){
                                        $q->whereDate('FechaIngreso', '>=', $request->fechaDesde);
                                    }else $q->whereDate('FechaIngreso', '<=', $request->fechaHasta);
                                    
                                })
                                ->paginate($request->itemsPerPage);
        //return json_encode($data);
        return EstadoCuentaResource::collection($data);
    }

    public function  byAtencion(Request $request){

        
        $cabecera  = $this->cabeceraList($request->cuenta);
        //dd($cabecera);
        $data['cabecera'] = $cabecera;
        $tipoFinanciamiento = $cabecera[0]->IdTipoFinanciamiento;

        if ($cabecera[0]->IdTipoServicio == 1) {  // atencion CE o Consultorio de Emergencia
            $diagnostico = AtencionDiagnostico::with(['diagnostico:IdDiagnostico,CodigoCIE2004,Descripcion'])
                                                    ->where('IdAtencion',$cabecera[0]->IdAtencion)
                                                    ->where('IdClasificacionDx',$cabecera[0]->IdTipoServicio)
                                                    ->orderBy('IdAtencionDiagnostico')
                                                    ->first();
            //dd($diagnostico);
            $data['diagnostico'] = $diagnostico;
        } else $data['diagnostico'] = [];

        $data['servicio'] = $this->servicioList($request->cuenta, $tipoFinanciamiento);
        
        $data['farmacia'] =$this->farmaciaList($request->cuenta, $tipoFinanciamiento);

        return response()->json($data);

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

    public function servicioList($cuenta, $tipoFinanciamiento){

        //$financiamiento     = TiposFinanciamiento::find($tipoFinanciamiento);
        //$generaPago          = $financiamiento->GeneraPago;

        $data = ServicioDespacho::with([
                                'ordenServicio.tipoFinanciamiento',
                                'ordenServicio.puntoCarga',
                                'ordenServicio.estado',
                                'producto:IdProducto,Codigo,Nombre',
                                'ordenServicio.servicioPaciente:IdServicio,Nombre',
                                'ordenServicio.ordenServicioPago.comprobante:IdComprobantePago,NroDocumento,NroSerie',
                                //'servicioFinanciamiento',
                                'catalogoServicioHosp'=> function($q) use($tipoFinanciamiento){
                                    $q->where('IdTipoFinanciamiento',$tipoFinanciamiento);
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

            $data = $data->map(function ($data) use ($tipoFinanciamiento) {
                $data->tipoFinanciamiento = $tipoFinanciamiento;
                return $data;
            });
            
        return DatosServiciosResource::collection($data);
    }

    public function farmaciaList($cuenta, $tipoFinanciamiento){

        $data = FarmMovimientoVentaDetalle::with([
                                        'devoluciones',
                                        'ordenBien',
                                        //'ordenBien.estadoFacturacion',
                                        'venta',
                                        'movimiento',
                                        'movimiento.origen:idAlmacen,descripcion',
                                        'venta.servicioPaciente:IdServicio,Nombre',
                                        'venta.tipoFinanciamiento:IdTipoFinanciamiento,Descripcion,GeneraPago',
                                        'bien:IdProducto,Codigo,Nombre,Denominacion,Concentracion,Presentacion',
                                        'catalogoBienInsumoHosp'=> function($q) use($tipoFinanciamiento){
                                            $q->where('IdTipoFinanciamiento',$tipoFinanciamiento);
                                        }
                                    ])
                                    ->whereHas('venta', function($q) use($cuenta){
                                        $q->where('idCuentaAtencion',$cuenta);
                                    })
                                    ->whereHas('movimiento', function($q){
                                        $q->where('idEstadoMovimiento',1);
                                    })->get();

    $data = $data->map(function ($data) use ($tipoFinanciamiento) {
        $data->tipoFinanciamiento = $tipoFinanciamiento;
        return $data;
    });
        return DatosFarmaciaResource::collection($data);
    }

}
