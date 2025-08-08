<?php

namespace Modules\Farmacia\Http\Controllers;

use Log;
use App\User;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\Venta;
use Modules\Farmacia\Models\Precio;
use Modules\Farmacia\Models\RelMod;
use App\Models\Farmacia\FarmAlmacen;
use App\SIGH\Models\Common\Atencion;
use Modules\Caja\Models\FactIdenDoc;
use Modules\Common\Models\Parametro;
use Modules\Farmacia\Models\Almacen;
use Modules\Farmacia\Models\TipoVenta;
use Modules\Farmacia\Models\Componente;
use Modules\Farmacia\Models\MovIngreso;
use Modules\Farmacia\Models\TipoReceta;
use Modules\Farmacia\Models\TipoProceso;
use App\Models\Farmacia\FarmTipoConcepto;
use App\SIGH\Models\Maestra\RecetaEstado;
use Illuminate\Support\Facades\Validator;
use Modules\Farmacia\Models\SubComponente;
use Modules\Farmacia\Models\TipoDocumento;
use Modules\Farmacia\Models\FarmMovimiento;
use Modules\Farmacia\Models\FarmTipoCompra;
use Modules\Farmacia\Models\TipoInventario;
use Modules\Farmacia\Models\MotivoAnulacion;
use Modules\Farmacia\Models\EstadoInventario;
use Modules\Farmacia\Models\VentaDetalleView;
use App\SIGH\Models\Common\TipoFinanciamiento;
use Modules\Farmacia\Models\InventarioCabecera;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoPaqueteFarm;
use App\Models\Mantenimiento\FactCatalogoServiciosPtos;
use Modules\Farmacia\Http\Resources\AtencionShowResource;
use Modules\Farmacia\Http\Resources\RelModConceptoResource;
use Modules\Farmacia\Http\Resources\CatBienesInsumosResource;
use Modules\Farmacia\Http\Resources\MedicamentoStockResource;
use Modules\Common\Http\Resources\FactCatalogoProductoResource;
use Modules\Farmacia\Http\Resources\InventarioCabeceraResource;
use Modules\Common\Http\Resources\FactCatalogoBienInsumoResource;
use Modules\Farmacia\Http\Resources\CatalogoMedicamentoLoteResource;
use Modules\Farmacia\Http\Resources\CatalogoMedicamentoResource;
use Modules\Farmacia\Http\Resources\CatalogoPaqueteMedicamentoResource;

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
        $meta['almacenes'] = Almacen::where([['idEstado', 1], ['idTipoLocales', 'F']])->DisplaySelect();
        $meta['tipoInventario'] = TipoInventario::DisplaySelect();
        $meta['estadoInventario'] = EstadoInventario::DisplaySelect();
        $meta['financiamientos'] = FuenteFinanciamiento::orderBy('Descripcion')->get();
        $meta['prescriptores'] = User::whereHas('Cargos', function ($q) {
            $q->where('idTipoCargo', 2);
        })->DisplaySelect();
        $meta['tiposRecetas'] = TipoReceta::DisplaySelect();
        $meta['tiposVenta'] =  TipoVenta::DisplaySelect();
        $meta['tiposDocumento'] = TipoDocumento::DisplaySelect();
        $meta['recetaEstados'] = RecetaEstado::DisplaySelect();
        $meta['factDocsIdent'] = FactIdenDoc::DisplaySelect();
        $meta['vendedores'] = User::whereHas('FarmMovimientos')->DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '302' => Parametro::findKey('SIS.SIS_CONSULTA'),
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
        $query =  Almacen::where([['idEstado', 1]])->orderBy('descripcion');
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
        $conceptos = RelMod::where('TipoMov', 'E')->with('concepto')->get();
        $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
        $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
        $meta['documentos'] = TipoDocumento::DisplaySelect();
        $meta['procesos'] = TipoProceso::DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '282' => Parametro::findKey('FARMACIA.ES_CS'),
            'CAN_DISTRI_INVEN' => Parametro::findKey('FARMACIA.NIF_DISTRI_INVEN'),
        ];
        return response()->json($meta);
    }
    public function CRUDInventario($request)
    {
        // $params = Parametros::GetValues([282]);
        // $conceptos = RelMod::where('TipoMov', 'E')->with('concepto')->get();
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
        $records = VentaDetalleView::with([
            'Saldos',
            'Origen',
            'TipoSalida',
            'FuenteFinanciamiento',
            'TipoFinanciamiento',
        ])->where('idEstadoMovimiento', 1)
            ->where('idCuentaAtencion', $request->IdCuenta)
            ->orderBy('MovNumero', 'asc')
            ->orderBy('Item', 'asc')
            ->get();

        return response()->json(\Modules\Farmacia\Http\Resources\NotaIngreso\MovDetalleVentaViewResource::collection($records));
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
            ->when($request->search, function ($query, $search) {
                if (is_numeric($search)) {
                    return $query->where('Codigo', $search);
                } else {
                    return $query->where('Nombre', 'like', "{$search}%");
                }
            })
            ->with([
                'TipoSalida',
                'SaldosCalc' => function ($query) use ($request) {
                    $query->where('Saldo', '>', 0);
                },
            ])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return \Modules\Farmacia\Http\Resources\MedicamentosNiFarmResource::collection($data);
    }

    public function medicamentosNiAlm(Request $request)
    {
        $data = CatalogoBienInsumo::query()
            ->whereHas('puntoCargaBienInsumo', function ($q) {
                $q->where('IdPuntoCarga', 5);
            })
            ->when($request->Codigo, function ($q, $value) {
                $q->where('Codigo', 'like', "%$value%");
            })
            ->when($request->Descripcion, function ($q, $value) {
                $q->where('Nombre', 'like', "%$value%");
            })
            ->when($request->search, function ($query, $search) {
                if (is_numeric($search)) {
                    return $query->where('Codigo', $search);
                } else {
                    return $query->where('Nombre', 'like', "{$search}%");
                }
            })
            ->with([
                'TipoSalida',
                'SaldosCalc' => function ($query) use ($request) {
                    $query->where('Saldo', '>', 0);
                },
            ])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return \Modules\Farmacia\Http\Resources\MedicamentosNiFarmResource::collection($data);
    }

    public function medicamentos(Request $request)
    {
        $data = InventarioCabecera::query()
            ->with(['catalogoBienInsumo'])
            ->with(['inventarioCabeceraDetalle'])
            ->paginate($request->itemsPerPage ?? 10);
        return InventarioCabeceraResource::collection($data);
    }
    public function insumos(Request $request)
    {
        // Obtener los datos desde la tabla FactCatalogoBienesInsumos usando la clase CatalogoBienInsumo
        $data = Precio::query()
            ->select('Codigo', 'Nombre') // Seleccionar las columnas necesarias
            ->paginate($request->itemsPerPage ?? 10); // Paginar con el parámetro proporcionado o valor por defecto (10)
        return CatBienesInsumosResource::collection($data);
    }

    public function insumos_filtro(Request $request)
    {
        $search = $request->input('query');
        //    $idsalidainsumo = $request->input('idsalidainsumo');
        if (empty($search)) {
            return response()->json([]); // Devuelve un array vacío si no hay búsqueda
        }
        // Iniciar consulta
        $query = Precio::from('FactCatalogoBienesInsumos as p')
            ->select(DB::raw("CONCAT(p.Codigo, ' - ', p.Nombre) as NombreCodigo, p.*"))
            ->where(function ($q) use ($search) {
                $q->where('p.Codigo', 'LIKE', "%$search%")
                    ->orWhere('p.Nombre', 'LIKE', "%$search%");
            });

        // Agregar filtro si idsalidainsumo está presente
        if (!empty($idsalidainsumo)) {
            $query->where('idTipoSalidaBienInsumo', $idsalidainsumo);
        }
        $results = $query->get();
        // dd($results->toSql(), $results->getBindings());
        return response()->json($results);
    }


    public function getMetaSelectFormInsumos($request)
    {
        $data['tipos'] = TipoSalidaBienInsumo::displaySelect();

        return response()->json($data);
    }

    // ESTE ES EL ORIGINAL
    // public function serviciospuntocarga(Request $request)
    // {
    //     $idPuntoCargas = [2, 3, 11, 20, 21, 22, 23, 2040]; // Valores específicos de IdPuntoCarga

    //     $query = FactCatalogoServiciosPtos::query()

    //         ->with(['productoServicios', 'serviciosHosp'])
    //         ->whereIn('idPuntoCarga', $idPuntoCargas)
    //     // Filtrar por nombre si se proporciona
    //     ->when($request->idProducto, function($q, $value){
    //         $q->where('idProducto', 'like', "%{$value}%");
    //     })
    //         // Filtrar por Nombre dentro de la relación productoServicios si se proporciona
    //     ->when($request->nombreProducto, function ($q, $value) {
    //         $q->whereHas('productoServicios', function ($q) use ($value) {
    //             $q->where('Nombre', 'like', "%{$value}%");
    //         });
    //     });

    //     $servicios = $query->paginate($request->itemsPerPage ?? 10);

    //     return FactCatalogoProductoResource::collection($servicios);
    // }

    //OFICIAL------------------------------------------------------------------------
    public function serviciospuntocarga(Request $request)
    {
        // Asegurarnos de que IdPuntoCarga esté presente en la solicitud y que sea uno de los valores permitidos.
        $idPuntoCargas = [2, 3, 11, 20, 21, 22, 23, 2040]; // Valores específicos permitidos de IdPuntoCarga
        $idPuntoCarga = $request->input('IdPuntoCarga');

        $query = FactCatalogoServiciosPtos::query()
            ->with(['productoServicios', 'serviciosHosp', 'puntoCarga'])
            ->whereHas('serviciosHosp', function ($query) {
                $query->whereNotNull('PrecioUnitario');
            })
            // Filtrar por el IdPuntoCarga específico proporcionado en la solicitud
            ->when($idPuntoCarga && in_array($idPuntoCarga, $idPuntoCargas), function ($q) use ($idPuntoCarga) {
                $q->where('idPuntoCarga', $idPuntoCarga);
            })
            // Filtrar por idProducto si se proporciona
            ->when($request->idProducto, function ($q, $value) {
                $q->where('idProducto', 'like', "%{$value}%");
            })

            // Filtrar por Codigo dentro de la relación productoServicios si se proporciona
            ->when($request->CodigoDet, function ($q, $value) {
                $q->whereHas('productoServicios', function ($q) use ($value) {
                    $q->where('Codigo', 'like', "%{$value}%");
                });
            })


            // Filtrar por Nombre dentro de la relación productoServicios si se proporciona
            ->when($request->nombreProducto, function ($q, $value) {
                $q->whereHas('productoServicios', function ($q) use ($value) {
                    $q->where('Nombre', 'like', "%{$value}%");
                });
            });

        $servicios = $query->paginate($request->itemsPerPage ?? 10);

        return FactCatalogoProductoResource::collection($servicios);
    }

    public function insumospuntocarga(Request $request)
    {

        $query = CatalogoBienInsumo::query()
            ->when($request->nombreProducto, function ($query, $value) {
                return $query->where('Nombre', 'like', "%$value%");
            })
            ->when($request->idProducto, function ($query, $value) {
                return $query->where('IdProducto', $value);
            })
            ->when($request->CodigoDet, function ($query, $value) {
                return $query->where('Codigo', 'like', "%$value%");
            })
            ->whereHas('preciosU', function ($query) {
                $query->where('PrecioUnitario', '<', 100000);
            })
            ->with(['preciosU'])
            ->orderBy('idProducto');

        $medicamentos = $query->paginate($request->itemsPerPage ?? 10);

        return FactCatalogoBienInsumoResource::collection($medicamentos);
    }
    //------------------------------------------------------------------------


    public function medicamentosNsFarm(Request $request)
    {
        $usarPrecioLote = Parametro::findKey('FARMACIA.UsarPrecioLote') == 1;
        $data = \Modules\Farmacia\Models\SaldoDetallado::query()
            ->select('farmSaldoDetallado.*', 'FactCatalogoBienesInsumos.Nombre', 'FactCatalogoBienesInsumos.Codigo')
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
            ->when($request->search, function ($query, $search) {
                if (is_numeric($search)) {
                    return $query->where('Codigo', 'like', "%$search%");
                } else {
                    return $query->where('Nombre', 'like', "{$search}%");
                }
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

        request()->request->add(['usarPrecioLote' => $usarPrecioLote]);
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
        $conceptos = RelMod::where('TipoMov', 'S')->with('concepto')->get();
        $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
        $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
        $meta['documentos'] = TipoDocumento::DisplaySelect();
        $meta['procesos'] = TipoProceso::DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '282' => Parametro::findKey('FARMACIA.ES_CS'),
            '102' => Parametro::findKey('INDICADOR.MAX_ITEM_RECIBO'),
        ];
        return response()->json($meta);
    }

    public function getListAlmacenNotaIngreso()
    {
        $meta['almacenes'] = Almacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $meta['conceptos'] = FarmTipoConcepto::whereHas('relMod', function ($q) {
            $q->where('TipoMov', 'E');
        })->DisplaySelect();
        return $meta;
    }


    public function CRUDAlmacenNotaIngreso($request)
    {
        $conceptos = RelMod::where('TipoMov', 'E')->with('concepto')->get();
        $meta['almacenes'] = Almacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
        $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
        $meta['documentos'] = TipoDocumento::DisplaySelect();
        $meta['procesos'] = TipoProceso::DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '282' => Parametro::findKey('FARMACIA.ES_CS'),
        ];
        $meta['urlSrv'] = config('printserver.url');
        return response()->json($meta);
    }

    public function BuscarProveedor($request)
    {
        $ruc = $request->ruc;
        $proveedor = \App\Models\Facturacion\Proveedor::where('Ruc', $ruc)->first();
        if (empty($proveedor)) {
            $proveedor = (\Modules\Caja\Models\Person::findOrFetch(6, $ruc))->proveedor;
        }
        return response()->json(\Modules\Common\Http\Resources\ProveedorResource::make($proveedor));
    }

    public function getListAlmacenNotaSalida()
    {
        $meta['almacenes'] = Almacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $meta['conceptos'] = FarmTipoConcepto::whereHas('relMod', function ($q) {
            $q->where('TipoMov', 'S');
        })->DisplaySelect();
        return $meta;
    }

    public function CRUDAlmacenNotaSalida($request)
    {
        $conceptos = RelMod::where('TipoMov', 'S')->with(['concepto', 'Documento', 'DocumentoOrigen'])->get();
        $meta['almacenes'] = Almacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $meta['conceptos'] = collect(RelModConceptoResource::collection($conceptos)->resolve())->sortBy('text')->values()->all();
        $meta['tiposCompra'] = FarmTipoCompra::DisplaySelect();
        $meta['documentos'] = TipoDocumento::DisplaySelect();
        $meta['procesos'] = TipoProceso::DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['config'] = [
            '282' => Parametro::findKey('FARMACIA.ES_CS'),
            '102' => Parametro::findKey('INDICADOR.MAX_ITEM_RECIBO'),
        ];
        return response()->json($meta);
    }

    public function getListKardex()
    {
        $meta['almacenes'] = Almacen::whereIn('idTipoLocales', ['A', 'F'])->where('idEstado', 1)->DisplaySelect();
        $meta['TiposSalidas'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['conceptos'] = FarmTipoConcepto::whereHas('relMod', function ($q) {
            $q->where('TipoMov', 'S');
        })->DisplaySelect();
        return $meta;
    }

    public function getListDevolucionesPaciente()
    {
        $meta['almacenes'] = Almacen::where([['idEstado', 1], ['idTipoLocales', 'A']])->DisplaySelect();
        $empleadosIds = MovIngreso::select('idUsuario')->distinct()->get()->pluck('idUsuario');
        $meta['empleados'] = User::whereIn('IdEmpleado', $empleadosIds)->DisplaySelect();
        return $meta;
    }


    public function getListIntervencionSanitaria()
    {
        $meta['almacenes'] = Almacen::where([['idEstado', 1], ['idTipoLocales', 'F']])->DisplaySelect();
        return $meta;
    }

    public function CRUDRegistroSanitario($request)
    {
        $meta['almacenes'] = Almacen::where('descripcion', "like", "%estra%")->where([['idEstado', 1], ['idTipoLocales', 'F']])->DisplaySelect();
        $meta['prescriptores'] = User::whereHas('Cargos', function ($q) {
            $q->where('idTipoCargo', 2);
        })->DisplaySelect();
        $meta['coordinadores'] = User::whereHas('Cargos', function ($q) {
            $q->where('idTipoCargo', 3);
        })->DisplaySelect();
        $meta['tiposSalida'] = TipoSalidaBienInsumo::DisplaySelect();
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['componentes'] = Componente::DisplaySelect();
        $meta['subComponentes'] = SubComponente::DisplaySelect();
        $meta['config'] = [
            '282' => Parametro::findKey('FARMACIA.ES_CS'),
            '102' => Parametro::findKey('INDICADOR.MAX_ITEM_RECIBO'),
        ];
        return response()->json($meta);
    }

    public function medicamentosIntervSanitaria(Request $request)
    {
        $IdFarmacia = $request->IdFarmacia;
        $buscarSinStock = param('RECETA.SIN_STOCK') === '1';
        $SaldoComparador = $request->hideStockZero === 'true' ? '>' : '>=';
        $data = CatalogoBienInsumo::query()
            ->when($request->search, function ($query, $search) {
                if (is_numeric($search)) {
                    return $query->where('Codigo', $search);
                } else {
                    return $query->where('Nombre', 'like', "{$search}%");
                }
            })
            ->when($buscarSinStock === false, function ($q) use ($IdFarmacia, $SaldoComparador) {
                return $q->whereHas('Saldos', function ($query) use ($IdFarmacia, $SaldoComparador) {
                    return $query->where('cantidad', $SaldoComparador, 0)
                        ->where('IdTipoSalidaBienInsumo', 2)
                        ->whereHas('almacen', function ($query) use ($IdFarmacia) {
                            return $query->where(['idTipoLocales' => 'F'])->where('idAlmacen', $IdFarmacia);
                        });
                });
            })
            ->with(['Saldos' => function ($query) use ($IdFarmacia, $SaldoComparador) {
                return $query->where('cantidad', $SaldoComparador, 0)->whereHas('almacen', function ($query) use ($IdFarmacia) {
                    return $query->where(['idTipoLocales' => 'F'])->where('idAlmacen', $IdFarmacia);
                });
            }])
            ->whereHas('Precios', function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            })
            ->with(['Precios' => function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            }])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return CatalogoMedicamentoResource::collection($data);
    }

    public function catalogoPaquetesMedicamentos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPuntoCarga' => 'required|integer',
            'IdFarmacia' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $IdFarmacia = $request->IdFarmacia;

        $data = CatalogoPaqueteFarm::query()
            ->when($request->search, function ($query, $search) {
                return $query->where('Descripcion', 'like', "%{$search}%");
            })
            ->with([
                'Detalles' => function ($query) use ($request, $IdFarmacia) {
                    return $query->whereHas('Producto.Precios', function ($query) use ($request) {
                        return $query->where('Activo', true)
                            ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                    })
                        ->with(['Producto.Precios' => function ($query) use ($request) {
                            return $query->where('Activo', true)
                                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                        }])
                        ->with(['Producto.Saldos' => function ($query) use ($IdFarmacia) {
                            return $query->where('cantidad', '>=', 0)->whereHas('almacen', function ($query) use ($IdFarmacia) {
                                return $query->where(['idTipoLocales' => 'F']);
                            });
                        }]);
                },
            ])
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage ?? 10);

        return CatalogoPaqueteMedicamentoResource::collection($data);
    }

    public function searchDiagnosticos(Request $request)
    {
        $query = \App\SIGH\Models\Common\Diagnostico::where('EsActivo', 1)
            ->whereNotNull('DescripcionMINSA')
            ->when($request->Codigo, function ($q, $value) {
                return $q->where('CodigoCIE10',  $value);
            })
            ->when($request->Parametro, function ($q, $value) {
                $value = trim($value);
                return $q->where(function ($q) use ($value) {
                    $q->where('Descripcion', 'like', "%$value%")
                        ->orWhere('CodigoCIE10', 'like', "%$value%");
                });
            });

        $query = $query->orderBy('Descripcion')
            ->orderBy('CodigoCIE10')
            ->select(
                'IdDiagnostico',
                'Descripcion',
                'CodigoCIE10',
            );

        $data = $query->paginate($request->itemsPerPage);
        $data = tap($data)->transform(function ($item) {
            return [
                'IdDiagnostico' => $item->IdDiagnostico,
                'Descripcion' => $item->Descripcion,
                'CodigoCIE10' => $item->CodigoCIE10,
            ];
        });


        return response()->json($data);
    }

    public function getMetaSelectForm($request)
    {
        $meta['almacen'] = Almacen::displaySelect();
        $meta['tipoInventario'] = TipoInventario::displaySelect();
        $meta['estadoInventario'] = EstadoInventario::displaySelect();

        return response()->json($meta);
    }

    public function getMetaDependenciaForm($request)
    {
        $meta['tiposLocales'] = \Modules\Farmacia\Models\TipoLocal::displaySelect();
        $meta['tiposSuministros'] = \Modules\Farmacia\Models\TipoSuministro::displaySelect();
        $meta['dias'] = Almacen::dias();
        $meta['estadosRegeneracion'] = Almacen::estadosRegeneracion();

        return response()->json($meta);
    }

    public function getListDonaciones()
    {
        $meta['conceptos'] = FarmTipoConcepto::whereHas('relMod', function ($q) {
            $q->where('TipoMov', 'S');
        })->DisplaySelect();
        return $meta;
    }

    public function CRUDDespachoDonacion()
    {
        $meta['motivosAnulacion'] = MotivoAnulacion::DisplaySelect();
        $meta['almacen'] = Almacen::where('idTipoLocales', 'F')->where('idTipoSuministro', '02')->displaySelect();
        $meta['coordinadores'] = User::whereHas('LugaresTrabajoPivot', function ($q) {
            $q->where('idLaboraSubArea', 9)
                ->where('idLaboraArea', 4);
        })->DisplaySelect();
        return $meta;
    }

    public function medicamentosDonaciones(Request $request)
    {
        $IdFarmacia = $request->IdFarmacia;
        $buscarSinStock = param('RECETA.SIN_STOCK') === '1';
        $SaldoComparador = $request->hideStockZero === 'true' ? '>' : '>=';
        $data = CatalogoBienInsumo::query()
            ->when($request->search, function ($query, $search) {
                if (is_numeric($search)) {
                    return $query->where('Codigo', $search);
                } else {
                    return $query->where('Nombre', 'like', "%{$search}%");
                }
            })
            ->when($buscarSinStock === false, function ($q) use ($IdFarmacia, $SaldoComparador) {
                return $q->whereHas('Saldos', function ($query) use ($IdFarmacia, $SaldoComparador) {
                    return $query->where('cantidad', $SaldoComparador, 0)
                        ->where('idTipoSalidaBienInsumo', 4)
                        ->whereHas('almacen', function ($query) use ($IdFarmacia) {
                            return $query->where(['idTipoLocales' => 'F'])->where('idAlmacen', $IdFarmacia);
                        });
                });
            })
            ->with(['Saldos' => function ($query) use ($IdFarmacia, $SaldoComparador) {
                return $query->where('cantidad', $SaldoComparador, 0)->whereHas('almacen', function ($query) use ($IdFarmacia) {
                    return $query->where(['idTipoLocales' => 'F'])->where('idAlmacen', $IdFarmacia);
                });
            }])
            ->whereHas('Precios', function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            })
            ->with(['Precios' => function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            }])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return CatalogoMedicamentoResource::collection($data);
    }

    public function getRInventario($request)
    {
        try {
            //  $fecha_cierre = $request->input('fecha_cierre');
            $id_inventario = $request->input('id_inventario');
            $estado = 1; //Registrado idEstadoInventario

            $inventario = Inventario::findOrFail($id_inventario);
            $inventario->idEstadoInventario = $estado;
            //   $inventario->FechaCierre = $fecha_cierre;
            $inventario->save();

            return response()->json(
                [
                    'success' => true,
                    'status'  => 200,
                    'message' => 'Inventario Cerrado',
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status'  => 500,
                'message' => 'Error al procesar la solicitud: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function reportRecetasDiarias($request)
    {
        $meta['farmacias'] = FarmAlmacen::OnlyFarm()->DisplaySelect();
        $meta['estados'] = RecetaEstado::DisplaySelect();
        $meta['medicos'] = User::whereHas('medico')->DisplaySelect();
        $meta['serviciosDestino'] = Servicio::OrderBy('Nombre')->DisplaySelect();
        return response()->json($meta);
    }

    public function listRegenerar($request)
    {
        $meta['farmacias'] = FarmAlmacen::whereHas('ingresos')->where('idAlmacen', '<>', 0)
            ->where(function ($query) {
                $query->whereIn('idTipoLocales', ['A', 'F'])
                    ->orWhere('idAlmacen', 1);
            })
            ->DisplaySelect();
        return $meta;
    }

    public function listStockDisponible($request)
    {
        $data['TiposSalidas'] = TipoSalidaBienInsumo::DisplaySelect();
        $data['TiposFinanciamientos'] = TipoFinanciamiento::DisplaySelect();
        $data['Farmacias'] = FarmAlmacen::whereIn('idTipoLocales', ['F', 'A'])->DisplaySelect();

        return $data;
    }

    public function medicamentosStock($request)
    {
        $validator = Validator::make($request->all(), [
            'IdFarmacia' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
            'IdTipoSalidaBienInsumo' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $IdTipoSalidaBienInsumo = $request->IdTipoSalidaBienInsumo;
        $SaldoComparador = $request->HideStockZero == 1 ? '>' : '>=';
        $IdFarmacias = FarmAlmacen::whereIn('idTipoLocales', ['F', 'A'])->pluck('idAlmacen');

        $data = CatalogoBienInsumo::query()
            ->when($request->Search, function ($query, $search) {
                if (is_numeric($search)) {
                    return $query->where('Codigo', $search);
                } else {
                    return $query->where('Nombre', 'like', "{$search}%");
                }
            })
            ->whereHas('Saldos', function ($query) use ($IdFarmacias, $SaldoComparador, $IdTipoSalidaBienInsumo) {
                return $query->where('cantidad', $SaldoComparador, 0)
                    ->where('IdTipoSalidaBienInsumo', $IdTipoSalidaBienInsumo)
                    ->whereHas('almacen', function ($query) use ($IdFarmacias) {
                        return $query->whereIn('idAlmacen', $IdFarmacias->toArray());
                    });
            })
            ->with(['Saldos' => function ($query) use ($IdFarmacias, $SaldoComparador, $IdTipoSalidaBienInsumo) {
                return $query->with('Almacen')
                    ->where('cantidad', $SaldoComparador, 0)
                    ->where('IdTipoSalidaBienInsumo', $IdTipoSalidaBienInsumo)
                    ->whereHas('almacen', function ($query) use ($IdFarmacias) {
                        return $query->whereIn('idAlmacen', $IdFarmacias->toArray());
                    });
            }])
            ->whereHas('Precios', function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            })
            ->with(['Precios' => function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            }])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return MedicamentoStockResource::collection($data);
    }

    private function findOrdenCompraItems(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'NroOrden' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $year = \Illuminate\Support\Carbon::now()->year;
        $nroOrden = $request->NroOrden;
        $items = \Modules\SIGA\Models\base\OrdenItem::query()
            ->with([
                'Bien.InsumoFarm',
                'UnidadMedida',
                'MovAlmacenDetalle' => function ($q) use ($year, $nroOrden) {
                    $q->where('ANO_EJE',  $year)
                        ->where('ALMACEN', '001')
                        ->where('SEC_ALMACEN', '001')
                        ->where('TIPO_MOVIMTO', 'I')
                        ->where('TIPO_TRANSAC', '1')
                        ->where('TIPO_PPTO', '1')
                        ->where('SECUENCIA', '1')
                        // ->with(['Detalles'])
                        ->whereHas('Movimiento', function ($q) use ($nroOrden) {
                            $q->where('NRO_ORDEN', $nroOrden);;
                        });
                },
            ])
            ->where('ANO_EJE',  $year)
            ->where('NRO_ORDEN', $nroOrden)
            ->IsBien()
            ->get();

        if ($items->isEmpty()) throw new \Exception("No se encontraron datos en la busqueda", 1);

        return response()->json(\Modules\Farmacia\Http\Resources\OrdenCompraItemResource::collection($items));
    }

    private function regenerarNumeracionDoc()
    {
        $conceptos = RelMod::with(['concepto', 'Documento', 'DocumentoOrigen'])->get();
        $relMods = collect(RelModConceptoResource::collection($conceptos)->resolve())
            ->where('DocumentoEsAutomatico', 'S')
            // ->where('TipoMov', 'E')
            ->sortBy('text')->values()->all();
        $news = [];
        foreach ($relMods as $relMod) {
            $almCond = function ($q) use ($relMod) {
                $q->where('idTipoLocales', $relMod['TipoAlmacen'])  //pk of RelMod
                    ->where('idTipoSuministro', $relMod['TipoSuministro']);  //pk of RelMod
            };
            $query =  FarmMovimiento::query()
                ->selectRaw('max(TRY_CAST(DocumentoNumero as numeric)) as DocumentoNumero')
                ->where('MovTipo', $relMod['TipoMov'])  //pk of RelMod
                ->where('idTipoConcepto', $relMod['IdTipoConcepto']) //pk of RelMod
                ->where('DocumentoIdtipo', $relMod['DocumentoId']) //pk aditional of RelMod
                ->whereEsActivo()
                ->when($relMod['DocumentoUniqueInYear'], function ($q) {
                    $q->whereYear('fechaCreacion', date('Y'));
                })
                ->when($relMod['TipoMov'] == 'E', function ($q) use ($almCond) {
                    $q->whereHas('destino', $almCond);
                })
                ->when($relMod['TipoMov'] == 'S', function ($q) use ($almCond) {
                    $q->whereHas('origen', $almCond);
                })
                ->whereRaw("TRY_CAST(DocumentoNumero as numeric) IS NOT NULL");
            $lastMov = $query->first();
            if (!$lastMov || !$lastMov->DocumentoNumero) continue;
            $docUltimoNumero = $relMod['DocumentoUltimoNumero'] ?? 0;
            $maxDocNumMov = $lastMov->DocumentoNumero ?? 0;
            if ($maxDocNumMov == $docUltimoNumero) continue;
            $news[] = [
                'TipoAlmacen' => $relMod['TipoAlmacen'],
                'TipoMov' => $relMod['TipoMov'],
                'TipoSuministro' => $relMod['TipoSuministro'],
                'DocumentoId' => $relMod['DocumentoId'],
                'IdTipoConcepto' => $relMod['IdTipoConcepto'],
                'DocumentoUltimoNumero' => $docUltimoNumero,
                'DocumentoUltimoNumeroNew' => $maxDocNumMov,
                'mod'                      => $relMod,
            ];
            // $relMod = RelMod::where('TipoAlmacen', $relMod['TipoAlmacen'])
            //     ->where('TipoMov', $relMod['TipoMov'])
            //     ->where('TipoSuministro', $relMod['TipoSuministro'])
            //     ->where('DocumentoId', $relMod['DocumentoId'])
            //     ->whereIdTipoConcepto($relMod['IdTipoConcepto'])
            //     ->lockForUpdate()
            //     ->first();
            // $relMod->DocumentoUltimoNumero = $maxDocNumMov;
            // $relMod->save();
        }
        dd($news);
    }

    public function catalogoMedicamentosLotes(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPuntoCarga' => 'required|integer',
            'IdFarmacia' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
            'Cantidad' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $SaldoComparador = $request->hideStockZero === 'true' ? '>' : '>=';

        $IdFarmacias = Almacen::where('idTipoLocales', 'F')->get()->pluck('idAlmacen')->toArray();

        $buscarSinStock = param('RECETA.SIN_STOCK') === '1';

        $data = CatalogoBienInsumo::query()
            ->when($request->search, function ($query, $search) {
                if (is_numeric($search)) {
                    return $query->where('Codigo', $search);
                } else {
                    return $query->where('Nombre', 'like', "{$search}%");
                }
            })
            ->when($buscarSinStock === false, function ($q) use ($IdFarmacias, $SaldoComparador) {
                return $q->whereHas('SaldosDetallados', function ($query) use ($IdFarmacias, $SaldoComparador) {
                    return $query->where('Cantidad', $SaldoComparador, 0)->whereHas('almacen', function ($query) use ($IdFarmacias) {
                        return $query->where([
                            'idTipoLocales' => 'F',
                        ])
                            ->whereIn('idAlmacen', $IdFarmacias);
                    });
                });
            })
            ->with(['SaldosDetallados' => function ($query) use ($IdFarmacias) {
                return $query->where('Cantidad', '>', 0)
                    ->whereHas('almacen', function ($query) use ($IdFarmacias) {
                        return $query->where([
                            'idTipoLocales' => 'F',
                        ])
                            ->whereIn('idAlmacen', $IdFarmacias);
                    });
            }])
            ->whereHas('Precios', function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            })
            ->with(['Precios' => function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            }])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);


        return CatalogoMedicamentoLoteResource::collection($data);
    }


    public function catalogoPaquetesMedicamentosV2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPuntoCarga' => 'required|integer',
            'IdFarmacia' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = CatalogoPaqueteFarm::query()
            ->when($request->search, function ($query, $search) {
                return $query->where('Descripcion', 'like', "%{$search}%");
            })
            ->with([
                'Detalles' => function ($query) use ($request) {
                    return $query->whereHas('Producto.Precios', function ($query) use ($request) {
                        return $query->where('Activo', true)
                            ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                    })
                        ->with(['Producto.Precios' => function ($query) use ($request) {
                            return $query->where('Activo', true)
                                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                        }])
                        ->with(['Producto.Saldos' => function ($query) {
                            return $query->where('cantidad', '>=', 0)->whereHas('almacen', function ($query) {
                                return $query->where([
                                    'idTipoLocales' => 'F',
                                ]);
                            });
                        }]);
                },
            ])
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage ?? 10);

        return CatalogoPaqueteMedicamentoResource::collection($data);
    }

    private function findOrFetch(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'RegistroSanitario' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $registroSanitario = $request->RegistroSanitario;
        $value = \Modules\Farmacia\Models\RegistroSanitario::findOrFetch($registroSanitario);
        if (empty($value)) {
            throw new \Exception("No se encontraron datos en la busqueda", 1);
        }
        return response()->json($value);
    }

    private function findMovAlmacen(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'NroOrden' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $year = \Illuminate\Support\Carbon::now()->year;
        $items = \Modules\SIGA\Models\base\MovAlmacenDetalladoLote::query()
            ->with(['Movimiento'])
            ->where('ANO_EJE',  $year)
            ->where('ALMACEN', '001')
            ->where('SEC_ALMACEN', '001')
            ->where('TIPO_MOVIMTO', 'I')
            ->where('TIPO_TRANSAC', '1')
            ->where('TIPO_PPTO', '1')
            ->where('SECUENCIA', '1')
            ->orderBy('FECHA_REG', 'desc')
            ->get();
        // ->where('SEC_ITEM', 4)
        // ->whereHas('movimiento', function ($q) use ($request) {
        //     $q->where('NRO_ORDEN', $request->NroOrden);
        // });

        // dd($items->first()->toArray());
        if ($items->isEmpty()) throw new \Exception("No se encontraron datos en la busqueda", 1);
        // dd($items->toArray());
        return $items;
    }

    private function HojaDevolucionMeta()
    {
        $Estados = \Modules\Farmacia\Models\EstadoHojaDevolucion::DisplaySelect();
        $Almacenes = \Modules\Farmacia\Models\Almacen::whereIn('idTipoLocales', ['A', 'F', 'S'])->DisplaySelect();
        $MotivosDevolucion = \Modules\Farmacia\Models\MotivoDevolucion::DisplaySelect();
        return compact('Estados', 'Almacenes', 'MotivosDevolucion');
    }
}
