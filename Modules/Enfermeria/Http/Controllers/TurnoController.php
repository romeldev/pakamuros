<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\TurnoRequest;
use Modules\Enfermeria\Http\Resources\TurnoResource;
use Modules\Enfermeria\Models\Turno;

class TurnoController extends Controller
{
    public function index(Request $request)
    {
        $data = Turno::all();

        return TurnoResource::collection($data);
    }

    public function store(TurnoRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $turno = (new Turno())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::connection()->commit();
            return new TurnoResource($turno);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /*public function show(Evolucion $evolucion)
    {
        return new EvolucionResource($evolucion);
    }*/

    public function update(TurnoRequest $request, Turno $turno)
    {
        DB::connection()->beginTransaction();
        try {
            $turno->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::connection()->commit();
            return new TurnoResource($turno);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Turno $turno)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $turno->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
