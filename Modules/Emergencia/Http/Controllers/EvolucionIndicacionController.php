<?php

namespace Modules\Emergencia\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Emergencia\Http\Requests\EvolucionIndicacionRequest;
use Modules\Emergencia\Http\Resources\EvolucionIndicacionResource;
use Modules\Emergencia\Models\EvolucionIndicacion;

class EvolucionIndicacionController extends Controller
{
    public function index(Request $request)
    {
        
    }

    public function store(EvolucionIndicacionRequest $request)
    {
        DB::beginTransaction();
        try {
            $evolucionIndicacion = (new EvolucionIndicacion())->saveData($request);
            // return new EvolucionIndicacionResource($evolucionIndicacion);
            DB::commit();
            return new EvolucionIndicacionResource($evolucionIndicacion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(EvolucionIndicacionRequest $request, EvolucionIndicacion $evolucionIndicacion)
    {
        DB::beginTransaction();
        try {
            $evolucionIndicacion->saveData($request);
            // return new EvolucionIndicacionResource($evolucionIndicacion);
            DB::commit();
            return new EvolucionIndicacionResource($evolucionIndicacion);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(EvolucionIndicacion $evolucionIndicacion)
    {
        return new EvolucionIndicacionResource($evolucionIndicacion);
    }

    public function destroy(EvolucionIndicacion $evolucionIndicacion)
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
