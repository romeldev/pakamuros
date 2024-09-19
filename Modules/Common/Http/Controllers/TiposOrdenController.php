<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TiposOrden;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TiposOrdenRequest;
use Modules\Common\Http\Resources\TiposOrdenResource;

class TiposOrdenController extends Controller
{
    public function index(Request $request)
    {
        $data = TiposOrden::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('IdTipoOrden')
            ->paginate($request->itemsPerPage?? 10);

        return TiposOrdenResource::collection($data);
    }


    public function store(TiposOrdenRequest $request)
    {
        DB::connection('sigh')->beginTransaction();

        try {
            // Crear el nuevo registro con el ID especificado manualmente
            $tiposorden = TiposOrden::create($request->only('IdTipoOrden', 'Descripcion'));

            DB::connection('sigh')->commit();
            return new TiposordenResource($tiposorden);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TiposOrdenRequest $request, TiposOrden $tiposorden)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $tiposorden->saveData($request);
            DB::connection('sigh')->commit();
            return new TiposOrdenResource($tiposorden);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(TiposOrden $tiposorden)
    {
        return new TiposOrdenResource($tiposorden);
    }

    public function destroy($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $tiposorden = TiposOrden::findOrFail($id);
            // return response()->json(['deleted' => $deleted]);
            $tiposorden->delete();
            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            // Revierte la transacción en caso de error
            DB::connection('sigh')->rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
