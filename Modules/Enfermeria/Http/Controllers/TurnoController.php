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
        $data = Turno::when($request->Codigo, function($q, $value){
                            $q->where("Codigo", $value);
                        })
                        ->when($request->Descripcion, function($q, $value){
                            $q->where("Descripcion", "like", "%{$value}%");
                        })
                        ->paginate($request->itemsPerPage);

        return TurnoResource::collection($data);
    }

    public function store(TurnoRequest $request)
    {
        DB::beginTransaction();
        try {
            $turno = (new Turno())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new TurnoResource($turno);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /*public function show(Evolucion $evolucion)
    {
        return new EvolucionResource($evolucion);
    }*/

    public function update(TurnoRequest $request, Turno $turno)
    {
        DB::beginTransaction();
        try {
            $turno->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new TurnoResource($turno);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(Turno $turno)
    {
        DB::beginTransaction();
        try {
            $deleted = $turno->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
