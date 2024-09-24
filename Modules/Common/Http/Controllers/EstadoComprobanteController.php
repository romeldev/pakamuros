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
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('IdEstadoComprobante')
            ->paginate($request->itemsPerPage?? 10);

        return EstadoComprobanteResource::collection($data);
    }

    public function store(EstadoComprobanteRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $estadocomprobante = new EstadoComprobante();
            $estadocomprobante->Descripcion = $request->Descripcion;
            $estadocomprobante->save();
            // return new estadoComprobanteResource($estadocomprobante);
            DB::connection('sigh')->commit();
            return new EstadoComprobanteResource($estadocomprobante);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(EstadoComprobanteRequest $request, EstadoComprobante $estadocomprobante)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $estadocomprobante->Descripcion = $request->Descripcion;
            $estadocomprobante->save();
            DB::connection('sigh')->commit();
            return new EstadoComprobanteResource($estadocomprobante);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }


    public function show(EstadoComprobante $estadocomprobante)
    {
        return new EstadoComprobanteResource($estadocomprobante);
    }

    public function destroy($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $estadocomprobante = EstadoComprobante::findOrFail($id);
            // return response()->json(['deleted' => $deleted]);
            $estadocomprobante->delete();
            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            // Revierte la transacción en caso de error
            DB::connection('sigh')->rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
