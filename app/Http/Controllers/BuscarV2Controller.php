<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalagoMedicamentoRequest;
use App\Http\Resources\Buscar\CatalogoServicioResource;
use App\Http\Resources\Buscar\CatalogoMedicamentoResource;
use App\Http\Resources\Buscar\CatalogoPaqueteMedicamentoResource;
use App\Http\Resources\Buscar\CatalogoPaqueteServicioResource;
use App\Http\Resources\Buscar\DiagnosticosResource;
use App\Http\Resources\Buscar\EmpleadoMedicoResource;
use App\Http\Resources\Buscar\EstablecimientoNoMinsaRequest;
use App\Http\Resources\Buscar\EstablecimientoRequest;
use App\Http\Resources\Buscar\IEOldResource;
use App\Http\Resources\Buscar\IEResource;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoPaqueteFarm;
use App\SIGH\Models\Facturacion\CatalogoPaqueteServ;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Farmacia\Almacen;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\EstablecimientoNoMinsa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Common\Models\Consultorio;
use Modules\Facturacion\Models\FuenteFinanciamiento;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\SIS\Models\InstitucionEducativa;
use Modules\SISPRO\Models\Maestra\Iiee;

class BuscarV2Controller extends Controller
{
    public function diagnosticos(Request $request)
    {
        $data = Diagnostico::query()
            ->when($request->IdDiagnostico, function($q) use($request) {
                $q->where('IdDiagnostico', $request->IdDiagnostico);
            }, function($q) use($request) {

                $q->where(function($q) use($request) {
                    $q->where('CodigoCIE10', 'like', "{$request->search}%");
                    $q->orWhere('Descripcion', 'like', "%{$request->search}%");
                });

            })
            ->when($request->IdFuenteFinanciamiento == FuenteFinanciamiento::SIS, function($q){
                $q->whereNotNull('CodigoSis');
            })
            ->where('EsActivo', true)
            ->orderBy('CodigoCIE10')
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return DiagnosticosResource::collection($data);
    }

    public function medicos(Request $request) {
        $validator = Validator::make($request->all(), [
            'SearchBy' => 'required',
            // 'SearchText' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $data = Empleado::whereHas('Medico')
        ->when($request->SearchBy=='Colegiatura' && $request->SearchText, function($query) use($request) {
            return $query->whereHas('Medico', function($query) use($request) {
                return $query->where('Colegiatura', $request->SearchText);
            });
        })
        ->when($request->SearchBy=='Planilla' && $request->SearchText, function($query) use($request) {
            return $query->where('CodigoPlanilla', $request->SearchText);
        })
        ->when($request->SearchBy=='ApellidosNombres' && $request->SearchText, function($query) use($request) {
            $ApellidosNombres = str_replace(" ", "", $request->SearchText);
            return $query->whereRaw("REPLACE( CONCAT(ApellidoPaterno, ApellidoMaterno, Nombres), ' ', '') LIKE '%$ApellidosNombres%'");
        })
        ->when($request->IdServicio, function($query) use($request) {
            return $query->whereHas('Medico.Servicios', function($query) use($request){
                return $query->where('IdServicio', $request->IdServicio);
            });
        })
        ->orderBy('ApellidoPaterno')
        ->orderBy('ApellidoMaterno')
        ->orderBy('Nombres')
        ->paginate(10)
        ;
        return EmpleadoMedicoResource::collection($data);
    }

    public function catalogoMedicamentos(CatalagoMedicamentoRequest $request)
    {
        /*$validator = Validator::make($request->all(), [
            // 'search' => 'required|min:3',
            'IdPuntoCarga' => 'required|integer',
            //'IdFarmacia' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
            'IdServicio' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);*/
        $farmaciasConsultorio = Consultorio::find($request->IdServicio)->Farmacias;
        $request['IdsFarmacia'] = $farmaciasConsultorio->pluck('idAlmacen'); // add stock farmacias en resource
        $IdFarmacia = $request->IdFarmacia; // no se esta usando
        $SaldoComparador = $request->hideStockZero === 'true' ? '>' : '>=';

        // add check con stock
        if($request->stockGeneral ==='true') $SaldoComparador = '>';
        // $IdFarmacias = [6, 8, 116, 155, 211];
        $IdFarmacias = Almacen::where('idTipoLocales', 'F')->get()->pluck('idAlmacen')->toArray();

        // 6	FARMACIA 1 PRINCIPAL-SISMED	F	01	1	04210F01	6	23:59	T
        // 8	FARMACIA 3 HOSPITALIZADOS-SISMED	F	01	1	04210F05	6	23:59	T
        // 116	FARMACIA 4 DOSIS UNITARIA -SISMED	F	01	0	04210F04	2345671	__:__
        // 155	FARMACIA ESTRATEGIAS SANITARIAS-Sismed	F	01	1	04210F08	2345671	__:__
        // 211	FARMACIA 6 - EMERGENCIA (NUEVA) - SISMED	F	01	1	04210F06	2345671	23:59	T

        $buscarSinStock = param('RECETA.SIN_STOCK')==='1';

        $data = CatalogoBienInsumo::query()
        ->when($request->IdTipoRecetaAtencion == Receta::RECETA_SOLICITUD_DISPOSITIVOS, function($query, $value){
            $query->where('TipoProducto','<>', 0);
        })
        ->when($request->search, function($query, $search) {
            if(is_numeric($search)){
                return $query->where('Codigo', $search);
            }else {
                return $query->where('Nombre', 'like', "{$search}%");
            }
        })
        ->when($buscarSinStock===false, function($q) use($IdFarmacia, $IdFarmacias, $SaldoComparador) {
            return $q->whereHas('Saldos', function($query) use($IdFarmacia, $IdFarmacias, $SaldoComparador) {
                return $query->where('cantidad', $SaldoComparador, 0)->whereHas('almacen', function($query) use($IdFarmacia, $IdFarmacias) {
                    return $query->where([
                        'idTipoLocales' => 'F',
                    ])
                    ->whereIn('idAlmacen', $IdFarmacias)
                    ;
                });
            });
        })
        ->with(['Saldos' => function($query) use($IdFarmacia, $IdFarmacias, $SaldoComparador) {
            return $query->where('cantidad', $SaldoComparador, 0)->whereHas('almacen', function($query) use($IdFarmacia, $IdFarmacias) {
                return $query->where([
                    'idTipoLocales' => 'F',
                    // 'idAlmacen' => $IdFarmacia,
                ])
                ->whereIn('idAlmacen', $IdFarmacias)
                ;
            });
        }])
        ->whereHas('Precios', function($query) use($request) {
            return $query->where('Activo', true)
                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
        })
        ->with(['Precios' => function($query) use($request) {
            return $query->where('Activo', true)
                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
        }])
        ->orderBy('Nombre')
        ->paginate($request->itemsPerPage?? 10);


        // dd($data->items()[0]->toArray());
        // return $data;
        return CatalogoMedicamentoResource::collection($data);
    }

    public function catalogoPaquetesMedicamentos(CatalagoMedicamentoRequest $request)
    {
        /*$validator = Validator::make($request->all(), [
            'IdPuntoCarga' => 'required|integer',
            'IdFarmacia' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);*/
        $farmaciasConsultorio = Consultorio::find($request->IdServicio)->Farmacias;
        $request['IdsFarmacia'] = $farmaciasConsultorio->pluck('idAlmacen');
        $IdFarmacia = $request->IdFarmacia;

        $data = CatalogoPaqueteFarm::query()
        ->when($request->search, function($query, $search) {
            return $query->where('Descripcion', 'like', "%{$search}%");
        })
        // ->whereHas('Detalles.Producto.Precios', function($query) use($request) {
        //     return $query->where('Activo', true)
        //         ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
        //         ;
        // })
        ->with([
            // 'Detalles.Producto.Saldos' => function($query) use($IdFarmacia) {
            //     return $query->where('cantidad', '>', 0)->whereHas('almacen', function($query) use($IdFarmacia) {
            //         return $query->where([
            //             'idTipoLocales' => 'F',
            //             // 'idAlmacen' => $IdFarmacia,
            //         ]);
            //     });
            // },


            'Detalles' => function($query) use($request, $IdFarmacia) {
                return $query->whereHas('Producto.Precios', function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                        ;
                })
                ->with(['Producto.Precios' => function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                        ;
                }])

                // ->whereHas('Producto.Saldos', function($query) use($IdFarmacia) {
                //     return $query->where('cantidad', '>=', 0)->whereHas('almacen', function($query) use($IdFarmacia) {
                //         return $query->where([
                //             'idTipoLocales' => 'F',
                //             // 'idAlmacen' => $IdFarmacia,
                //         ]);
                //     });
                // })
                ->with(['Producto.Saldos' => function($query) use($IdFarmacia) {
                    return $query->where('cantidad', '>=', 0)->whereHas('almacen', function($query) use($IdFarmacia) {
                        return $query->where([
                            'idTipoLocales' => 'F',
                            // 'idAlmacen' => $IdFarmacia,
                        ]);
                    });
                }])

                ;
            },
        ])
        ->orderBy('Descripcion')
        ->paginate($request->itemsPerPage?? 10);

        return CatalogoPaqueteMedicamentoResource::collection($data);
    }

    public function catalogoServicios(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'search' => 'required|min:3',
            'IdPuntoCarga' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $IdPuntoCarga = $request->IdPuntoCarga;

        if($IdPuntoCarga==-1) {
            $IdPuntoCarga = PuntoCarga::where('GeneraOrdenMedica', true)->where('IdPuntoCarga', '<>', PuntoCarga::FARMACIA)->get()->pluck('IdPuntoCarga')->toArray();
        }else {
            $IdPuntoCarga = [$IdPuntoCarga];
        }


        $data = CatalogoServicio::query()

        ->when($request->IdPuntoCarga=='-2', function($query) {
            $query->whereHas('puntos', function($query) {
                return $query->where('idPuntoCarga', '<>', PuntoCarga::FARMACIA);
            });
        }, function($query) use($IdPuntoCarga) {
            $query->whereHas('puntos', function($query) use($IdPuntoCarga) {
                return $query->whereIn('idPuntoCarga', $IdPuntoCarga);
            });
        })
        ->when($request->search, function($query, $search) {
            return $query->where(function($query) use($search){
                // return $q->where('Nombre', 'like', "%{$search}%")
                $search = strtoupper($search);
                return $query->whereWithoutAccents('Nombre', 'like', "%{$search}%")
                    ->orWhere('Codigo', 'like', "{$search}%")
                    ;
            });
        })
        ->whereHas('Precios', function($query) use($request) {
            return $query->where('Activo', true)
                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                ;
        })
        ->with(['Precios' => function($query) use($request) {
            return $query->where('Activo', true)
                ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                ;
        }])
        ->where('idEstado',1)
        ->orderBy('Nombre')
        ->withoutAccents2('Nombre as Nombre2')
        ->paginate($request->itemsPerPage?? 10);

        return CatalogoServicioResource::collection($data);
    }

    public function catalogoPaquetesServicios(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdPuntoCarga' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $IdPuntoCarga = $request->IdPuntoCarga;

        $data = CatalogoPaqueteServ::query()
        ->where('IdPuntoCarga', $IdPuntoCarga)
        ->when($request->search, function($query, $search) {
            return $query->where('Descripcion', 'like', "%{$search}%");
        })
        ->with([
            'Detalles' => function($query) use($request) {
                return $query->whereHas('Producto.Precios', function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                        ;
                })
                ->with(['Producto.Precios' => function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                        ;
                }]);
            },
        ])
        ->orderBy('Descripcion')
        ->paginate($request->itemsPerPage?? 10)
        ;

        // dd($data->items()[1]->toArray());

        return CatalogoPaqueteServicioResource::collection($data);
    }



    public function catalogoInsumos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'search' => 'required|min:3',
            'IdFarmacia' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $IdFarmacia = $request->IdFarmacia;

        $data = CatalogoBienInsumo::query()
        ->where('TipoProducto', 1)
        ->when($request->search, function($query, $search) {
            return $query->where('Nombre', 'like', "%{$search}%");
        })
        ->whereHas('Saldos', function($query) use($IdFarmacia) {
            return $query->where('cantidad', '>=', 0)->whereHas('almacen', function($query) use($IdFarmacia) {
                return $query->where([
                    'idTipoLocales' => 'F',
                    // 'idAlmacen' => $IdFarmacia,
                ]);
            });
        })
        ->with(['Saldos' => function($query) use($IdFarmacia) {
            return $query->where('cantidad', '>=', 0)->whereHas('almacen', function($query) use($IdFarmacia) {
                return $query->where([
                    'idTipoLocales' => 'F',
                    // 'idAlmacen' => $IdFarmacia,
                ]);
            });
        }])
        ->orderBy('Nombre')
        ->paginate($request->itemsPerPage?? 10);

        return CatalogoMedicamentoResource::collection($data);
    }


    public function ies(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'SearchBy' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $data = Iiee::query()
        ->when($request->SearchBy=='Nombre' && $request->SearchText, function($q) use($request) {
            return $q->where('Descripcion', 'like', "%$request->SearchText%");
        })
        ->when($request->SearchBy=='Codigo' && $request->SearchText, function($q) use($request) {
            return $q->where('Codigo', $request->SearchText);
        })
        ->orderBy('Descripcion')
        ->paginate($request->itemsPerPage?? 10)
        ;

        return IEResource::collection($data);
    }

    public function iesOld(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'SearchBy' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $data = InstitucionEducativa::query()
        ->when($request->SearchBy=='Nombre' && $request->SearchText, function($q) use($request) {
            return $q->where('IEQW_V_NOMBREIE', 'like', "%$request->SearchText%");
        })
        ->when($request->SearchBy=='Codigo' && $request->SearchText, function($q) use($request) {
            return $q->where('IEQW_V_CODIGOCOLEGIO', $request->SearchText);
        })
        ->whereNotNull('IEQW_V_NOMBREIE')
        ->orderBy('IEQW_V_NOMBREIE')
        ->paginate($request->itemsPerPage?? 10)
        ;

        return IEOldResource::collection($data);
    }

    public function ipress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdTipo' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        if($request->IdTipo==1) { //minsa
            $data = Establecimiento::query()
            ->when($request->SearchBy=='Nombre' && $request->SearchText, function($q) use($request) {
                return $q->where('Nombre', 'like', "%$request->SearchText%");
            })
            ->when($request->SearchBy=='Codigo' && $request->SearchText, function($q) use($request) {
                $codigo = str_pad($request->SearchText, 5, '0', STR_PAD_LEFT);
                return $q->where('Codigo', $codigo);
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10)
            ;

            return EstablecimientoRequest::collection($data);
        }else {
            $data = EstablecimientoNoMinsa::query()
            ->when($request->SearchBy=='Nombre' && $request->SearchText, function($q) use($request) {
                return $q->where('Nombre', 'like', "%$request->SearchText%");
            })
            ->when($request->SearchBy=='Codigo' && $request->SearchText, function($q) use($request) {
                return $q->where('Codigo', $request->SearchText);
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10)
            ;

            return EstablecimientoNoMinsaRequest::collection($data);
        }
    }
}
