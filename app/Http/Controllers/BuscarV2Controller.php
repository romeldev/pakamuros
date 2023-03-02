<?php

namespace App\Http\Controllers;

use App\Http\Resources\Buscar\CatalogoServicioResource;
use App\Http\Resources\Buscar\CatalogoMedicamentoResource;
use App\Http\Resources\Buscar\CatalogoPaqueteMedicamentoResource;
use App\Http\Resources\Buscar\CatalogoPaqueteResource;
use App\Http\Resources\Buscar\CatalogoPaqueteServicioResource;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoPaqueteFarm;
use App\SIGH\Models\Facturacion\CatalogoPaqueteServ;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class BuscarV2Controller extends Controller
{
    public function catalogoMedicamentos(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'search' => 'required|min:3',
            'IdPuntoCarga' => 'required|integer',
            'IdFarmacia' => 'required|integer',
            'IdTipoFinanciamiento' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $IdFarmacia = $request->IdFarmacia;

        $data = CatalogoBienInsumo::query()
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

        $data = CatalogoServicio::query()
        ->whereHas('puntos', function($query) use($IdPuntoCarga) {
            return $query->where('idPuntoCarga', $IdPuntoCarga);
        })
        ->when($request->search, function($query, $search) {
            return $query->where('Nombre', 'like', "%{$search}%");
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
        ->orderBy('Nombre')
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
}
