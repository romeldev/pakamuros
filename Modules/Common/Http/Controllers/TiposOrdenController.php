<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TiposOrden;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TiposOrdenRequest;
use Modules\Common\Http\Resources\TiposOrdenResource;

class TiposOrdenController extends Controller
{


    public function index(Request $request)
    {
        $data = TiposOrden::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('id')
            ->paginate($request->itemsPerPage?? 10);

        return TiposOrdenResource::collection($data);
    }


    public function store(TiposOrdenRequest $request)
    {
        DB::beginTransaction();
        try {
            $TiposOrden = (new TiposOrden())->saveData($request);
            // return new TiposOrdenResource($TiposOrden);
            DB::commit();
            return new TiposOrdenResource($TiposOrden);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function update(TiposOrdenRequest $request, TiposOrden $TiposOrden)
    {
        DB::beginTransaction();
        try {
            $TiposOrden->saveData($request);
            // return new TiposOrdenResource($TiposOrden);
            DB::commit();
            return new TiposOrdenResource($TiposOrden);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(TiposOrden $TiposOrden)
    {
        return new TiposOrdenResource($TiposOrden);
    }


    public function destroy(TiposOrden $TiposOrden)
    {
        DB::beginTransaction();
        try {
            $deleted = $TiposOrden->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
