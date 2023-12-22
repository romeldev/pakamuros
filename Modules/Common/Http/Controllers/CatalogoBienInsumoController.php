<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CatalogoBienInsumoRequest;
use Modules\Common\Http\Resources\CatalogoBienInsumoResource;
use Modules\Common\Http\Resources\CatalogoBienInsumoShowResource;

class CatalogoBienInsumoController extends Controller
{
    public function index(Request $request)
    {
        $data = CatalogoBienInsumo::query()
            ->withCount(['Precios'])
            ->when($request->Codigo, function($q, $value){
                $q->where("Codigo", "like", "%{$value}%");
            })
            ->when($request->Descripcion, function($q, $value){
                $q->where("Nombre", "like", "%{$value}%");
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
            $catalogoBienInsumo->loadCount(['BarItems', 'Permisos', 'Reportes']);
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
            $catalogoBienInsumo->loadCount(['BarItems', 'Permisos', 'Reportes']);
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
        $catalogoBienInsumo->load([
            'BarItems.Grupo',
            'Reportes',
            'Permisos',
        ]);
        return new CatalogoBienInsumoShowResource($catalogoBienInsumo);
    }

    public function destroy(CatalogoBienInsumo $catalogoBienInsumo)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $catalogoBienInsumo->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
