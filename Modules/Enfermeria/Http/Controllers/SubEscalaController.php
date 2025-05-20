<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\SubEscalaRequest;
use Modules\Enfermeria\Http\Resources\SubEscalaResource;
use Modules\Enfermeria\Models\SubEscala;

class SubEscalaController extends Controller
{
    public function index(Request $request)
    {
        $data = SubEscala::when($request->Descripcion, function($q, $value){
                            $q->where("Descripcion", "like", "%{$value}%");
                        })
                        ->orderby('IdSubescala', 'desc')
                        ->paginate($request->itemsPerPage);

        return SubEscalaResource::collection($data);
    }

    public function store(SubEscalaRequest $request)
    {
        DB::beginTransaction();
        try {
            $subescala = (new SubEscala())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new SubEscalaResource($subescala);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(SubEscalaRequest $request, SubEscala $subescala)
    {
        DB::beginTransaction();
        try {
            $subescala->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new SubEscalaResource($subescala);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(SubEscala $subescala)
    {
        DB::beginTransaction();
        try {
            $deleted = $subescala->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
