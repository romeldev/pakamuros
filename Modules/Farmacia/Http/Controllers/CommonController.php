<?php

namespace Modules\Farmacia\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Models\Venta;
use Modules\Farmacia\Models\RelMod;
use App\SIGH\Models\Common\Atencion;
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
use Modules\Farmacia\Models\FarmTipoCompra;
use Modules\Farmacia\Models\TipoInventario;
use Modules\Farmacia\Models\MotivoAnulacion;
use Modules\Farmacia\Models\EstadoInventario;
use Modules\Farmacia\Models\InventarioCabecera;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoPaqueteFarm;
use Modules\Farmacia\Http\Resources\AtencionShowResource;
use Modules\Farmacia\Http\Resources\MedicamentosResource;
use Modules\Farmacia\Http\Resources\RelModConceptoResource;
use Modules\Farmacia\Http\Resources\InventarioCabeceraResource;
use Modules\Farmacia\Models\VentaDetalleView;
use App\Models\Farmacia\FarmAlmacen;
use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;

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
        // $meta['tipoInventario'] = Inventario::DisplaySelect();
        $meta['financiamientos'] = FuenteFinanciamiento::orderBy('Descripcion')->get();
        $meta['prescriptores'] = User::whereHas('Cargos', function ($q) {
            $q->where('idTipoCargo', 2);
        })->DisplaySelect();
        $meta['tiposRecetas'] = TipoReceta::DisplaySelect();
        $meta['tiposVenta'] =  TipoVenta::DisplaySelect();
        $meta['tiposDocumento'] = TipoDocumento::DisplaySelect();
        $meta['recetaEstados'] = RecetaEstado::DisplaySelect();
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
        $dinit = now();
        $records = VentaDetalleView::with([
            'Saldos',
            'Origen',
            // 'Destino',
            'TipoSalida',
            // 'BienesFinanciados',
            // 'Devoluciones.Detalles',
        ])->where('idEstadoMovimiento', 1)
            ->where('idCuentaAtencion', $request->IdCuenta)
            ->orderBy('MovNumero', 'asc')
            ->orderBy('Item', 'asc')
            // ->limit(1)
            ->get();


        return response()->json(\Modules\Farmacia\Http\Resources\NotaIngreso\MovDetalleVentaViewResource::collection($records));
    }

    // public function findMovVentaDetallesPorCuenta($request)
    // {
    //     //VALIDATE REQUEST
    //     $request->validate([
    //         'IdCuenta' => 'required|integer',
    //     ]);
    //     $dinit = now();
    //     $records = Venta::query()
    //         ->with([
    //             'ordenBien.comprobantePago',
    //             'movimiento.destino',
    //             'movimiento.origen',
    //             'tipoFinanciamiento',
    //             'movDetalles.devoluciones.detalles',
    //             'movDetalles.tipoSalida',
    //             'movDetalles.bien.saldos',
    //             'movDetalles.ventaDetalle.ordenBien',
    //             'movDetalles.ventaDetalle.BienesFinanciados',
    //             'movDetalles.ventaDetalle.devoluciones.detalles',
    //         ])
    //         ->where('idCuentaAtencion', $request->IdCuenta)
    //         ->whereHas('movimiento', function ($q) {
    //             $q->where('idEstadoMovimiento', 1);
    //         })
    //         ->get();
    //         // dd($records->count(), now()->diffInSeconds($dinit));

    //     return response()->json(\Modules\Farmacia\Http\Resources\NotaIngreso\VentaLightResource::collection($records));
    // }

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
    public function medicamentos(Request $request)
    {
        $data = InventarioCabecera::query()
            ->with(['catalogoBienInsumo'])
            ->with(['inventarioCabeceraDetalle'])
            ->paginate($request->itemsPerPage ?? 10);
        return InventarioCabeceraResource::collection($data);
    }

    public function medicamentosNsFarm(Request $request)
    {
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
        $conceptos = RelMod::where('TipoMov', 'S')->with('concepto')->get();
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

        return \App\Http\Resources\Buscar\CatalogoMedicamentoResource::collection($data);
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

        return \App\Http\Resources\Buscar\CatalogoPaqueteMedicamentoResource::collection($data);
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

        return \App\Http\Resources\Buscar\CatalogoMedicamentoResource::collection($data);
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

    public function fixSaldos(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $d_init = Carbon::now();

        $idAlmacenes = DB::connection('sigh')
            ->table('farmMovimiento')
            ->where('MovTipo', 'E')
            ->where('idAlmacenDestino', '<>', 0)
            ->where('idAlmacenDestino',  8)
            ->selectRaw('DISTINCT idAlmacenDestino')
            ->pluck('idAlmacenDestino');

        foreach ($idAlmacenes as $key => $idAlmacen) {
            $productos = DB::connection('sigh')
                ->table('farmMovimientoDetalle as FMD')
                ->join('farmMovimiento AS FM', function ($join) {
                    $join->on('FMD.MovNumero', '=', 'FM.movNumero');
                    $join->on('FMD.MovTipo', '=', 'FM.movTipo');
                })
                ->where('FM.idAlmacenDestino', $idAlmacen)
                // ->where('FMD.idProducto', 12807)
                ->selectRaw('FMD.idProducto, FMD.IdTipoSalidaBienInsumo')
                ->groupByRaw("FMD.idProducto, FMD.IdTipoSalidaBienInsumo")
                ->get();

            foreach ($productos as $key => $producto) {
                $producto = (array) $producto;
                // dd($producto, $idAlmacen);
                //DESTROY SALDO
                Saldo::where('idAlmacen', $idAlmacen)
                    ->where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->lockForUpdate()
                    ->delete();
                SaldoDetallado::where('idAlmacen', $idAlmacen)
                    ->where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->lockForUpdate()
                    ->delete();


                //CREATE SALDO
                $ingresos = FarmMovimientoDetalle::where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->whereHas('movimiento', function ($query) use ($idAlmacen) {
                        $query
                            ->where('idEstadoMovimiento', 1)
                            ->where('idAlmacenDestino', $idAlmacen)
                            ->where('MovTipo', 'E');
                    })
                    ->orderBy('MovNumero', 'desc')
                    ->get();
                // dd($ingresos->toArray(), $producto['idProducto'], $producto['IdTipoSalidaBienInsumo'], $idAlmacen);
                foreach ($ingresos as $ingreso) {
                    $saldoCab = Saldo::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoCab) {
                        $saldoCab = Saldo::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'cantidad' => $ingreso->Cantidad,
                            'Precio' => $ingreso->Precio,
                        ]);
                    } else {
                        Saldo::where('idAlmacen', $idAlmacen)
                            ->where('idProducto', $producto['idProducto'])
                            ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                            ->lockForUpdate()
                            ->update([
                                'cantidad' => $saldoCab->cantidad + $ingreso->Cantidad,
                                'Precio' => $ingreso->Precio,
                            ]);
                    }
                    //SALDO DET
                    $saldoDet = SaldoDetallado::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->where('Lote', $ingreso->Lote)
                        // ->whereDate('FechaVencimiento', $ingreso->FechaVencimiento)
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoDet) {
                        $saldoDet = SaldoDetallado::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'Lote' => $ingreso->Lote,
                            'FechaVencimiento' => $ingreso->FechaVencimiento->format('d-m-Y'),
                            'Cantidad' => $ingreso->Cantidad,
                            'Precio' => $ingreso->Precio,
                            'RegistroSanitario' => $ingreso->RegistroSanitario,
                        ]);
                    } else {
                        SaldoDetallado::where('idAlmacen', $idAlmacen)
                            ->where('idProducto', $producto['idProducto'])
                            ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                            ->where('Lote', $ingreso->Lote)
                            // ->whereDate('FechaVencimiento', $ingreso->FechaVencimiento)
                            ->lockForUpdate()
                            ->update([
                                'Cantidad' => $saldoDet->Cantidad + $ingreso->Cantidad,
                                'Precio' => $ingreso->Precio,
                            ]);
                    }
                }
                $salidas = FarmMovimientoDetalle::where('idProducto', $producto['idProducto'])
                    ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                    ->whereHas('movimiento', function ($query) use ($idAlmacen) {
                        $query->where('idEstadoMovimiento', 1)
                            ->where('idAlmacenOrigen', $idAlmacen)
                            ->where('MovTipo', 'S');
                    })
                    ->get();
                foreach ($salidas as $salida) {
                    $saldoCab = Saldo::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoCab) {
                        $saldoCab = Saldo::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'cantidad' => $salida->Cantidad,
                            'Precio' => $salida->Precio,
                        ]);
                    } else {
                        Saldo::where('idAlmacen', $idAlmacen)
                            ->where('idProducto', $producto['idProducto'])
                            ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                            ->lockForUpdate()
                            ->update([
                                'cantidad' => $saldoCab->cantidad - $salida->Cantidad,
                                'Precio' => $salida->Precio,
                            ]);
                    }
                    //SALDO DET
                    $saldoDet = SaldoDetallado::where('idAlmacen', $idAlmacen)
                        ->where('idProducto', $producto['idProducto'])
                        ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                        ->where('Lote', $salida->Lote)
                        // ->whereDate('FechaVencimiento', $salida->FechaVencimiento)
                        ->lockForUpdate()
                        ->first();
                    if (!$saldoDet) {
                        $saldoDet = SaldoDetallado::create([
                            'idAlmacen' => $idAlmacen,
                            'idProducto' => $producto['idProducto'],
                            'IdTipoSalidaBienInsumo' => $producto['IdTipoSalidaBienInsumo'],
                            'Lote' => $salida->Lote,
                            'FechaVencimiento' => $salida->FechaVencimiento->format('d-m-Y'),
                            'Cantidad' => $salida->Cantidad,
                            'Precio' => $salida->Precio,
                            'RegistroSanitario' => $salida->RegistroSanitario,
                        ]);
                    } else {
                        SaldoDetallado::where('idAlmacen', $idAlmacen)
                            ->where('idProducto', $producto['idProducto'])
                            ->where('IdTipoSalidaBienInsumo', $producto['IdTipoSalidaBienInsumo'])
                            ->where('Lote', $salida->Lote)
                            // ->whereDate('FechaVencimiento', $salida->FechaVencimiento)
                            ->lockForUpdate()
                            ->update([
                                'Cantidad' => $saldoDet->Cantidad - $salida->Cantidad,
                                'Precio' => $salida->Precio,
                            ]);
                    }
                }
                // dd($ingresos->sum('Cantidad'), $salidas->sum('Cantidad'));
                // dd($ingresos->toArray(), $salidas->toArray());
            }

            $diff = $d_init->diff(Carbon::now());
            $time = $diff->i + ($diff->h * 60);
            dd(count($productos), $time);
        }
    }

    public function fixSaldos2()
    {
        $saldos = Saldo::whereHas('detallado', function ($query) {
            $query->where('Cantidad', '<', 0);
            // ->havingRaw("SUM(Cantidad) = 0");
        })
            ->with(['detallado' => function ($query) {
                $query->where('Cantidad', '<>', 0);
            }])
            ->where('cantidad', 0)
            ->get();
        $filters = $saldos->filter(function ($item) {
            return $item->detallado->sum('Cantidad') == 0;
        });
        DD($filters);
        // $filters->each(function ($item) {
        //     $item->detallado->each(function ($det){
        //         $det->Cantidad = 0;
        //         $det->save();
        //     });
        // });
        dd($filters->toArray());
    }
}
