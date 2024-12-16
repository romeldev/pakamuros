<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Facturacion\CatalogoPaquete;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Requests\CatalagoPaquetesRequest;
use Modules\Common\Http\Resources\CatalogoPaqueteBuscarResource;
use Modules\Common\Models\Consultorio;

class CatalogoController extends Controller
{
    public function catalogoPaquetes(CatalagoPaquetesRequest $request)
    {
        
        if($request->IdPuntoCarga==PuntoCarga::FARMACIA) {
            $data = CatalogoPaquete::where('IdPuntoCarga', $request->IdPuntoCarga)
            ->when($request->search, function($query) use($request) {
                return $query->where('Codigo', $request->search)
                    ->orWhere('Descripcion', 'like', "%{$request->search}%")
                    ;
            })
            ->whereHas('DetallesBienesInsumos', function($query) use($request) {

                $query->whereHas('Saldos', function($query) use($request) {
                    return $query->where('cantidad', '>=', 0)
                        ->whereHas('almacen', function($query) use($request) {
                            return $query->where('idTipoLocales','F')
                                // ->where('idAlmacen', $request->IdFarmacia)
                                ;
                        });
                });

                $query->whereHas('Precios', function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                });

            })
            ->with(['DetallesBienesInsumos' => function($query) use($request){

                $query->with(['Saldos' => function($query) use($request) {
                    return $query->where('cantidad', '>=', 0)
                        ->whereHas('almacen', function($query) use($request) {
                            return $query->where('idTipoLocales','F')
                            // ->where('idAlmacen', $request->IdFarmacia)
                            ;
                        });
                }]);

                $query->with(['Precios' => function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                }]);

            }])
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

            return CatalogoPaqueteBuscarResource::collection($data);
            
        }else {

            $data = CatalogoPaquete::where('IdPuntoCarga', $request->IdPuntoCarga)
            ->when($request->search, function($query) use($request) {
                return $query->where('Codigo', $request->search)
                    ->orWhere('Descripcion', 'like', "%{$request->search}%")
                    ;
            })
            ->whereHas('DetallesServicios', function($query) use($request) {

                $query->whereHas('Puntos', function($query) use($request) {
                    return $query->where('idPuntoCarga', $request->IdPuntoCarga);
                });

                $query->whereHas('Precios', function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                });

            })
            ->with(['DetallesServicios' => function($query) use($request){
                $query->whereHas('Puntos', function($query) use($request) {
                    return $query->where('idPuntoCarga', $request->IdPuntoCarga);
                });

                $query->whereHas('Precios', function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                });

                $query->with(['Puntos' => function($query) use($request) {
                    return $query->where('idPuntoCarga', $request->IdPuntoCarga);
                }]);

                $query->with(['Precios' => function($query) use($request) {
                    return $query->where('Activo', true)
                        ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
                }]);
            }])
           
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10)
            // ->limit(6)->get()
            ;

            return CatalogoPaqueteBuscarResource::collection($data);
        }

    }
}
