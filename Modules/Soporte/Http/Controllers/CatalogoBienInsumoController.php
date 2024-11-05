<?php

namespace Modules\Soporte\Http\Controllers;

use App\Http\Controllers\Controller;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Http\Request;
use Modules\Soporte\Http\Resources\CatalogoBienInsumoResource;

class CatalogoBienInsumoController extends Controller
{
    public function index(Request $request)
    {
        $data = CatalogoBienInsumo::query()
        ->when($request->BuscarPor=='Codigo' && $request->BuscarTexto, function($query) use($request){
            return $query->where('Codigo', 'like', "%$request->BuscarTexto%");
        })
        ->when($request->BuscarPor=='Nombre' && $request->BuscarTexto, function($query) use($request){
            return $query->where('Nombre', 'like', "%$request->BuscarTexto%");
        })
        ->orderBy('Nombre', 'desc')
        ->paginate($request->itemsPerPage?? 10);
        ;
        return CatalogoBienInsumoResource::collection($data);
    }

    public function updateTipoProducto(Request $request, CatalogoBienInsumo $bienInsumo)
    {
        $bienInsumo->update(['TipoProducto' => $request->TipoProducto]);
        return new CatalogoBienInsumoResource($bienInsumo);
    }
}
