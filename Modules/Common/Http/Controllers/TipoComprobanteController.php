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
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('IdTipoComprobante')
            ->paginate($request->itemsPerPage?? 10);

        return TipoComprobanteResource::collection($data);
    }


    public function store(TipoComprobanteRequest $request)
    {
        DB::connection('sigh')->beginTransaction();

        try {
            // Crear el nuevo registro con el ID especificado manualmente
            $tipocomprobante = TipoComprobante::create($request->only('IdTipoComprobante', 'Descripcion'));

            DB::connection('sigh')->commit();
            return new TipoComprobanteResource($tipocomprobante);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(TipoComprobanteRequest $request, TipoComprobante $tipocomprobante)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $tipocomprobante->saveData($request);
            DB::connection('sigh')->commit();
            return new TipoComprobanteResource($tipocomprobante);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show(TipoComprobante $tipocomprobante)
    {
        return new TipoComprobanteResource($tipocomprobante);
    }


    public function destroy($id)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $tipocomprobante = TipoComprobante::findOrFail($id);
            // return response()->json(['deleted' => $deleted]);
            $tipocomprobante->delete();
            DB::connection('sigh')->commit();
            return response()->json(['message' => 'Registro eliminado exitosamente'], 200);
        } catch (\Exception $e) {
            // Revierte la transacción en caso de error
            DB::connection('sigh')->rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
