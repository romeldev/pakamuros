<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\CampoSubEscalaRequest;
use Modules\Enfermeria\Http\Resources\CampoSubEscalaResource;
use Modules\Enfermeria\Models\CampoSubEscala;

class CampoSubEscalaController extends Controller
{
    public function index(Request $request)
    {
        $data = CampoSubEscala::when($request->Descripcion, function($q, $value){
                            $q->where("Descripcion", "like", "%{$value}%");
                        })
                        ->orderBy('IdCampo', 'desc')
                        ->paginate($request->itemsPerPage);

        return CampoSubEscalaResource::collection($data);
    }

    public function store(CampoSubEscalaRequest $request)
    {
        DB::beginTransaction();
        try {
            $camposubescala = (new CampoSubEscala())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new CampoSubEscalaResource($camposubescala);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CampoSubEscalaRequest $request, CampoSubEscala $camposubescala)
    {
        DB::beginTransaction();
        try {
            $camposubescala->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new CampoSubEscalaResource($camposubescala);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(CampoSubEscala $camposubescala)
    {
        DB::beginTransaction();
        try {
            $deleted = $camposubescala->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
