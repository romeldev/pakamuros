<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\ValorCampoRequest;
use Modules\Enfermeria\Http\Resources\ValorCampoResource;
use Modules\Enfermeria\Models\ValorCampo;

class ValorCampoController extends Controller
{
    public function index(Request $request)
    {
        $data = ValorCampo::when($request->Descripcion, function($q, $value){
                            $q->where("Descripcion", "like", "%{$value}%");
                        })
                        ->orderBy('IdValorCampo', 'desc')
                        ->paginate($request->itemsPerPage);

        return ValorCampoResource::collection($data);
    }

    public function store(ValorCampoRequest $request)
    {
        DB::beginTransaction();
        try {
            $valorcampo = (new ValorCampo())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new ValorCampoResource($valorcampo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ValorCampoRequest $request, ValorCampo $valorcampo)
    {
        DB::beginTransaction();
        try {
            $valorcampo->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new ValorCampoResource($valorcampo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(ValorCampo $valorcampo)
    {
        DB::beginTransaction();
        try {
            $deleted = $valorcampo->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
