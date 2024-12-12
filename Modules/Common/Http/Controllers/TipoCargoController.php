<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TipoCargo;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\Seguridad\TipoCargoRequest;
use Modules\Common\Http\Resources\Seguridad\TipoCargoResource;

class TipoCargoController extends Controller
{
    public function index(Request $request)
    {
        $data = TipoCargo::query()
            ->when($request->Cargo, function ($query, $value) {
                return $query->where('Cargo', 'like', "%$value%");
            })
            ->orderBy('Cargo')
            ->paginate($request->itemsPerPage?? 10);

        return TipoCargoResource::collection($data);
    }


    public function store(TipoCargoRequest $request)
    {
        DB::connection('sigh')->beginTransaction();

        try {
            // Crear el nuevo registro con el ID especificado manualmente
            $tipocargo = (new TipoCargo())->saveData($request);

            DB::connection('sigh')->commit();
            return new TipoCargoResource($tipocargo);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TipoCargoRequest $request, TipoCargo $tipocargo)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $tipocargo->saveData($request);
            DB::connection('sigh')->commit();
            return new TipoCargoResource($tipocargo);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(TipoCargo $tipocargo)
    {
        return new TipoCargoResource($tipocargo);
    }

    public function destroy($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $tipocargo = TipoCargo::findOrFail($id);
            // return response()->json(['deleted' => $deleted]);
            $tipocargo->delete();
            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            // Revierte la transacción en caso de error
            DB::connection('sigh')->rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
