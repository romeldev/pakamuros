<?php

namespace Modules\SISPRO\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\SISPRO\Http\Requests\FuaObservacionRequest;
use Modules\SISPRO\Http\Resources\FuaObservacionResource;
use Modules\SISPRO\Http\Resources\FuaObservacionShowResource;
use Modules\SISPRO\Models\FuaObservacion;
use Illuminate\Support\Facades\Validator;

class FuaObservacionController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdFua' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = FuaObservacion::query()
        ->where('IdFua', $request->IdFua)
        ->orderBy('Fecha', 'desc')
        ->paginate($request->itemsPerPage?? 10)
        ;

        return FuaObservacionResource::collection($data);
    }

    public function store(FuaObservacionRequest $request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $fuaObservacion = (new FuaObservacion())->saveData($request);
            // return new FuaObservacionResource($fuaObservacion);
            DB::connection('sispro')->commit();
            return new FuaObservacionResource($fuaObservacion);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(FuaObservacionRequest $request, FuaObservacion $fuaObservacion)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $fuaObservacion->saveData($request);
            // return new FuaObservacionResource($fuaObservacion);
            DB::connection('sispro')->commit();
            return new FuaObservacionResource($fuaObservacion);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(FuaObservacion $fuaObservacion )
    {
        return new FuaObservacionShowResource($fuaObservacion);
    }

    public function destroy(FuaObservacion $fuaObservacion)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $deleted = $fuaObservacion->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::connection('sispro')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
