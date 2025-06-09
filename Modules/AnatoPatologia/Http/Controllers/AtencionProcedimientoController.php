<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\ConsultaExterna\Http\Requests\AtencionProcedimientoRequest;
use Modules\AnatoPatologia\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;

class AtencionProcedimientoController extends Controller
{   
    public function index(Request $request)
    {
        $data = AtencionProcedimiento::query()
            // ->where('Estado', 0)
            ->when($request->IdAtencionProcedimiento, function ($query) use ($request) {
                return $query->where('IdAtencionProcedimiento', $request->IdAtencionProcedimiento);
            })
            ->when(!$request->IdAtencionProcedimiento && $request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return AtencionProcedimientoResource::collection($data);
    }
    public function store(AtencionProcedimientoRequest $request)
    {   
        DB::beginTransaction();
        try {
            $atencionProcedimiento = (new AtencionProcedimiento())->saveData($request);
            // return new AtencionProcedimientoResource($atencionProcedimiento);
            DB::commit();
            return new AtencionProcedimientoResource($atencionProcedimiento);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionProcedimientoRequest $request, AtencionProcedimiento $atencionProcedimiento)
    {
        DB::beginTransaction();
        try {
            $atencionProcedimiento->saveData($request);
            // return new AtencionProcedimientoResource($atencionProcedimiento);
            DB::commit();
            return new AtencionProcedimientoResource($atencionProcedimiento);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(AtencionProcedimiento $atencionProcedimiento)
    {
        DB::beginTransaction();
        try {
            $deleted = $atencionProcedimiento->deleteData();
            // return response()->json(['data' => $deleted]);
            DB::commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
