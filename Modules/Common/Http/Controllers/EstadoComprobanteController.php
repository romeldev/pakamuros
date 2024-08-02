<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\EstadoComprobante;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\EstadoComprobanteRequest;
use Modules\Common\Http\Resources\EstadoComprobanteResource;

class EstadoComprobanteController extends Controller
{


    public function index(Request $request)
    {
        $data = EstadoComprobante::query()
            ->when($request->descripcion, function ($query, $value) {
                return $query->where('descripcion', 'like', "%$value%");
            })
            ->orderBy('id')
            ->paginate($request->itemsPerPage?? 10);

        return EstadoComprobanteResource::collection($data);
    }


    public function store(EstadoComprobanteRequest $request)
    {
        DB::beginTransaction();
        try {
            $EstadoComprobante = (new EstadoComprobante())->saveData($request);
            // return new EstadoComprobanteResource($EstadoComprobante);
            DB::commit();
            return new EstadoComprobanteResource($EstadoComprobante);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function update(EstadoComprobanteRequest $request, EstadoComprobante $EstadoComprobante)
    {
        DB::beginTransaction();
        try {
            $EstadoComprobante->saveData($request);
            // return new EstadoComprobanteResource($EstadoComprobante);
            DB::commit();
            return new EstadoComprobanteResource($EstadoComprobante);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(EstadoComprobante $EstadoComprobante)
    {
        return new EstadoComprobanteResource($EstadoComprobante);
    }


    public function destroy(EstadoComprobante $EstadoComprobante)
    {
        DB::beginTransaction();
        try {
            $deleted = $EstadoComprobante->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
