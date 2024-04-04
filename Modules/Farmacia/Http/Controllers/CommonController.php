<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Models\Parametros;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Models\Venta;
use Modules\Farmacia\Models\RelMod;
use App\Models\Farmacia\FarmAlmacen;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Farmacia\Almacen;
use Modules\Farmacia\Models\TipoVenta;
use Modules\Farmacia\Models\Inventario;
use Modules\Farmacia\Models\TipoReceta;
use Modules\Farmacia\Models\TipoProceso;
use App\Models\Farmacia\FarmTipoConcepto;
use App\SIGH\Models\Maestra\RecetaEstado;
use Modules\Farmacia\Models\TipoDocumento;
use Modules\Farmacia\Models\FarmTipoCompra;
use Modules\Farmacia\Models\TipoInventario;
use Modules\Farmacia\Models\MotivoAnulacion;
use Modules\Farmacia\Models\EstadoInventario;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Modules\Farmacia\Models\FarmMovimientoVentaDetalle;
use Modules\Farmacia\Http\Resources\AtencionShowResource;
use Modules\Farmacia\Http\Resources\RelModConceptoResource;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            if (!function_exists($func)) {
                return $this->$func($request);
            }
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getMaestras(Request $request)
    {
        $meta = [];
        $meta['almacenes'] = FarmAlmacen::where([['idEstado', 1], ['idTipoLocales', 'F']])->DisplaySelect();
        $meta['tipoInventario'] = TipoInventario::DisplaySelect();
        // $meta['tipoInventario'] = Inventario::DisplaySelect();
        $meta['financiamientos'] = FuenteFinanciamiento::orderBy('Descripcion')->get();
        $meta['prescriptores'] = [];
        $meta['tiposRecetas'] = TipoReceta::DisplaySelect();
        $meta['tiposVenta'] =  TipoVenta::DisplaySelect();
        $meta['tiposDocumento'] = TipoDocumento::DisplaySelect();
        $meta['recetaEstados'] = RecetaEstado::DisplaySelect();
        $meta['config'] = [
            '302' => Parametros::where('idParametro', 302)->first()->ValorTexto ?? null,
        ];

        return response()->json($meta, 200);
    }

    public function getAtencionesV2(Request $request)
    {
        $hideFutures = $request->hideFutures;
        $query = Atencion::with([
            'cuenta',
            'Estancias',
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            'AtencionDiagnosticos',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

            'medicoIngreso.empleado',
            'tipoServicio',
            'servicioIngreso',
            'datosAdicionales',
        ])
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc');

        isset($hideFutures) && $hideFutures && $query->whereDate('FechaIngreso', '<=', date('Y-m-d'));
        isset($request->medicoId) && $query->where('IdMedicoIngreso', $request->medicoId);
        isset($request->servicioId) && $query->where('IdServicioIngreso', $request->servicioId);
        isset($request->IdCuentaAtencion) && $query->where('IdCuentaAtencion', $request->IdCuentaAtencion);
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->doc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroDocumento', $request->doc);
        });
        isset($request->apellidos) && $query->whereHas('paciente', function ($q) use ($request) {
            $condition = "UPPER(CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ', PrimerNombre, ' ', SegundoNombre, ' ', TercerNombre))";
            $q->whereRaw("$condition like '%$request->apellidos%'");
        });

        $meta = isset($request->per_page) ? $query->paginate($request->per_page) : $query->get();
        return AtencionShowResource::collection($meta);
    }

    public function almacenesFiltrar($request)
    {
        $query =  FarmAlmacen::where([['idEstado', 1]])->orderBy('descripcion');
        isset($request->filter) && $query->whereRaw($request->filter);
        $records = $query->get()->transform(function ($item) {
            return [
                'value'         => $item->idAlmacen,
                'text'          => $item->descripcion,
                'TipoAlmacen'   => $item->idTipoLocales,
                'TipoSuministro' => $item->idTipoSuministro,
            ];
        });
        return response()->json($records);
    }

    public function CRUDNotaIngreso($request)
    {
        $params = Parametros::GetValues([282]);
        $conceptos = RelMod::where('TipoMov', 'E')->with('concepto')->get();
        $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
        $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
        $meta['documentos'] = TipoDocumento::DisplaySelect();
        $meta['procesos'] = TipoProceso::DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '282' => $params->where('IdParametro', 282)->first()->ValorTexto ?? null,
        ];
        return response()->json($meta);
    }
    public function CRUDInventario($request)
    {
       // $params = Parametros::GetValues([282]);
          $conceptos = RelMod::where('TipoMov', 'E')->with('concepto')->get();
       // $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
     //   $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
      //  $meta['documentos'] = TipoDocumento::DisplaySelect();
       // $meta['procesos'] = TipoProceso::DisplaySelect();
          $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
          $meta['tipoInventario'] = TipoInventario::DisplaySelect();
      //  $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
      
        return response()->json($meta);
    }

    public function findMovVentaDetallesPorCuenta($request)
    {
        //VALIDATE REQUEST
        $request->validate([
            'IdCuenta' => 'required|integer',
        ]);
        $records = Venta::query()
            ->with([
                'ordenBien.comprobantePago',
                'movimiento.destino',
                'movimiento.origen',
                'tipoFinanciamiento',
                'movDetalles.devoluciones.detalles',
                'movDetalles.bien.saldos',
                'movDetalles.ventaDetalle.ordenBien',
                'movDetalles.ventaDetalle.BienesFinanciados',
            ])
            ->where('idCuentaAtencion', $request->IdCuenta)
            ->whereHas('movimiento', function ($q) {
                $q->where('idEstadoMovimiento', 1);
            })
            ->limit(2)
            ->get();

        return response()->json(\Modules\Farmacia\Http\Resources\NotaIngreso\VentaResource::collection($records));
    }

    public function findMovVentaPorComprobante($request)
    {
        //VALIDATE REQUEST
        $request->validate([
            'Serie' => 'required|string',
            'Correlativo' => 'required',
        ]);
        $DocumentoNumero = $request->Serie . '-' . cajaDocNumeroFormat($request->Correlativo);
        $record = Venta::query()
            ->with([
                'ordenBien.comprobantePago',
                'movimiento.destino',
                'movimiento.origen',
                'detalles.bien',
                'detalles.ordenBien',
                'detalles.ordenBienDetalle',
                'detalles.bienesFinanciados',
                'detalles.devoluciones'
            ])
            // ->whereHas('detalles.bienesFinanciados')
            ->whereHas('movimiento', function ($q) use ($DocumentoNumero) {
                $q->where('idEstadoMovimiento', 1)
                    ->where('DocumentoNumero', $DocumentoNumero);
            })
            ->get();

        return response()->json(\Modules\Farmacia\Http\Resources\NotaIngreso\VentaResource::collection($record));
    }

    public function metaSaldoDetallado()
    {
        $meta['almacenOptions'] = Almacen::where('idEstado', 1)->displaySelect();
        return $meta;
    }

    public function getListNotaIngreso()
    {
        $meta['conceptos'] = FarmTipoConcepto::whereHas('relMod', function ($q) {
            $q->where('TipoMov', 'E');
        })->DisplaySelect();
        return $meta;
    }

    public function medicamentosNiFarm(Request $request)
    {
        $data = CatalogoBienInsumo::query()
            ->whereHas('puntoCargaBienInsumo', function ($q) {
                $q->where('IdPuntoCarga', 5);
            })
            ->whereHas('precios', function ($q) {
                $q->where('Activo', true)
                    ->where('IdTipoFinanciamiento', 1);
            })
            ->when($request->Codigo, function ($q, $value) {
                $q->where('Codigo', 'like', "%$value%");
            })
            ->when($request->Descripcion, function ($q, $value) {
                $q->where('Nombre', 'like', "%$value%");
            })
            ->when($request->tipoPrecioNiNs == CatalogoBienInsumo::PRECIO_VENTA_CONTADO, function ($q) {
                $q->with(['precios' => function ($q) {
                    $q->where('Activo', true)
                        ->where('idTipoFinanciamiento', 1);
                }]);
            })
            ->with(['TipoSalida'])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return \Modules\Farmacia\Http\Resources\MedicamentosNiFarmResource::collection($data);
    }

    public function medicamentosNsFarm(Request $request)
    {
        $data = \Modules\Farmacia\Models\SaldoDetallado::query()
            ->join('FactCatalogoBienesInsumos', 'farmSaldoDetallado.idProducto', '=', 'FactCatalogoBienesInsumos.idProducto')
            ->where('Cantidad', '>', 0)
            ->where('idAlmacen', $request->idAlmacen)
            ->whereHasSaldoCab()
            ->when($request->Codigo, function ($q, $value) {
                $q->where('Codigo', 'like', "%$value%");
            })
            ->when($request->Descripcion, function ($q, $value) {
                $q->where('Nombre', 'like', "%$value%");
            })
            ->when($request->tipoPrecioNiNs == CatalogoBienInsumo::PRECIO_VENTA_CONTADO, function ($q) {
                $q->with(['Producto.Precios' => function ($q) {
                    $q->where('Activo', true)
                        ->where('idTipoFinanciamiento', 1);
                }]);
            })
            ->with(['TipoSalida'])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return \Modules\Farmacia\Http\Resources\MedicamentosNsFarmResource::collection($data);
    }

    public function getListNotaSalida()
    {
        $meta['conceptos'] = FarmTipoConcepto::whereHas('relMod', function ($q) {
            $q->where('TipoMov', 'S');
        })->DisplaySelect();
        return $meta;
    }

    public function CRUDNotaSalida($request)
    {
        $params = Parametros::GetValues([282, 102]);
        $conceptos = RelMod::where('TipoMov', 'S')->with('concepto')->get();
        $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
        $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
        $meta['documentos'] = TipoDocumento::DisplaySelect();
        $meta['procesos'] = TipoProceso::DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '282' => $params->where('IdParametro', 282)->first()->ValorTexto ?? null,
            '102' => $params->where('IdParametro', 102)->first()->ValorTexto ?? null,
        ];
        return response()->json($meta);
    }

    public function getListAlmacenNotaIngreso()
    {
        $meta['almacenes'] = FarmAlmacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $meta['conceptos'] = FarmTipoConcepto::whereHas('relMod', function ($q) {
            $q->where('TipoMov', 'E');
        })->DisplaySelect();
        return $meta;
    }
   

    public function CRUDAlmacenNotaIngreso($request)
    {
        $params = Parametros::GetValues([282]);
        $conceptos = RelMod::where('TipoMov', 'E')->with('concepto')->get();
        $meta['almacenes'] = FarmAlmacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
        $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
        $meta['documentos'] = TipoDocumento::DisplaySelect();
        $meta['procesos'] = TipoProceso::DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '282' => $params->where('IdParametro', 282)->first()->ValorTexto ?? null,
        ];
        return response()->json($meta);
    }

    public function BuscarProveedor($request)
    {
        $ruc = $request->ruc;
        $proveedor = \App\Models\Facturacion\Proveedor::where('Ruc', $ruc)->first();
        if (empty($proveedor)){
            $proveedor = (\Modules\Caja\Models\Person::findOrFetch(6, $ruc))->proveedor;
        }
        return response()->json(\Modules\Common\Http\Resources\ProveedorResource::make($proveedor));
    }

    public function getListAlmacenNotaSalida()
    {
        $meta['almacenes'] = FarmAlmacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $meta['conceptos'] = FarmTipoConcepto::whereHas('relMod', function ($q) {
            $q->where('TipoMov', 'S');
        })->DisplaySelect();
        return $meta;
    }

    public function CRUDAlmacenNotaSalida($request)
    {
        $params = Parametros::GetValues([282, 102]);
        $conceptos = RelMod::where('TipoMov', 'S')->with('concepto')->get();
        $meta['almacenes'] = FarmAlmacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
        $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
        $meta['documentos'] = TipoDocumento::DisplaySelect();
        $meta['procesos'] = TipoProceso::DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '282' => $params->where('IdParametro', 282)->first()->ValorTexto ?? null,
            '102' => $params->where('IdParametro', 102)->first()->ValorTexto ?? null,
        ];
        return response()->json($meta);
    }

    public function getMetaSelectForm($request)
    {
        $data['almacen'] = Almacen::displaySelect();
        $data['tipoInventario'] = TipoInventario::displaySelect();
        $data['estadoInventario'] = EstadoInventario::displaySelect();
       
        return response()->json($data);
    }
}
