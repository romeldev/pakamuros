<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\SubEscalaRangoRequest;
use Modules\Enfermeria\Http\Resources\SubEscalaRangoResource;
use Modules\Enfermeria\Models\SubEscalaRango;

class SubEscalaRangoController extends Controller
{
    public function index(Request $request)
    {
        $data = SubEscalaRango::when($request->Descripcion, function($q, $value){
                            $q->where("Descripcion", "like", "%{$value}%");
                        })->orderBy('IdRango', 'desc')
                        ->paginate($request->itemsPerPage);

        return SubEscalaRangoResource::collection($data);
    }

    public function store(SubEscalaRangoRequest $request)
    {
        DB::beginTransaction();
        try {
            $subescalarango = (new SubEscalaRango())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new SubEscalaRangoResource($subescalarango);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(SubEscalaRangoRequest $request, SubEscalaRango $subescalarango)
    {
        DB::beginTransaction();
        try {
            $subescalarango->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new SubEscalaRangoResource($subescalarango);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(SubEscalaRango $subescalarango)
    {
        DB::beginTransaction();
        try {
            $deleted = $subescalarango->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
