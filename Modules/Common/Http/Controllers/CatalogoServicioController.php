<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CatalogoServicioRequest;
use Modules\Common\Http\Resources\CatalogoServicioResource;

class CatalogoServicioController extends Controller
{
    public function index(Request $request)
    {
        $data = CatalogoServicio::query()
            ->with(['Precios', 'PuntosCarga', 'SubGrupo'])
            ->when($request->Codigo, function($q, $value){
                $q->where("Codigo", "like", "%{$value}%");                  
            })
            ->when($request->Descripcion, function($q, $value){
                $q->where("Nombre", "like", "%{$value}%")
                ->orWhere("Codigo", "like", "%{$value}%");
            })
            ->when($request->IdTipoFinanciamiento, function($q, $value){
                $q->whereHas('Precios', function($q) use ($value){
                    $q->where('IdTipoFinanciamiento', $value);
                });
            })
            ->when($request->TieneFinanciamiento==='1', function($q){
                $q->has('Precios');
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        return CatalogoServicioResource::collection($data);
    }

    public function store(CatalogoServicioRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $catalogoServicio = (new CatalogoServicio())->saveData($request);
            // return new CatalogoServicioResource($catalogoServicio);
            DB::connection('sigh')->commit();
            return new CatalogoServicioResource($catalogoServicio);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CatalogoServicioRequest $request, CatalogoServicio $catalogoServicio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $catalogoServicio->saveData($request);
            // return new CatalogoServicioResource($catalogoServicio);
            DB::connection('sigh')->commit();
            return new CatalogoServicioResource($catalogoServicio);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CatalogoServicio $catalogoServicio)
    {
        return new CatalogoServicioResource($catalogoServicio);
    }

    public function destroy(CatalogoServicio $catalogoServicio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $catalogoServicio->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
