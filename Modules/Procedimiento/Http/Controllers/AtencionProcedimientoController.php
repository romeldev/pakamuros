<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\AtencionProcedimientoRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;

class AtencionProcedimientoController extends Controller
{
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
