<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\CajaCaja;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\CajaCajaRequest;
use Modules\Common\Http\Resources\CajaCajaResource;

class CajaCajaController extends Controller
{
    public function index(Request $request)
    {
        $data = CajaCaja::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('IdCaja')
            ->paginate($request->itemsPerPage?? 10);

        return CajaCajaResource::collection($data);
    }

    public function store(CajaCajaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cajacaja = (new CajaCaja())->saveData($request);
            // return new CajaCajaResource($cajacaja);
            DB::connection('sigh')->commit();
            return new CajaCajaResource($cajacaja);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(CajaCajaRequest $request, CajaCaja $cajacaja)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $cajacaja->saveData($request);
            // return new CajaCajaResource($cajacaja);
            DB::connection('sigh')->commit();
            return new CajaCajaResource($cajacaja);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(CajaCaja $cajacaja)
    {
        return new CajaCajaResource($cajacaja);
    }

    public function destroy(CajaCaja $cajacaja)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $cajacaja->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
