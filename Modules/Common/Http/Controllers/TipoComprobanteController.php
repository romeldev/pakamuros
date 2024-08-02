<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\TipoComprobante;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\TipoComprobanteRequest;
use Modules\Common\Http\Resources\TipoComprobanteResource;

class TipoComprobanteController extends Controller
{


    public function index(Request $request)
    {
        $data = TipoComprobante::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('id')
            ->paginate($request->itemsPerPage?? 10);

        return TipoComprobanteResource::collection($data);
    }


    public function store(TipoComprobanteRequest $request)
    {
        DB::beginTransaction();
        try {
            $TipoComprobante = (new TipoComprobante())->saveData($request);
            // return new TipoComprobanteResource($TipoComprobante);
            DB::commit();
            return new TipoComprobanteResource($TipoComprobante);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function update(TipoComprobanteRequest $request, TipoComprobante $TipoComprobante)
    {
        DB::beginTransaction();
        try {
            $TipoComprobante->saveData($request);
            // return new TipoComprobanteResource($TipoComprobante);
            DB::commit();
            return new TipoComprobanteResource($TipoComprobante);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(TipoComprobante $TipoComprobante)
    {
        return new TipoComprobanteResource($TipoComprobante);
    }


    public function destroy(TipoComprobante $TipoComprobante)
    {
        DB::beginTransaction();
        try {
            $deleted = $TipoComprobante->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
