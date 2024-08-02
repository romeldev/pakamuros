<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CondicionTrabajo;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CondicionTrabajoRequest;
use Modules\Common\Http\Resources\CondicionTrabajoResource;

class CondicionTrabajoController extends Controller
{


    public function index(Request $request)
    {
        $data = CondicionTrabajo::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('id')
            ->paginate($request->itemsPerPage?? 10);

        return CondicionTrabajoResource::collection($data);
    }


    public function store(CondicionTrabajoRequest $request)
    {
        DB::beginTransaction();
        try {
            $CondicionTrabajo = (new CondicionTrabajo())->saveData($request);
            // return new CondicionTrabajoResource($CondicionTrabajo);
            DB::commit();
            return new CondicionTrabajoResource($CondicionTrabajo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function update(CondicionTrabajoRequest $request, CondicionTrabajo $CondicionTrabajo)
    {
        DB::beginTransaction();
        try {
            $CondicionTrabajo->saveData($request);
            // return new CondicionTrabajoResource($CondicionTrabajo);
            DB::commit();
            return new CondicionTrabajoResource($CondicionTrabajo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CondicionTrabajo $CondicionTrabajo)
    {
        return new CondicionTrabajoResource($CondicionTrabajo);
    }


    public function destroy(CondicionTrabajo $CondicionTrabajo)
    {
        DB::beginTransaction();
        try {
            $deleted = $CondicionTrabajo->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
