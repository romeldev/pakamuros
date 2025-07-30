<?php

namespace Modules\Facturacion\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Facturacion\Http\Resources\DatosCabeceraResource;
use Modules\Facturacion\Http\Resources\DatosFarmaciaResource;
use Modules\Facturacion\Http\Resources\DatosServiciosResource;
use Modules\Facturacion\Http\Resources\EstadoCuentaResource;
use Modules\Facturacion\Models\EstadoFacturacion;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Farmacia\Models\FarmMovimientoVentaDetalle;

class EstadoCuentaController extends Controller
{

    public function index(Request $request)
    {   

        $data = Atencion::with(['Cuenta:IdCuentaAtencion,IdEstado',
                                'Cuenta.Estado',
                                'Estado',
                                'TipoFinanciamiento:IdTipoFinanciamiento,Descripcion',
                                'ServicioIngreso:IdServicio,Nombre',
                                'FuenteFinanciamiento:IdFuenteFinanciamiento,Descripcion',
                                'Paciente:IdPaciente,ApellidoPaterno,ApellidoMaterno,PrimerNombre,SegundoNombre,NroDocumento,NroHistoriaClinica,FechaNacimiento'])
                                ->when($request->IdTipoServicio, function($q, $value){
                                    $q->where('IdTipoServicio', $value);
                                })
                                ->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($query) use ($request) {
                                    return $query->where('IdCuentaAtencion', $request->BuscarTexto);
                                })
                                ->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function ($query) use ($request) {
                                    return $query->whereHas('Paciente', function ($query) use ($request) {
                                        return $query->where('NroDocumento', $request->BuscarTexto);
                                    });
                                })
                                ->when($request->BuscarPor == 'NroHistoriaClinica' && $request->BuscarTexto, function ($query) use ($request) {
                                    return $query->whereHas('Paciente', function ($query) use ($request) {
                                        return $query->where('NroHistoriaClinica', $request->BuscarTexto);
                                    });
                                })
                                ->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) use ($request) {
                                    return $query->whereHas('Paciente', function ($query) use ($request) {
                                        $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                                        return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
                                    });
                                })
                                ->when($request->FechaDesde, function($q, $value){
                                    $q->whereDate('FechaIngreso', '>=', $value);
                                })
                                ->when($request->FechaHasta, function($q, $value){
                                    $q->whereDate('FechaIngreso', '<=', $value);
                                })
                                ->orderBy('IdCuentaAtencion', 'desc')
                                ->paginate($request->itemsPerPage);

        return EstadoCuentaResource::collection($data);
    }

    public function byAtencion(Request $request){
        
        $cabecera  = $this->cabeceraList($request->cuenta);

        if (isset($cabecera[0])) {
            $data['cabecera'] = $cabecera;
            $tipoFinanciamiento = $cabecera[0]->IdTipoFinanciamiento;
    
            $data['servicio'] = $this->servicioList($request->cuenta, $tipoFinanciamiento);
            
            $data['farmacia'] = $this->farmaciaList($request->cuenta, $tipoFinanciamiento);

            $data['atenciones'] = $this->atencionesPaciente($cabecera[0]->IdPaciente);
    
            return response()->json($data);
        }
        

    }

    public function cabeceraList($cuenta){
        $data = Atencion::with(['paciente',
                                    'condicionAlta',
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
                                'ordenServicio.ordenServicioPago.servicioPagos',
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
                    $q->where('IdEstadoFacturacion','<>', EstadoFacturacion::ANULADO);
                    $q->where('IdEstadoFacturacion','<>', EstadoFacturacion::REGISTRADO);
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
                                        //'devoluciones',
                                        'ordenBien.estadoFacturacion',
                                        'ordenBien.detalles',
                                        'venta',
                                        'movimiento',
                                        'movimiento.origen:idAlmacen,descripcion',
                                        'venta.servicioPaciente:IdServicio,Nombre',
                                        'venta.tipoFinanciamiento:IdTipoFinanciamiento,Descripcion,GeneraPago',
                                        'bien:IdProducto,Codigo,Nombre,Denominacion,Concentracion,Presentacion',
                                        'catalogoBienInsumoHosp'=> function($q) use($tipoFinanciamiento){
                                            $q->whereIn('IdTipoFinanciamiento',[$tipoFinanciamiento, TipoFinanciamiento::PARTICULAR]);
                                        }
                                    ])
                                    ->whereHas('venta', function($q) use($cuenta){
                                        $q->where('idCuentaAtencion',$cuenta);
                                    })
                                    ->whereHas('movimiento', function($q){
                                        $q->where('idEstadoMovimiento',1);
                                    })->get();
        
        $data->chunk(500)->each(function ($chunk) {
                $chunk->load('devoluciones');
        });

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
