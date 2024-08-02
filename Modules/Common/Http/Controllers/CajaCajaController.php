<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CajaCajaRequest;
use Modules\Common\Http\Resources\CajaCajaResource;
use Modules\Common\Models\CajaCaja;

class CajaCajaController extends Controller
{
    public function index(Request $request)
    {
        $data = CajaCaja::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return CajaCajaResource::collection($data);
    }

    public function store(CajaCajaRequest $request)
    {
        DB::beginTransaction();
        try {
            $cajaCaja = (new CajaCaja())->saveData($request);
            // return new CajaCajaResource($cajaCaja);
            DB::commit();
            return new CajaCajaResource($cajaCaja);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CajaCajaRequest $request, CajaCaja $cajaCaja)
    {
        DB::beginTransaction();
        try {
            $cajaCaja->saveData($request);
            // return new CajaCajaResource($cajaCaja);
            DB::commit();
            return new CajaCajaResource($cajaCaja);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CajaCaja $cajaCaja)
    {
        return new CajaCajaResource($cajaCaja);
    }

    public function destroy(CajaCaja $cajaCaja)
    {
        DB::beginTransaction();
        try {
            $deleted = $cajaCaja->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
