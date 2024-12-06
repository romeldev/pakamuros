<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TipoArea;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\Seguridad\TipoAreaRequest;
use Modules\Common\Http\Resources\Seguridad\TipoAreaResource;

class TipoAreaController extends Controller
{
    public function index(Request $request)
    {
        $data = TipoArea::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('Nivel')
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return TipoAreaResource::collection($data);
    }


    public function store(TipoAreaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();

        try {
            // Crear el nuevo registro con el ID especificado manualmente
            $tipoarea = (new TipoArea())->saveData($request);

            DB::connection('sigh')->commit();
            return new TipoAreaResource($tipoarea);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TipoAreaRequest $request, TipoArea $tipoarea)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $tipoarea->saveData($request);
            DB::connection('sigh')->commit();
            return new TipoAreaResource($tipoarea);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(TipoArea $tipoarea)
    {
        return new TipoAreaResource($tipoarea);
    }

    public function destroy($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $tipoarea = TipoArea::findOrFail($id);
            // return response()->json(['deleted' => $deleted]);
            $tipoarea->delete();
            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            // Revierte la transacción en caso de error
            DB::connection('sigh')->rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
