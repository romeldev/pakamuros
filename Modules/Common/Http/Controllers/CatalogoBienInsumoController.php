<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CatalogoBienInsumoRequest;
use Modules\Common\Http\Resources\CatalogoBienInsumoResource;

class CatalogoBienInsumoController extends Controller
{
    public function index(Request $request)
    {
        $data = CatalogoBienInsumo::query()
            ->with(['Precios'])
            ->when($request->Codigo, function($q, $value){
                $q->where("Codigo", "like", "%{$value}%");
            })
            ->when($request->CodigoSiga, function($q, $value){
                $q->where("CodigoSiga", "like", "%{$value}%");
            })
            ->when($request->Descripcion, function($q, $value){
                $q->where("Nombre", "like", "%{$value}%");
            })
            ->when($request->IdTipoFinanciamiento, function($q, $value){
                $q->whereHas('Precios', function($q) use ($value){
                    $q->where('IdTipoFinanciamiento', $value);
                });
            })
            ->when($request->TieneFinanciamiento==='1', function($q){
                $q->has('Precios');
            })
            ->when($request->Estado === '1', function ($q) {
                $q->where('Estado', true); // Filtrar registros activos
            })
            ->when($request->Estado === '0', function ($q) {
                $q->where('Estado', false); // Filtrar registros inactivos
            })   
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        return CatalogoBienInsumoResource::collection($data);
    }

    public function store(CatalogoBienInsumoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $catalogoBienInsumo = (new CatalogoBienInsumo())->saveData($request);
            // return new CatalogoBienInsumoResource($catalogoBienInsumo);
            DB::connection('sigh')->commit();
            return new CatalogoBienInsumoResource($catalogoBienInsumo);
        } catch (\Exception $e) { 
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CatalogoBienInsumoRequest $request, CatalogoBienInsumo $catalogoBienInsumo)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $catalogoBienInsumo->saveData($request);
            // return new CatalogoBienInsumoResource($catalogoBienInsumo);
            DB::connection('sigh')->commit();
            return new CatalogoBienInsumoResource($catalogoBienInsumo);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CatalogoBienInsumo $catalogoBienInsumo)
    {
        return new CatalogoBienInsumoResource($catalogoBienInsumo);
    }

    public function destroy(CatalogoBienInsumo $catalogoBienInsumo)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $catalogoBienInsumo->deleteData();
            return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
