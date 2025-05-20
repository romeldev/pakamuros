<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Enfermeria\Http\Requests\EscalaCrudRequest;
use Modules\Enfermeria\Http\Resources\EscalaCrudResource;
use Modules\Enfermeria\Models\EscalaCrud;

class EscalaCrudController extends Controller
{
    public function index(Request $request)
    {
        $data = EscalaCrud::when($request->Codigo, function($q, $value){
                            $q->where("Codigo", $value);
                        })
                        ->when($request->Descripcion, function($q, $value){
                            $q->where("Descripcion", "like", "%{$value}%");
                        })
                        ->orderby('Id', 'desc')
                        ->paginate($request->itemsPerPage);

        return EscalaCrudResource::collection($data);
    }

    public function store(EscalaCrudRequest $request)
    {
        DB::beginTransaction();
        try {
            $escalaList = (new EscalaCrud())->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new EscalaCrudResource($escalaList);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(EscalaCrudRequest $request, EscalaCrud $escalaList)
    {
        DB::beginTransaction();
        try {
            $escalaList->saveData($request);
            // return new EvolucionResource($evolucion);
            DB::commit();
            return new EscalaCrudResource($escalaList);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(EscalaCrud $escalaList)
    {
        DB::beginTransaction();
        try {
            $deleted = $escalaList->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
