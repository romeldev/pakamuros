<?php

namespace Modules\Procedimiento\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Procedimiento\Http\Requests\AtencionProcedimientoRequest;
use Modules\Procedimiento\Http\Resources\AtencionProcedimientoResource;
use Modules\Procedimiento\Models\OrdenProcedimiento;

class AtencionProcedimientoController extends Controller
{
    public function store(AtencionProcedimientoRequest $request)
    {   
        DB::beginTransaction();
        try {
            $atencionProcedimiento = (new OrdenProcedimiento())->saveData($request);
            DB::commit();
            return new AtencionProcedimientoResource($atencionProcedimiento);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionProcedimientoRequest $request, OrdenProcedimiento $atencionProcedimiento)
    {
        DB::beginTransaction();
        try {
            $atencionProcedimiento->saveData($request);
            DB::commit();
            return new AtencionProcedimientoResource($atencionProcedimiento);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(OrdenProcedimiento $atencionProcedimiento)
    {
        DB::beginTransaction();
        try {
            $deleted = $atencionProcedimiento->deleteData();
            DB::commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
