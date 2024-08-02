<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CajaTurno;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CajaTurnoRequest;
use Modules\Common\Http\Resources\CajaTurnoResource;

class CajaTurnoController extends Controller
{


    public function index(Request $request)
    {
        $data = CajaTurno::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('id')
            ->paginate($request->itemsPerPage?? 10);

        return CajaTurnoResource::collection($data);
    }


    public function store(CajaTurnoRequest $request)
    {
        DB::beginTransaction();
        try {
            $cajaTurno = (new CajaTurno())->saveData($request);
            // return new CajaTurnoResource($cajaTurno);
            DB::commit();
            return new CajaTurnoResource($cajaTurno);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function update(CajaTurnoRequest $request, CajaTurno $cajaTurno)
    {
        DB::beginTransaction();
        try {
            $cajaTurno->saveData($request);
            // return new CajaTurnoResource($cajaTurno);
            DB::commit();
            return new CajaTurnoResource($cajaTurno);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CajaTurno $cajaTurno)
    {
        return new CajaTurnoResource($cajaTurno);
    }


    public function destroy(CajaTurno $cajaTurno)
    {
        DB::beginTransaction();
        try {
            $deleted = $cajaTurno->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
