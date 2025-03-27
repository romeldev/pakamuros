<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\EvolucionFuncionBiologicaRequest;
use Modules\Emergencia\Http\Resources\EvolucionFuncionBiologicaResource;
use Modules\Emergencia\Models\EvolucionFuncionBiologica;

class EvolucionFuncionBiologicaController extends Controller
{
    public function index(Request $request)
    {   
        $data = EvolucionFuncionBiologica::where('IdEvolucion',$request->IdEvolucion)
                                            ->get();
        
        return EvolucionFuncionBiologicaResource::collection($data);
        
    }

    public function store(EvolucionFuncionBiologicaRequest $request)
    {
        DB::beginTransaction();
        try {
            $evolucionIndicacion = (new EvolucionFuncionBiologica())->saveData($request);
            DB::commit();
            return new EvolucionFuncionBiologicaResource($evolucionIndicacion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(EvolucionFuncionBiologicaRequest $request, EvolucionFuncionBiologica $evolucionIndicacion)
    {
        DB::beginTransaction();
        try {
            $evolucionIndicacion->saveData($request);
            DB::commit();
            return new EvolucionFuncionBiologicaResource($evolucionIndicacion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /*public function show(EvolucionFuncionBiologica $evolucionIndicacion)
    {
        return new EvolucionFuncionBiologicaResource($evolucionIndicacion);
    }*/

    public function destroy(EvolucionFuncionBiologica $evolucionIndicacion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $evolucionIndicacion->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
