<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TipoDiagnostico;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TipoDiagnosticoRequest;
use Modules\Common\Http\Resources\TipoDiagnosticoResource;

class TipoDiagnosticoController extends Controller
{
    public function index(Request $request)
    {
        $data = TipoDiagnostico::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('Id') //kldfjkldfkldf
            ->paginate($request->itemsPerPage?? 10);

        return TipoDiagnosticoResource::collection($data);
    }

    public function store(TipoDiagnosticoRequest $request)
    {
        DB::beginTransaction();
        try {
            $tipodiagnostico = (new TipoDiagnostico())->saveData($request);
            // return new TipoDiagnosticoResource($tipodiagnostico);
            DB::commit();
            return new TipoDiagnosticoResource($tipodiagnostico);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TipoDiagnosticoRequest $request, TipoDiagnostico $tipodiagnostico)
    {
        DB::beginTransaction();
        try{
            $tipodiagnostico->saveData($request);
            DB::commit();
            return new TipoDiagnosticoResource($tipodiagnostico);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(TipoDiagnostico $tipodiagnostico)
    {
        return new TipoDiagnosticoResource($tipodiagnostico);
    }

    public function destroy($id)
    {
        try {
            // Buscar el registro por ID
            $deleted = TipoDiagnostico::where('Id', $id)->delete();

            if ($deleted) {
                return response()->json(['message' => 'Registro eliminado con éxito.'], 200);
            } else {
                return response()->json(['error' => 'Registro no encontrado o no se pudo eliminar.'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
